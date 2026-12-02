<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('submissions', function (Blueprint $table) {
            if (!Schema::hasColumn('submissions', 'jenis_usaha')) {
                $table->string('jenis_usaha')->nullable()->after('no_kk');
            }
            if (!Schema::hasColumn('submissions', 'berdiri_sejak')) {
                $table->string('berdiri_sejak')->nullable()->after('jenis_usaha');
            }
            if (!Schema::hasColumn('submissions', 'lokasi_usaha')) {
                $table->string('lokasi_usaha')->nullable()->after('berdiri_sejak');
            }
        });
    }

    public function down(): void
    {
        Schema::table('submissions', function (Blueprint $table) {
            $table->dropColumnIfExists('jenis_usaha');
            $table->dropColumnIfExists('berdiri_sejak');
            $table->dropColumnIfExists('lokasi_usaha');
        });
    }
};
