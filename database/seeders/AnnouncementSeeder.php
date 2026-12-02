<?php

namespace Database\Seeders;

use App\Models\Announcement;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class AnnouncementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Announcement::truncate();

        Announcement::create([
            'title'          => 'Pelayanan Posyandu Melati: Pemeriksaan Balita & Lansia Rutin',
            'content'        => "Diberitahukan kepada seluruh warga Desa Sukamaju, khususnya Dusun II (RW 03 & RW 04), bahwa kegiatan Posyandu rutin bulanan akan diselenggarakan pekan ini.\n\nLayanan meliputi penimbangan balita, imunisasi dasar lengkap, pemberian vitamin A, serta cek tensi dan konsultasi kesehatan gratis bagi lansia. Mohon membawa buku KIA/KMS masing-masing.",
            'type'           => 'posyandu',
            'event_date'     => Carbon::now()->addDays(3)->setTime(8, 30),
            'event_end_date' => Carbon::now()->addDays(3)->setTime(12, 0),
            'location'       => 'Balai Posyandu Melati, RW 03 Dusun II',
            'is_active'      => true,
            'send_email'     => false,
        ]);

        Announcement::create([
            'title'          => 'Jadwal Penyaluran Bantuan Langsung Tunai (BLT-DD) Tahap II',
            'content'        => "Pemerintah Desa Sukamaju mengumumkan pencairan Bantuan Langsung Tunai Dana Desa (BLT-DD) bagi Keluarga Penerima Manfaat (KPM) yang telah terverifikasi.\n\nPengambilan wajib membawa KTP asli dan Kartu Keluarga (KK). Bagi KPM yang berhalangan hadir karena sakit, petugas kas desa akan melakukan penyerahan langsung door-to-door ke rumah warga.",
            'type'           => 'pengumuman',
            'event_date'     => Carbon::now()->addDays(5)->setTime(9, 0),
            'event_end_date' => Carbon::now()->addDays(5)->setTime(14, 30),
            'location'       => 'Aula Kantor Desa Sukamaju, Jl. Raya Sukamaju No. 12',
            'is_active'      => true,
            'send_email'     => false,
        ]);

        Announcement::create([
            'title'          => 'Kerja Bakti Massal & Gerakan Sukamaju Asri Bersih Lingkungan',
            'content'        => "Dalam rangka menyambut musim penghujan serta pencegahan DBD, Pemerintah Desa bersama seluruh Ketua RT/RW mengundang warga untuk gotong royong membersihkan saluran air, selokan, dan fasos di lingkungan masing-masing.",
            'type'           => 'event',
            'event_date'     => Carbon::now()->addDays(8)->setTime(7, 0),
            'event_end_date' => Carbon::now()->addDays(8)->setTime(11, 0),
            'location'       => 'Serentak di seluruh lingkungan RT/RW Desa Sukamaju',
            'is_active'      => true,
            'send_email'     => false,
        ]);
    }
}
