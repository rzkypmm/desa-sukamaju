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
        Schema::create('village_budgets', function (Blueprint $table) {
            $table->id();
            $table->integer('year')->default(2026);
            $table->string('title')->default('Transparansi APBDes 2026');
            $table->string('total_revenue')->default('Rp 1,845 Miliar');
            $table->string('revenue_source')->default('Dana Desa + ADD + Bagi Hasil');
            $table->string('development_budget')->default('Rp 1,144 Miliar');
            $table->string('development_details')->default('Jalan, Drainase, Posyandu');
            $table->integer('development_percentage')->default(62);
            $table->string('empowerment_budget')->default('Rp 701 Juta');
            $table->string('empowerment_details')->default('Bantuan Tunai, Ketahanan Pangan');
            $table->integer('empowerment_percentage')->default(38);
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('village_budget_projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('village_budget_id')->nullable()->constrained('village_budgets')->onDelete('cascade');
            $table->integer('year')->default(2026);
            $table->string('project_name');
            $table->string('location');
            $table->string('budget_amount');
            $table->string('source_fund')->default('Dana Desa (DDS)');
            $table->string('status')->default('Selesai');
            $table->integer('progress_percentage')->default(100);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('village_budget_projects');
        Schema::dropIfExists('village_budgets');
    }
};
