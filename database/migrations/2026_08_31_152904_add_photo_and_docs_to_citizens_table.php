<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('citizens', function (Blueprint $table) {
            // Foto profil
            $table->string('photo')->nullable()->after('password');

            // Dokumen bawaan (KK, KTP, Pengantar RT/RW)
            $table->string('doc_kk')->nullable()->after('photo');
            $table->string('doc_kk_name')->nullable()->after('doc_kk');
            $table->string('doc_ktp')->nullable()->after('doc_kk_name');
            $table->string('doc_ktp_name')->nullable()->after('doc_ktp');
            $table->string('doc_pengantar')->nullable()->after('doc_ktp_name');
            $table->string('doc_pengantar_name')->nullable()->after('doc_pengantar');

            // Data kependudukan tambahan
            $table->string('birth_place')->nullable()->after('doc_pengantar_name');
            $table->date('birth_date')->nullable()->after('birth_place');
            $table->string('gender')->nullable()->after('birth_date');
            $table->string('religion')->nullable()->after('gender');
            $table->string('marital_status')->nullable()->after('religion');
        });
    }

    public function down(): void
    {
        Schema::table('citizens', function (Blueprint $table) {
            $table->dropColumn([
                'photo',
                'doc_kk', 'doc_kk_name',
                'doc_ktp', 'doc_ktp_name',
                'doc_pengantar', 'doc_pengantar_name',
                'birth_place', 'birth_date', 'gender', 'religion', 'marital_status',
            ]);
        });
    }
};
