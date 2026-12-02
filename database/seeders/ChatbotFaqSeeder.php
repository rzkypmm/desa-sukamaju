<?php

namespace Database\Seeders;

use App\Models\ChatbotFaq;
use Illuminate\Database\Seeder;

class ChatbotFaqSeeder extends Seeder
{
    public function run(): void
    {
        $faqs = [
            [
                'question_label' => 'Jam Pelayanan',
                'keywords' => 'jam,buka,tutup,operasional,pelayanan,kerja,loket,jadwal,waktu,kapan buka',
                'reply' => '<strong>Jam Pelayanan Kantor Desa Sukamaju:</strong><br><br>Senin – Jumat: <strong>08.00 – 15.00 WIB</strong><br>Sabtu – Minggu: <strong>Tutup</strong><br>Hari Libur Nasional: <strong>Tutup</strong><br><br>Loket pelayanan surat dibuka mulai pukul 08.00 WIB. Disarankan datang sebelum pukul 14.00 agar proses administrasi dapat diselesaikan pada hari yang sama.',
                'is_quick_chip' => true,
                'order_num' => 1,
                'is_active' => true,
            ],
            [
                'question_label' => 'Alamat Kantor Desa',
                'keywords' => 'alamat,lokasi,kantor,desa,dimana,maps,peta,arah,menuju',
                'reply' => '<strong>Alamat Kantor Desa Sukamaju:</strong><br><br>Jl. Raya Sukamaju No. 1<br>Kec. Sukamaju, Kab. Bogor<br>Jawa Barat 16710<br><br>Kantor desa berada di sebelah Masjid Al-Ikhlas Sukamaju. Tersedia area parkir motor dan mobil.',
                'is_quick_chip' => true,
                'order_num' => 2,
                'is_active' => true,
            ],
            [
                'question_label' => 'Syarat Surat Domisili',
                'keywords' => 'domisili,surat keterangan domisili,tinggal,tempat tinggal,syarat domisili',
                'reply' => '<strong>Syarat Pengajuan Surat Keterangan Domisili:</strong><br><br>1. Fotokopi KTP yang masih berlaku<br>2. Fotokopi Kartu Keluarga (KK)<br>3. Surat pengantar dari RT/RW setempat<br>4. Pas foto 3x4 (2 lembar)<br><br>Ajukan secara online melalui menu <strong>Pengajuan Surat</strong> di portal ini, lalu bawa dokumen asli saat pengambilan di loket.',
                'is_quick_chip' => true,
                'order_num' => 3,
                'is_active' => true,
            ],
            [
                'question_label' => 'Syarat SKTM',
                'keywords' => 'sktm,tidak mampu,miskin,kurang mampu,bantuan,syarat sktm',
                'reply' => '<strong>Syarat Pengajuan SKTM (Surat Keterangan Tidak Mampu):</strong><br><br>1. Fotokopi KTP pemohon<br>2. Fotokopi Kartu Keluarga (KK)<br>3. Surat pengantar dari RT/RW<br>4. Fotokopi KTP orang tua/wali (jika pemohon anak)<br><br>SKTM biasanya digunakan untuk keperluan beasiswa, keringanan biaya rumah sakit, atau bantuan sosial lainnya.',
                'is_quick_chip' => true,
                'order_num' => 4,
                'is_active' => true,
            ],
            [
                'question_label' => 'Syarat Surat Usaha',
                'keywords' => 'usaha,surat keterangan usaha,sku,dagang,toko,wiraswasta,umkm',
                'reply' => '<strong>Syarat Pengajuan Surat Keterangan Usaha (SKU):</strong><br><br>1. Fotokopi KTP pemilik usaha<br>2. Fotokopi Kartu Keluarga (KK)<br>3. Surat pengantar dari RT/RW<br>4. Foto lokasi usaha (opsional)<br><br>SKU berlaku untuk usaha mikro dan kecil yang berdomisili di wilayah Desa Sukamaju.',
                'is_quick_chip' => true,
                'order_num' => 5,
                'is_active' => true,
            ],
            [
                'question_label' => 'Alur Pengajuan Surat',
                'keywords' => 'alur,cara,langkah,pengajuan,proses,prosedur,bagaimana,gimana,buat surat,ajukan',
                'reply' => '<strong>Alur Pengajuan Surat Online:</strong><br><br>1. <strong>Login</strong> ke akun warga di portal ini<br>2. Klik tombol <strong>Ajukan Surat Baru</strong> di Dashboard<br>3. Pilih <strong>jenis surat</strong> yang dibutuhkan<br>4. Isi formulir dan unggah <strong>dokumen pendukung</strong> (KTP, KK, dll.)<br>5. Klik <strong>Kirim Pengajuan</strong><br>6. Tunggu verifikasi oleh petugas desa (1–3 hari kerja)<br>7. Setelah status <strong>Siap Diambil</strong>, datang ke loket desa dengan dokumen asli<br><br>Anda bisa memantau status pengajuan di halaman <strong>Riwayat Pengajuan</strong>.',
                'is_quick_chip' => true,
                'order_num' => 6,
                'is_active' => true,
            ],
            [
                'question_label' => 'Pengambilan Surat',
                'keywords' => 'ambil,pengambilan,selesai,siap,kapan jadi,berapa lama,lama proses',
                'reply' => '<strong>Info Pengambilan Surat:</strong><br><br>Setelah pengajuan Anda berstatus <strong>Siap Diambil</strong>, silakan datang ke loket Kantor Desa Sukamaju dengan membawa:<br><br>1. <strong>KTP asli</strong><br>2. <strong>Kartu Keluarga asli</strong><br>3. Dokumen pendukung lain sesuai jenis surat<br><br>Estimasi proses: <strong>1–3 hari kerja</strong> setelah pengajuan diterima.<br>Anda akan menerima notifikasi email saat surat sudah siap.',
                'is_quick_chip' => false,
                'order_num' => 7,
                'is_active' => true,
            ],
            [
                'question_label' => 'Cara Daftar Akun',
                'keywords' => 'daftar,registrasi,register,buat akun,akun baru,belum punya akun,sign up',
                'reply' => '<strong>Cara Daftar Akun Warga:</strong><br><br>1. Klik <strong>Daftar Akun Baru</strong> di halaman Login<br>2. Isi data: Nama, NIK (16 digit), No. WhatsApp, Email, dan Kata Sandi<br>3. Klik <strong>Kirim Kode OTP</strong><br>4. Masukkan kode OTP 6 digit yang dikirim ke email Anda<br>5. Selesai! Akun Anda siap digunakan.<br><br>Pastikan NIK sesuai dengan KTP dan email aktif untuk menerima notifikasi.',
                'is_quick_chip' => false,
                'order_num' => 8,
                'is_active' => true,
            ],
            [
                'question_label' => 'Lupa Password',
                'keywords' => 'lupa,password,sandi,kata sandi,reset,ganti password,tidak bisa login',
                'reply' => '<strong>Cara Reset Password:</strong><br><br>1. Klik <strong>Lupa Sandi?</strong> di halaman Login<br>2. Masukkan NIK atau Email yang terdaftar<br>3. Kode OTP akan dikirim ke email Anda<br>4. Masukkan kode OTP dan buat kata sandi baru<br><br>Kata sandi baru minimal 6 karakter dan wajib memiliki huruf besar (A-Z).',
                'is_quick_chip' => false,
                'order_num' => 9,
                'is_active' => true,
            ],
            [
                'question_label' => 'Kontak Desa',
                'keywords' => 'kontak,hubungi,telepon,telp,hp,whatsapp,wa,email desa,tanya,bantuan',
                'reply' => '<strong>Kontak Kantor Desa Sukamaju:</strong><br><br>WhatsApp: <strong>0812-XXXX-XXXX</strong><br>Email: <strong>desasukamajukeren@gmail.com</strong><br><br>Atau gunakan fitur <strong>Live Chat</strong> di chatbot ini untuk berbicara langsung dengan petugas loket pada jam kerja.',
                'is_quick_chip' => false,
                'order_num' => 10,
                'is_active' => true,
            ],
            [
                'question_label' => 'Syarat Surat Pindah',
                'keywords' => 'pindah,pindah domisili,pindah alamat,mutasi,surat pindah',
                'reply' => '<strong>Syarat Pengajuan Surat Keterangan Pindah:</strong><br><br>1. Fotokopi KTP semua anggota keluarga yang pindah<br>2. Fotokopi Kartu Keluarga (KK)<br>3. Surat pengantar dari RT/RW<br>4. Alamat tujuan pindah yang lengkap<br><br>Surat pindah akan diproses dan perlu ditindaklanjuti di Disdukcapil Kabupaten.',
                'is_quick_chip' => false,
                'order_num' => 11,
                'is_active' => true,
            ],
            [
                'question_label' => 'Syarat Pengantar KTP',
                'keywords' => 'ktp,pengantar ktp,buat ktp,perpanjang ktp,ktp baru,e-ktp',
                'reply' => '<strong>Syarat Surat Pengantar Pembuatan KTP/e-KTP:</strong><br><br>1. Fotokopi Kartu Keluarga (KK)<br>2. Fotokopi Akta Kelahiran<br>3. Surat pengantar dari RT/RW<br>4. Pas foto 3x4 dengan latar biru (3 lembar)<br><br>Setelah surat pengantar diterbitkan, lanjutkan proses di kantor Disdukcapil Kabupaten Bogor.',
                'is_quick_chip' => false,
                'order_num' => 12,
                'is_active' => true,
            ],
        ];

        foreach ($faqs as $faq) {
            ChatbotFaq::updateOrCreate(
                ['question_label' => $faq['question_label']],
                $faq
            );
        }
    }
}
