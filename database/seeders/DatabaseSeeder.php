<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * Sistem ini menggunakan:
     * - Admin/Operator: storage/app/admin_operators.json (session-based auth)
     * - Warga/Citizen: tabel citizens (bukan tabel users)
     * - Tabel users (Laravel default) tidak digunakan
     *
     * Untuk inisialisasi konten awal (perangkat desa, kegiatan, dll),
     * jalankan: php artisan db:seed --class=InitialContentSeeder
     */
    public function run(): void
    {
        $this->call([
            InitialContentSeeder::class,
        ]);
    }
}
