<?php

namespace App\Http\Controllers;

use App\Models\Kas;
use App\Models\Hutang;
use App\Models\Invoice;
use App\Models\Trip;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Total Piutang (Invoice Total - Kas Masuk)
        $totalInvoice = Invoice::sum('total_harga');
        $totalKasMasuk = Kas::where('jenis', 'masuk')->sum('nominal');
        $totalPiutang = $totalInvoice - $totalKasMasuk;

        // 2. Total Hutang (Dari Sisa Hutang Kuari)
        $totalHutang = Hutang::sum('sisa_hutang');

        // 3. Saldo Kas Berjalan
        $totalKasKeluar = Kas::where('jenis', 'keluar')->sum('nominal');
        $saldoKas = $totalKasMasuk - $totalKasKeluar;

        // 4. Data Chart Trip 7 Hari Terakhir (Satu Query Gabungan / Anti N+1)
        $startDate = Carbon::now()->subDays(6)->startOfDay();
        $endDate = Carbon::now()->endOfDay();

        $tripData = Trip::whereBetween('tanggal_bongkar', [$startDate, $endDate])
            ->select(DB::raw('DATE(tanggal_bongkar) as date'), DB::raw('count(*) as count'))
            ->groupBy('date')
            ->pluck('count', 'date')
            ->toArray();

        $days = [];
        $tripCounts = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $dateObj = Carbon::now()->subDays($i);
            $dateStr = $dateObj->format('Y-m-d');
            
            $days[] = $dateObj->format('d M'); // Format: 01 Mar
            $tripCounts[] = $tripData[$dateStr] ?? 0;
        }

        return view('dashboard.index', compact(
            'totalPiutang', 
            'totalHutang', 
            'saldoKas', 
            'days', 
            'tripCounts'
        ));
    }
}
