<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kode OTP Verifikasi — Portal Desa Sukamaju</title>
</head>
<body style="margin:0;padding:0;background-color:#f1f5f9;font-family:'Segoe UI',-apple-system,BlinkMacSystemFont,Roboto,Helvetica,Arial,sans-serif;-webkit-font-smoothing:antialiased;">

    @php
        $logoPath = realpath(public_path('images/logo.png'));
        $logoSrc = asset('images/logo.png');
        if (isset($message) && method_exists($message, 'embed') && $logoPath && is_readable($logoPath)) {
            try {
                $logoSrc = $message->embed($logoPath);
            } catch (\Throwable $e) {
                $logoSrc = asset('images/logo.png');
            }
        }

        $isForgot = ($type === 'forgot_password');
        $judulHeader = $isForgot ? 'Verifikasi Reset Kata Sandi' : 'Verifikasi Pendaftaran Akun';
        $deskripsiSingkat = $isForgot 
            ? 'Permintaan pengaturan ulang kata sandi akun warga Anda.'
            : 'Langkah terakhir untuk menyelesaikan pendaftaran akun warga Anda.';
        $namaPanggilan = !empty($name) ? $name : 'Warga Desa Sukamaju';
    @endphp

    <table role="presentation" style="width:100%;border-collapse:collapse;background-color:#f1f5f9;">
        <tr>
            <td align="center" style="padding:28px 12px;">

                <!-- Container Utama -->
                <table role="presentation" style="width:100%;max-width:580px;border-collapse:collapse;background:#ffffff;border-radius:20px;overflow:hidden;box-shadow:0 10px 25px rgba(0,0,0,0.06);border:1px solid #e2e8f0;">

                    <!-- ================= HEADER RESMI DESA ================= -->
                    <tr>
                        <td style="background:linear-gradient(135deg,#064e3b 0%,#047857 55%,#065f46 100%);padding:24px 28px;text-align:left;border-bottom:3px solid #10b981;">
                            <table role="presentation" style="width:100%;border-collapse:collapse;">
                                <tr>
                                    <!-- Logo Web -->
                                    <td style="width:50px;vertical-align:middle;padding-right:16px;">
                                        <img src="{{ $logoSrc }}" alt="Logo Desa Sukamaju" style="width:44px;height:54px;object-fit:contain;display:block;">
                                    </td>
                                    <!-- Brand Teks Persis Portal Web -->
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
                        <td style="padding:30px 28px 24px;">

                            <!-- Banner Jenis Notifikasi -->
                            <div style="background:#ecfdf5;border:1.5px solid #a7f3d0;border-radius:14px;padding:14px 16px;margin-bottom:22px;">
                                <table role="presentation" style="width:100%;border-collapse:collapse;">
                                    <tr>
                                        <td style="width:34px;vertical-align:middle;padding-right:12px;">
                                            <div style="width:32px;height:32px;background:#059669;color:#ffffff;border-radius:10px;text-align:center;line-height:32px;font-size:16px;font-weight:bold;">
                                                🔐
                                            </div>
                                        </td>
                                        <td style="vertical-align:middle;">
                                            <h2 style="margin:0;color:#065f46;font-size:14.5px;font-weight:800;letter-spacing:-0.2px;">
                                                {{ $judulHeader }}
                                            </h2>
                                            <p style="margin:2px 0 0;color:#047857;font-size:11.5px;line-height:1.4;">
                                                {{ $deskripsiSingkat }}
                                            </p>
                                        </td>
                                    </tr>
                                </table>
                            </div>

                            <!-- Sapaan -->
                            <p style="margin:0 0 14px;color:#1e293b;font-size:14px;line-height:1.6;">
                                Yth. <strong>Bapak/Ibu {{ $namaPanggilan }}</strong>,
                            </p>
                            
                            @if($isForgot)
                            <p style="margin:0 0 18px;color:#475569;font-size:13px;line-height:1.6;">
                                Kami menerima permintaan untuk mengatur ulang kata sandi akun warga Anda di <strong>Portal Pelayanan Digital Desa Sukamaju</strong>. Gunakan kode <strong>One-Time Password (OTP)</strong> berikut (hanya berlaku <strong>60 detik</strong>) untuk melanjutkan proses verifikasi:
                            </p>
                            @else
                            <p style="margin:0 0 18px;color:#475569;font-size:13px;line-height:1.6;">
                                Terima kasih telah mendaftar di <strong>Portal Pelayanan Digital Desa Sukamaju</strong>. Untuk memverifikasi alamat email dan mengaktifkan akun Anda, silakan masukkan kode <strong>One-Time Password (OTP)</strong> resmi berikut (hanya berlaku <strong>60 detik</strong>):
                            </p>
                            @endif

                            <!-- KOTAK KODE OTP BESAR -->
                            <div style="background:#f0fdf4;border:2px dashed #059669;border-radius:16px;padding:24px 16px;text-align:center;margin:22px 0 24px;">
                                <div style="color:#047857;font-size:11px;font-weight:800;letter-spacing:1.5px;text-transform:uppercase;margin-bottom:8px;">
                                    KODE VERIFIKASI RESMI (OTP)
                                </div>
                                <div style="font-family:'Courier New',Courier,monospace;font-size:38px;font-weight:900;letter-spacing:10px;color:#064e3b;padding-left:10px;line-height:1.2;margin:4px 0 12px;">
                                    {{ $otp }}
                                </div>
                                <div>
                                    <span style="display:inline-block;background:#d1fae5;color:#065f46;font-size:11.5px;font-weight:700;padding:5px 14px;border-radius:20px;border:1px solid #a7f3d0;">
                                        ⏱️ Hanya Berlaku Selama {{ $validitySeconds ?? 60 }} Detik
                                    </span>
                                </div>
                            </div>

                            <!-- Detail Permintaan -->
                            <table role="presentation" style="width:100%;border-collapse:collapse;background:#f8fafc;border-radius:12px;border:1px solid #e2e8f0;padding:12px 16px;margin-bottom:22px;">
                                <tr>
                                    <td style="padding:8px 12px;font-size:12px;color:#64748b;font-weight:600;width:35%;border-bottom:1px solid #e2e8f0;">
                                        Email Penerima:
                                    </td>
                                    <td style="padding:8px 12px;font-size:12px;color:#1e293b;font-weight:700;border-bottom:1px solid #e2e8f0;">
                                        {{ $email }}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding:8px 12px;font-size:12px;color:#64748b;font-weight:600;width:35%;border-bottom:1px solid #e2e8f0;">
                                        Keperluan:
                                    </td>
                                    <td style="padding:8px 12px;font-size:12px;color:#1e293b;font-weight:700;border-bottom:1px solid #e2e8f0;">
                                        {{ $isForgot ? 'Reset Kata Sandi Akun' : 'Aktivasi Pendaftaran Warga' }}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding:8px 12px;font-size:12px;color:#64748b;font-weight:600;width:35%;">
                                        Waktu Permintaan:
                                    </td>
                                    <td style="padding:8px 12px;font-size:12px;color:#1e293b;font-weight:700;">
                                        {{ \Carbon\Carbon::now()->timezone('Asia/Jakarta')->translatedFormat('d F Y, H:i') }} WIB
                                    </td>
                                </tr>
                            </table>

                            <!-- KOTAK PERINGATAN KEAMANAN RESMI -->
                            <div style="background:#fffbeb;border:1.5px solid #fde68a;border-radius:12px;padding:14px 16px;margin-bottom:12px;">
                                <div style="color:#92400e;font-size:12px;font-weight:800;margin-bottom:4px;display:flex;align-items:center;">
                                    ⚠️ PENTING &bull; INFORMASI KEAMANAN:
                                </div>
                                <ul style="margin:4px 0 0;padding-left:18px;color:#78350f;font-size:11.5px;line-height:1.6;">
                                    <li><strong>JANGAN PERNAH</strong> memberikan kode OTP ini kepada siapa pun, termasuk pihak yang mengaku petugas atau perangkat Desa Sukamaju.</li>
                                    <li>Petugas Pemerintah Desa Sukamaju <strong>tidak pernah meminta</strong> kode OTP atau kata sandi Anda.</li>
                                    <li>Jika Anda <strong>tidak merasa</strong> melakukan pendaftaran atau permintaan reset ini, silakan abaikan email ini. Akun Anda tetap aman.</li>
                                </ul>
                            </div>

                        </td>
                    </tr>

                    <!-- ================= FOOTER RESMI ================= -->
                    <tr>
                        <td style="background:#f8fafc;padding:20px 28px;text-align:center;border-top:1px solid #e2e8f0;">
                            <p style="margin:0 0 4px;color:#475569;font-size:11.5px;font-weight:700;">
                                Pemerintah Desa Sukamaju &bull; Kecamatan Cibungbulang
                            </p>
                            <p style="margin:0 0 8px;color:#64748b;font-size:11px;line-height:1.4;">
                                Jl. Raya Sukamaju No. 01, Cibungbulang, Kabupaten Bogor, Jawa Barat 16630<br>
                                Email: <a href="mailto:desasukamajukeren@gmail.com" style="color:#059669;text-decoration:none;font-weight:600;">desasukamajukeren@gmail.com</a>
                            </p>
                            <p style="margin:0;color:#94a3b8;font-size:10px;">
                                Email ini dibuat secara otomatis oleh sistem. Mohon tidak membalas langsung ke alamat email ini.<br>
                                &copy; {{ date('Y') }} Pemerintah Desa Sukamaju. Hak Cipta Dilindungi.
                            </p>
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>
</html>
