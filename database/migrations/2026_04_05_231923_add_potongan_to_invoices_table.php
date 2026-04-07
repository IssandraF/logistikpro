<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('invoices', function (Blueprint $table) {
            // Menambah kolom untuk mendeteksi apakah invoice ini memotong material
            $table->boolean('is_potong_material')->default(0)->after('total_harga');
            // Menambah total nilai potongan keseluruhan (untuk mempermudah query report nantinya)
            $table->decimal('total_potongan', 15, 2)->default(0)->after('is_potong_material');
        });
    }

    public function down()
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropColumn(['is_potong_material', 'total_potongan']);
        });
    }
};