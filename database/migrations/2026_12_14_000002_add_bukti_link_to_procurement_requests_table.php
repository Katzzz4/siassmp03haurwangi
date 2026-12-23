<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Link bukti penguat pengajuan (mis. foto surat atau pesan permintaan di Google Drive).
        // Boleh kosong di database agar pengajuan lama tetap valid; form pengajuan mewajibkannya.
        Schema::table('procurement_requests', function (Blueprint $table) {
            $table->string('bukti_link', 500)->nullable()->after('alasan');
        });
    }

    public function down(): void
    {
        Schema::table('procurement_requests', function (Blueprint $table) {
            $table->dropColumn('bukti_link');
        });
    }
};
