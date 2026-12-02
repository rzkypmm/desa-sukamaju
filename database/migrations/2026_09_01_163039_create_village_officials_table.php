<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('village_officials', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('position'); // Kepala Desa, Sekretaris Desa, Kaur Keuangan, dll.
            $table->string('nip', 30)->nullable();
            $table->string('image')->nullable();
            $table->string('presence_schedule')->default('Senin – Jumat');
            $table->integer('order_num')->default(0);
            $table->enum('status', ['Aktif', 'Nonaktif'])->default('Aktif');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('village_officials');
    }
};
