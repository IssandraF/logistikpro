<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Trip;
use App\Models\GrupMobil;
use App\Models\PinjamanGrup;
use App\Models\SlipPembayaran;
use App\Models\KasbonMutasi;
use App\Models\Kas;
use Illuminate\Support\Facades\DB;
use App\Traits\FinanceHelper;

class SlipPembayaranController extends Controller
{
    use FinanceHelper;
    public function index(Request $request)
    {
        $query = SlipPembayaran::with('grupMobil')->latest();

        if ($request->filled('grup_mobil_id')) {
            $query->where('grup_mobil_id', $request->grup_mobil_id);
        }

        $slips = $query->paginate(10)->appends($request->query());
        $grups = \App\Models\GrupMobil::all();

        return view('slip_pembayarans.index', compact('slips', 'grups'));
    }

    public function create(Request $request)
    {
        $grups = GrupMobil::all();
        $proyeks = \App\Models\Proyek::all();
        $trips = collect();

        // Kita tampilkan trip yang belum dibayar
        $query = Trip::with(['proyekLokasi.lokasiProyek', 'lokasiKuari', 'jenisJasa'])
                     ->whereNull('slip_pembayaran_id');

        // Simple filter
        if ($request->filled('tanggal_bongkar')) {
            $query->whereDate('tanggal_bongkar', $request->tanggal_bongkar);
        }
        if ($request->filled('plat_nomor')) {
            $query->where('plat_nomor', 'like', '%'.$request->plat_nomor.'%');
        }
        if ($request->filled('proyek_id')) {
            $query->whereHas('proyekLokasi', function($q) use ($request) {
                $q->where('proyek_id', $request->proyek_id);
            });
        }

        // Limit 100 to prevent crash, usually user filters by date or plat
        $trips = $query->latest()->limit(200)->get();

        return view('slip_pembayarans.create', compact('grups', 'proyeks', 'trips', 'request'));
    }

    public function preview(Request $request)
    {
        $request->validate([
            'grup_mobil_id' => 'required|exists:grup_mobils,id',
            'trip_ids' => 'required|array|min:1',
            'trip_ids.*' => 'exists:trips,id'
        ]);

        $grup = GrupMobil::findOrFail($request->grup_mobil_id);
        $pinjaman = PinjamanGrup::where('grup_mobil_id', $grup->id)->first();
        $sisa_kasbon = $pinjaman ? $pinjaman->sisa_kasbon : 0;

        $trips = Trip::with(['proyekLokasi.lokasiProyek', 'lokasiKuari'])
                     ->whereIn('id', $request->trip_ids)
                     ->whereNull('slip_pembayaran_id')
                     ->get();

        if ($trips->isEmpty()) {
            return back()->with('error', 'Semua trip yang dipilih tidak valid atau sudah dibayar.');
        }

        // Group trips by Rute (Kuari -> ProyekLokasi)
        $groupedTrips = $trips->groupBy(function($trip) {
            $kuari = $trip->lokasiKuari->nama_lokasi ?? 'Unknown Kuari';
            $proyek = $trip->proyekLokasi->lokasiProyek->nama_lokasi ?? 'Unknown Proyek';
            return $kuari . ' - ' . $proyek;
        });

        return view('slip_pembayarans.preview', compact('grup', 'trips', 'groupedTrips', 'sisa_kasbon', 'request'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'grup_mobil_id' => 'required|exists:grup_mobils,id',
            'trip_ids' => 'required|array',
            'harga_bayar' => 'required|array', // key: rute string, value: harga
            'harga_material' => 'nullable|array' // key: rute string, value: harga per trip
        ]);

        DB::beginTransaction();

        try {
            $grup = GrupMobil::findOrFail($request->grup_mobil_id);
            $trips = Trip::with(['proyekLokasi.lokasiProyek', 'lokasiKuari'])
                         ->whereIn('id', $request->trip_ids)
                         ->whereNull('slip_pembayaran_id')
                         ->get();

            if ($trips->isEmpty()) {
                throw new \Exception("Trip tidak valid.");
            }

            $total_trip_ongkos = 0;
            $total_potongan_material = 0;

            // Generate Nomor Slip
            $lastSlip = SlipPembayaran::whereDate('created_at', \Carbon\Carbon::today())
                                      ->orderBy('nomor_slip', 'desc')
                                      ->first();
            
            if ($lastSlip) {
                $lastNumber = intval(substr($lastSlip->nomor_slip, -3));
                $todaySlipsCount = $lastNumber + 1;
            } else {
                $todaySlipsCount = 1;
            }
            $nomor_slip = "SLIP/" . date('Ymd') . "/" . str_pad($todaySlipsCount, 3, '0', STR_PAD_LEFT);

            $slip = SlipPembayaran::create([
                'nomor_slip' => $nomor_slip,
                'tanggal' => now(),
                'grup_mobil_id' => $grup->id,
                'total_trip_ongkos' => 0, // Akan diupdate di bawah
                'owner_id' => $grup->owner_id,
                'total_trip_ongkos' => 0,
                'potongan_kasbon' => 0, // Potong kasbon di 0-kan di draft, ditentukan saat bayar
                'potongan_material' => 0,
                'total_bersih_dibayar' => 0,
                'sisa_kasbon_setelah_bayar' => null, // Belum fix karena masih draft
                'status' => 'draft' // status baru
            ]);

            $total_trip_ongkos = 0;
            $total_potongan_material = 0;

            $trips = Trip::with(['proyekLokasi.lokasiProyek', 'lokasiKuari'])
                         ->whereIn('id', $request->trip_ids)
                         ->whereNull('slip_pembayaran_id')
                         ->get();

            if ($trips->isEmpty()) {
                throw new \Exception("Tidak ada trip valid atau trip sudah dibayar sebelumnya.");
            }

            foreach ($trips as $trip) {
                // ... same logic for extracting rute
                $kuari = $trip->lokasiKuari->nama_lokasi ?? 'Unknown Kuari';
                $proyek = $trip->proyekLokasi->lokasiProyek->nama_lokasi ?? 'Unknown Proyek';
                $rute = $kuari . ' - ' . $proyek;

                $harga_per_volume = str_replace(['Rp', '.', ' '], '', $request->harga_bayar[$rute] ?? 0);
                $harga_material_per_trip = str_replace(['Rp', '.', ' '], '', $request->harga_material[$rute] ?? 0);
                
                $total_bayar_trip = $trip->volume * $harga_per_volume;
                $potongan_material_trip = $harga_material_per_trip; 
                
                $trip->update([
                    'slip_pembayaran_id' => $slip->id,
                    'harga_bayar' => $harga_per_volume
                ]);

                $total_trip_ongkos += $total_bayar_trip;
                $total_potongan_material += $potongan_material_trip;
            }

            $total_hak = $total_trip_ongkos - $total_potongan_material;

            if ($total_hak < 0) {
                throw new \Exception("Defisit: Total bersih Tagihan Draft Slip tidak boleh di bawah nol.");
            }

            // Update Slip
            $slip->update([
                'total_trip_ongkos' => $total_trip_ongkos,
                'potongan_material' => $total_potongan_material,
                'total_bersih_dibayar' => $total_hak,
            ]);

            DB::commit();
            return redirect()->route('slip-pembayarans.show', $slip->id)->with('success', 'Draft Slip Pembayaran berhasil diterbitkan. Silakan klik PROSES PELUNASAN untuk mencairkan kas.');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->route('slip-pembayarans.index')->with('error', 'Gagal memproses Slip: ' . $e->getMessage() . '. Silakan buat ulang slip dari awal.');
        }
    }

    public function edit(Request $request, $id)
    {
        $slip = SlipPembayaran::with(['grupMobil', 'trips.lokasiKuari', 'trips.proyekLokasi.lokasiProyek'])->findOrFail($id);
        
        $currentTrips = $slip->trips;
        
        $query = Trip::with(['proyekLokasi.lokasiProyek', 'lokasiKuari', 'jenisJasa'])
                     ->whereNull('slip_pembayaran_id');

        if ($request->filled('tanggal_bongkar')) {
            $query->whereDate('tanggal_bongkar', $request->tanggal_bongkar);
        }
        if ($request->filled('plat_nomor')) {
            $query->where('plat_nomor', 'like', '%'.$request->plat_nomor.'%');
        }
        if ($request->filled('proyek_id')) {
            $query->whereHas('proyekLokasi', function($q) use ($request) {
                $q->where('proyek_id', $request->proyek_id);
            });
        }

        $availableTrips = $query->latest()->limit(200)->get();
                     
        $grups = GrupMobil::all();
        $proyeks = \App\Models\Proyek::all();
        
        $trips = $currentTrips->concat($availableTrips);

        return view('slip_pembayarans.edit', compact('slip', 'trips', 'grups', 'proyeks', 'request'));
    }

    public function updatePreview(Request $request, $id)
    {
        $request->validate([
            'grup_mobil_id' => 'required|exists:grup_mobils,id',
            'trip_ids' => 'required|array|min:1',
            'trip_ids.*' => 'exists:trips,id'
        ]);

        $slip = SlipPembayaran::findOrFail($id);
        $grup = GrupMobil::findOrFail($request->grup_mobil_id);
        $pinjaman = PinjamanGrup::where('grup_mobil_id', $grup->id)->first();
        
        $sisa_kasbon = $pinjaman ? ($pinjaman->sisa_kasbon + $slip->potongan_kasbon) : 0;

        $trips = Trip::with(['proyekLokasi.lokasiProyek', 'lokasiKuari'])
                     ->whereIn('id', $request->trip_ids)
                     ->where(function($q) use ($id) {
                         $q->whereNull('slip_pembayaran_id')
                           ->orWhere('slip_pembayaran_id', $id);
                     })
                     ->get();

        if ($trips->isEmpty()) {
            return back()->with('error', 'Semua trip yang dipilih tidak valid atau sudah dibayar ke slip lain.');
        }

        $groupedTrips = $trips->groupBy(function($trip) {
            $kuari = $trip->lokasiKuari->nama_lokasi ?? 'Unknown Kuari';
            $proyek = $trip->proyekLokasi->lokasiProyek->nama_lokasi ?? 'Unknown Proyek';
            return $kuari . ' - ' . $proyek;
        });

        $oldPrices = [];
        foreach($slip->trips as $oldTrip) {
            $ruteInfo = ($oldTrip->lokasiKuari->nama_lokasi ?? 'Unknown Kuari') . ' - ' . ($oldTrip->proyekLokasi->lokasiProyek->nama_lokasi ?? 'Unknown Proyek');
            if(!isset($oldPrices[$ruteInfo])) {
                $oldPrices[$ruteInfo] = $oldTrip->harga_bayar;
            }
        }

        return view('slip_pembayarans.preview_edit', compact('slip', 'grup', 'trips', 'groupedTrips', 'sisa_kasbon', 'request', 'oldPrices'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'grup_mobil_id' => 'required|exists:grup_mobils,id',
            'trip_ids' => 'required|array',
            'harga_bayar' => 'required|array',
            'harga_material' => 'nullable|array'
        ]);

        DB::beginTransaction();

        try {
            $slip = SlipPembayaran::findOrFail($id);
            if ($slip->status !== 'draft') {
                throw new \Exception("Hanya Slip berstatus Draft yang bisa direvisi tripnya.");
            }

            $grup = GrupMobil::findOrFail($request->grup_mobil_id);
            
            // Lepaskan trip lama
            Trip::where('slip_pembayaran_id', $id)->update([
                'slip_pembayaran_id' => null,
                'harga_bayar' => null
            ]);

            // PROSES BARU
            $trips = Trip::with(['proyekLokasi.lokasiProyek', 'lokasiKuari'])
                         ->whereIn('id', $request->trip_ids)
                         ->whereNull('slip_pembayaran_id')
                         ->get();

            if ($trips->isEmpty()) {
                throw new \Exception("Trip tidak valid.");
            }

            $total_trip_ongkos = 0;
            $total_potongan_material = 0;

            foreach ($trips as $trip) {
                $kuari = $trip->lokasiKuari->nama_lokasi ?? 'Unknown Kuari';
                $proyek = $trip->proyekLokasi->lokasiProyek->nama_lokasi ?? 'Unknown Proyek';
                $rute = $kuari . ' - ' . $proyek;

                $harga_per_volume = str_replace(['Rp', '.', ' '], '', $request->harga_bayar[$rute] ?? 0);
                $harga_material_per_trip = str_replace(['Rp', '.', ' '], '', $request->harga_material[$rute] ?? 0);
                
                $total_bayar_trip = $trip->volume * $harga_per_volume;
                $potongan_material_trip = $harga_material_per_trip; 
                
                $trip->update([
                    'slip_pembayaran_id' => $slip->id,
                    'harga_bayar' => $harga_per_volume
                ]);

                $total_trip_ongkos += $total_bayar_trip;
                $total_potongan_material += $potongan_material_trip;
            }

            $total_bersih = $total_trip_ongkos - $total_potongan_material;

            if ($total_bersih < 0) {
                throw new \Exception("Defisit: Total bersih pembayaran Slip tidak boleh di bawah nol.");
            }

            $slip->update([
                'grup_mobil_id' => $grup->id,
                'total_trip_ongkos' => $total_trip_ongkos,
                'potongan_kasbon' => 0,
                'potongan_material' => $total_potongan_material,
                'total_bersih_dibayar' => $total_bersih,
                'sisa_kasbon_setelah_bayar' => null
            ]);

            DB::commit();
            return redirect()->route('slip-pembayarans.show', $slip->id)->with('success', 'Draft Slip Tagihan berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->route('slip-pembayarans.index')->with('error', 'Gagal memproses Edit Slip: ' . $e->getMessage() . '. Silakan ulangi proses edit.');
        }
    }

    public function show($id)
    {
        $slip = SlipPembayaran::with(['grupMobil', 'trips.proyekLokasi.lokasiProyek', 'trips.lokasiKuari'])->findOrFail($id);
        
        $terbilang = trim($this->terbilang($slip->total_bersih_dibayar)) . " Rupiah";

        $pinjaman = \App\Models\PinjamanGrup::where('grup_mobil_id', $slip->grup_mobil_id)->first();
        
        // PENTING: Gunakan snapshot sisa kasbon dari db, jikalau belum ada pakai real-time
        $sisa_kasbon = $slip->sisa_kasbon_setelah_bayar ?? ($pinjaman ? $pinjaman->sisa_kasbon : 0);

        // Group trips by rute (untuk tabel ringkasan)
        $groupedTrips = $slip->trips->groupBy(function($trip) {
            $kuari = $trip->lokasiKuari->nama_lokasi ?? '-';
            $proyek = $trip->proyekLokasi->lokasiProyek->nama_lokasi ?? '-';
            return $kuari . ' - ' . $proyek;
        });

        return view('slip_pembayarans.show', compact('slip', 'groupedTrips', 'terbilang', 'sisa_kasbon'));
    }

    public function prosesBayar($id)
    {
        $slip = SlipPembayaran::with('grupMobil')->findOrFail($id);
        if ($slip->status !== 'draft') {
            return redirect()->route('slip-pembayarans.show', $slip->id)->with('error', 'Slip ini sudah diproses/lunas.');
        }

        $pinjaman = \App\Models\PinjamanGrup::where('grup_mobil_id', $slip->grup_mobil_id)->first();
        $sisa_kasbon_sebelum = $pinjaman ? $pinjaman->sisa_kasbon : 0;

        return view('slip_pembayarans.bayar', compact('slip', 'sisa_kasbon_sebelum'));
    }

    public function bayar(Request $request, $id)
    {
        // nominal_pembayaran dikirim sebagai plain number (via JS mask removal) atau raw
        $request->validate([
            'nominal_pembayaran' => 'required|numeric|min:0'
        ]);

        DB::beginTransaction();
        try {
            $slip = SlipPembayaran::findOrFail($id);
            if ($slip->status !== 'draft') {
                throw new \Exception('Slip sudah tidak berstatus draft.');
            }

            $grup = GrupMobil::findOrFail($slip->grup_mobil_id);
            $pinjaman = PinjamanGrup::where('grup_mobil_id', $grup->id)->first();
            if (!$pinjaman) {
                $pinjaman = PinjamanGrup::create([
                    'grup_mobil_id' => $grup->id,
                    'total_pinjaman' => 0,
                    'total_potongan' => 0,
                    'sisa_kasbon' => 0
                ]);
            }

            $hak_vendor = $slip->total_bersih_dibayar; // (Ongkos - Material)
            $pembayaran = $request->nominal_pembayaran;

            // Selisih = Hak Vendor - Pembayaran Riil
            $selisih = $hak_vendor - $pembayaran;

            if ($selisih !== 0) {
                // Casting ke float untuk aman dari tipe string
                $nominal_mutasi = abs((float)$selisih);
                $jenis_mutasi = $selisih > 0 ? 'potongan' : 'penambahan'; 

                KasbonMutasi::create([
                    'grup_mobil_id' => $grup->id,
                    'tanggal' => now(),
                    'jenis' => $jenis_mutasi,
                    'nominal' => $nominal_mutasi,
                    'keterangan' => ($selisih > 0 ? 'Sisa Hak/Potongan dari ' : 'Kelebihan Bayar/Pinjaman dari ') . $slip->nomor_slip,
                    'slip_pembayaran_id' => $slip->id
                ]);

                if ($selisih > 0) {
                    $pinjaman->total_potongan += $nominal_mutasi;
                    $pinjaman->sisa_kasbon -= $nominal_mutasi; 
                } else {
                    $pinjaman->total_pinjaman += $nominal_mutasi;
                    $pinjaman->sisa_kasbon += $nominal_mutasi;
                }
                $pinjaman->save();
            }

            $slip->update([
                'status' => 'lunas',
                'potongan_kasbon' => $selisih,
                'total_bersih_dibayar' => $pembayaran, 
                'sisa_kasbon_setelah_bayar' => $pinjaman->sisa_kasbon
            ]);

            Kas::create([
                'jenis' => 'keluar',
                'tanggal' => now(),
                'nominal' => $pembayaran,
                'slip_pembayaran_id' => $slip->id,
                'keterangan' => 'Pembayaran Payout Vendor ' . $grup->nama_grup . ' (' . $slip->nomor_slip . ')'
            ]);

            DB::commit();
            return redirect()->route('slip-pembayarans.show', $slip->id)->with('success', 'Pembayaran berhasil dieksekusi. Buku Kas dan Tabungan/Kasbon telah tersinkron.');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Gagal memproses pembayaran: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            $slip = SlipPembayaran::findOrFail($id);

            // Lepas ikatan trips
            // Revert Pinjaman jika lunas / ada potongan
            if ($slip->potongan_kasbon !== 0) {
                $pinjaman = PinjamanGrup::where('grup_mobil_id', $slip->grup_mobil_id)->first();
                if ($pinjaman) {
                    $pinjaman->total_potongan -= $slip->potongan_kasbon;
                    $pinjaman->sisa_kasbon += $slip->potongan_kasbon;
                    $pinjaman->save();
                }

                // Hapus rekam jejak otomatis
                KasbonMutasi::where('slip_pembayaran_id', $id)->delete();
            }

            Kas::where('slip_pembayaran_id', $id)->delete();

            // Lepaskan ikatan ke trip
            Trip::where('slip_pembayaran_id', $id)->update([
                'slip_pembayaran_id' => null,
                'harga_bayar' => null
            ]);

            $slip->delete();

            DB::commit();
            return redirect()->route('slip-pembayarans.index')->with('success', 'Slip Tagihan berhasil dihapus, catatan Kas & Pinjaman telah disesuaikan ulang.');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Gagal membatalkan slip: ' . $e->getMessage());
        }
    }

    // private function terbilang() telah dipindahkan ke Trait FinanceHelper
}
