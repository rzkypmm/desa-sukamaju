<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambahkan field alamat ke tabel submissions.
     * Field ini menggantikan rt_rw sebagai alamat lengkap pemohon.
     */
    public function up(): void
    {
        Schema::table('submissions', function (Blueprint $table) {
            if (!Schema::hasColumn('submissions', 'alamat')) {
                $table->text('alamat')->nullable()->after('rt_rw');
            }
        });
    }

    public function down(): void
    {
        Schema::table('submissions', function (Blueprint $table) {
            $table->dropColumnIfExists('alamat');
        });
    }
};
