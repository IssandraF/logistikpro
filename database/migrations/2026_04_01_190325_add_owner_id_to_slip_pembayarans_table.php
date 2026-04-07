<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('slip_pembayarans', function (Blueprint $table) {
            $table->unsignedBigInteger('owner_id')->nullable()->after('grup_mobil_id');
        });

        // Backward compatibility untuk slip yang lama agar tidak kosong 
        // Dipasang otomatis ke salah satu owner
        $firstOwner = DB::table('owners')->first();
        if ($firstOwner) {
            DB::table('slip_pembayarans')->whereNull('owner_id')->update(['owner_id' => $firstOwner->id]);
        }
    }

    public function down(): void
    {
        Schema::table('slip_pembayarans', function (Blueprint $table) {
            $table->dropColumn('owner_id');
        });
    }
};
