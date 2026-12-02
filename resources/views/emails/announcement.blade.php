<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $subject }}</title>
</head>
<body style="margin:0;padding:0;background-color:#f1f5f9;font-family:'Segoe UI',-apple-system,BlinkMacSystemFont,Roboto,Helvetica,Arial,sans-serif;-webkit-font-smoothing:antialiased;">

    @php
        // Embed Logo Desa / Pemkab
        $logoPath = realpath(public_path('images/logo.png'));
        $logoSrc = asset('images/logo.png');
        if (isset($message) && method_exists($message, 'embed') && $logoPath && is_readable($logoPath)) {
            try {
                $logoSrc = $message->embed($logoPath);
            } catch (\Throwable $e) {
                $logoSrc = asset('images/logo.png');
            }
        }

        // Embed Foto / Banner Pengumuman (CID inline attachment)
        $bannerSrc = null;
        if (!empty($announcement->image)) {
            $bannerPath = realpath(storage_path('app/public/' . $announcement->image));
            if (!$bannerPath) {
                $bannerPath = realpath(public_path('storage/' . $announcement->image));
            }
            if (isset($message) && method_exists($message, 'embed') && $bannerPath && is_readable($bannerPath)) {
                try {
                    $bannerSrc = $message->embed($bannerPath);
                } catch (\Throwable $e) {
                    $bannerSrc = asset('storage/' . $announcement->image);
                }
            } else {
                $bannerSrc = asset('storage/' . $announcement->image);
            }
        }
    @endphp

    <table role="presentation" style="width:100%;border-collapse:collapse;background-color:#f1f5f9;">
        <tr>
            <td align="center" style="padding:28px 12px;">

                <!-- Container Utama -->
                <table role="presentation" style="width:100%;max-width:600px;border-collapse:collapse;background:#ffffff;border-radius:20px;overflow:hidden;box-shadow:0 10px 25px rgba(0,0,0,0.06);border:1px solid #e2e8f0;">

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

                    <!-- ================= BANNER JUDUL & KATEGORI ================= -->
                    <tr>
                        <td style="background:#f8fafc;padding:24px 28px;border-bottom:1px solid #e2e8f0;text-align:left;">
                            <div style="display:inline-block;padding:4px 12px;background:#ecfdf5;color:#065f46;border:1px solid #a7f3d0;border-radius:20px;font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:0.8px;margin-bottom:10px;">
                                @if($announcement->type === 'event')
                                    Event Kegiatan Desa
                                @elseif($announcement->type === 'posyandu')
                                    Layanan Posyandu
                                @elseif($announcement->type === 'informasi')
                                    Informasi Pelayanan
                                @else
                                    Pengumuman Resmi
                                @endif
                            </div>
                            <h1 style="margin:0;color:#0f172a;font-size:22px;font-weight:800;letter-spacing:-0.5px;line-height:1.35;">
                                {{ $announcement->title }}
                            </h1>
                            <p style="margin:6px 0 0;color:#64748b;font-size:12.5px;">
                                Diterbitkan resmi untuk seluruh warga Desa Sukamaju
                            </p>
                        </td>
                    </tr>

                    <!-- ================= FOTO BANNER / POSTER (JIKA ADA) ================= -->
                    @if($bannerSrc)
                    <tr>
                        <td style="padding:0;background:#0f172a;text-align:center;border-bottom:1px solid #e2e8f0;">
                            <img src="{{ $bannerSrc }}" alt="{{ $announcement->title }}"
                                 style="width:100%;max-width:100%;height:auto;max-height:420px;object-fit:cover;display:block;margin:0 auto;">
                        </td>
                    </tr>
                    @endif

                    <!-- ================= BODY KONTEN ================= -->
                    <tr>
                        <td style="padding:32px 28px;">

                            <p style="margin:0 0 16px;color:#334155;font-size:14px;line-height:1.6;">
                                Kepada Yth. <strong style="color:#0f172a;">Bapak/Ibu Warga Desa Sukamaju</strong>,
                            </p>

                            <p style="margin:0 0 20px;color:#334155;font-size:14px;line-height:1.6;">
                                Berikut adalah rincian informasi dan pengumuman resmi dari Pemerintah Desa Sukamaju:
                            </p>

                            <!-- Tabel Info Jadwal / Lokasi (Jika Ada) -->
                            @if($announcement->event_date || $announcement->location)
                            <table role="presentation" style="width:100%;border-collapse:collapse;background:#f8fafc;border-radius:12px;border:1px solid #e2e8f0;margin-bottom:20px;overflow:hidden;">
                                @if($announcement->event_date)
                                <tr>
                                    <td style="padding:14px 20px;border-bottom:1px solid #e2e8f0;width:35%;color:#64748b;font-size:12px;font-weight:700;text-transform:uppercase;">
                                        Waktu &amp; Tanggal
                                    </td>
                                    <td style="padding:14px 20px;border-bottom:1px solid #e2e8f0;color:#0f172a;font-size:13.5px;font-weight:700;">
                                        {{ $announcement->event_date->translatedFormat('l, d F Y - H:i') }}
                                        @if($announcement->event_end_date)
                                            s/d {{ $announcement->event_end_date->isSameDay($announcement->event_date) ? $announcement->event_end_date->format('H:i') : $announcement->event_end_date->translatedFormat('l, d F Y - H:i') }}
                                        @endif
                                        WIB
                                    </td>
                                </tr>
                                @endif
                                @if($announcement->location)
                                <tr>
                                    <td style="padding:14px 20px;width:35%;color:#64748b;font-size:12px;font-weight:700;text-transform:uppercase;">
                                        Lokasi Pelaksanaan
                                    </td>
                                    <td style="padding:14px 20px;color:#0f172a;font-size:13.5px;font-weight:700;">
                                        {{ $announcement->location }}
                                    </td>
                                </tr>
                                @endif
                            </table>
                            @endif

                            <!-- Box Isi Pengumuman -->
                            <div style="background:#ffffff;border:1px solid #e2e8f0;border-left:4px solid #059669;border-radius:12px;padding:20px 24px;margin-bottom:24px;">
                                <span style="display:block;color:#64748b;font-size:11.5px;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:8px;">Isi Informasi:</span>
                                <div style="color:#1e293b;font-size:14px;line-height:1.75;white-space:pre-line;">
                                    {!! nl2br(e($announcement->content)) !!}
                                </div>
                            </div>

                            <!-- Kotak Layanan Kantor Desa -->
                            <table role="presentation" style="width:100%;border-collapse:collapse;background:#ecfdf5;border:1px solid #a7f3d0;border-radius:12px;margin-bottom:24px;">
                                <tr>
                                    <td style="padding:18px 22px;">
                                        <span style="display:block;color:#059669;font-size:12px;font-weight:800;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:6px;">Pusat Informasi Pelayanan Desa</span>
                                        <p style="margin:0;color:#065f46;font-size:13px;line-height:1.6;">
                                            <strong>Kantor Desa Sukamaju</strong><br>
                                            Kecamatan Cibungbulang, Kabupaten Bogor, Jawa Barat<br>
                                            <span style="color:#059669;font-size:12px;">Jam Pelayanan: 08.00 - 15.00 WIB (Senin - Jumat)</span>
                                        </p>
                                    </td>
                                </tr>
                            </table>

                            <!-- Tombol CTA -->
                            <table role="presentation" style="width:100%;border-collapse:collapse;margin-bottom:20px;">
                                <tr>
                                    <td align="center">
                                        <a href="{{ route('home') }}"
                                           style="display:inline-block;padding:13px 30px;background:#047857;color:#ffffff;text-decoration:none;font-size:13.5px;font-weight:800;border-radius:12px;box-shadow:0 3px 8px rgba(4,120,87,0.25);">
                                            Buka Portal Resmi Desa Sukamaju &rarr;
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:0;color:#94a3b8;font-size:11.5px;line-height:1.6;font-style:italic;text-align:center;">
                                *Catatan: Pemberitahuan ini dikirim secara otomatis oleh Sistem Administrasi Digital Desa Sukamaju kepada seluruh warga yang terdaftar.
                            </p>

                        </td>
                    </tr>

                    <!-- ================= FOOTER ================= -->
                    <tr>
                        <td style="background:#f8fafc;padding:20px 28px;text-align:center;border-top:1px solid #e2e8f0;">
                            <p style="margin:0;color:#94a3b8;font-size:12px;">
                                &copy; {{ date('Y') }} Pemerintah Desa Sukamaju &bull; Portal Pelayanan Digital Warga
                            </p>
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>
</html>
