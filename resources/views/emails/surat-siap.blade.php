<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Digital Resmi Anda — Desa Sukamaju</title>
</head>
<body style="margin:0;padding:0;background-color:#f1f5f9;font-family:'Segoe UI',-apple-system,BlinkMacSystemFont,Roboto,Helvetica,Arial,sans-serif;-webkit-font-smoothing:antialiased;">

    @php
        $logoSrc = (isset($message) && method_exists($message, 'embed') && file_exists(public_path('images/logo.png')))
            ? $message->embed(public_path('images/logo.png'))
            : asset('images/logo.png');

        $verifyUrl = route('surat.verify', $submission->registration_id);
        $downloadUrl = route('surat.verify.download', $submission->registration_id);

        $penandatanganRaw = strtolower(trim($submission->penandatangan ?? ''));
        if ($penandatanganRaw === 'kepala desa' || empty($penandatanganRaw)) {
            $namaPejabat = 'Hj. CUCUM RATNA SUMINAR, S.IP., M.H.';
            $jabatanPejabat = 'Kepala Desa Sukamaju';
        } else {
            $namaPejabat = 'ZULFI IRFANI';
            $jabatanPejabat = 'Sekretaris Desa Sukamaju a/n Kepala Desa';
        }

        $tanggalFormat = $submission->tanggal_surat
            ? \Carbon\Carbon::parse($submission->tanggal_surat)->translatedFormat('d F Y')
            : now()->translatedFormat('d F Y');

        $ltLower = strtolower($submission->letter_type ?? '');
        $isKtp = str_contains($ltLower, 'ktp');
        $isSku = str_contains($ltLower, 'usaha') || str_contains($ltLower, 'sku');
        $isSktm = str_contains($ltLower, 'tidak mampu') || str_contains($ltLower, 'sktm');
        $isDomisili = str_contains($ltLower, 'domisili');
    @endphp

    <table role="presentation" style="width:100%;border-collapse:collapse;background-color:#f1f5f9;">
        <tr>
            <td align="center" style="padding:24px 12px;">

                <!-- Container Utama -->
                <table role="presentation" style="width:100%;max-width:640px;border-collapse:collapse;background:#ffffff;border-radius:20px;overflow:hidden;box-shadow:0 10px 25px rgba(0,0,0,0.06);border:1px solid #e2e8f0;">

                    <!-- ================= HEADER PERSIS SEPERTI DI WEB ================= -->
                    <tr>
                        <td style="background:linear-gradient(135deg,#064e3b 0%,#047857 55%,#065f46 100%);padding:24px 28px;text-align:left;border-bottom:3px solid #10b981;">
                            <table role="presentation" style="width:100%;border-collapse:collapse;">
                                <tr>
                                    <!-- Logo Web -->
                                    <td style="width:52px;vertical-align:middle;padding-right:16px;">
                                        <img src="{{ $logoSrc }}" alt="Logo Kabupaten Bogor - Desa Sukamaju" style="width:46px;height:56px;object-fit:contain;display:block;">
                                    </td>
                                    <!-- Brand Teks Persis Navbar Web -->
                                    <td style="vertical-align:middle;">
                                        <div style="display:inline-block;margin-bottom:2px;">
                                            <span style="color:#ffffff;font-size:17px;font-weight:900;letter-spacing:0.5px;line-height:1;display:inline-block;vertical-align:middle;">DESA SUKAMAJU</span>
                                            <span style="display:inline-block;vertical-align:middle;margin-left:6px;background:#fef3c7;color:#92400e;font-size:9.5px;font-weight:900;padding:2px 6px;border-radius:4px;border:1px solid #fde68a;line-height:1;">RESMI</span>
                                        </div>
                                        <div style="color:#d1fae5;font-size:11.5px;font-weight:600;margin-top:2px;">
                                            Kec. Cibungbulang &bull; Kab. Bogor
                                        </div>
                                        <div style="color:#a7f3d0;font-size:10.5px;font-weight:500;margin-top:2px;letter-spacing:0.2px;">
                                            Pemerintah Kabupaten Bogor &bull; Portal Pelayanan Digital Warga
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- ================= PEMBERITAHUAN UTAMA ================= -->
                    <tr>
                        <td style="padding:28px 28px 20px;">
                            <div style="background:#ecfdf5;border:1.5px solid #a7f3d0;border-radius:14px;padding:16px 18px;margin-bottom:24px;">
                                <table role="presentation" style="width:100%;border-collapse:collapse;">
                                    <tr>
                                        <td style="width:36px;vertical-align:top;padding-right:12px;">
                                            <div style="width:34px;height:34px;background:#059669;color:#ffffff;border-radius:10px;text-align:center;line-height:34px;font-size:18px;font-weight:bold;">
                                                ✓
                                            </div>
                                        </td>
                                        <td style="vertical-align:middle;">
                                            <h2 style="margin:0;color:#065f46;font-size:15px;font-weight:800;letter-spacing:-0.2px;">
                                                Surat Digital Anda Telah Terbit &amp; Sah Digunakan!
                                            </h2>
                                            <p style="margin:4px 0 0;color:#047857;font-size:12px;line-height:1.5;">
                                                Dokumen resmi telah ditandatangani secara elektronik dengan <strong>QR Code Keabsahan Digital</strong>. Anda <strong>tidak perlu datang ke loket kantor desa</strong>.
                                            </p>
                                        </td>
                                    </tr>
                                </table>
                            </div>

                            <p style="margin:0 0 16px;color:#334155;font-size:14px;line-height:1.6;">
                                Yth. <strong>Bapak/Ibu {{ $submission->name }}</strong>,
                            </p>
                            <p style="margin:0 0 20px;color:#475569;font-size:13.5px;line-height:1.6;">
                                Permohonan surat Anda melalui Portal Desa Sukamaju telah selesai diverifikasi oleh petugas dan disahkan secara resmi oleh Kepala Desa Sukamaju. Berikut adalah salinan dokumen surat digital Anda:
                            </p>

                            <!-- ================= LEMBAR SURAT RESMI DI DALAM EMAIL ================= -->
                            <div style="background:#ffffff;border:2px solid #cbd5e1;border-radius:12px;padding:24px 22px;margin-bottom:24px;box-shadow:0 3px 10px rgba(0,0,0,0.04);position:relative;">

                                <!-- KOP SURAT RESMI -->
                                <table role="presentation" style="width:100%;border-collapse:collapse;margin-bottom:12px;">
                                    <tr>
                                        <td style="width:65px;vertical-align:middle;text-align:center;padding-right:12px;">
                                            <img src="{{ $logoSrc }}" alt="Logo Kabupaten Bogor" style="width:55px;height:auto;max-height:68px;object-fit:contain;display:block;margin:0 auto;">
                                        </td>
                                        <td style="text-align:center;vertical-align:middle;">
                                            <h4 style="margin:0;font-size:13px;font-weight:bold;color:#000000;text-transform:uppercase;letter-spacing:0.5px;line-height:1.3;">PEMERINTAH KABUPATEN BOGOR</h4>
                                            <h4 style="margin:0;font-size:13px;font-weight:bold;color:#000000;text-transform:uppercase;letter-spacing:0.5px;line-height:1.3;">KECAMATAN CIBUNGBULANG</h4>
                                            <h3 style="margin:2px 0 0;font-size:15px;font-weight:900;color:#000000;text-transform:uppercase;letter-spacing:0.8px;line-height:1.3;">PEMERINTAH DESA SUKAMAJU</h3>
                                            <p style="margin:3px 0 0;font-size:9.5px;color:#333333;line-height:1.35;">
                                                Alamat: Jl. KH. Abdul Hamid KM 04 Desa Sukamaju Kec. Cibungbulang Kab. Bogor 16630<br>
                                                Email: pemdes@sukamaju.desa.id &bull; Website: www.sukamaju.desa.id
                                            </p>
                                        </td>
                                    </tr>
                                </table>

                                <!-- GARIS KOP GANDA (TEBAL + TIPIS) -->
                                <div style="border-top:3px solid #000000;margin-bottom:2px;"></div>
                                <div style="border-top:1px solid #000000;margin-bottom:18px;"></div>

                                <!-- JUDUL & NOMOR SURAT -->
                                <div style="text-align:center;margin-bottom:18px;">
                                    <h2 style="margin:0;font-size:14.5px;font-weight:900;color:#000000;text-decoration:underline;text-transform:uppercase;letter-spacing:0.6px;">
                                        {{ strtoupper($submission->letter_type) }}
                                    </h2>
                                    <p style="margin:4px 0 0;font-size:11.5px;font-family:monospace;font-weight:bold;color:#1e293b;">
                                        Nomor: {{ $submission->nomor_surat ?: '-' }}
                                    </p>
                                </div>

                                <!-- KALIMAT PEMBUKA -->
                                <p style="margin:0 0 12px;font-size:11.5px;color:#0f172a;line-height:1.6;text-align:justify;">
                                    Yang bertanda tangan di bawah ini Kepala Desa Sukamaju, Kecamatan Cibungbulang, Kabupaten Bogor, menerangkan dengan sebenarnya bahwa:
                                </p>

                                <!-- TABEL DATA PEMOHON -->
                                <table role="presentation" style="width:100%;border-collapse:collapse;margin-bottom:14px;font-size:11.5px;line-height:1.65;color:#0f172a;">
                                    <tr>
                                        <td style="width:140px;padding:3px 0;vertical-align:top;color:#475569;">Nama Lengkap</td>
                                        <td style="width:12px;padding:3px 0;vertical-align:top;">:</td>
                                        <td style="padding:3px 0;vertical-align:top;font-weight:bold;color:#000000;">{{ $submission->name }}</td>
                                    </tr>
                                    <tr>
                                        <td style="padding:3px 0;vertical-align:top;color:#475569;">NIK</td>
                                        <td style="padding:3px 0;vertical-align:top;">:</td>
                                        <td style="padding:3px 0;vertical-align:top;font-family:monospace;font-weight:bold;">{{ $submission->nik }}</td>
                                    </tr>
                                    @if($submission->no_kk)
                                    <tr>
                                        <td style="padding:3px 0;vertical-align:top;color:#475569;">No. Kartu Keluarga</td>
                                        <td style="padding:3px 0;vertical-align:top;">:</td>
                                        <td style="padding:3px 0;vertical-align:top;font-family:monospace;">{{ $submission->no_kk }}</td>
                                    </tr>
                                    @endif
                                    @if($submission->birth_place_date)
                                    <tr>
                                        <td style="padding:3px 0;vertical-align:top;color:#475569;">Tempat, Tgl Lahir</td>
                                        <td style="padding:3px 0;vertical-align:top;">:</td>
                                        <td style="padding:3px 0;vertical-align:top;">{{ $submission->birth_place_date }}</td>
                                    </tr>
                                    @endif
                                    @if($submission->gender)
                                    <tr>
                                        <td style="padding:3px 0;vertical-align:top;color:#475569;">Jenis Kelamin</td>
                                        <td style="padding:3px 0;vertical-align:top;">:</td>
                                        <td style="padding:3px 0;vertical-align:top;">{{ $submission->gender }}</td>
                                    </tr>
                                    @endif
                                    <tr>
                                        <td style="padding:3px 0;vertical-align:top;color:#475569;">Warga Negara / Agama</td>
                                        <td style="padding:3px 0;vertical-align:top;">:</td>
                                        <td style="padding:3px 0;vertical-align:top;">{{ $submission->warga_negara ?: 'WNI' }} / {{ $submission->agama ?: 'Islam' }}</td>
                                    </tr>
                                    <tr>
                                        <td style="padding:3px 0;vertical-align:top;color:#475569;">Alamat Domisili</td>
                                        <td style="padding:3px 0;vertical-align:top;">:</td>
                                        <td style="padding:3px 0;vertical-align:top;">{{ $submission->alamat }}</td>
                                    </tr>
                                    <tr>
                                        <td style="padding:3px 0;vertical-align:top;color:#475569;">Keperluan</td>
                                        <td style="padding:3px 0;vertical-align:top;">:</td>
                                        <td style="padding:3px 0;vertical-align:top;font-weight:600;color:#065f46;">{{ $submission->purpose }}</td>
                                    </tr>

                                    {{-- Khusus SKU --}}
                                    @if($submission->jenis_usaha)
                                    <tr>
                                        <td style="padding:3px 0;vertical-align:top;color:#475569;">Nama / Jenis Usaha</td>
                                        <td style="padding:3px 0;vertical-align:top;">:</td>
                                        <td style="padding:3px 0;vertical-align:top;font-weight:bold;">{{ $submission->jenis_usaha }}</td>
                                    </tr>
                                    @endif
                                    @if($submission->lokasi_usaha)
                                    <tr>
                                        <td style="padding:3px 0;vertical-align:top;color:#475569;">Lokasi Usaha</td>
                                        <td style="padding:3px 0;vertical-align:top;">:</td>
                                        <td style="padding:3px 0;vertical-align:top;">{{ $submission->lokasi_usaha }}</td>
                                    </tr>
                                    @endif
                                </table>

                                <!-- KALIMAT PENUTUP -->
                                <p style="margin:0 0 20px;font-size:11.5px;color:#0f172a;line-height:1.6;text-align:justify;">
                                    Demikian surat keterangan ini kami buat dengan sebenarnya, untuk dapat dipergunakan sebagaimana mestinya.
                                </p>

                                <!-- BLOK PENGESAHAN ELEKTRONIK & TTD KEPALA DESA -->
                                <table role="presentation" style="width:100%;border-collapse:collapse;margin-top:10px;">
                                    <tr>
                                        <td style="width:45%;vertical-align:top;">
                                            <!-- QR CODE KEABSAHAN RESMI -->
                                            <div style="display:inline-block;border:1.5px solid #059669;background:#f0fdf4;border-radius:10px;padding:8px 10px;text-align:center;">
                                                <div style="font-size:9px;font-weight:800;color:#065f46;text-transform:uppercase;margin-bottom:5px;letter-spacing:0.3px;">
                                                    QR Keabsahan Dokumen
                                                </div>
                                                <div style="display:inline-block;padding:2px;background:#ffffff;border-radius:6px;border:1px solid #a7f3d0;">
                                                    {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size(70)->margin(0)->generate($verifyUrl) !!}
                                                </div>
                                                <div style="font-size:8px;color:#047857;margin-top:4px;font-weight:600;">
                                                    Scan untuk verifikasi resmi
                                                </div>
                                            </div>
                                        </td>
                                        <td style="width:55%;text-align:center;vertical-align:top;">
                                            <p style="margin:0 0 4px;font-size:11px;color:#334155;">
                                                Sukamaju, {{ $tanggalFormat }}
                                            </p>
                                            <p style="margin:0 0 10px;font-size:11px;font-weight:bold;color:#000000;">
                                                {{ $jabatanPejabat }}
                                            </p>

                                            <!-- Badge Tanda Tangan Elektronik -->
                                            <div style="display:inline-block;border:1.5px dashed #059669;background:#f0fdf4;border-radius:8px;padding:6px 14px;margin:6px auto;">
                                                <span style="font-size:9.5px;color:#065f46;font-weight:bold;display:block;">
                                                    ✓ Ditandatangani Secara Elektronik
                                                </span>
                                                <span style="font-size:8px;color:#047857;display:block;margin-top:2px;">
                                                    Sistem Digital Pemdes Sukamaju
                                                </span>
                                            </div>

                                            <p style="margin:10px 0 0;font-size:12px;font-weight:bold;color:#000000;text-decoration:underline;">
                                                {{ $namaPejabat }}
                                            </p>
                                        </td>
                                    </tr>
                                </table>

                            </div>

                            <!-- ================= TOMBOL AKSI UTAMA ================= -->
                            <div style="text-align:center;margin-bottom:24px;">
                                <a href="{{ $downloadUrl }}" target="_blank"
                                   style="display:inline-block;background:#059669;color:#ffffff;font-size:14px;font-weight:800;text-decoration:none;padding:14px 28px;border-radius:12px;box-shadow:0 4px 12px rgba(5,150,105,0.3);margin:4px 6px;">
                                    📄 Unduh / Cetak Surat Versi Lengkap (PDF)
                                </a>
                                <a href="{{ $verifyUrl }}" target="_blank"
                                   style="display:inline-block;background:#f8fafc;color:#334155;font-size:13px;font-weight:700;text-decoration:none;padding:14px 22px;border-radius:12px;border:1.5px solid #cbd5e1;margin:4px 6px;">
                                    🔍 Cek Validitas Online
                                </a>
                            </div>

                            <!-- ================= KETENTUAN WAJIB DOKUMEN FISIK ================= -->
                            <div style="background:#fffbeb;border:1.5px solid #fde68a;border-left:5px solid #f59e0b;border-radius:12px;padding:16px 18px;margin-bottom:22px;text-align:left;">
                                <table role="presentation" style="width:100%;border-collapse:collapse;">
                                    <tr>
                                        <td>
                                            @if($isKtp)
                                                <h4 style="margin:0 0 8px;font-size:12.5px;font-weight:800;color:#92400e;line-height:1.4;">
                                                    ⚠️ Ketentuan Wajib Dokumen Fisik Pengurusan KTP:
                                                </h4>
                                                <ul style="margin:0;padding-left:18px;font-size:11.5px;color:#78350f;line-height:1.65;">
                                                    <li style="margin-bottom:4px;">Wajib membawa <strong>Kartu Keluarga (KK) Asli atau Fotokopi</strong>.</li>
                                                    <li style="margin-bottom:4px;">Wajib membawa <strong>Pas Foto Fisik 2×3</strong> (untuk ditempelkan sendiri pada kolom foto Formulir F-1.21).</li>
                                                    <li>Wajib membawa <strong>KTP Elektronik Lama</strong> (khusus pilihan Perpanjangan atau Pergantian data/rusak).</li>
                                                </ul>
                                                <p style="margin:8px 0 0;font-size:10.5px;color:#b45309;font-style:italic;">
                                                    *Bawalah Formulir F-1.21 ini beserta berkas fisik di atas saat datang ke Kantor Kecamatan Cibungbulang / Disdukcapil.
                                                </p>
                                            @elseif($isDomisili)
                                                <h4 style="margin:0 0 8px;font-size:12.5px;font-weight:800;color:#92400e;line-height:1.4;">
                                                    ⚠️ Ketentuan Wajib Dokumen Fisik Surat Keterangan Domisili:
                                                </h4>
                                                <ul style="margin:0;padding-left:18px;font-size:11.5px;color:#78350f;line-height:1.65;">
                                                    <li style="margin-bottom:4px;">Wajib membawa / menyimpan <strong>Kartu Keluarga (KK) Asli atau Fotokopi</strong>.</li>
                                                    <li style="margin-bottom:4px;">Wajib membawa <strong>KTP Elektronik Asli</strong> pemohon untuk verifikasi keabsahan identitas.</li>
                                                    <li>Wajib membawa / menyimpan <strong>Surat Pengantar Asli dari Ketua RT / RW</strong> setempat (bertanda tangan & berstempel basah).</li>
                                                </ul>
                                                <p style="margin:8px 0 0;font-size:10.5px;color:#b45309;font-style:italic;">
                                                    *Dokumen fisik asli wajib disimpan dan dapat ditunjukkan sewaktu-waktu apabila diminta oleh pihak berwenang / instansi tujuan.
                                                </p>
                                            @elseif($isSku)
                                                <h4 style="margin:0 0 8px;font-size:12.5px;font-weight:800;color:#92400e;line-height:1.4;">
                                                    ⚠️ Ketentuan Wajib Dokumen Fisik Surat Keterangan Usaha (SKU):
                                                </h4>
                                                <ul style="margin:0;padding-left:18px;font-size:11.5px;color:#78350f;line-height:1.65;">
                                                    <li style="margin-bottom:4px;">Wajib membawa / menyimpan <strong>Kartu Keluarga (KK) Asli atau Fotokopi</strong>.</li>
                                                    <li style="margin-bottom:4px;">Wajib membawa <strong>KTP Elektronik Asli</strong> pemilik usaha.</li>
                                                    <li style="margin-bottom:4px;">Wajib membawa <strong>Surat Pengantar RT / RW</strong> yang menerangkan keberadaan kegiatan usaha aktif di lingkungan setempat.</li>
                                                    <li>Menyimpan <strong>bukti / foto fisik tempat atau kegiatan usaha</strong> (sebagai kelengkapan verifikasi lapangan jika diperlukan pihak perbankan/instansi).</li>
                                                </ul>
                                                <p style="margin:8px 0 0;font-size:10.5px;color:#b45309;font-style:italic;">
                                                    *Dokumen fisik asli wajib disimpan untuk keperluan kelengkapan pengajuan bantuan UMKM, perbankan, atau legalitas usaha.
                                                </p>
                                            @elseif($isSktm)
                                                <h4 style="margin:0 0 8px;font-size:12.5px;font-weight:800;color:#92400e;line-height:1.4;">
                                                    ⚠️ Ketentuan Wajib Dokumen Fisik Surat Keterangan Tidak Mampu (SKTM):
                                                </h4>
                                                <ul style="margin:0;padding-left:18px;font-size:11.5px;color:#78350f;line-height:1.65;">
                                                    <li style="margin-bottom:4px;">Wajib membawa <strong>Kartu Keluarga (KK) Asli dan Fotokopi</strong>.</li>
                                                    <li style="margin-bottom:4px;">Wajib membawa <strong>KTP Elektronik Asli</strong> pemohon / kepala keluarga.</li>
                                                    <li style="margin-bottom:4px;">Wajib membawa <strong>Surat Pengantar Asli RT / RW</strong> yang mencantumkan keterangan tidak mampu / peruntukan permohonan.</li>
                                                    <li>Membawa <strong>Kartu Perlindungan Sosial / Kesehatan</strong> (seperti KIS / BPJS PBI / PKH / KKS) apabila telah terdaftar memiliki.</li>
                                                </ul>
                                                <p style="margin:8px 0 0;font-size:10.5px;color:#b45309;font-style:italic;">
                                                    *Lampirkan dokumen fisik ini bersama Surat Keterangan Tidak Mampu saat mengajukan ke pihak sekolah/kampus, rumah sakit, atau Dinas Sosial.
                                                </p>
                                            @else
                                                <h4 style="margin:0 0 8px;font-size:12.5px;font-weight:800;color:#92400e;line-height:1.4;">
                                                    ⚠️ Ketentuan Wajib Dokumen Fisik:
                                                </h4>
                                                <ul style="margin:0;padding-left:18px;font-size:11.5px;color:#78350f;line-height:1.65;">
                                                    <li style="margin-bottom:4px;">Wajib membawa <strong>Kartu Keluarga (KK) Asli atau Fotokopi</strong>.</li>
                                                    <li style="margin-bottom:4px;">Wajib membawa <strong>KTP Elektronik Asli</strong> pemohon.</li>
                                                    <li>Wajib membawa <strong>Surat Pengantar RT / RW</strong> setempat apabila diminta oleh pihak instansi pemeriksa.</li>
                                                </ul>
                                            @endif
                                        </td>
                                    </tr>
                                </table>
                            </div>

                            <!-- ================= KEBIJAKAN TANPA PERLU KE LOKET ================= -->
                            <div style="background:#f8fafc;border-left:4px solid #10b981;border-radius:8px;padding:14px 16px;margin-bottom:20px;">
                                <h4 style="margin:0 0 4px;font-size:12px;font-weight:bold;color:#0f172a;">
                                    💡 Keabsahan Hukum Dokumen Digital
                                </h4>
                                <p style="margin:0;font-size:11.5px;color:#475569;line-height:1.55;">
                                    Surat ini adalah dokumen digital resmi Pemerintah Desa Sukamaju yang Sah.
                                </p>
                            </div>

                            <p style="margin:0;color:#94a3b8;font-size:11px;line-height:1.5;text-align:center;font-style:italic;">
                                *Email ini dikirim secara otomatis oleh Sistem Pelayanan Digital Pemerintah Desa Sukamaju. Mohon tidak membalas email ini.
                            </p>

                        </td>
                    </tr>

                    <!-- ================= FOOTER ================= -->
                    <tr>
                        <td style="background:#0f172a;padding:20px 28px;text-align:center;border-top:1px solid #1e293b;">
                            <p style="margin:0;color:#f8fafc;font-size:11.5px;font-weight:bold;">
                                Pemerintah Desa Sukamaju — Kecamatan Cibungbulang, Kabupaten Bogor
                            </p>
                            <p style="margin:4px 0 0;color:#94a3b8;font-size:10.5px;">
                                &copy; {{ date('Y') }} Sistem Informasi Pelayanan Administrasi Digital Terpadu
                            </p>
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>
</html>
