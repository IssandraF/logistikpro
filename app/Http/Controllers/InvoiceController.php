<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invoice;
use App\Models\InvoiceQuarryPrice;
use App\Models\Trip;
use App\Models\Proyek;
use App\Models\JenisJasa;
use App\Models\Kas;
use App\Models\Owner;
use Illuminate\Support\Facades\DB;
use App\Exports\InvoiceExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Traits\FinanceHelper;

class InvoiceController extends Controller
{
    use FinanceHelper;
    /**
     * Export Invoice ke Excel
     */
    public function exportExcel($id)
    {
        $invoice = Invoice::with([
            'proyek',
            'jenisJasa',
            'owner',
            'trips.proyekLokasi.lokasiProyek',
            'trips.lokasiKuari',
        ])->findOrFail($id);

        $filename = $invoice->nama_invoice . '.xlsx';

        return Excel::download(new InvoiceExport($invoice), $filename);
    }


    /**
     * Tampilkan daftar invoice
     */
    public function index()
    {
        $invoices = Invoice::with(['proyek', 'jenisJasa'])->latest()->paginate(10);
        return view('invoices.index', compact('invoices'));
    }

    /**
     * Tampilkan form pembuatan invoice baru (pengganti filter trip)
     */
    public function create(Request $request)
    {
        // Secara default, siapkan data master untuk filter
        $proyeks = Proyek::all();
        $jenisJasas = JenisJasa::all();
        $owners = Owner::all();
        $trips = collect();

        // Jika user memfilter pencarian trip sebelum membuat invoice
        if ($request->has('proyek') || $request->has('tanggal_awal') || $request->has('tanggal_akhir') || $request->has('jenis_jasa')) {
            $query = Trip::with([
                'proyekLokasi.proyek',
                'proyekLokasi.lokasiProyek',
                'lokasiKuari',
                'jenisJasa'
            ])->whereNull('invoice_id');

            if ($request->filled('tanggal_awal') && $request->filled('tanggal_akhir')) {
                $query->whereDate('tanggal_bongkar', '>=', $request->tanggal_awal)
                      ->whereDate('tanggal_bongkar', '<=', $request->tanggal_akhir);
            } elseif ($request->filled('tanggal_awal')) {
                $query->whereDate('tanggal_bongkar', '>=', $request->tanggal_awal);
            } elseif ($request->filled('tanggal_akhir')) {
                $query->whereDate('tanggal_bongkar', '<=', $request->tanggal_akhir);
            }

            if ($request->filled('proyek')) {
                $query->whereHas('proyekLokasi', function ($q) use ($request) {
                    $q->where('proyek_id', $request->proyek);
                });
            }

            if ($request->filled('jenis_jasa')) {
                $query->where('jenis_jasa_id', $request->jenis_jasa);
            }

            $trips = $query->latest()->get();
        }

        return view('invoices.create', compact('trips', 'proyeks', 'jenisJasas', 'owners'));
    }

    /**
     * Proses generate invoice (pengganti method generate lama)
     */
    public function store(Request $request)
    {
        $request->validate([
            'owner_id' => 'required|exists:owners,id',
            'trip_ids' => 'required|array|min:1',
            'trip_ids.*' => 'exists:trips,id',
            'nama_ttd' => 'nullable|string|max:255',
            'kepada_custom' => 'nullable|string|max:255'
        ], [
            'owner_id.required' => 'Pilih Perusahaan / Owner untuk diterbitkan invoice ini.',
            'trip_ids.required' => 'Pilih minimal 1 trip untuk dijadikan invoice.',
        ]);

        $tripIds = $request->trip_ids;

        $trips = Trip::with('proyekLokasi')
            ->whereIn('id', $tripIds)
            ->whereNull('invoice_id')
            ->get();

        if ($trips->isEmpty()) {
            return back()->with('error', 'Trip tidak valid atau sudah dibuatkan invoice sebelumnya.');
        }

        $firstTrip = $trips->first();
        $proyekId = $firstTrip->proyekLokasi->proyek_id;
        $jenisJasaId = $firstTrip->jenis_jasa_id;

        // Validasi: Pastikan semua trip memiliki proyek yang sama dan jenis jasa yang sama
        foreach ($trips as $trip) {
            if ($trip->proyekLokasi->proyek_id != $proyekId) {
                return back()->with('error', 'Semua trip harus berasal dari proyek lokasi yang sama.');
            }
            if ($trip->jenis_jasa_id != $jenisJasaId) {
                return back()->with('error', 'Semua trip harus memiliki jenis jasa yang sama.');
            }
        }

        $totalVolume = $trips->sum('volume');
        $totalHargaKotor = $trips->sum('total_harga');

        // --- LOGIKA POTONGAN MATERIAL BARU ---
        $isPotongMaterial = $request->has('is_potong_material') ? 1 : 0;
        $totalPotongan = 0;
        $quarryData = $request->input('quarry_prices', []); // Format array: [lokasi_kuari_id => harga_override]

        if ($isPotongMaterial && !empty($quarryData)) {
            foreach ($quarryData as $kuariId => $hargaOverride) {
                // Hitung berapa trip di invoice ini yang berasal dari kuari tersebut
                $jumlahTripKuariIni = $trips->where('lokasi_kuari_id', $kuariId)->count();
                // 1 Trip * Harga Material
                $totalPotongan += ($jumlahTripKuariIni * $hargaOverride);
            }
        }

        $totalHargaBersih = $totalHargaKotor - $totalPotongan;

        DB::beginTransaction();
        try {
            $ownerObj = Owner::find($request->owner_id);
            $proyekObj = Proyek::find($proyekId);
            $jenisJasaObj = JenisJasa::find($jenisJasaId);

            $ownerName = $ownerObj ? strtoupper(explode(' ', trim($ownerObj->nama))[0]) : 'OWNER';
            $ownerName = preg_replace('/[^A-Z0-9]/', '', $ownerName);
            $jasaName = $jenisJasaObj ? strtoupper(explode(' ', trim($jenisJasaObj->nama_js))[0]) : 'JASA';
            $jasaName = preg_replace('/[^A-Z0-9]/', '', $jasaName);
            $proyekName = $proyekObj ? strtoupper(explode(' ', trim($proyekObj->nama_proyek))[0]) : 'PROYEK';
            $proyekName = preg_replace('/[^A-Z0-9]/', '', $proyekName);

            $todayInvoicesCount = Invoice::whereDate('created_at', \Carbon\Carbon::today())->count() + 1;
            $sequenceNo = str_pad($todayInvoicesCount, 4, '0', STR_PAD_LEFT);
            $nomorInvoice = "INV-{$ownerName}-{$jasaName}-{$proyekName}-{$sequenceNo}";

            // 1. Simpan Invoice dengan Total Harga Bersih
            $invoice = Invoice::create([
                'nama_invoice' => $nomorInvoice,
                'tanggal_invoice' => now(),
                'proyek_id' => $proyekId,
                'owner_id' => $request->owner_id,
                'jenis_jasa_id' => $jenisJasaId,
                'total_kubikasi' => $totalVolume,
                'total_harga' => $totalHargaBersih, // Ini harga yang sudah dipotong
                'is_potong_material' => $isPotongMaterial,
                'total_potongan' => $totalPotongan,
                'nama_ttd' => $request->nama_ttd,
                'kepada_custom' => $request->kepada_custom,
                'status' => 'draft'
            ]);

            // 2. Update Trip
            Trip::whereIn('id', $tripIds)->update(['invoice_id' => $invoice->id]);

            // 3. Simpan Riwayat Harga Material per Kuari ke Tabel Pivot
            if ($isPotongMaterial && !empty($quarryData)) {
                foreach ($quarryData as $kuariId => $hargaOverride) {
                    $jumlahTrip = $trips->where('lokasi_kuari_id', $kuariId)->count();
                    if ($jumlahTrip > 0) {
                        InvoiceQuarryPrice::create([
                            'invoice_id' => $invoice->id,
                            'lokasi_kuari_id' => $kuariId,
                            'harga_material_override' => $hargaOverride,
                            'jumlah_trip' => $jumlahTrip
                        ]);
                    }
                }
            }

            DB::commit();
            
            // Periksa ulang status lunas untuk semua invoice di proyek ini
            $this->syncInvoiceStatus($proyekId);

        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Terjadi kesalahan: Gagal membuat invoice. ' . $e->getMessage());
        }

        return redirect()->route('invoices.show', $invoice->id)
                         ->with('success', 'Invoice berhasil dibuat.');
    }

    /**
     * Tampilkan detail invoice
     */
    public function show($id)
    {
        $invoice = Invoice::with([
            'proyek',
            'jenisJasa',
            'owner',
            'trips.proyekLokasi.lokasiProyek',
            'trips.lokasiKuari'
        ])->findOrFail($id);

        $terbilang = trim($this->terbilang($invoice->total_harga)) . " Rupiah";

        // Group trips by lokasi proyek (untuk rekapitulasi per lokasi)
        $groupedTrips = $invoice->trips->groupBy(function($trip) {
            return $trip->proyekLokasi->lokasiProyek->nama_lokasi ?? 'Tidak Diketahui';
        });

        // Atur data yang mungkin berbeda per perusahaan
        $keterangan = "Pembayaran dapat ditransfer melalui Rekening di bawah ini :";
        
        $owner = $invoice->owner;

        return view('invoices.show', compact('invoice', 'terbilang', 'groupedTrips', 'keterangan', 'owner'));
    }

    /**
     * Tampilkan form untuk mengedit (tambah/kurangi) Trip dalam Invoice
     */
    public function edit($id)
    {
        // 1. TAMBAHKAN EAGER LOAD 'quarryPrices' agar riwayat harga material terbaca
        $invoice = Invoice::with('quarryPrices')->findOrFail($id);

        // Ambil semua trip yang SAAT INI SUDAH terikat dengan Invoice ini
        $tripsAsli = Trip::with(['proyekLokasi.lokasiProyek', 'lokasiKuari', 'jenisJasa'])
                         ->where('invoice_id', $id)
                         ->get();

        // Ambil juga trip yang MASIH BEBAS (NULL) pada Proyek dan Jenis Jasa yang sama
        $tripsBebas = Trip::with(['proyekLokasi.lokasiProyek', 'lokasiKuari', 'jenisJasa'])
                          ->whereNull('invoice_id')
                          ->whereHas('proyekLokasi', function ($q) use ($invoice) {
                              $q->where('proyek_id', $invoice->proyek_id);
                          })
                          ->where('jenis_jasa_id', $invoice->jenis_jasa_id)
                          ->latest()
                          ->get();

        // Gabungkan keduanya agar muncul di form checkbox
        $trips = $tripsAsli->concat($tripsBebas);

        // Array ID trip lama yang akan otomatis tercentang (checked) di frontend
        $checkedTripIds = $tripsAsli->pluck('id')->toArray();
        $owners = Owner::all();

        // 2. SIAPKAN DATA RIWAYAT HARGA UNTUK JAVASCRIPT NANTINYA
        // Ubah format data dari database menjadi array simple: [kuari_id => harga_disimpan]
        $savedQuarryPrices = [];
        if ($invoice->is_potong_material) {
            $savedQuarryPrices = $invoice->quarryPrices->pluck('harga_material_override', 'lokasi_kuari_id')->toArray();
        }

        // 3. Jangan lupa tambahkan $savedQuarryPrices ke dalam compact()
        return view('invoices.edit', compact('invoice', 'trips', 'checkedTripIds', 'owners', 'savedQuarryPrices'));
    }

    /**
     * Proses pembaruan relasi Invoice dan Trip (Update data kalkulasi matematika)
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_invoice' => 'required|string|max:255|unique:invoices,nama_invoice,'.$id,
            'tanggal_invoice' => 'required|date',
            'owner_id' => 'required|exists:owners,id',
            'trip_ids' => 'required|array|min:1',
            'trip_ids.*' => 'exists:trips,id',
            'nama_ttd' => 'nullable|string|max:255',
            'kepada_custom' => 'nullable|string|max:255'
        ], [
            'nama_invoice.required' => 'Nomor Invoice tidak boleh kosong.',
            'nama_invoice.unique' => 'Nomor Invoice sudah digunakan.',
            'tanggal_invoice.required' => 'Tanggal Invoice tidak boleh kosong.',
            'owner_id.required' => 'Pilih Perusahaan / Owner untuk meneruskan tagihan ini.',
            'trip_ids.required' => 'Pilih minimal 1 trip untuk dipertahankan di invoice ini.',
        ]);

        $invoice = Invoice::findOrFail($id);
        $tripIds = $request->trip_ids;

        DB::beginTransaction();
        try {
            // 1. LEPASKAN SEMUA TRIP LAMA
            // Caranya: Semua trip yang punya invoice_id = ID invoice ini, di set Null dulu
            Trip::where('invoice_id', $id)->update(['invoice_id' => null]);

            // 2. IKATKAN TRIP BARU (YANG DICENTANG DARI FORM)
            $tripsTerpilih = Trip::whereIn('id', $tripIds)->get();
            Trip::whereIn('id', $tripIds)->whereNull('invoice_id')->update(['invoice_id' => $invoice->id]);

            // 3. KALKULASI ULANG TOTAL & POTONGAN MATERIAL
            $totalVolumeBaru = $tripsTerpilih->sum('volume');
            $totalHargaKotor = $tripsTerpilih->sum('total_harga');

            $isPotongMaterial = $request->has('is_potong_material') ? 1 : 0;
            $totalPotongan = 0;
            $quarryData = $request->input('quarry_prices', []);

            if ($isPotongMaterial && !empty($quarryData)) {
                foreach ($quarryData as $kuariId => $hargaOverride) {
                    $jumlahTripKuariIni = $tripsTerpilih->where('lokasi_kuari_id', $kuariId)->count();
                    $totalPotongan += ($jumlahTripKuariIni * $hargaOverride);
                }
            }

            $totalHargaBersih = $totalHargaKotor - $totalPotongan;

            $invoice->update([
                'nama_invoice' => $request->nama_invoice,
                'tanggal_invoice' => $request->tanggal_invoice,
                'owner_id' => $request->owner_id,
                'total_kubikasi' => $totalVolumeBaru,
                'total_harga' => $totalHargaBersih,
                'is_potong_material' => $isPotongMaterial,
                'total_potongan' => $totalPotongan,
                'nama_ttd' => $request->nama_ttd,
                'kepada_custom' => $request->kepada_custom
            ]);

            // 4. REFRESH RIWAYAT HARGA (Hapus yang lama, insert yang baru)
            $invoice->quarryPrices()->delete();

            if ($isPotongMaterial && !empty($quarryData)) {
                foreach ($quarryData as $kuariId => $hargaOverride) {
                    $jumlahTrip = $tripsTerpilih->where('lokasi_kuari_id', $kuariId)->count();
                    if ($jumlahTrip > 0) {
                        InvoiceQuarryPrice::create([
                            'invoice_id' => $invoice->id,
                            'lokasi_kuari_id' => $kuariId,
                            'harga_material_override' => $hargaOverride,
                            'jumlah_trip' => $jumlahTrip
                        ]);
                    }
                }
            }

            DB::commit();
            
            // Periksa ulang status lunas untuk semua invoice di proyek ini 
            // (kalau harga total berubah, mungkin status lunasnya batal)
            $this->syncInvoiceStatus($invoice->proyek_id);

            return redirect()->route('invoices.show', $invoice->id)
                             ->with('success', 'Rincian Invoice berhasil diperbarui!');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Terjadi kesalahan saat mengupdate Invoice: ' . $e->getMessage());
        }
    }

    // Logika private function terbilang($angka) telah ditarik ke Trait FinanceHelper

    /**
     * Fitur Hapus / Pembatalan Invoice
     */
    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            $invoice = Invoice::findOrFail($id);
            
            // "Lepas" Semua Trip dari Invoice ini (kembalikan statusnya jadi Pending/Bebas Tagih)
            Trip::where('invoice_id', $id)->update(['invoice_id' => null]);
            
            $proyekId = $invoice->proyek_id;
            
            // Hapus Record Invoice Utamanya
            $invoice->delete();

            DB::commit();
            
            // Kalkulasi ulang status invoice lain (mungkin ada sisa kas turah yang bisa melunasi invoice selanjutnya)
            $this->syncInvoiceStatus($proyekId);

            return redirect()->route('invoices.index')
                             ->with('success', 'Berhasil Dibatalkan! Invoice terhapus, dan semua Trip di dalamnya telah dikembalikan ke daftar Belum Ditagihkan.');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->route('invoices.index')
                             ->with('error', 'Gagal membatalkan invoice: ' . $e->getMessage());
        }
    }
    
    // private function updateInvoiceStatus($proyekId) telah ditarik ke Trait FinanceHelper
}
