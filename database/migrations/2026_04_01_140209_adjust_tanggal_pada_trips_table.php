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
            // Rename the existing column
            $table->renameColumn('tanggal_do', 'tanggal_bongkar');
            
            // Add the new column
            $table->date('tanggal_muat')->nullable()->after('invoice_id');
        });

        // Duplicate old data using DB facade
        \Illuminate\Support\Facades\DB::table('trips')->update([
            'tanggal_muat' => \Illuminate\Support\Facades\DB::raw('tanggal_bongkar')
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('trips', function (Blueprint $table) {
            $table->dropColumn('tanggal_muat');
            $table->renameColumn('tanggal_bongkar', 'tanggal_do');
        });
    }
};
