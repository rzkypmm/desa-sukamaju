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
        Schema::create('chatbot_faqs', function (Blueprint $table) {
            $table->id();
            $table->string('question_label'); // Topik pertanyaan / teks chip
            $table->text('keywords');         // Kata kunci dipisah koma
            $table->text('reply');            // Jawaban lengkap bot (teks / HTML)
            $table->boolean('is_quick_chip')->default(false); // Muncul di tombol saran cepat
            $table->integer('order_num')->default(1);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('chatbot_settings', function (Blueprint $table) {
            $table->id();
            $table->text('greeting_message')->nullable();
            $table->text('default_reply')->nullable();
            $table->string('floating_prompt')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chatbot_faqs');
        Schema::dropIfExists('chatbot_settings');
    }
};
