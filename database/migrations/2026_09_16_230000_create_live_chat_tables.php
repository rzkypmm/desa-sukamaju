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
        Schema::create('live_chat_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('session_code', 32)->unique();
            $table->unsignedInteger('queue_number'); // Nomor antrean hari ini
            $table->string('queue_code', 20);        // Contoh: #A-01
            $table->unsignedBigInteger('citizen_id')->nullable();
            $table->string('citizen_name');
            $table->string('citizen_whatsapp')->nullable();
            $table->string('citizen_nik')->nullable();
            $table->string('purpose')->nullable();
            $table->unsignedBigInteger('operator_id')->nullable();
            $table->string('operator_name')->nullable();
            $table->enum('status', ['queued', 'active', 'closed', 'cancelled'])->default('queued');
            $table->timestamp('queued_at')->useCurrent();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
        });

        Schema::create('live_chat_messages', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('session_id');
            $table->enum('sender_type', ['citizen', 'operator', 'system'])->default('citizen');
            $table->string('sender_name');
            $table->text('message');
            $table->boolean('is_read')->default(false);
            $table->timestamps();

            $table->foreign('session_id')->references('id')->on('live_chat_sessions')->onDelete('cascade');
            $table->index(['session_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('live_chat_messages');
        Schema::dropIfExists('live_chat_sessions');
    }
};
