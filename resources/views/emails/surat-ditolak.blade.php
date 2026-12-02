<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemberitahuan Perbaikan Berkas — Desa Sukamaju</title>
</head>
<body style="margin:0;padding:0;background-color:#f1f5f9;font-family:'Segoe UI',-apple-system,BlinkMacSystemFont,Roboto,Helvetica,Arial,sans-serif;-webkit-font-smoothing:antialiased;">

    @php
        $logoSrc = (isset($message) && method_exists($message, 'embed') && file_exists(public_path('images/logo.png')))
            ? $message->embed(public_path('images/logo.png'))
            : asset('images/logo.png');

        $trackingUrl = url('/portal#pelacakan-berkas');
        $citizenPortalUrl = url('/layanan-surat');

        $tanggalFormat = $submission->created_at
            ? \Carbon\Carbon::parse($submission->created_at)->translatedFormat('d F Y, H:i') . ' WIB'
            : now()->translatedFormat('d F Y');
    @endphp

    <table role="presentation" style="width:100%;border-collapse:collapse;background-color:#f1f5f9;">
        <tr>
            <td align="center" style="padding:24px 12px;">

                <!-- Container Utama -->
                <table role="presentation" style="width:100%;max-width:620px;border-collapse:collapse;background:#ffffff;border-radius:20px;overflow:hidden;box-shadow:0 10px 25px rgba(0,0,0,0.06);border:1px solid #e2e8f0;">

                    <!-- ================= HEADER PERSIS SEPERTI DI WEB ================= -->
                    <tr>
                        <td style="background:linear-gradient(135deg,#064e3b 0%,#047857 55%,#065f46 100%);padding:24px 28px;text-align:left;border-bottom:3px solid #e11d48;">
                            <table role="presentation" style="width:100%;border-collapse:collapse;">
                                <tr>
                                    <!-- Logo Web -->
                                    <td style="width:52px;vertical-align:middle;padding-right:16px;">
                                        <img src="{{ $logoSrc }}" alt="Logo Desa Sukamaju" style="width:46px;height:56px;object-fit:contain;display:block;">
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

                    <!-- ================= PEMBERITAHUAN PENOLAKAN / PERBAIKAN ================= -->
                    <tr>
                        <td style="padding:28px 28px 20px;">
                            
                            <!-- Banner Status Penolakan -->
                            <div style="background:#fff1f2;border:1.5px solid #fecdd3;border-radius:14px;padding:16px 18px;margin-bottom:24px;">
                                <table role="presentation" style="width:100%;border-collapse:collapse;">
                                    <tr>
                                        <td style="width:36px;vertical-align:top;padding-right:12px;">
                                            <div style="width:34px;height:34px;background:#e11d48;color:#ffffff;border-radius:10px;text-align:center;line-height:34px;font-size:18px;font-weight:bold;">
                                                ✕
                                            </div>
                                        </td>
                                        <td style="vertical-align:middle;">
                                            <h2 style="margin:0;color:#9f1239;font-size:15px;font-weight:800;letter-spacing:-0.2px;">
                                                Perlu Perbaikan Berkas Permohonan Surat
                                            </h2>
                                            <p style="margin:4px 0 0;color:#be123c;font-size:12px;line-height:1.5;">
                                                Permohonan Anda belum dapat diproses lebih lanjut oleh Operator Desa karena berkas persyaratan belum lengkap atau memerlukan perbaikan.
                                            </p>
                                        </td>
                                    </tr>
                                </table>
                            </div>

                            <p style="margin:0 0 16px;color:#334155;font-size:14px;line-height:1.6;">
                                Yth. <strong>Bapak/Ibu {{ $submission->name }}</strong>,
                            </p>
                            <p style="margin:0 0 20px;color:#475569;font-size:13.5px;line-height:1.6;">
                                Terima kasih telah menggunakan layanan digital Desa Sukamaju. Kami memberitahukan bahwa berkas pengajuan surat Anda telah diperiksa oleh operator pelayanan dengan rincian sebagai berikut:
                            </p>

                            <!-- ================= KOTAK INFORMASI PENGAJUAN ================= -->
                            <table role="presentation" style="width:100%;border-collapse:collapse;background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;margin-bottom:22px;">
                                <tr>
                                    <td style="padding:14px 18px;border-bottom:1px solid #e2e8f0;">
                                        <span style="font-size:11px;color:#64748b;font-weight:600;text-transform:uppercase;letter-spacing:0.5px;">No. Registrasi</span>
                                        <div style="font-size:14px;font-family:monospace;font-weight:bold;color:#0f172a;margin-top:2px;">
                                            {{ $submission->registration_id }}
                                        </div>
                                    </td>
                                    <td style="padding:14px 18px;border-bottom:1px solid #e2e8f0;">
                                        <span style="font-size:11px;color:#64748b;font-weight:600;text-transform:uppercase;letter-spacing:0.5px;">Jenis Surat</span>
                                        <div style="font-size:14px;font-weight:bold;color:#047857;margin-top:2px;">
                                            {{ $submission->letter_type }}
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding:14px 18px;">
                                        <span style="font-size:11px;color:#64748b;font-weight:600;text-transform:uppercase;letter-spacing:0.5px;">Nama Pemohon (NIK)</span>
                                        <div style="font-size:13.5px;font-weight:bold;color:#0f172a;margin-top:2px;">
                                            {{ $submission->name }} <span style="font-weight:normal;color:#64748b;">({{ substr($submission->nik, 0, 6) }}******)</span>
                                        </div>
                                    </td>
                                    <td style="padding:14px 18px;">
                                        <span style="font-size:11px;color:#64748b;font-weight:600;text-transform:uppercase;letter-spacing:0.5px;">Waktu Diajukan</span>
                                        <div style="font-size:12.5px;color:#334155;margin-top:2px;">
                                            {{ $tanggalFormat }}
                                        </div>
                                    </td>
                                </tr>
                            </table>

                            <!-- ================= KOTAK ALASAN / CATATAN PENOLAKAN ================= -->
                            <div style="background:#fffbeb;border:2px dashed #f59e0b;border-radius:14px;padding:18px 20px;margin-bottom:24px;">
                                <div style="display:flex;align-items:center;margin-bottom:8px;">
                                    <span style="display:inline-block;background:#d97706;color:#ffffff;font-size:10px;font-weight:800;padding:3px 8px;border-radius:6px;text-transform:uppercase;letter-spacing:0.5px;">
                                        Catatan / Alasan Penolakan Petugas:
                                    </span>
                                </div>
                                <div style="color:#78350f;font-size:14px;line-height:1.6;font-weight:600;background:#fef3c7;padding:12px 14px;border-radius:8px;margin-top:8px;">
                                    &ldquo;{{ $note }}&rdquo;
                                </div>
                                <p style="margin:10px 0 0;color:#92400e;font-size:11.5px;line-height:1.4;">
                                    💡 <strong>Petunjuk:</strong> Silakan lengkapi atau perbaiki dokumen sesuai catatan di atas, kemudian ajukan ulang melalui Portal Layanan Surat Desa Sukamaju.
                                </p>
                            </div>

                            <!-- ================= CARA MELAKUKAN PERBAIKAN ================= -->
                            <div style="background:#ffffff;border:1px solid #e2e8f0;border-radius:12px;padding:18px 20px;margin-bottom:26px;">
                                <h4 style="margin:0 0 10px;color:#0f172a;font-size:13px;font-weight:800;text-transform:uppercase;letter-spacing:0.3px;">
                                    📋 Langkah Mudah Pengajuan Ulang:
                                </h4>
                                <ol style="margin:0;padding-left:20px;color:#475569;font-size:12.5px;line-height:1.7;">
                                    <li>Siapkan berkas/foto dokumen yang lebih jelas sesuai catatan operator.</li>
                                    <li>Buka <strong>Portal Layanan Surat Desa Sukamaju</strong> melalui tautan di bawah ini.</li>
                                    <li>Pilih kembali jenis surat yang Anda butuhkan dan isi formulir serta unggah berkas yang telah diperbaiki.</li>
                                    <li>Setelah terkirim, operator kami akan memprioritaskan pengecekan berkas revisi Anda.</li>
                                </ol>
                            </div>

                            <!-- ================= TOMBOL AKSI ================= -->
                            <table role="presentation" style="width:100%;border-collapse:collapse;margin-bottom:28px;">
                                <tr>
                                    <td align="center">
                                        <a href="{{ $citizenPortalUrl }}" style="display:inline-block;background:#059669;color:#ffffff;font-size:13.5px;font-weight:800;text-decoration:none;padding:14px 28px;border-radius:10px;box-shadow:0 4px 12px rgba(5,150,105,0.3);letter-spacing:0.2px;">
                                            ✏️ Ajukan Ulang / Perbaiki Berkas Sekarang &rarr;
                                        </a>
                                        <div style="margin-top:10px;">
                                            <a href="{{ $trackingUrl }}" style="color:#047857;font-size:12px;text-decoration:underline;font-weight:600;">
                                                Atau pantau status riwayat pengajuan NIK Anda di sini
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:0;color:#64748b;font-size:12px;line-height:1.5;text-align:center;">
                                Butuh bantuan? Silakan hubungi layanan pengaduan dan informasi Kantor Desa Sukamaju melalui WhatsApp resmi atau datang pada jam kerja pelayanan (Senin &ndash; Jumat, 08:00 &ndash; 15:00 WIB).
                            </p>

                        </td>
                    </tr>

                    <!-- ================= FOOTER RESMI ================= -->
                    <tr>
                        <td style="background:#f8fafc;padding:22px 28px;border-top:1px solid #e2e8f0;text-align:center;">
                            <div style="color:#0f172a;font-size:12.5px;font-weight:800;letter-spacing:0.3px;">
                                PEMERINTAH DESA SUKAMAJU
                            </div>
                            <div style="color:#64748b;font-size:11px;margin-top:3px;line-height:1.4;">
                                Jl. KH. Abdul Hamid KM 04, Desa Sukamaju, Kec. Cibungbulang, Kab. Bogor 16630<br>
                                Surat elektronik ini dikirim secara otomatis oleh Sistem Pelayanan Terpadu Desa Sukamaju.
                            </div>
                            <div style="margin-top:10px;color:#94a3b8;font-size:10px;">
                                &copy; {{ date('Y') }} Pemerintah Desa Sukamaju. Hak Cipta Dilindungi.
                            </div>
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>
</html>

