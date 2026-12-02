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
        Schema::create('submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('letter_type');
            $table->string('nik')->nullable();
            $table->string('name')->nullable();
            $table->string('whatsapp')->nullable();
            $table->string('rt_rw')->nullable();
            $table->text('purpose')->nullable();
            $table->string('kk_file')->nullable();
            $table->string('ktp_file')->nullable();
            $table->string('pengantar_file')->nullable();
            $table->string('registration_id')->unique()->nullable();
            $table->enum('status', ['pending', 'verified', 'rejected'])->default('pending');
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('submissions');
    }
};
