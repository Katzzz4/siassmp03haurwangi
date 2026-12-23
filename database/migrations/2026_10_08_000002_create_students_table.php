<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('nis', 20)->unique();
            $table->string('nisn', 10)->nullable()->unique();
            $table->string('nama_lengkap');
            $table->char('jenis_kelamin', 1);
            $table->string('tempat_lahir', 100);
            $table->date('tanggal_lahir');
            $table->string('agama', 20)->nullable();
            $table->string('alamat', 500)->nullable();
            $table->string('nama_ayah')->nullable();
            $table->string('nama_ibu')->nullable();
            $table->string('nama_wali')->nullable();
            $table->string('asal_sekolah')->nullable();
            $table->unsignedSmallInteger('tahun_masuk');
            $table->date('tanggal_masuk')->nullable();
            $table->string('status', 10)->default('aktif');
            $table->date('tanggal_status')->nullable();
            $table->text('catatan')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index('nama_lengkap');
            $table->index(['tahun_masuk', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
