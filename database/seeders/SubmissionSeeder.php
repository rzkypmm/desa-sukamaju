<?php

namespace Database\Seeders;

use App\Models\Submission;
use App\Models\User;
use Illuminate\Database\Seeder;

class SubmissionSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'warga@desasukamaju.id'],
            [
                'name' => 'Ahmad Subagja',
                'password' => bcrypt('warga123'),
            ]
        );

        $submissions = [
            [
                'user_id' => $user->id,
                'letter_type' => 'Surat Keterangan Usaha (SKU)',
                'nik' => '3201012345670001',
                'name' => 'Ahmad Subagja',
                'whatsapp' => '081234567890',
                'rt_rw' => 'RT 03 / RW 02',
                'purpose' => 'Untuk pengurusan kredit KUR usaha sembako',
                'registration_id' => 'REG-20260809-471',
                'status' => 'verified',
                'kk_file' => 'submissions/kk_ahmad.jpg',
                'ktp_file' => 'submissions/ktp_ahmad.jpg',
                'pengantar_file' => 'submissions/pengantar_ahmad.pdf',
            ],
            [
                'user_id' => $user->id,
                'letter_type' => 'Surat Keterangan Domisili',
                'nik' => '3201098765432001',
                'name' => 'Siti Rahayu',
                'whatsapp' => '082198765432',
                'rt_rw' => 'RT 01 / RW 01',
                'purpose' => 'Untuk pendaftaran KIP Kuliah',
                'registration_id' => 'REG-20260808-470',
                'status' => 'verified',
                'kk_file' => 'submissions/kk_siti.jpg',
                'ktp_file' => 'submissions/ktp_siti.jpg',
                'pengantar_file' => 'submissions/pengantar_siti.pdf',
            ],
            [
                'user_id' => $user->id,
                'letter_type' => 'SKTM Beasiswa Pendidikan',
                'nik' => '3201012345670001',
                'name' => 'Ahmad Subagja',
                'whatsapp' => '081234567890',
                'rt_rw' => 'RT 03 / RW 02',
                'purpose' => 'Untuk pengajuan beasiswa pendidikan',
                'registration_id' => 'REG-20260805-469',
                'status' => 'pending',
                'kk_file' => 'submissions/kk_ahmad2.jpg',
                'ktp_file' => 'submissions/ktp_ahmad2.jpg',
                'pengantar_file' => 'submissions/pengantar_ahmad2.pdf',
            ],
            [
                'user_id' => $user->id,
                'letter_type' => 'Surat Pengantar KTP-el',
                'nik' => '3201098765432001',
                'name' => 'Siti Rahayu',
                'whatsapp' => '082198765432',
                'rt_rw' => 'RT 01 / RW 01',
                'purpose' => 'Untuk pengurusan KTP elektronik',
                'registration_id' => 'REG-20260801-468',
                'status' => 'verified',
                'kk_file' => 'submissions/kk_siti2.jpg',
                'ktp_file' => 'submissions/ktp_siti2.jpg',
                'pengantar_file' => 'submissions/pengantar_siti2.pdf',
            ],
            [
                'user_id' => $user->id,
                'letter_type' => 'Surat Keterangan Usaha (SKU)',
                'nik' => '3201012345670001',
                'name' => 'Ahmad Subagja',
                'whatsapp' => '081234567890',
                'rt_rw' => 'RT 03 / RW 02',
                'purpose' => 'Kredit Usaha Rakyat',
                'registration_id' => 'REG-20260730-467',
                'status' => 'rejected',
                'kk_file' => 'submissions/kk_ahmad3.jpg',
                'ktp_file' => 'submissions/ktp_ahmad3.jpg',
                'pengantar_file' => 'submissions/pengantar_ahmad3.pdf',
            ],
        ];

        foreach ($submissions as $submission) {
            Submission::create($submission);
        }
    }
}
