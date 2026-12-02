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
        Schema::table('submissions', function (Blueprint $table) {
            if (!Schema::hasColumn('submissions', 'agama')) {
                $table->string('agama')->nullable()->after('gender');
            }
            if (!Schema::hasColumn('submissions', 'alamat_ktp')) {
                $table->text('alamat_ktp')->nullable()->after('rt_rw');
            }
            if (!Schema::hasColumn('submissions', 'alamat_domisili')) {
                $table->text('alamat_domisili')->nullable()->after('alamat_ktp');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('submissions', function (Blueprint $table) {
            $table->dropColumnIfExists(['agama', 'alamat_ktp', 'alamat_domisili']);
        });
    }
};
