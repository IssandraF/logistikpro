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
        // Add 'sebagian' to the enum
        DB::statement("ALTER TABLE invoices MODIFY COLUMN status ENUM('draft', 'diajukan', 'disetujui', 'ditagihkan', 'sebagian', 'lunas') DEFAULT 'draft'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE invoices MODIFY COLUMN status ENUM('draft', 'diajukan', 'disetujui', 'ditagihkan', 'lunas') DEFAULT 'draft'");
    }
};
