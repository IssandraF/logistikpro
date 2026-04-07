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
        Schema::table('slip_pembayarans', function (Blueprint $table) {
            $table->decimal('potongan_material', 15, 2)->default(0)->after('potongan_kasbon');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('slip_pembayarans', function (Blueprint $table) {
            $table->dropColumn('potongan_material');
        });
    }
};
