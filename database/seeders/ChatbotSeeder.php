<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ChatbotFaq;
use App\Models\ChatbotSetting;

class ChatbotSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ChatbotSetting::getSettings();

        $faqs = [
            [
                'question_label' => 'Alur Surat & PDF Print',
                'keywords' => 'alur, prosedur, flow, cara pengajuan, cara buat, ambil surat',
                'reply' => '<strong>Alur Pengajuan Surat Online Desa Sukamaju</strong><br><br>1. <strong>Daftar / Login Akun Warga</strong><br>2. <strong>Isi Formulir Permohonan</strong> & centang/unggah dokumen persyaratan<br>3. <strong>Verifikasi Operator</strong>: Petugas memeriksa dan mencetak surat resmi<br>4. <strong>Notifikasi Siap Diambil</strong>: Anda mendapat info di web & WhatsApp<br>5. <strong>Ambil Surat Fisik</strong> di Loket Kantor Desa Sukamaju dengan menunjukkan pesan WA & KTP asli.',
                'is_quick_chip' => true,
                'order_num' => 1,
                'is_active' => true,
            ],
            [
                'question_label' => 'Surat Domisili',
                'keywords' => 'domisili, surat domisili, pindah, tinggal',
                'reply' => '<strong>Surat Keterangan Domisili</strong><br><br><strong>Dokumen Persyaratan:</strong><br>• Surat Pengantar RT/RW Setempat (Wajib)<br>• Scan / foto KTP asli pemohon<br>• Scan / foto KK (Kartu Keluarga) asli<br><br>Pengajuan dilakukan secara <strong>online 24 Jam</strong> di portal ini. Gratis!',
                'is_quick_chip' => true,
                'order_num' => 2,
                'is_active' => true,
            ],
            [
                'question_label' => 'Pengantar KTP / KK',
                'keywords' => 'ktp, kartu tanda penduduk, pengantar ktp, kartu keluarga, pengantar kk',
                'reply' => '<strong>Surat Pengantar KTP / KK</strong><br><br><strong>Dokumen Persyaratan:</strong><br>• Surat Pengantar RT/RW Setempat (Wajib)<br>• Scan KK yang masih berlaku<br>• KTP lama (jika perpanjangan)<br><br>Digunakan untuk pengurusan lanjutan di Kantor Kecamatan Cibungbulang.',
                'is_quick_chip' => true,
                'order_num' => 3,
                'is_active' => true,
            ],
            [
                'question_label' => 'Surat SKTM',
                'keywords' => 'sktm, tidak mampu, kurang mampu, beasiswa, bantuan sosial',
                'reply' => '<strong>Surat Keterangan Tidak Mampu (SKTM)</strong><br><br><strong>Dokumen Persyaratan:</strong><br>• Surat Pengantar RT/RW Setempat (Wajib)<br>• Scan KTP & KK pemohon / orang tua<br>• Keterangan tujuan SKTM (beasiswa, BPJS, RS)<br><br>Warga terdaftar di Desa Sukamaju berhak mengajukan secara online.',
                'is_quick_chip' => true,
                'order_num' => 4,
                'is_active' => true,
            ],
            [
                'question_label' => 'Surat SKU Usaha',
                'keywords' => 'sku, usaha, umkm, kur, toko, dagang',
                'reply' => '<strong>Surat Keterangan Usaha (SKU)</strong><br><br><strong>Dokumen Persyaratan:</strong><br>• Surat Pengantar RT/RW Setempat (Wajib)<br>• Scan KTP & KK pemilik usaha<br>• Detail nama & lokasi usaha<br><br>Digunakan untuk syarat pengajuan <strong>Kredit Usaha Rakyat (KUR) BRI/Bank</strong>.',
                'is_quick_chip' => true,
                'order_num' => 5,
                'is_active' => true,
            ],
            [
                'question_label' => 'Biaya Pengurusan Surat',
                'keywords' => 'biaya, bayar, tarif, gratis, harga, pungutan',
                'reply' => '<strong>Biaya Pengurusan Surat</strong><br><br>Seluruh pelayanan administrasi surat di Desa Sukamaju <strong>100% GRATIS</strong> tanpa dipungut biaya apapun.',
                'is_quick_chip' => true,
                'order_num' => 6,
                'is_active' => true,
            ],
            [
                'question_label' => 'Jam Kerja Kantor Desa',
                'keywords' => 'jam kerja, jam buka, jam operasional, luar jam kerja, 24 jam, jadwal, libur, sabtu, minggu',
                'reply' => '<strong>Jam Operasional & Pelayanan Kantor Desa</strong><br><br>• <strong>Loket Kantor Desa:</strong> Senin – Jumat (08.00 – 15.00 WIB)<br>• <strong>Sabtu, Minggu & Tanggal Merah / Libur Nasional:</strong> <strong>TUTUP / LIBUR</strong><br>• <strong>Portal Layanan Digital:</strong> Aktif <strong>24 Jam</strong> untuk pengajuan surat mandiri dari rumah.',
                'is_quick_chip' => true,
                'order_num' => 7,
                'is_active' => true,
            ],
            [
                'question_label' => 'Status Kades Hari Ini',
                'keywords' => 'kades, kepala desa, ada di kantor, temu kades',
                'reply' => '<strong>Kehadiran Kepala Desa</strong><br><br>Kepala Desa bertugas pada jam kerja reguler Senin-Jumat. Untuk permohonan tanda tangan surat administrasi warga, berkas yang telah diverifikasi operator loket akan langsung diproses ke meja pimpinan.',
                'is_quick_chip' => true,
                'order_num' => 8,
                'is_active' => true,
            ],
            [
                'question_label' => 'Cara Cek Status Surat',
                'keywords' => 'status, cek, lacak, progress, posisi berkas',
                'reply' => '<strong>Cara Cek Status Permohonan</strong><br><br>• Login ke <strong>Portal Warga</strong> untuk melihat progress realtime.<br>• Anda akan menerima notifikasi di web & WhatsApp jika surat sudah siap diambil.',
                'is_quick_chip' => false,
                'order_num' => 9,
                'is_active' => true,
            ],
            [
                'question_label' => 'Kontak Resmi Desa',
                'keywords' => 'telepon, kontak, hubungi, whatsapp, wa',
                'reply' => '<strong>Kontak Resmi Desa Sukamaju</strong><br><br>📱 <strong>WhatsApp:</strong> 0812-3456-7890<br>☎️ <strong>Telepon:</strong> (0251) 824-0110<br>📧 <strong>Email:</strong> pemdes@desasukamaju.desa.id',
                'is_quick_chip' => false,
                'order_num' => 10,
                'is_active' => true,
            ],
            [
                'question_label' => 'Lokasi Kantor Desa',
                'keywords' => 'alamat, lokasi, dimana, peta',
                'reply' => '<strong>Lokasi Kantor Desa Sukamaju</strong><br><br>Jl. Sukamaju Raya No. 1, Desa Sukamaju<br>Kecamatan Cibungbulang, Kabupaten Bogor 16630',
                'is_quick_chip' => false,
                'order_num' => 11,
                'is_active' => true,
            ],
            [
                'question_label' => 'Salam & Sapaan',
                'keywords' => 'sampurasun, halo, hai, pagi, siang, sore, malam, assalamualaikum',
                'reply' => '<strong>Sampurasun! Wilujeng Sumping!</strong><br><br>Saya Asisten Pelayanan Digital Desa Sukamaju. Silakan tanyakan hal seputar pengajuan surat, persyaratan berkas, atau jadwal pelayanan loket desa!',
                'is_quick_chip' => false,
                'order_num' => 12,
                'is_active' => true,
            ],
        ];

        foreach ($faqs as $item) {
            ChatbotFaq::updateOrCreate(
                ['question_label' => $item['question_label']],
                $item
            );
        }
    }
}
