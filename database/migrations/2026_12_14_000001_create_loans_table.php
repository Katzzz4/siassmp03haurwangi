<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Peminjaman: pemakaian sementara barang oleh guru atau unit, lalu dikembalikan.
        // Berbeda dari mutasi, jumlah barang milik sekolah tidak berubah; hanya jumlah yang tersedia berkurang selama dipinjam.
        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 20)->nullable()->unique();
            $table->foreignId('item_id')->constrained('items')->cascadeOnDelete();
            $table->string('peminjam');
            $table->string('keperluan')->nullable();
            $table->unsignedInteger('jumlah');
            $table->date('tanggal_pinjam');
            $table->date('tanggal_rencana_kembali');
            $table->string('status', 15)->default('dipinjam'); // dipinjam | dikembalikan
            $table->date('tanggal_kembali')->nullable();
            $table->string('kondisi_kembali', 20)->nullable();
            $table->string('catatan_kembali')->nullable();
            $table->foreignId('dicatat_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('diterima_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['status', 'tanggal_rencana_kembali']);
            $table->index(['item_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};
