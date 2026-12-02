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
        Schema::table('village_officials', function (Blueprint $table) {
            $table->string('category')->nullable()->default('Pelaksana Teknis')->after('position');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('village_officials', function (Blueprint $table) {
            $table->dropColumn('category');
        });
    }
};
