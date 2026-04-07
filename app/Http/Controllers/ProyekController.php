<?php

namespace App\Http\Controllers;

use App\Models\Proyek;
use Illuminate\Http\Request;

class ProyekController extends Controller
{
    public function index()
    {
        $proyeks = Proyek::latest()->paginate(10);

        return view('proyeks.index', compact('proyeks'));
    }

    public function create()
    {
        return view('proyeks.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_proyek' => 'required|string|max:255'
        ]);

        Proyek::create([
            'nama_proyek' => $request->nama_proyek
        ]);

        return redirect()->route('proyeks.index')
            ->with('success', 'Proyek berhasil dibuat');
    }

    public function show(Proyek $proyek)
    {
        return view('proyeks.show', compact('proyek'));
    }

    public function edit(Proyek $proyek)
    {
        return view('proyeks.edit', compact('proyek'));
    }

    public function update(Request $request, Proyek $proyek)
    {
        $request->validate([
            'nama_proyek' => 'required|string|max:255'
        ]);

        $proyek->update([
            'nama_proyek' => $request->nama_proyek
        ]);

        return redirect()->route('proyeks.index')
            ->with('success', 'Proyek berhasil diperbarui');
    }

    public function destroy(Proyek $proyek)
    {
        $proyek->delete();

        return redirect()->route('proyeks.index')
            ->with('success', 'Proyek berhasil dihapus');
    }
}