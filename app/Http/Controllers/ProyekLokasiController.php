<?php

namespace App\Http\Controllers;

use App\Models\ProyekLokasi;
use App\Models\Proyek;
use App\Models\LokasiProyek;
use App\Models\JenisJasa;
use Illuminate\Http\Request;

class ProyekLokasiController extends Controller
{
    public function index()
    {
        $data = ProyekLokasi::with(['proyek','lokasiProyek','jenisJasa'])
            ->latest()
            ->paginate(10);

        return view('proyek_lokasis.index', compact('data'));
    }

    public function create()
    {
        $proyeks = Proyek::all();
        $lokasis = LokasiProyek::all();
        $jenisJasas = JenisJasa::all();

        return view('proyek_lokasis.create', compact('proyeks','lokasis','jenisJasas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'proyek_id' => 'required',
            'lokasi_proyek_id' => 'required',
            'jenis_jasa_id' => 'required',
            'harga_trip_default' => 'required|numeric'
        ]);

        ProyekLokasi::create($request->all());

        return redirect()->route('proyek-lokasis.index')
            ->with('success','Data berhasil dibuat');
    }

    public function edit(ProyekLokasi $proyekLokasi)
    {
        $proyeks = Proyek::all();
        $lokasis = LokasiProyek::all();
        $jenisJasas = JenisJasa::all();

        return view('proyek_lokasis.edit', compact(
            'proyekLokasi',
            'proyeks',
            'lokasis',
            'jenisJasas'
        ));
    }

    public function update(Request $request, ProyekLokasi $proyekLokasi)
    {
        $request->validate([
            'proyek_id' => 'required',
            'lokasi_proyek_id' => 'required',
            'jenis_jasa_id' => 'required',
            'harga_trip_default' => 'required|numeric'
        ]);

        $proyekLokasi->update($request->all());

        return redirect()->route('proyek-lokasis.index')
            ->with('success','Data berhasil diupdate');
    }

    public function destroy(ProyekLokasi $proyekLokasi)
    {
        $proyekLokasi->delete();

        return redirect()->route('proyek-lokasis.index')
            ->with('success','Data berhasil dihapus');
    }

    public function apiGetByJenisJasa(Request $request)
    {
        $jenis_jasa_id = $request->query('jenis_jasa_id');

        if (!$jenis_jasa_id) {
            return response()->json([]);
        }

        $lokasis = ProyekLokasi::with(['proyek', 'lokasiProyek'])
            ->where('jenis_jasa_id', $jenis_jasa_id)
            ->where('aktif', true)
            ->get();

        return response()->json($lokasis);
    }
}