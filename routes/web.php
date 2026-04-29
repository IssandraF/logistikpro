<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProyekController;
use App\Http\Controllers\LokasiProyekController;
use App\Http\Controllers\ProyekLokasiController;
use App\Http\Controllers\LokasiKuariController;
use App\Http\Controllers\JenisJasaController;
use App\Http\Controllers\TripController;
use App\Http\Controllers\TripMassController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\HutangKuariController;
use App\Http\Controllers\KasController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GrupMobilController;
use App\Http\Controllers\KasbonGrupController;
use App\Http\Controllers\SlipPembayaranController;

// Authentication Routes
Route::middleware(['guest'])->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Protected Routes
Route::middleware(['auth'])->group(function () {
    
    // Dashboard: All authenticated users
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Trips: Modul Transaksi Trip (Semua role: Admin, Finance, Operator)
    Route::middleware(['role:admin,finance,operator'])->group(function () {
        Route::get('/trips/rekap/print', [TripController::class, 'print'])->name('trips.print');
        Route::get('/trips/rekap/excel', [TripController::class, 'exportExcelRekap'])->name('trips.exportExcelRekap');
        Route::get('/trips/mass-create', [TripMassController::class, 'create'])->name('trips.mass.create');
        Route::post('/trips/mass-store', [TripMassController::class, 'store'])->name('trips.mass.store');
        Route::post('/trips/mass-edit', [TripMassController::class, 'edit'])->name('trips.mass.edit');
        Route::put('/trips/mass-update', [TripMassController::class, 'update'])->name('trips.mass.update');
        Route::resource('trips', TripController::class);
        
        // API Endpoint untuk AJAX form
        Route::get('/api/proyek-lokasis', [ProyekLokasiController::class, 'apiGetByJenisJasa']);
    });

    // Keuangan: Kas & Invoices (Hanya Admin dan Finance)
    Route::middleware(['role:admin,finance'])->group(function () {
        Route::get('/invoices/{id}/export-excel', [InvoiceController::class, 'exportExcel'])->name('invoices.exportExcel');
        Route::resource('invoices', InvoiceController::class);

        
        Route::get('/kas/export/csv', [KasController::class, 'exportCsv'])->name('kas.exportCsv');
        Route::get('/kas/export/pdf', [KasController::class, 'exportPdf'])->name('kas.exportPdf');
        Route::get('/kas/export/rekap-pemasukan-pdf', [KasController::class, 'exportRekapPemasukanPdf'])->name('kas.rekapPemasukanPdf');
        Route::get('/kas/export/rekap-pengeluaran-pdf', [KasController::class, 'exportRekapPengeluaranPdf'])->name('kas.rekapPengeluaranPdf');
        Route::resource('kas', KasController::class);

        Route::get('/hutang-kuari/export/csv', [HutangKuariController::class, 'exportCsv'])->name('hutang-kuari.exportCsv');
        Route::get('/hutang-kuari/{id}/export/csv', [HutangKuariController::class, 'exportDetailCsv'])->name('hutang-kuari.exportDetailCsv');
        Route::resource('hutang-kuari', HutangKuariController::class);

        Route::resource('kasbon-grups', KasbonGrupController::class);
        Route::post('slip-pembayarans/preview', [SlipPembayaranController::class, 'preview'])->name('slip-pembayarans.preview');
        Route::post('slip-pembayarans/{id}/update-preview', [SlipPembayaranController::class, 'updatePreview'])->name('slip-pembayarans.updatePreview');
        Route::get('slip-pembayarans/{id}/proses-bayar', [SlipPembayaranController::class, 'prosesBayar'])->name('slip-pembayarans.prosesBayar');
        Route::post('slip-pembayarans/{id}/bayar', [SlipPembayaranController::class, 'bayar'])->name('slip-pembayarans.bayar');
        Route::resource('slip-pembayarans', SlipPembayaranController::class);
        
        // API Endpoint Keuangan
        Route::get('/api/sisa-tagihan-proyek/{id}', [KasController::class, 'apiSisaTagihanProyek']);
        Route::get('/api/sisa-hutang-kuari/{id}', [KasController::class, 'apiSisaHutangKuari']);
    });

    // Master Data & User Settings (Hanya Super Admin)
    Route::middleware(['role:admin'])->group(function () {
        Route::resource('users', App\Http\Controllers\UserController::class)->except(['show']);
        Route::resource('owners', OwnerController::class);
        Route::resource('grup-mobils', GrupMobilController::class);
        Route::resource('proyeks', ProyekController::class);
        Route::resource('lokasi-proyeks', LokasiProyekController::class);
        Route::resource('proyek-lokasis', ProyekLokasiController::class);
        Route::resource('lokasi-kuaris', LokasiKuariController::class);
        Route::resource('jenis-jasas', JenisJasaController::class);
        
        // API Endpoint untuk AJAX Grip Mobil's Plates
        Route::get('api/grup-mobil/{id}/plat-nomors', [App\Http\Controllers\GrupMobilController::class, 'apiGetPlatNomors']);
    });

});

