<?php

namespace App\Http\Controllers;

use App\Models\LokasiKuari;
use App\Models\Trip;
use Illuminate\Http\Request;

class HutangKuariController extends Controller
{
    /**
     * Tampilkan rekapitulasi Hutang per Kuari
     */
    public function index(Request $request)
    {
        // Ambil semua Kuari dan load jumlah tripnya berdasarkan filter tanggal
        $kuaris = LokasiKuari::withCount(['trips' => function($query) use ($request) {
            if ($request->filled('start_date') && $request->filled('end_date')) {
                $query->whereBetween('tanggal_bongkar', [$request->start_date, $request->end_date]);
            }
        }])->get();
        
        // Modifikasi property dinamis total_hutang
        foreach ($kuaris as $kuari) {
            $total_trip = $kuari->trips_count;
            // Hutang adalah Jumlah Trip dikali Tarif/Harga Material per Kuari
            $kuari->total_hutang = $total_trip * $kuari->harga_material_default;
        }

        return view('hutang_kuari.index', compact('kuaris'));
    }

    /**
     * Tampilkan Rincian Tagihan/Hutang pada satu Kuari
     */
    public function show($id, Request $request)
    {
        $kuari = LokasiKuari::findOrFail($id);
        
        $query = Trip::with(['proyekLokasi.lokasiProyek', 'proyekLokasi.proyek', 'jenisJasa'])
                    ->where('lokasi_kuari_id', $id);

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('tanggal_bongkar', [$request->start_date, $request->end_date]);
        }

        // Ambil seluruh trip yang muat dari Kuari ini (termasuk relasinya)
        $trips = $query->orderBy('tanggal_bongkar', 'asc')->get();
                    
        $totalTrip = $trips->count();
        $totalHutang = $totalTrip * $kuari->harga_material_default;

        return view('hutang_kuari.show', compact('kuari', 'trips', 'totalTrip', 'totalHutang'));
    }

    public function exportCsv(Request $request)
    {
        $kuaris = LokasiKuari::withCount(['trips' => function($query) use ($request) {
            if ($request->filled('start_date') && $request->filled('end_date')) {
                $query->whereBetween('tanggal_bongkar', [$request->start_date, $request->end_date]);
            }
        }])->get();
        
        foreach ($kuaris as $kuari) {
            $kuari->total_hutang = $kuari->trips_count * $kuari->harga_material_default;
        }

        $filename = "rekapitulasi_hutang_kuari_" . date('Y-m-d_H-i-s') . ".csv";

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['No', 'Nama Tambang / Kuari', 'Tarif Material Per Trip', 'Total Trip (Rit)', 'Estimasi Hutang (Rp)'];

        $callback = function() use($kuaris, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns, ';');
            $no = 1;
            foreach ($kuaris as $k) {
                fputcsv($file, [
                    $no++,
                    mb_strtoupper($k->nama_lokasi),
                    $k->harga_material_default,
                    $k->trips_count,
                    $k->total_hutang
                ], ';');
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportDetailCsv($id, Request $request)
    {
        $kuari = LokasiKuari::findOrFail($id);
        $query = Trip::with(['proyekLokasi.lokasiProyek', 'proyekLokasi.proyek', 'jenisJasa'])
                    ->where('lokasi_kuari_id', $id);

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('tanggal_bongkar', [$request->start_date, $request->end_date]);
        }

        $trips = $query->orderBy('tanggal_bongkar', 'asc')->get();
        
        $filename = "rincian_hutang_kuari_" . str_replace(' ', '_', $kuari->nama_lokasi) . "_" . date('Y-m-d_H-i-s') . ".csv";

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['No', 'Tgl Surat Jalan', 'Plat Nomor', 'Jenis Angkut', 'Tujuan Proyek', 'Lokasi', 'Volume (M3)', 'Tagihan Hutang (Rp)'];

        $callback = function() use($trips, $columns, $kuari) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns, ';');
            $no = 1;
            foreach ($trips as $t) {
                fputcsv($file, [
                    $no++,
                    $t->tanggal_bongkar,
                    $t->plat_nomor,
                    $t->jenisJasa->nama_js ?? 'Kuari/Beli Putus',
                    $t->proyekLokasi->proyek->nama_proyek ?? '-',
                    $t->proyekLokasi->lokasiProyek->nama_lokasi ?? '-',
                    $t->volume,
                    $kuari->harga_material_default
                ], ';');
            }
            // Add total row
            fputcsv($file, [
                '', 'TOTAL', '', '', '', '', 
                $trips->sum('volume'), 
                $trips->count() * $kuari->harga_material_default
            ], ';');

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
