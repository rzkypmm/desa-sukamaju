<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\VillageOfficial;
use App\Models\WebTraffic;
use App\Models\Submission;
use Illuminate\Database\Seeder;

class InitialContentSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Data Awal Perangkat Desa (Struktur Organisasi 2021 - 2027)
        VillageOfficial::truncate();

        $officials = [
            [
                'name' => 'HJ. CUCUM R.S',
                'position' => 'Kepala Desa',
                'category' => 'Pimpinan',
                'nip' => null,
                'presence_schedule' => 'Senin – Jumat',
                'order_num' => 1,
                'status' => 'Aktif',
            ],
            [
                'name' => 'ZULFI IRFANI',
                'position' => 'Sekretaris Desa',
                'category' => 'Sekretariat Desa',
                'nip' => null,
                'presence_schedule' => 'Senin – Jumat',
                'order_num' => 2,
                'status' => 'Aktif',
            ],
            [
                'name' => 'HERU NARMUJI',
                'position' => 'Kasi Pemerintahan',
                'category' => 'Pelaksana Teknis',
                'nip' => null,
                'presence_schedule' => 'Senin – Jumat',
                'order_num' => 3,
                'status' => 'Aktif',
            ],
            [
                'name' => 'HABIBAH AINUL RAMLI',
                'position' => 'Kasi Pelayanan',
                'category' => 'Pelaksana Teknis',
                'nip' => null,
                'presence_schedule' => 'Senin – Jumat',
                'order_num' => 4,
                'status' => 'Aktif',
            ],
            [
                'name' => 'RUI BIGANA',
                'position' => 'Kasi Kesejahteraan',
                'category' => 'Pelaksana Teknis',
                'nip' => null,
                'presence_schedule' => 'Senin – Jumat',
                'order_num' => 5,
                'status' => 'Aktif',
            ],
            [
                'name' => 'FIRDA F. QOMARIYAH',
                'position' => 'Kaur Keuangan',
                'category' => 'Sekretariat Desa',
                'nip' => null,
                'presence_schedule' => 'Senin – Jumat',
                'order_num' => 6,
                'status' => 'Aktif',
            ],
            [
                'name' => 'FITRIA S.R',
                'position' => 'Kaur Tata Usaha',
                'category' => 'Sekretariat Desa',
                'nip' => null,
                'presence_schedule' => 'Senin – Jumat',
                'order_num' => 7,
                'status' => 'Aktif',
            ],
            [
                'name' => 'MUHAMAD KHOLILUDIN',
                'position' => 'Kaur Perencanaan',
                'category' => 'Sekretariat Desa',
                'nip' => null,
                'presence_schedule' => 'Senin – Jumat',
                'order_num' => 8,
                'status' => 'Aktif',
            ],
            [
                'name' => 'ADE REZA',
                'position' => 'Operator',
                'category' => 'Pelaksana Teknis',
                'nip' => null,
                'presence_schedule' => 'Senin – Jumat',
                'order_num' => 9,
                'status' => 'Aktif',
            ],
            [
                'name' => 'D. HIDAYATULLAH',
                'position' => 'Kadus I',
                'category' => 'Pelaksana Kewilayahan',
                'nip' => null,
                'presence_schedule' => 'Senin – Jumat',
                'order_num' => 10,
                'status' => 'Aktif',
            ],
            [
                'name' => 'NIDA USWATUN HASANAH',
                'position' => 'Kadus II',
                'category' => 'Pelaksana Kewilayahan',
                'nip' => null,
                'presence_schedule' => 'Senin – Jumat',
                'order_num' => 11,
                'status' => 'Aktif',
            ],
            [
                'name' => 'WATI HERAWATI',
                'position' => 'Kadus III',
                'category' => 'Pelaksana Kewilayahan',
                'nip' => null,
                'presence_schedule' => 'Senin – Jumat',
                'order_num' => 12,
                'status' => 'Aktif',
            ],
        ];

        foreach ($officials as $off) {
            VillageOfficial::create($off);
        }

        // 2. Data Awal Kegiatan & Berita Desa
        if (Activity::count() === 0) {
            $activities = [
                [
                    'title' => 'Gotong Royong & Kerja Bakti Kebersihan Lingkungan RW 03',
                    'slug' => 'gotong-royong-kebersihan-rw-03',
                    'category' => 'Kegiatan Warga',
                    'activity_date' => now()->subDays(3)->format('Y-m-d'),
                    'description' => 'Warga RT 01 sampai RT 04 RW 03 Desa Sukamaju antusias mengikuti kegiatan bersih-bersih saluran air dan pembersihan jalan desa guna mencegah genangan dan menjaga keasrian lingkungan.',
                    'is_featured' => true,
                ],
                [
                    'title' => 'Sosialisasi Pelayanan Surat Digital & Akses Mandiri 24 Jam',
                    'slug' => 'sosialisasi-pelayanan-surat-digital',
                    'category' => 'Pemerintahan',
                    'activity_date' => now()->subDays(7)->format('Y-m-d'),
                    'description' => 'Pemerintah Desa Sukamaju menggelar bimbingan teknis cara pengajuan surat online bagi seluruh ketua RT dan RW agar warga semakin mudah mengurus administrasi kependudukan tanpa harus antre lama.',
                    'is_featured' => true,
                ],
                [
                    'title' => 'Penyaluran Bantuan Langsung Tunai (BLT) Dana Desa Triwulan III',
                    'slug' => 'penyaluran-blt-dana-desa-triwulan-3',
                    'category' => 'Sosial & Bantuan',
                    'activity_date' => now()->subDays(12)->format('Y-m-d'),
                    'description' => 'Sebanyak 120 Keluarga Penerima Manfaat (KPM) telah menerima penyaluran BLT Dana Desa secara tertib dan transparan di Aula Kantor Desa Sukamaju dengan pendampingan Bhabinkamtibmas.',
                    'is_featured' => true,
                ],
            ];

            foreach ($activities as $act) {
                Activity::create($act);
            }
        }

        // 3. Data Simulasi Trafik Web 7 Hari Terakhir
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            WebTraffic::updateOrCreate(['date' => $date], [
                'visitors_count'    => rand(80, 240),
                'nik_checks_count'  => rand(15, 60),
                'submissions_count' => rand(3, 12),
            ]);
        }
    }
}
