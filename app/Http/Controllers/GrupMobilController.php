<?php

namespace App\Http\Controllers;

use App\Models\GrupMobil;
use App\Models\PinjamanGrup;
use Illuminate\Http\Request;

class GrupMobilController extends Controller
{
    public function index()
    {
        $grupan = GrupMobil::with('pinjamanGrup')->latest()->paginate(10);
        return view('grup_mobils.index', compact('grupan'));
    }

    public function create()
    {
        return view('grup_mobils.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_grup' => 'required|string|max:255',
            'nama_pic' => 'nullable|string|max:255',
            'no_hp' => 'nullable|string|max:20',
        ]);

        $grup = GrupMobil::create($request->all());

        // Inisialisasi saldo pinjaman kosong
        PinjamanGrup::create([
            'grup_mobil_id' => $grup->id,
            'total_kasbon' => 0,
            'total_potongan' => 0,
            'sisa_kasbon' => 0,
        ]);

        return redirect()->route('grup-mobils.index')->with('success', 'Grup Mobil berhasil ditambahkan.');
    }

    public function edit(GrupMobil $grupMobil)
    {
        return view('grup_mobils.edit', compact('grupMobil'));
    }

    public function update(Request $request, GrupMobil $grupMobil)
    {
        $request->validate([
            'nama_grup' => 'required|string|max:255',
            'nama_pic' => 'nullable|string|max:255',
            'no_hp' => 'nullable|string|max:20',
        ]);

        $grupMobil->update($request->all());

        return redirect()->route('grup-mobils.index')->with('success', 'Data Grup Mobil berhasil diperbarui.');
    }

    public function destroy(GrupMobil $grupMobil)
    {
        $grupMobil->delete();
        return redirect()->route('grup-mobils.index')->with('success', 'Grup Mobil berhasil dihapus.');
    }

    public function apiGetPlatNomors($id)
    {
        // Cari status plat nomor yang pernah dibayarkan melalui grup mobil ini
        $plates = \App\Models\Trip::whereHas('slipPembayaran', function($q) use ($id) {
            $q->where('grup_mobil_id', $id);
        })->pluck('plat_nomor')->unique()->values();

        return response()->json($plates);
    }
}
