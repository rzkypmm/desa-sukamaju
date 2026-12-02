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
            $table->string('no_kk', 16)->nullable()->after('nik');
            $table->string('ktp_type', 30)->nullable()->after('letter_type'); // baru, perpanjangan, pergantian
        });

        Schema::table('citizens', function (Blueprint $table) {
            $table->string('no_kk', 16)->nullable()->after('nik');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('submissions', function (Blueprint $table) {
            $table->dropColumn(['no_kk', 'ktp_type']);
        });

        Schema::table('citizens', function (Blueprint $table) {
            $table->dropColumn(['no_kk']);
        });
    }
};
