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
        Schema::table('trips', function (Blueprint $table) {
            $table->foreignId('slip_pembayaran_id')
                  ->nullable()
                  ->constrained('slip_pembayarans')
                  ->nullOnDelete();
            
            $table->decimal('harga_bayar', 15, 2)->nullable()->after('harga_trip');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('trips', function (Blueprint $table) {
            $table->dropForeign(['slip_pembayaran_id']);
            $table->dropColumn(['slip_pembayaran_id', 'harga_bayar']);
        });
    }
};
