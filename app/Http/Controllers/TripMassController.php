<?php

namespace App\Http\Controllers;

use App\Models\Trip;
use App\Models\ProyekLokasi;
use App\Models\LokasiKuari;
use App\Models\JenisJasa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TripMassController extends Controller
{
    public function create()
    {
        $proyekLokasis = ProyekLokasi::with(['proyek','lokasiProyek'])
            ->where('aktif',1)
            ->get();

        $kuaris = LokasiKuari::where('aktif',1)->get();

        $jasa = JenisJasa::all();

        return view('trips.mass-create', compact(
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
            'plat_nomor.*' => 'required|string',
            'volume.*' => 'required|numeric'
        ]);

        $proyekLokasi = ProyekLokasi::findOrFail($request->proyek_lokasi_id);
        $kuari = LokasiKuari::findOrFail($request->lokasi_kuari_id);

        $data = [];

        foreach ($request->plat_nomor as $i => $plat) {

            if (!$plat) continue;

            $volume = $request->volume[$i] ?? 0;

            $hargaTrip = $proyekLokasi->harga_trip_default;
            $hargaMaterial = $kuari->harga_material_default;

            $data[] = [
                'tanggal_muat' => $request->tanggal_muat,
                'tanggal_bongkar' => $request->tanggal_bongkar,
                'proyek_lokasi_id' => $request->proyek_lokasi_id,
                'lokasi_kuari_id' => $request->lokasi_kuari_id,
                'jenis_jasa_id' => $request->jenis_jasa_id,
                'plat_nomor' => $plat,
                'volume' => $volume,
                'harga_trip' => $hargaTrip,
                'harga_material' => $hargaMaterial,
                'total_harga' => $volume * $hargaTrip,
                'created_at' => now(),
                'updated_at' => now()
            ];
        }

        DB::transaction(function() use ($data){
            foreach ($data as $item) {
                Trip::create($item); // tetap trigger Observer
            }
        });

        return redirect()
            ->route('trips.index')
            ->with('success','Mass Trip berhasil disimpan');
    }

    public function edit(Request $request)
    {
        $ids = explode(',', $request->trip_ids);
        if (empty($ids) || count($ids) == 0 || $ids[0] == "") {
            return redirect()->route('trips.index')->with('error', 'Tidak ada trip yang dipilih.');
        }

        $trips = Trip::with(['proyekLokasi.proyek', 'proyekLokasi.lokasiProyek', 'lokasiKuari', 'jenisJasa'])
            ->whereIn('id', $ids)
            ->whereNull('invoice_id') // proteksi
            ->get();

        if ($trips->isEmpty()) {
            return redirect()->route('trips.index')->with('error', 'Trip yang dipilih tidak valid atau sudah masuk tagihan invoice.');
        }

        $kuaris = LokasiKuari::where('aktif', 1)->get();

        $proyekLokasis = ProyekLokasi::with(['proyek', 'lokasiProyek'])
            ->where('aktif', 1)
            ->get();

        return view('trips.mass-edit', compact('trips', 'kuaris', 'proyekLokasis'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'trip_ids' => 'required',
            'proyek_lokasi_id' => 'nullable|exists:proyek_lokasis,id',
            'lokasi_kuari_id' => 'nullable|exists:lokasi_kuaris,id',
            'harga_trip' => 'nullable|numeric',
            'harga_material' => 'nullable|numeric',
        ]);

        $ids = explode(',', $request->trip_ids);
        
        $trips = Trip::whereIn('id', $ids)->whereNull('invoice_id')->get();

        DB::transaction(function() use ($trips, $request) {
            foreach ($trips as $trip) {
                // Prepare updates dynamically
                $updates = [];
                if ($request->has('update_proyek_lokasi') && $request->filled('proyek_lokasi_id')) {
                    $updates['proyek_lokasi_id'] = $request->proyek_lokasi_id;
                }
                if ($request->has('update_kuari') && $request->filled('lokasi_kuari_id')) {
                    $updates['lokasi_kuari_id'] = $request->lokasi_kuari_id;
                }
                if ($request->has('update_harga_trip') && $request->filled('harga_trip')) {
                    $updates['harga_trip'] = $request->harga_trip;
                }
                if ($request->has('update_harga_material') && $request->filled('harga_material')) {
                    $updates['harga_material'] = $request->harga_material;
                }

                if (!empty($updates)) {
                    $trip->update($updates); // calls TripObserver
                }
            }
        });

        // Redirect with script flash to clear session storage
        session()->flash('clear_selected_trips', true);

        return redirect()->route('trips.index')->with('success', 'Perubahan massal berhasil disimpan.');
    }
}