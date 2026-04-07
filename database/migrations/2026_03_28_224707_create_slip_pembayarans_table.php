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
        Schema::create('slip_pembayarans', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_slip')->unique();
            $table->date('tanggal');
            $table->foreignId('grup_mobil_id')->constrained('grup_mobils')->cascadeOnDelete();
            $table->decimal('total_trip_ongkos', 15, 2)->default(0);
            $table->decimal('potongan_kasbon', 15, 2)->default(0);
            $table->decimal('total_bersih_dibayar', 15, 2)->default(0);
            $table->enum('status', ['draft', 'lunas'])->default('draft');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('slip_pembayarans');
    }
};
