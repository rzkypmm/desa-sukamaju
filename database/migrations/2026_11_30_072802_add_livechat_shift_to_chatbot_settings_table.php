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
        Schema::table('chatbot_settings', function (Blueprint $table) {
            $table->boolean('is_livechat_active')->default(true)->after('is_active');
            $table->string('livechat_operating_hours')->nullable()->default('Senin - Jumat, 08.00 - 15.00 WIB')->after('is_livechat_active');
            $table->text('livechat_offline_message')->nullable()->after('livechat_operating_hours');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('chatbot_settings', function (Blueprint $table) {
            $table->dropColumn(['is_livechat_active', 'livechat_operating_hours', 'livechat_offline_message']);
        });
    }
};
