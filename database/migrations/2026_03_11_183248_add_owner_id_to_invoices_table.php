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
        Schema::table('invoices', function (Blueprint $table) {
            $table->foreignId('owner_id')->nullable()->constrained('owners')->nullOnDelete();
        });

        // Set existing invoices to the first owner if it exists
        $firstOwner = DB::table('owners')->first();
        if ($firstOwner) {
            DB::table('invoices')->whereNull('owner_id')->update(['owner_id' => $firstOwner->id]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropForeign(['owner_id']);
            $table->dropColumn('owner_id');
        });
    }
};
