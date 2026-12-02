<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Pendaftaran Permohonan Surat — Desa Sukamaju</title>
</head>
<body style="margin:0;padding:0;background-color:#f1f5f9;font-family:'Segoe UI',-apple-system,BlinkMacSystemFont,Roboto,Helvetica,Arial,sans-serif;-webkit-font-smoothing:antialiased;">

    @php
        $logoSrc = (isset($message) && method_exists($message, 'embed') && file_exists(public_path('images/logo.png')))
            ? $message->embed(public_path('images/logo.png'))
            : asset('images/logo.png');

        $subParam = $submission->id ?? ($submission->registration_id ?? 1);
        $detailUrl = route('citizen.submissions.show', ['submission' => $subParam]);

        $tanggalFormat = $submission->created_at
            ? \Carbon\Carbon::parse($submission->created_at)->translatedFormat('d F Y, H:i') . ' WIB'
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
                <table role="presentation" style="width:100%;max-width:620px;border-collapse:collapse;background:#ffffff;border-radius:20px;overflow:hidden;box-shadow:0 10px 25px rgba(0,0,0,0.06);border:1px solid #e2e8f0;">

                    <!-- ================= HEADER PERSIS SEPERTI DI WEB ================= -->
                    <tr>
                        <td style="background:linear-gradient(135deg,#064e3b 0%,#047857 55%,#065f46 100%);padding:24px 28px;text-align:left;border-bottom:3px solid #10b981;">
                            <table role="presentation" style="width:100%;border-collapse:collapse;">
                                <tr>
                                    <td style="width:52px;vertical-align:middle;padding-right:16px;">
                                        <img src="{{ $logoSrc }}" alt="Logo Desa Sukamaju" style="width:46px;height:56px;object-fit:contain;display:block;">
                                    </td>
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

                    <!-- ================= KONTEN UTAMA ================= -->
                    <tr>
                        <td style="padding:28px 28px 20px;">
                            <div style="background:#f0fdf4;border:1.5px solid #bbf7d0;border-radius:14px;padding:16px 18px;margin-bottom:24px;">
                                <table role="presentation" style="width:100%;border-collapse:collapse;">
                                    <tr>
                                        <td style="width:36px;vertical-align:top;padding-right:12px;">
                                            <div style="width:34px;height:34px;background:#059669;color:#ffffff;border-radius:10px;text-align:center;line-height:34px;font-size:18px;font-weight:bold;">
                                                ✓
                                            </div>
                                        </td>
                                        <td style="vertical-align:middle;">
                                            <h2 style="margin:0;color:#065f46;font-size:15px;font-weight:800;letter-spacing:-0.2px;">
                                                Permohonan Surat Berhasil Dikirim
                                            </h2>
                                            <p style="margin:4px 0 0;color:#047857;font-size:12px;line-height:1.5;">
                                                Berkas Anda telah masuk antrean sistem dan sedang menunggu proses verifikasi oleh Operator Pelayanan Desa.
                                            </p>
                                        </td>
                                    </tr>
                                </table>
                            </div>

                            <p style="margin:0 0 16px;color:#334155;font-size:14px;line-height:1.6;">
                                Yth. <strong>Bapak/Ibu {{ $submission->name }}</strong>,
                            </p>
                            <p style="margin:0 0 20px;color:#475569;font-size:13px;line-height:1.6;">
                                Terima kasih telah menggunakan layanan digital Desa Sukamaju. Permohonan Anda telah tercatat pada sistem kami dengan rincian sebagai berikut:
                            </p>

                            <!-- ================= RINGKASAN DATA PENDAFTARAN ================= -->
                            <div style="background:#f8fafc;border:1.5px solid #e2e8f0;border-radius:12px;padding:18px 20px;margin-bottom:22px;">
                                <table role="presentation" style="width:100%;border-collapse:collapse;font-size:12.5px;color:#1e293b;line-height:1.65;">
                                    <tr>
                                        <td style="width:140px;color:#64748b;padding:4px 0;">No. Registrasi (ID)</td>
                                        <td style="width:12px;padding:4px 0;">:</td>
                                        <td style="font-family:monospace;font-weight:800;color:#065f46;padding:4px 0;">{{ $submission->registration_id }}</td>
                                    </tr>
                                    <tr>
                                        <td style="color:#64748b;padding:4px 0;">Jenis Layanan</td>
                                        <td style="padding:4px 0;">:</td>
                                        <td style="font-weight:bold;color:#0f172a;padding:4px 0;">{{ $submission->letter_type }}</td>
                                    </tr>
                                    <tr>
                                        <td style="color:#64748b;padding:4px 0;">Nama Pemohon</td>
                                        <td style="padding:4px 0;">:</td>
                                        <td style="font-weight:600;padding:4px 0;">{{ $submission->name }}</td>
                                    </tr>
                                    <tr>
                                        <td style="color:#64748b;padding:4px 0;">NIK Pemohon</td>
                                        <td style="padding:4px 0;">:</td>
                                        <td style="font-family:monospace;padding:4px 0;">{{ $submission->nik }}</td>
                                    </tr>
                                    <tr>
                                        <td style="color:#64748b;padding:4px 0;">Waktu Pengajuan</td>
                                        <td style="padding:4px 0;">:</td>
                                        <td style="padding:4px 0;">{{ $tanggalFormat }}</td>
                                    </tr>
                                    <tr>
                                        <td style="color:#64748b;padding:4px 0;">Status Saat Ini</td>
                                        <td style="padding:4px 0;">:</td>
                                        <td style="padding:4px 0;">
                                            <span style="display:inline-block;background:#fef3c7;color:#92400e;font-size:10.5px;font-weight:800;padding:2px 8px;border-radius:6px;border:1px solid #fde68a;">
                                                Menunggu Verifikasi Operator
                                            </span>
                                        </td>
                                    </tr>
                                </table>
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
                                                    *Setelah surat selesai diverifikasi, bawalah Formulir F-1.21 beserta berkas fisik di atas ke Kantor Kecamatan Cibungbulang / Disdukcapil.
                                                </p>
                                            @elseif($isDomisili)
                                                <h4 style="margin:0 0 8px;font-size:12.5px;font-weight:800;color:#92400e;line-height:1.4;">
                                                    ⚠️ Ketentuan Wajib Dokumen Fisik Surat Keterangan Domisili:
                                                </h4>
                                                <ul style="margin:0;padding-left:18px;font-size:11.5px;color:#78350f;line-height:1.65;">
                                                    <li style="margin-bottom:4px;">Wajib membawa / menyimpan <strong>Kartu Keluarga (KK) Asli atau Fotokopi</strong>.</li>
                                                    <li style="margin-bottom:4px;">Wajib membawa <strong>KTP Elektronik Asli</strong> pemohon untuk verifikasi keabsahan identitas.</li>
                                                    <li>Wajib membawa / menyimpan <strong>Surat Pengantar Asli dari Ketua RT / RW</strong> setempat (bertanda tangan &amp; berstempel basah).</li>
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

                            <!-- ================= TOMBOL AKSI UTAMA ================= -->
                            <div style="text-align:center;margin-bottom:24px;">
                                <a href="{{ $detailUrl }}" target="_blank"
                                   style="display:inline-block;background:#059669;color:#ffffff;font-size:13.5px;font-weight:800;text-decoration:none;padding:13px 26px;border-radius:12px;box-shadow:0 4px 12px rgba(5,150,105,0.25);">
                                    🔍 Pantau Progres Berkas Anda
                                </a>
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
