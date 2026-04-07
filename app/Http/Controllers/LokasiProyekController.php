<?php

namespace App\Http\Controllers;

use App\Models\LokasiProyek;
use Illuminate\Http\Request;

class LokasiProyekController extends Controller
{
    public function index()
    {
        $lokasis = LokasiProyek::latest()->paginate(10);

        return view('lokasi_proyeks.index', compact('lokasis'));
    }

    public function create()
    {
        return view('lokasi_proyeks.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_lokasi' => 'required|string|max:255',
            'alamat' => 'nullable|string'
        ]);

        LokasiProyek::create($request->all());

        return redirect()->route('lokasi-proyeks.index')
            ->with('success','Lokasi berhasil dibuat');
    }

    public function edit(LokasiProyek $lokasiProyek)
    {
        return view('lokasi_proyeks.edit', compact('lokasiProyek'));
    }

    public function update(Request $request, LokasiProyek $lokasiProyek)
    {
        $request->validate([
            'nama_lokasi' => 'required|string|max:255',
            'alamat' => 'nullable|string'
        ]);

        $lokasiProyek->update($request->all());

        return redirect()->route('lokasi-proyeks.index')
            ->with('success','Lokasi berhasil diupdate');
    }

    public function destroy(LokasiProyek $lokasiProyek)
    {
        $lokasiProyek->delete();

        return redirect()->route('lokasi-proyeks.index')
            ->with('success','Lokasi berhasil dihapus');
    }
}