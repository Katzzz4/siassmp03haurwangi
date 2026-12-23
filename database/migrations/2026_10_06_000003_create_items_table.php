<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 20)->nullable()->unique();
            $table->string('nama');
            $table->string('kategori', 40);
            $table->unsignedInteger('jumlah')->default(1);
            $table->string('kondisi', 20)->default('baik');
            $table->string('lokasi');
            $table->date('tanggal_perolehan')->nullable();
            $table->string('sumber')->nullable();
            $table->text('keterangan')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('item_checks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained('items')->cascadeOnDelete();
            $table->date('tanggal_periksa');
            $table->unsignedInteger('jumlah_tercatat');
            $table->unsignedInteger('jumlah_fisik');
            $table->string('kondisi', 20);
            $table->boolean('lokasi_sesuai')->default(true);
            $table->boolean('sesuai')->default(true);
            $table->text('catatan')->nullable();
            $table->foreignId('diperiksa_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('item_checks');
        Schema::dropIfExists('items');
    }
};
