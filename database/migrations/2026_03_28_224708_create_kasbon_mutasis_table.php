<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('kasbon_mutasis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('grup_mobil_id')->constrained('grup_mobils')->cascadeOnDelete();
            $table->date('tanggal');
            $table->enum('jenis', ['pinjaman', 'potongan', 'pelunasan_cash']);
            $table->decimal('nominal', 15, 2);
            $table->string('keterangan')->nullable();
            $table->foreignId('slip_pembayaran_id')->nullable()->constrained('slip_pembayarans')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kasbon_mutasis');
    }
};
