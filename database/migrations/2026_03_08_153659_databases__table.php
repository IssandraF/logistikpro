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
        Schema::create('owners', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('nama_bank')->nullable();
            $table->string('no_rek')->nullable();
            $table->string('atas_nama')->nullable();
            $table->timestamps();
        });

        Schema::create('proyeks', function (Blueprint $table) {
            $table->id();
            $table->string('nama_proyek');
            $table->timestamps();
        });

        Schema::create('lokasi_proyeks', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lokasi');
            $table->text('alamat')->nullable();
            $table->timestamps();
        });

        Schema::create('jenis_jasas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_js');
            $table->timestamps();
        });

        Schema::create('proyek_lokasis', function (Blueprint $table) {
            $table->id();

            $table->foreignId('proyek_id')
                ->constrained('proyeks')
                ->restrictOnDelete();

            $table->foreignId('lokasi_proyek_id')
                ->constrained('lokasi_proyeks')
                ->restrictOnDelete();

            $table->foreignId('jenis_jasa_id')
                ->constrained('jenis_jasas')
                ->restrictOnDelete();

            $table->decimal('harga_trip_default', 15, 2);

            $table->boolean('aktif')->default(true);

            $table->timestamps();
        });


        Schema::create('lokasi_kuaris', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lokasi');
            $table->decimal('harga_material_default', 15, 2);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        Schema::create('invoices', function (Blueprint $table) {
            $table->id();

            $table->string('nama_invoice');

            $table->date('tanggal_invoice');

            $table->foreignId('proyek_id')
                ->constrained('proyeks')
                ->restrictOnDelete();

            $table->foreignId('jenis_jasa_id')
                ->constrained('jenis_jasas');

            $table->decimal('total_kubikasi', 12, 2)->default(0);
            $table->decimal('total_harga', 15, 2)->default(0);

            $table->enum('status', [
                'draft',
                'diajukan',
                'disetujui',
                'ditagihkan',
                'lunas'
            ])->default('draft');

            $table->text('catatan')->nullable();

            $table->index('tanggal_invoice');

            $table->timestamps();
        });

        Schema::create('trips', function (Blueprint $table) {
            $table->id();

            $table->foreignId('proyek_lokasi_id')
                ->constrained('proyek_lokasis');

            $table->foreignId('lokasi_kuari_id')
                ->constrained('lokasi_kuaris');

            $table->foreignId('jenis_jasa_id')
                ->constrained('jenis_jasas');

            $table->foreignId('invoice_id')
                ->nullable()
                ->constrained('invoices')
                ->nullOnDelete();

            $table->date('tanggal_do')->index();

            $table->string('plat_nomor')->index();

            $table->decimal('volume', 10, 2);

            $table->decimal('harga_trip', 15, 2);

            $table->decimal('harga_material', 15, 2);

            $table->decimal('total_harga', 15, 2);

            $table->string('bukti_do')->nullable();

            $table->timestamps();
        });

        Schema::create('hutangs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('lokasi_kuari_id')
                ->constrained('lokasi_kuaris')
                ->restrictOnDelete();

            $table->decimal('total_hutang', 15, 2)->default(0);

            $table->decimal('total_pembayaran', 15, 2)->default(0);

            $table->decimal('sisa_hutang', 15, 2)->default(0);

            $table->timestamps();
        });

        Schema::create('kas', function (Blueprint $table) {
            $table->id();

            $table->enum('jenis', ['masuk','keluar']);

            $table->foreignId('proyek_id')
                ->nullable()
                ->constrained('proyeks')
                ->nullOnDelete();

            $table->foreignId('lokasi_kuari_id')
                ->nullable()
                ->constrained('lokasi_kuaris')
                ->nullOnDelete();

            $table->decimal('nominal', 15, 2);

            $table->string('keterangan')->nullable();

            $table->date('tanggal')->index();

            $table->timestamps();
        });


    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kas');
        Schema::dropIfExists('hutangs');
        Schema::dropIfExists('trips');
        Schema::dropIfExists('invoices');
        Schema::dropIfExists('jenis_jasas');
        Schema::dropIfExists('lokasi_kuaris');
        Schema::dropIfExists('proyek_lokasis');
        Schema::dropIfExists('lokasi_proyeks');
        Schema::dropIfExists('proyeks');
        Schema::dropIfExists('owners');
    }
};
