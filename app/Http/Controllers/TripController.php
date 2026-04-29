<?php

namespace App\Http\Controllers;

use App\Models\Trip;
use App\Models\ProyekLokasi;
use App\Models\LokasiKuari;
use App\Models\JenisJasa;
use App\Models\Proyek;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TripController extends Controller
{
    public function index(Request $request)
    {
        $query = Trip::with([
            'proyekLokasi.proyek',
            'proyekLokasi.lokasiProyek',
            'lokasiKuari',
            'jenisJasa',
            'invoice' // Include invoice to check status in view if needed
        ]);

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('tanggal_bongkar', [$request->start_date, $request->end_date]);
        }

        if ($request->filled('proyek_id') || $request->filled('lokasi_proyek_id')) {
            $query->whereHas('proyekLokasi', function($q) use($request){
                if ($request->filled('proyek_id')) {
                    $q->where('proyek_id', $request->proyek_id);
                }
                if ($request->filled('lokasi_proyek_id')) {
                    $q->where('lokasi_proyek_id', $request->lokasi_proyek_id);
                }
            });
        }

        if ($request->filled('lokasi_kuari_id')) {
            $query->where('lokasi_kuari_id', $request->lokasi_kuari_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use($search){
                $q->where('plat_nomor', 'like', "%{$search}%")
                  ->orWhereHas('proyekLokasi.proyek', function($sq) use($search){
                      $sq->where('nama_proyek', 'like', "%{$search}%");
                  })
                  ->orWhereHas('proyekLokasi.lokasiProyek', function($sq) use($search){
                      $sq->where('nama_lokasi', 'like', "%{$search}%");
                  });
            });
        }
        
        $perPage = min((int) $request->input('per_page', 10), 100); // DoS limit cap 100
        $trips = $query->orderBy('plat_nomor', 'asc')->orderBy('tanggal_bongkar', 'asc')->latest('id')->paginate($perPage)->appends($request->query());

        // Dropdown lists
        $proyeks = Proyek::all();
        $lokasiProyeks = \App\Models\LokasiProyek::all();
        $kuaris = LokasiKuari::all();

        return view('trips.index', compact('trips', 'proyeks', 'lokasiProyeks', 'kuaris'));
    }

    public function print(Request $request)
    {
        $query = Trip::with([
            'proyekLokasi.proyek',
            'proyekLokasi.lokasiProyek',
            'lokasiKuari',
            'jenisJasa',
            'invoice'
        ]);

        $selectedProyek = null;
        $selectedLokasi = null;
        $selectedKuari = null;

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('tanggal_bongkar', [$request->start_date, $request->end_date]);
        }

        if ($request->filled('proyek_id') || $request->filled('lokasi_proyek_id')) {
            $query->whereHas('proyekLokasi', function($q) use($request){
                if ($request->filled('proyek_id')) {
                    $q->where('proyek_id', $request->proyek_id);
                }
                if ($request->filled('lokasi_proyek_id')) {
                    $q->where('lokasi_proyek_id', $request->lokasi_proyek_id);
                }
            });
            if ($request->filled('proyek_id')) {
                $selectedProyek = Proyek::find($request->proyek_id);
            }
            if ($request->filled('lokasi_proyek_id')) {
                $selectedLokasi = \App\Models\LokasiProyek::find($request->lokasi_proyek_id);
            }
        }

        if ($request->filled('lokasi_kuari_id')) {
            $query->where('lokasi_kuari_id', $request->lokasi_kuari_id);
            $selectedKuari = LokasiKuari::find($request->lokasi_kuari_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use($search){
                $q->where('plat_nomor', 'like', "%{$search}%")
                  ->orWhereHas('proyekLokasi.proyek', function($sq) use($search){
                      $sq->where('nama_proyek', 'like', "%{$search}%");
                  })
                  ->orWhereHas('proyekLokasi.lokasiProyek', function($sq) use($search){
                      $sq->where('nama_lokasi', 'like', "%{$search}%");
                  });
            });
        }
        
        if ($request->sort_by == 'input') {
            $query->orderBy('id', 'asc');
        } else {
            $query->orderBy('plat_nomor', 'asc');
        }
        
        $trips = $query->get();

        return view('trips.print', compact('trips', 'selectedProyek', 'selectedLokasi', 'selectedKuari'));
    }

    public function exportExcelRekap(Request $request)
    {
        $query = Trip::with([
            'proyekLokasi.proyek',
            'proyekLokasi.lokasiProyek',
            'lokasiKuari',
            'jenisJasa',
            'invoice'
        ]);

        $selectedProyek = null;
        $selectedLokasi = null;
        $selectedKuari = null;

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('tanggal_bongkar', [$request->start_date, $request->end_date]);
        }

        if ($request->filled('proyek_id') || $request->filled('lokasi_proyek_id')) {
            $query->whereHas('proyekLokasi', function($q) use($request){
                if ($request->filled('proyek_id')) {
                    $q->where('proyek_id', $request->proyek_id);
                }
                if ($request->filled('lokasi_proyek_id')) {
                    $q->where('lokasi_proyek_id', $request->lokasi_proyek_id);
                }
            });
            if ($request->filled('proyek_id')) {
                $selectedProyek = Proyek::find($request->proyek_id);
            }
            if ($request->filled('lokasi_proyek_id')) {
                $selectedLokasi = \App\Models\LokasiProyek::find($request->lokasi_proyek_id);
            }
        }

        if ($request->filled('lokasi_kuari_id')) {
            $query->where('lokasi_kuari_id', $request->lokasi_kuari_id);
            $selectedKuari = LokasiKuari::find($request->lokasi_kuari_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use($search){
                $q->where('plat_nomor', 'like', "%{$search}%")
                  ->orWhereHas('proyekLokasi.proyek', function($sq) use($search){
                      $sq->where('nama_proyek', 'like', "%{$search}%");
                  })
                  ->orWhereHas('proyekLokasi.lokasiProyek', function($sq) use($search){
                      $sq->where('nama_lokasi', 'like', "%{$search}%");
                  });
            });
        }
        
        if ($request->sort_by == 'input') {
            $query->orderBy('id', 'asc');
        } else {
            $query->orderBy('plat_nomor', 'asc');
        }
        
        $trips = $query->get();
        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\TripRekapExport($trips, $selectedProyek, $selectedLokasi, $selectedKuari, $request->search), 
            'Rekap_Trip_' . date('Ymd_His') . '.xlsx'
        );
    }

    public function create()
    {
        $proyekLokasis = ProyekLokasi::with(['proyek','lokasiProyek'])
                        ->where('aktif',1)
                        ->get();

        $kuaris = LokasiKuari::where('aktif',1)->get();

        $jasa = JenisJasa::all();

        return view('trips.create', compact(
            'proyekLokasis',
            'kuaris',
            'jasa'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal_muat' => 'required|date',
            'tanggal_bongkar' => 'required|date',
            'proyek_lokasi_id' => 'required|exists:proyek_lokasis,id',
            'lokasi_kuari_id' => 'required|exists:lokasi_kuaris,id',
            'jenis_jasa_id' => 'required|exists:jenis_jasas,id',
            'plat_nomor' => 'required',
            'volume' => 'required|numeric|min:0',
            'bukti_do' => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:2048'
        ]);

        $proyekLokasi = ProyekLokasi::findOrFail($request->proyek_lokasi_id);
        $kuari = LokasiKuari::findOrFail($request->lokasi_kuari_id);

        $bukti = null;

        if($request->hasFile('bukti_do')){
            $bukti = $request->file('bukti_do')
                ->store('bukti_do','public');
        }

        Trip::create([
            'tanggal_muat' => $request->tanggal_muat,
            'tanggal_bongkar' => $request->tanggal_bongkar,
            'proyek_lokasi_id' => $request->proyek_lokasi_id,
            'lokasi_kuari_id' => $request->lokasi_kuari_id,
            'jenis_jasa_id' => $request->jenis_jasa_id,
            'plat_nomor' => $request->plat_nomor,
            'volume' => $request->volume,
            'harga_trip' => $request->harga_trip ?? $proyekLokasi->harga_trip_default,
            'harga_material' => $request->harga_material ?? $kuari->harga_material_default,
            'bukti_do' => $bukti
        ]);

        return redirect()->route('trips.index')
            ->with('success','Trip berhasil disimpan');
    }

    public function edit(Trip $trip)
    {
        // Guard: Prevent editing if already invoiced
        if ($trip->invoice_id) {
            return redirect()->route('trips.index')
                ->with('error', 'Trip tidak dapat diedit karena sudah ditagihkan dalam Invoice.');
        }

        $proyekLokasis = ProyekLokasi::with(['proyek','lokasiProyek'])->get();
        $kuaris = LokasiKuari::all();
        $jasa = JenisJasa::all();

        return view('trips.edit', compact(
            'trip',
            'proyekLokasis',
            'kuaris',
            'jasa'
        ));
    }

    public function update(Request $request, Trip $trip)
    {
        // Guard: Prevent updating if already invoiced
        if ($trip->invoice_id) {
            return redirect()->route('trips.index')
                ->with('error', 'Trip tidak dapat diupdate karena sudah ditagihkan dalam Invoice.');
        }

        $request->validate([
            'tanggal_muat' => 'required|date',
            'tanggal_bongkar' => 'required|date',
            'proyek_lokasi_id' => 'required|exists:proyek_lokasis,id',
            'lokasi_kuari_id' => 'required|exists:lokasi_kuaris,id',
            'jenis_jasa_id' => 'required|exists:jenis_jasas,id',
            'plat_nomor' => 'required',
            'volume' => 'required|numeric|min:0',
            'bukti_do' => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:2048'
        ]);

        $bukti = $trip->bukti_do;

        if($request->hasFile('bukti_do')){
            // Hapus file lama jika ada
            if ($trip->bukti_do && Storage::disk('public')->exists($trip->bukti_do)) {
                Storage::disk('public')->delete($trip->bukti_do);
            }

            $bukti = $request->file('bukti_do')
                ->store('bukti_do','public');
        }

        $trip->update([
            'tanggal_muat' => $request->tanggal_muat,
            'tanggal_bongkar' => $request->tanggal_bongkar,
            'proyek_lokasi_id' => $request->proyek_lokasi_id,
            'lokasi_kuari_id' => $request->lokasi_kuari_id,
            'jenis_jasa_id' => $request->jenis_jasa_id,
            'plat_nomor' => $request->plat_nomor,
            'volume' => $request->volume,
            'harga_trip' => $request->harga_trip ?? $trip->harga_trip,
            'harga_material' => $request->harga_material ?? $trip->harga_material,
            'bukti_do' => $bukti
        ]);

        return redirect()->route('trips.index')
            ->with('success','Trip berhasil diupdate');
    }

    public function destroy(Trip $trip)
    {
        // Guard: Prevent deletion if already invoiced
        if ($trip->invoice_id) {
            return redirect()->route('trips.index')
                ->with('error', 'Trip tidak dapat dihapus karena sudah ditagihkan dalam Invoice.');
        }

        // Hapus file gambar DO saat trip dihapus
        if ($trip->bukti_do && Storage::disk('public')->exists($trip->bukti_do)) {
            Storage::disk('public')->delete($trip->bukti_do);
        }

        $trip->delete();

        return redirect()->route('trips.index')
            ->with('success','Trip berhasil dihapus');
    }
}