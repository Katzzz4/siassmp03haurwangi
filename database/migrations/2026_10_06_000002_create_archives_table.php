<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('archives', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_agenda', 30)->nullable()->unique();
            $table->string('judul');
            $table->string('kategori', 30);
            $table->date('tanggal_dokumen');
            $table->string('tahun_ajaran', 15)->nullable();
            $table->string('kelas', 20)->nullable();
            $table->text('keterangan')->nullable();
            $table->boolean('is_penting')->default(false);
            $table->string('file_path')->nullable();
            $table->string('file_name')->nullable();
            $table->unsignedBigInteger('file_size')->nullable();
            $table->text('disposisi_catatan')->nullable();
            $table->foreignId('disposisi_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('disposisi_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['kategori', 'tanggal_dokumen']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('archives');
    }
};
