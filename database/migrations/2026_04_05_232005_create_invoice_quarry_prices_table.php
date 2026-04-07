<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('invoice_quarry_prices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained('invoices')->onDelete('cascade');
            
            // PERBAIKAN: Menggunakan lokasi_kuari_id dan merujuk ke tabel lokasi_kuaris
            $table->foreignId('lokasi_kuari_id')->constrained('lokasi_kuaris')->onDelete('cascade');
            
            $table->decimal('harga_material_override', 15, 2); 
            $table->integer('jumlah_trip'); 
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('invoice_quarry_prices');
    }
};