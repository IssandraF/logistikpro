<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('kas', function (Blueprint $table) {
            $table->unsignedBigInteger('slip_pembayaran_id')->nullable()->after('proyek_id');
            // Jika Anda sudah define foreignnya di SlipPembayaran migration lain, bisa tambahkan:
            // $table->foreign('slip_pembayaran_id')->references('id')->on('slip_pembayarans')->onDelete('cascade');
        });

        // ==========================================
        // BACKFILL DATA LAMA (GRACEFUL MIGRATION)
        // ==========================================
        // Skrip ini memburu transaksi Kas lama yang berkaitan dengan Slip Pembayaran 
        // lalu mengaitkan ID-nya dengan sempurna agar data lama tidak error/rusak.
        $slips = DB::table('slip_pembayarans')->get();
        foreach ($slips as $slip) {
            DB::table('kas')
                ->where('keterangan', 'like', '%' . $slip->nomor_slip . '%')
                ->where('jenis', 'keluar')
                ->update(['slip_pembayaran_id' => $slip->id]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kas', function (Blueprint $table) {
            $table->dropColumn('slip_pembayaran_id');
        });
    }
};
