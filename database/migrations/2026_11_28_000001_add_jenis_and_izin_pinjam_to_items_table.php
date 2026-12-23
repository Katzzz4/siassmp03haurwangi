<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->string('jenis', 100)->nullable()->after('kategori');
            $table->boolean('boleh_dipinjam')->default(true)->after('jenis');
        });
    }

    public function down(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->dropColumn(['jenis', 'boleh_dipinjam']);
        });
    }
};
