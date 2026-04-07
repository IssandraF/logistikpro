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
    public function index()
    {
        $slips = SlipPembayaran::with('grupMobil')->latest()->paginate(10);
        return view('slip_pembayarans.index', compact('slips'));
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
            'harga_material' => 'nullable|array', // key: rute string, value: harga per trip
            'potongan_kasbon' => 'required|numeric|min:0'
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

            // Validasi Potongan Kasbon
            $pinjaman = PinjamanGrup::where('grup_mobil_id', $grup->id)->first();
            $sisa_kasbon = $pinjaman ? $pinjaman->sisa_kasbon : 0;
            if ($request->potongan_kasbon > $sisa_kasbon) {
                throw new \Exception("Potongan Kas Bon tidak boleh melebihi sisa kas bon (Rp " . number_format($sisa_kasbon, 0) . ").");
            }

            $total_trip_ongkos = 0;
            $total_potongan_material = 0;

            // Generate Nomor Slip
            $todaySlipsCount = SlipPembayaran::whereDate('created_at', \Carbon\Carbon::today())->count() + 1;
            $nomor_slip = "SLIP/" . date('Ymd') . "/" . str_pad($todaySlipsCount, 3, '0', STR_PAD_LEFT);

            $slip = SlipPembayaran::create([
                'nomor_slip' => $nomor_slip,
                'tanggal' => now(),
                'grup_mobil_id' => $grup->id,
                'total_trip_ongkos' => 0, // Akan diupdate di bawah
                'potongan_kasbon' => $request->potongan_kasbon,
                'potongan_material' => 0, // Akan diupdate
                'total_bersih_dibayar' => 0,
                'status' => 'lunas' // Langsung lunas saat dibikin
            ]);

            // Update trips dengan harga bayar
            foreach ($trips as $trip) {
                $kuari = $trip->lokasiKuari->nama_lokasi ?? 'Unknown Kuari';
                $proyek = $trip->proyekLokasi->lokasiProyek->nama_lokasi ?? 'Unknown Proyek';
                $rute = $kuari . ' - ' . $proyek;

                // Ambil harga bayar (per volume) dari form
                $harga_per_volume = str_replace(['Rp', '.', ' '], '', $request->harga_bayar[$rute] ?? 0);
                // Ambil harga material (per trip) dari form
                $harga_material_per_trip = str_replace(['Rp', '.', ' '], '', $request->harga_material[$rute] ?? 0);
                
                $total_bayar_trip = $trip->volume * $harga_per_volume;
                $potongan_material_trip = $harga_material_per_trip; // 1 trip = 1x potong material
                
                $trip->update([
                    'slip_pembayaran_id' => $slip->id,
                    'harga_bayar' => $harga_per_volume
                ]);

                $total_trip_ongkos += $total_bayar_trip;
                $total_potongan_material += $potongan_material_trip;
            }

            $total_bersih = $total_trip_ongkos - $total_potongan_material - $request->potongan_kasbon;

            // Zero-Limit Guard: Pelindung cetak uang gaib (Negative Values)
            if ($total_bersih < 0) {
                throw new \Exception("Defisit: Total bersih pembayaran Slip tidak boleh di bawah nol (Rp " . number_format($total_bersih, 0) . "). Periksa kembali input margin potongan kasbon/material.");
            }

            // Update Slip
            $slip->update([
                'total_trip_ongkos' => $total_trip_ongkos,
                'potongan_material' => $total_potongan_material,
                'total_bersih_dibayar' => $total_bersih
            ]);

            // Potong Kasbon jika ada
            if ($request->potongan_kasbon > 0) {
                KasbonMutasi::create([
                    'grup_mobil_id' => $grup->id,
                    'tanggal' => now(),
                    'jenis' => 'potongan',
                    'nominal' => $request->potongan_kasbon,
                    'keterangan' => 'Pemotongan dari ' . $nomor_slip,
                    'slip_pembayaran_id' => $slip->id
                ]);

                $pinjaman->total_potongan += $request->potongan_kasbon;
                $pinjaman->sisa_kasbon -= $request->potongan_kasbon;
                $pinjaman->save();
            }

            // Catat ke Buku Kas Keluar
            Kas::create([
                'jenis' => 'keluar',
                'tanggal' => now(),
                'nominal' => $total_bersih,
                'slip_pembayaran_id' => $slip->id,
                'keterangan' => 'Pembayaran Payout Vendor ' . $grup->nama_grup . ' (' . $nomor_slip . ')'
            ]);

            DB::commit();
            return redirect()->route('slip-pembayarans.show', $slip->id)->with('success', 'Slip Pembayaran berhasil diterbitkan dan memotong Buku Kas.');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Gagal memproses Slip: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $slip = SlipPembayaran::with(['grupMobil', 'trips.proyekLokasi.lokasiProyek', 'trips.lokasiKuari'])->findOrFail($id);
        
        $terbilang = trim($this->terbilang($slip->total_bersih_dibayar)) . " Rupiah";

        // TAMBAHAN: Ambil data pinjaman grup untuk sisa kasbon saat ini
        // (Catatan: Ini akan menampilkan saldo real-time, bukan riwayat)
        $pinjaman = \App\Models\PinjamanGrup::where('grup_mobil_id', $slip->grup_mobil_id)->first();
        $sisa_kasbon = $pinjaman ? $pinjaman->sisa_kasbon : 0;

        // Group trips by rute
        $groupedTrips = $slip->trips->groupBy(function($trip) {
            $kuari = $trip->lokasiKuari->nama_lokasi ?? '-';
            $proyek = $trip->proyekLokasi->lokasiProyek->nama_lokasi ?? '-';
            return $kuari . ' - ' . $proyek;
        });

        // TAMBAHAN: Pastikan variabel $sisa_kasbon dikirim melalui compact()
        return view('slip_pembayarans.show', compact('slip', 'groupedTrips', 'terbilang', 'sisa_kasbon'));
    }
    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            $slip = SlipPembayaran::findOrFail($id);

            // Lepas ikatan trips
            Trip::where('slip_pembayaran_id', $id)->update([
                'slip_pembayaran_id' => null,
                'harga_bayar' => null
            ]);

            // Kembalikan Kasbon
            if ($slip->potongan_kasbon > 0) {
                $pinjaman = PinjamanGrup::where('grup_mobil_id', $slip->grup_mobil_id)->first();
                if ($pinjaman) {
                    $pinjaman->total_potongan -= $slip->potongan_kasbon;
                    $pinjaman->sisa_kasbon += $slip->potongan_kasbon;
                    $pinjaman->save();
                }
                KasbonMutasi::where('slip_pembayaran_id', $id)->delete();
            }

            // Hapus Kas Keluar yang terkait via Foreign Key (Lebih aman dari LIKE string)
            Kas::where('slip_pembayaran_id', $id)->delete();

            $slip->delete();

            DB::commit();
            return redirect()->route('slip-pembayarans.index')->with('success', 'Slip Pembayaran berhasil dibatalkan. Trip kembali bebas dan Kas Keluar telah dihapus.');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Gagal membatalkan slip: ' . $e->getMessage());
        }
    }

    // private function terbilang() telah dipindahkan ke Trait FinanceHelper
}
