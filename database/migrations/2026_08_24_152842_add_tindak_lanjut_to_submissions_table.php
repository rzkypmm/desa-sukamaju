<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('submissions', function (Blueprint $table) {
            $table->date('tgl_mulai_berlaku')->nullable()->after('note');
            $table->date('tgl_akhir_berlaku')->nullable()->after('tgl_mulai_berlaku');
            $table->string('nomor_surat')->nullable()->after('tgl_akhir_berlaku');
            $table->date('tanggal_surat')->nullable()->after('nomor_surat');
            $table->string('penandatangan')->nullable()->after('tanggal_surat');
            $table->string('warga_negara')->default('Indonesia')->after('penandatangan');
            $table->text('catatan')->nullable()->after('warga_negara');
        });
    }

    public function down(): void
    {
        Schema::table('submissions', function (Blueprint $table) {
            $table->dropColumn([
                'tgl_mulai_berlaku',
                'tgl_akhir_berlaku',
                'nomor_surat',
                'tanggal_surat',
                'penandatangan',
                'warga_negara',
                'catatan',
            ]);
        });
    }
};
