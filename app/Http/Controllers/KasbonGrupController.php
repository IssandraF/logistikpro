<?php

namespace App\Http\Controllers;

use App\Models\GrupMobil;
use App\Models\PinjamanGrup;
use App\Models\KasbonMutasi;
use App\Models\Owner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KasbonGrupController extends Controller
{
    public function index()
    {
        $pinjamans = PinjamanGrup::with('grupMobil')->get();
        // Ambil riwayat mutasi terbaru
        $mutasis = KasbonMutasi::with(['grupMobil', 'slipPembayaran', 'owner'])->latest()->paginate(15);
        
        return view('kasbon_grups.index', compact('pinjamans', 'mutasis'));
    }

    public function create()
    {
        $grups = GrupMobil::all();
        $owners = Owner::all();
        return view('kasbon_grups.create', compact('grups', 'owners'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'grup_mobil_id' => 'required|exists:grup_mobils,id',
            'owner_id' => 'required|exists:owners,id',
            'tanggal' => 'required|date',
            'nominal' => 'required|numeric|min:1',
            'bukti_transfer' => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:2048',
            'keterangan' => 'nullable|string'
        ]);

        DB::beginTransaction();

        try {
            $bukti_path = null;
            if ($request->hasFile('bukti_transfer')) {
                $file = $request->file('bukti_transfer');
                // HASH extention file berdasarkan MIME murni yang terdeteksi, mustahil .php lolos walau ganti ekstensi
                $filename = $file->hashName();
                $file->move(public_path('uploads/bukti_transfer'), $filename);
                $bukti_path = 'uploads/bukti_transfer/' . $filename;
            }

            // Catat Mutasi
            KasbonMutasi::create([
                'grup_mobil_id' => $request->grup_mobil_id,
                'owner_id' => $request->owner_id,
                'tanggal' => $request->tanggal,
                'jenis' => 'pinjaman',
                'nominal' => $request->nominal,
                'bukti_transfer' => $bukti_path,
                'keterangan' => $request->keterangan
            ]);

            // Update Saldo Induk PinjamanGrup
            $pinjaman = PinjamanGrup::firstOrCreate(
                ['grup_mobil_id' => $request->grup_mobil_id],
                ['total_kasbon' => 0, 'total_potongan' => 0, 'sisa_kasbon' => 0]
            );

            $pinjaman->total_kasbon += $request->nominal;
            $pinjaman->sisa_kasbon += $request->nominal;
            $pinjaman->save();

            DB::commit();

            return redirect()->route('kasbon-grups.index')->with('success', 'Kas Bon (Pinjaman Baru) berhasil ditambahkan.');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            $mutasi = KasbonMutasi::findOrFail($id);
            
            // Kita hanya bisa batalkan mutasi manual (bukan potongan dari slip gaji)
            if ($mutasi->slip_pembayaran_id != null) {
                return back()->with('error', 'Mutasi dari Slip Pembayaran tidak bisa dihapus di sini, batalkan dari Modul Tagihan/Slip.');
            }

            $pinjaman = PinjamanGrup::where('grup_mobil_id', $mutasi->grup_mobil_id)->first();

            if ($mutasi->jenis == 'pinjaman') {
                $pinjaman->total_kasbon -= $mutasi->nominal;
                $pinjaman->sisa_kasbon -= $mutasi->nominal;
            } elseif ($mutasi->jenis == 'pelunasan_cash' || $mutasi->jenis == 'potongan') {
                $pinjaman->total_potongan -= $mutasi->nominal;
                $pinjaman->sisa_kasbon += $mutasi->nominal;
            }

            $pinjaman->save();
            $mutasi->delete();

            DB::commit();
            return redirect()->route('kasbon-grups.index')->with('success', 'Riwayat Kas Bon berhasil dibatalkan dan saldo telah disesuaikan.');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
