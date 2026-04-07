<?php

namespace App\Http\Controllers;

use App\Models\Owner;
use Illuminate\Http\Request;

class OwnerController extends Controller
{
    public function index()
    {
        $owners = Owner::latest()->paginate(10);
        return view('owners.index', compact('owners'));
    }

    public function create()
    {
        return view('owners.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nama_bank' => 'required',
            'no_rek' => 'required',
            'atas_nama' => 'required',
        ]);

        Owner::create($request->all());

        return redirect()->route('owners.index')->with('success', 'Profil Perusahaan berhasil disimpan.');
    }

    public function edit(Owner $owner)
    {
        return view('owners.edit', compact('owner'));
    }

    public function update(Request $request, Owner $owner)
    {
        $request->validate([
            'nama' => 'required',
            'nama_bank' => 'required',
            'no_rek' => 'required',
            'atas_nama' => 'required',
        ]);

        $owner->update($request->all());

        return redirect()->route('owners.index')->with('success', 'Profil Perusahaan berhasil diperbarui.');
    }

    public function destroy(Owner $owner)
    {
        // Prevent deletion if owner has associated invoices
        if ($owner->invoices()->exists()) {
            return redirect()->route('owners.index')
                ->with('error', 'Perusahaan tidak dapat dihapus karena sudah memiliki Invoice tertagih.');
        }

        $owner->delete();

        return redirect()->route('owners.index')->with('success', 'Profil Perusahaan berhasil dihapus.');
    }
}
