<?php

namespace App\Http\Controllers;

use App\Models\Kas;
use App\Models\Proyek;
use App\Models\LokasiKuari;
use App\Models\Hutang;
use App\Models\Trip;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Traits\FinanceHelper;

class KasController extends Controller
{
    use FinanceHelper;
    public function index(Request $request)
    {
        $query = Kas::with(['proyek', 'lokasiKuari']);
        $pemasukanQuery = Kas::where('jenis', 'masuk');
        $pengeluaranQuery = Kas::where('jenis', 'keluar');

        $saldoAwal = 0; // Default jika tidak difilter

        if ($request->filled('start_date') && $request->filled('end_date')) {
            // 1. HITUNG SALDO AWAL (Semua transaksi SEBELUM start_date)
            $pemasukanSebelumnya = Kas::where('jenis', 'masuk')
                                      ->where('tanggal', '<', $request->start_date)
                                      ->sum('nominal');
            $pengeluaranSebelumnya = Kas::where('jenis', 'keluar')
                                        ->where('tanggal', '<', $request->start_date)
                                        ->sum('nominal');
            $saldoAwal = $pemasukanSebelumnya - $pengeluaranSebelumnya;

            // 2. FILTER TRANSAKSI PERIODE INI
            $query->whereBetween('tanggal', [$request->start_date, $request->end_date]);
            $pemasukanQuery->whereBetween('tanggal', [$request->start_date, $request->end_date]);
            $pengeluaranQuery->whereBetween('tanggal', [$request->start_date, $request->end_date]);
        }

        $kas = $query->latest()->paginate(10)->appends($request->query());
        
        $totalPemasukan = $pemasukanQuery->sum('nominal');
        $totalPengeluaran = $pengeluaranQuery->sum('nominal');
        
        // 3. RUMUS SALDO AKHIR YANG BENAR = Saldo Awal + (Masuk - Keluar)
        $saldoAkhir = $saldoAwal + $totalPemasukan - $totalPengeluaran;

        return view('kas.index', compact('kas', 'saldoAwal', 'totalPemasukan', 'totalPengeluaran', 'saldoAkhir'));
    }

    public function create()
    {
        $proyeks = Proyek::all();
        $kuaris = LokasiKuari::all();
        return view('kas.create', compact('proyeks', 'kuaris'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'jenis' => 'required|in:masuk,keluar',
            'nominal' => 'required|numeric',
            'tanggal' => 'required|date',
            'proyek_id' => 'nullable|exists:proyeks,id',
            'lokasi_kuari_id' => 'nullable|exists:lokasi_kuaris,id',
            'keterangan' => 'nullable|string'
        ]);

        $kas = Kas::create($validated);

        // Update Hutang Kuari jika ini kas keluar untuk kuari
        if($kas->jenis == 'keluar' && $kas->lokasi_kuari_id) {
            $this->updateHutangKuari($kas->lokasi_kuari_id);
        }

        // Update Status Invoice jika ini kas masuk dari proyek
        if($kas->jenis == 'masuk' && $kas->proyek_id) {
            $this->syncInvoiceStatus($kas->proyek_id);
        }

        return redirect()->route('kas.index')->with('success', 'Transaksi Kas berhasil ditambahkan');
    }

    public function edit(Kas $ka) 
    {
        $proyeks = Proyek::all();
        $kuaris = LokasiKuari::all();
        return view('kas.edit', compact('ka', 'proyeks', 'kuaris'));
    }

    public function update(Request $request, Kas $ka)
    {
        $validated = $request->validate([
            'jenis' => 'required|in:masuk,keluar',
            'nominal' => 'required|numeric',
            'tanggal' => 'required|date',
            'proyek_id' => 'nullable|exists:proyeks,id',
            'lokasi_kuari_id' => 'nullable|exists:lokasi_kuaris,id',
            'keterangan' => 'nullable|string'
        ]);

        $oldKuariId = $ka->lokasi_kuari_id;
        $oldProyekId = $ka->proyek_id;
        $ka->update($validated);

        if($oldKuariId) {
            $this->updateHutangKuari($oldKuariId);
        }
        if($ka->lokasi_kuari_id && $ka->lokasi_kuari_id != $oldKuariId) {
            $this->updateHutangKuari($ka->lokasi_kuari_id);
        }

        if($oldProyekId) {
            $this->syncInvoiceStatus($oldProyekId);
        }
        if($ka->proyek_id && $ka->proyek_id != $oldProyekId) {
            $this->syncInvoiceStatus($ka->proyek_id);
        }

        return redirect()->route('kas.index')->with('success', 'Transaksi Kas berhasil diupdate');
    }

    public function destroy(Kas $ka)
    {
        $kuariId = $ka->lokasi_kuari_id;
        $proyekId = $ka->proyek_id;
        $ka->delete();

        if($kuariId) {
            $this->updateHutangKuari($kuariId);
        }

        if($proyekId) {
            $this->syncInvoiceStatus($proyekId);
        }

        return redirect()->route('kas.index')->with('success', 'Transaksi Kas berhasil dihapus');
    }

    private function updateHutangKuari($kuariId)
    {
        // 1. Ambil semua riwayat hutang kuari tersebut, urutkan dari yang paling tua (FIFO)
        $hutangs = Hutang::where('lokasi_kuari_id', $kuariId)->orderBy('created_at', 'asc')->get();
        
        // 2. Hitung semua uang kas yang pernah dibayarkan ke kuari ini
        $sisaUangPembayaran = Kas::where('jenis', 'keluar')->where('lokasi_kuari_id', $kuariId)->sum('nominal');

        // 3. Distribusikan uang pembayaran ke masing-masing hutang
        foreach ($hutangs as $h) {
            if ($sisaUangPembayaran >= $h->total_hutang) {
                // Jika uang cukup untuk melunasi tagihan ini
                $h->update([
                    'total_pembayaran' => $h->total_hutang,
                    'sisa_hutang' => 0
                ]);
                // Kurangi sisa uang untuk membayar tagihan berikutnya
                $sisaUangPembayaran -= $h->total_hutang;
            } else {
                // Jika uang hanya cukup untuk membayar sebagian (atau sudah habis = 0)
                $h->update([
                    'total_pembayaran' => $sisaUangPembayaran,
                    'sisa_hutang' => $h->total_hutang - $sisaUangPembayaran
                ]);
                $sisaUangPembayaran = 0; // Uang habis
            }
        }
    }

    // updateInvoiceStatus telah dipindahkan ke Trait FinanceHelper

    public function exportCsv(Request $request)
    {
        $query = Kas::with(['proyek', 'lokasiKuari']);
        
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('tanggal', [$request->start_date, $request->end_date]);
        }

        $filename = "laporan_kas_" . date('Y-m-d_H-i-s') . ".csv";

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['No', 'Tanggal', 'Jenis', 'Sumber/Tujuan', 'Keterangan', 'Nominal (Rp)'];

        $callback = function() use($query, $columns) {
            $file = fopen('php://output', 'w');
            // Tambahkan BOM untuk kompabilitas Excel Windows agar karakter khusus tidak rusak
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($file, $columns, ';'); 

            $no = 1;
            // PERBAIKAN: Gunakan chunk() untuk mencicil data per 500 baris agar RAM server tidak jebol
            $query->orderBy('tanggal', 'asc')->chunk(500, function ($kasChunk) use ($file, &$no) {
                foreach ($kasChunk as $k) {
                    if ($k->jenis == 'masuk' && $k->proyek) {
                        $sumber = "Proyek: " . $k->proyek->nama_proyek;
                    } elseif ($k->jenis == 'keluar' && $k->lokasiKuari) {
                        $sumber = "Kuari: " . $k->lokasiKuari->nama_lokasi;
                    } else {
                        $sumber = "-";
                    }

                    $row = [
                        $no++,
                        $k->tanggal,
                        strtoupper($k->jenis),
                        $sumber,
                        $k->keterangan,
                        $k->nominal
                    ];

                    fputcsv($file, $row, ';');
                }
            });

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportPdf(Request $request)
    {
        $query = Kas::with(['proyek', 'lokasiKuari']);
        $pemasukanQuery = Kas::where('jenis', 'masuk');
        $pengeluaranQuery = Kas::where('jenis', 'keluar');

        $saldoAwal = 0;

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $pemasukanSebelumnya = Kas::where('jenis', 'masuk')
                                      ->where('tanggal', '<', $request->start_date)
                                      ->sum('nominal');
            $pengeluaranSebelumnya = Kas::where('jenis', 'keluar')
                                        ->where('tanggal', '<', $request->start_date)
                                        ->sum('nominal');
            $saldoAwal = $pemasukanSebelumnya - $pengeluaranSebelumnya;

            $query->whereBetween('tanggal', [$request->start_date, $request->end_date]);
            $pemasukanQuery->whereBetween('tanggal', [$request->start_date, $request->end_date]);
            $pengeluaranQuery->whereBetween('tanggal', [$request->start_date, $request->end_date]);
        }

        $kas = $query->orderBy('tanggal', 'asc')->get();
        
        $totalPemasukan = $pemasukanQuery->sum('nominal');
        $totalPengeluaran = $pengeluaranQuery->sum('nominal');
        $saldoAkhir = $saldoAwal + $totalPemasukan - $totalPengeluaran;

        return view('kas.pdf', compact('kas', 'saldoAwal', 'totalPemasukan', 'totalPengeluaran', 'saldoAkhir'));
    }

    // API Routes for AJAX
    public function apiSisaTagihanProyek($id)
    {
        // PERBAIKAN: Hitung tagihan HANYA dari Invoice yang diterbitkan
        // Karena Invoice mencatat harga final yang sudah dikurangi potongan material
        $total_tagihan = Invoice::where('proyek_id', $id)->sum('total_harga');

        $total_dibayar = Kas::where('jenis', 'masuk')->where('proyek_id', $id)->sum('nominal');
        $sisa_tagihan = $total_tagihan - $total_dibayar;

        return response()->json([
            'total_tagihan' => $total_tagihan,
            'total_dibayar' => $total_dibayar,
            'sisa_tagihan' => $sisa_tagihan
        ]);
    }

    public function apiSisaHutangKuari($id)
    {
        // Hitung akumulasi dari seluruh baris hutang untuk Kuari tersebut
        $totalHutang = Hutang::where('lokasi_kuari_id', $id)->sum('total_hutang');
        $totalDibayar = Hutang::where('lokasi_kuari_id', $id)->sum('total_pembayaran');
        
        return response()->json([
            'total_hutang' => $totalHutang,
            'total_dibayar' => $totalDibayar,
            'sisa_hutang' => $totalHutang - $totalDibayar
        ]);
    }

    public function exportRekapPemasukanPdf(Request $request)
    {
        $query = Kas::with(['proyek'])->where('jenis', 'masuk');
        
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('tanggal', [$request->start_date, $request->end_date]);
        }

        if ($request->filled('proyek_id')) {
            $query->where('proyek_id', $request->proyek_id);
        }

        $kasMasuk = $query->orderBy('tanggal', 'asc')->get();
        $groupedKas = $kasMasuk->groupBy('proyek_id');
        
        // Filter out null proyek_id if any (misalnya pemasukan non-proyek)
        $proyekIds = $groupedKas->keys()->filter();
        $proyeks = Proyek::whereIn('id', $proyekIds)->get()->keyBy('id');
        
        $ringkasan = [];
        foreach($proyeks as $id => $proyek) {
            // PERBAIKAN: Hitung dari Invoice, bukan dari join tabel Trips
            $total_tagihan = \App\Models\Invoice::where('proyek_id', $id)->sum('total_harga');
            
            $total_dibayar = $groupedKas[$id]->sum('nominal');
            $sisa_tagihan = $total_tagihan - $total_dibayar;
            
            // Fetch Invoices related to Proyek
            $invoices = \App\Models\Invoice::where('proyek_id', $id)->orderBy('tanggal_invoice', 'asc')->get();

            $ringkasan[$id] = [
                'proyek' => $proyek,
                'total_tagihan' => $total_tagihan,
                'total_dibayar' => $total_dibayar,
                'sisa_tagihan' => $sisa_tagihan,
                'riwayat' => $groupedKas[$id],
                'invoices' => $invoices
            ];
        }

        $kasLainnya = $groupedKas[''] ?? collect();

        $mainOwner = null;
        if (count($ringkasan) > 0) {
            foreach ($ringkasan as $id => $data) {
                if ($data['invoices']->count() > 0 && $data['invoices']->first()->owner) {
                    $mainOwner = $data['invoices']->first()->owner->nama;
                    break;
                }
            }
        }
        $headerName = $mainOwner ? "PO. " . strtoupper($mainOwner) : "PT. LOGISTIK PRO";

        return view('kas.rekap_pemasukan_pdf', compact('ringkasan', 'kasLainnya', 'request', 'headerName'));
    }

    public function exportRekapPengeluaranPdf(Request $request)
    {
        $query = Kas::with(['lokasiKuari'])->where('jenis', 'keluar');
        
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('tanggal', [$request->start_date, $request->end_date]);
        }
        
        if ($request->filled('lokasi_kuari_id')) {
            $query->where('lokasi_kuari_id', $request->lokasi_kuari_id);
        }

        $kasKeluar = $query->orderBy('tanggal', 'asc')->get();
        // Group by Kuari
        $kasKuari = $kasKeluar->whereNotNull('lokasi_kuari_id')->groupBy('lokasi_kuari_id');
        $kuariIds = $kasKuari->keys();
        $kuaris = LokasiKuari::whereIn('id', $kuariIds)->get()->keyBy('id');
        
        $ringkasanKuari = [];
        foreach($kuaris as $id => $kuari) {
            $hutang = Hutang::where('lokasi_kuari_id', $id)->first();
            $ringkasanKuari[$id] = [
                'kuari' => $kuari,
                'total_hutang' => $hutang ? $hutang->total_hutang : 0,
                'total_dibayar' => $hutang ? $hutang->total_pembayaran : $kasKuari[$id]->sum('nominal'),
                'sisa_hutang' => $hutang ? $hutang->sisa_hutang : 0,
                'riwayat' => $kasKuari[$id]
            ];
        }

        $kasLainnya = $kasKeluar->whereNull('lokasi_kuari_id');

        return view('kas.rekap_pengeluaran_pdf', compact('ringkasanKuari', 'kasLainnya', 'request'));
    }
}
