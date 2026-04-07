<?php

namespace App\Http\Controllers;

use App\Models\JenisJasa;
use Illuminate\Http\Request;

class JenisJasaController extends Controller
{
    public function index()
    {
        $jenisJasas = JenisJasa::latest()->paginate(10);

        return view('jenis_jasas.index', compact('jenisJasas'));
    }

    public function create()
    {
        return view('jenis_jasas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_js' => 'required|string|max:255'
        ]);

        JenisJasa::create($request->all());

        return redirect()->route('jenis-jasas.index')
            ->with('success','Jenis jasa berhasil dibuat');
    }

    public function edit(JenisJasa $jenisJasa)
    {
        return view('jenis_jasas.edit', compact('jenisJasa'));
    }

    public function update(Request $request, JenisJasa $jenisJasa)
    {
        $request->validate([
            'nama_js' => 'required|string|max:255'
        ]);

        $jenisJasa->update($request->all());

        return redirect()->route('jenis-jasas.index')
            ->with('success','Jenis jasa berhasil diperbarui');
    }

    public function destroy(JenisJasa $jenisJasa)
    {
        $jenisJasa->delete();

        return redirect()->route('jenis-jasas.index')
            ->with('success','Jenis jasa berhasil dihapus');
    }
}