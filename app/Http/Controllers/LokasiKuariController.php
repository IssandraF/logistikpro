<?php

namespace App\Http\Controllers;

use App\Models\LokasiKuari;
use Illuminate\Http\Request;

class LokasiKuariController extends Controller
{
    public function index()
    {
        $kuaris = LokasiKuari::latest()->paginate(10);

        return view('lokasi_kuaris.index', compact('kuaris'));
    }

    public function create()
    {
        return view('lokasi_kuaris.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_lokasi' => 'required|string|max:255',
            'harga_material_default' => 'required|numeric'
        ]);

        LokasiKuari::create($request->all());

        return redirect()->route('lokasi-kuaris.index')
            ->with('success','Kuari berhasil dibuat');
    }

    public function edit(LokasiKuari $lokasiKuari)
    {
        return view('lokasi_kuaris.edit', compact('lokasiKuari'));
    }

    public function update(Request $request, LokasiKuari $lokasiKuari)
    {
        $request->validate([
            'nama_lokasi' => 'required|string|max:255',
            'harga_material_default' => 'required|numeric'
        ]);

        $lokasiKuari->update($request->all());

        return redirect()->route('lokasi-kuaris.index')
            ->with('success','Kuari berhasil diperbarui');
    }

    public function destroy(LokasiKuari $lokasiKuari)
    {
        $lokasiKuari->delete();

        return redirect()->route('lokasi-kuaris.index')
            ->with('success','Kuari berhasil dihapus');
    }
}