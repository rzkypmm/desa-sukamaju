<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $isValid ? 'Dokumen Valid' : 'Verifikasi Surat' }} — Pemdes Sukamaju</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

    <!-- Google Fonts & Font Awesome -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: #f1f5f9;
            color: #0f172a;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 16px;
        }

        .container {
            width: 100%;
            max-width: 480px;
            margin: 0 auto;
        }

        /* Top Header */
        .top-header {
            text-align: center;
            margin-bottom: 18px;
            padding-top: 8px;
        }

        .top-header .instansi {
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #334155;
            line-height: 1.3;
        }

        .top-header .daerah {
            font-size: 18px;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.25;
            margin-top: 2px;
        }

        /* Card Detail */
        .card-detail {
            background: #ffffff;
            border-radius: 18px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            border: 1px solid #e2e8f0;
            padding: 24px 20px;
        }

        .card-title {
            font-size: 20px;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 14px;
        }

        .divider {
            height: 1px;
            background-color: #f1f5f9;
            margin: 14px 0;
        }

        /* Valid Badge Section */
        .status-box {
            margin-bottom: 16px;
        }

        .status-badge {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #059669;
            font-size: 15px;
            font-weight: 800;
            letter-spacing: 0.3px;
            margin-bottom: 6px;
        }

        .status-badge i {
            font-size: 16px;
        }

        .status-desc {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            color: #059669;
            font-size: 13.5px;
            font-weight: 600;
            line-height: 1.45;
        }

        .status-desc i {
            margin-top: 2px;
            font-size: 14px;
        }

        /* Invalid / Pending Status */
        .status-badge.invalid {
            color: #dc2626;
        }
        .status-desc.invalid {
            color: #dc2626;
        }

        /* Metadata Items */
        .meta-item {
            padding: 8px 0;
        }

        .meta-label {
            font-size: 12px;
            color: #64748b;
            font-weight: 600;
            margin-bottom: 4px;
        }

        .meta-value {
            font-size: 14px;
            font-weight: 700;
            color: #0f172a;
            line-height: 1.45;
        }

        /* Action Button */
        .action-wrapper {
            margin-top: 22px;
        }

        .btn-download {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            background: #2563eb;
            color: #ffffff;
            font-family: inherit;
            font-size: 14.5px;
            font-weight: 700;
            padding: 12px 20px;
            border-radius: 12px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
            transition: all 0.2s ease;
        }

        .btn-download:hover {
            background: #1d4ed8;
            box-shadow: 0 6px 16px rgba(37, 99, 235, 0.35);
            transform: translateY(-1px);
        }

        .btn-download:active {
            transform: translateY(0);
        }

        /* Footer Watermark */
        .site-footer {
            margin-top: 24px;
            text-align: center;
        }

        .domain-pill {
            display: inline-block;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            padding: 6px 16px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            color: #334155;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
        }

        .brand-note {
            margin-top: 10px;
            font-size: 11px;
            color: #94a3b8;
        }
    </style>
</head>
<body>

    <div class="container">

        <!-- Top Header -->
        <header class="top-header">
            <p class="instansi">Pemerintah Kabupaten Bogor</p>
            <h1 class="daerah">Desa Sukamaju Kecamatan Cibungbulang</h1>
        </header>

        <!-- Card Detail -->
        <main class="card-detail">
            <h2 class="card-title">Detail</h2>
            <div class="divider"></div>

            @if($notFound)
                <!-- Kondisi Dokumen Tidak Ditemukan -->
                <div class="status-box">
                    <div class="status-badge invalid">
                        <i class="fa-solid fa-circle-xmark"></i>
                        <span>DOKUMEN TIDAK DITEMUKAN</span>
                    </div>
                    <div class="status-desc invalid">
                        <span>Nomor registrasi <strong>{{ $registrationId }}</strong> tidak terdaftar dalam basis data resmi Pemerintah Desa Sukamaju.</span>
                    </div>
                </div>
            @elseif(!$isValid)
                <!-- Kondisi Surat Belum Selesai / Terverifikasi -->
                <div class="status-box">
                    <div class="status-badge" style="color: #d97706;">
                        <i class="fa-solid fa-clock"></i>
                        <span>DALAM PROSES VERIFIKASI</span>
                    </div>
                    <div class="status-desc" style="color: #b45309;">
                        <span>Dokumen ini masih dalam tahap peninjauan dan belum ditandatangani oleh pejabat desa.</span>
                    </div>
                </div>

                <div class="divider"></div>

                <div class="meta-item">
                    <p class="meta-label">Nomor Registrasi:</p>
                    <p class="meta-value">{{ $submission->registration_id }}</p>
                </div>

                <div class="divider"></div>

                <div class="meta-item">
                    <p class="meta-label">Perihal surat:</p>
                    <p class="meta-value">{{ $submission->letter_type }}</p>
                </div>
            @else
                <!-- KONDISI VALID (Persis Screenshot) -->
                <div class="status-box">
                    <div class="status-badge">
                        <i class="fa-solid fa-check"></i>
                        <span>DOKUMEN VALID</span>
                    </div>
                    <div class="status-desc">
                        <i class="fa-solid fa-check"></i>
                        <span>Dokumen telah ditandatangani oleh aparat yang bersangkutan.</span>
                    </div>
                </div>

                <div class="divider"></div>

                <div class="meta-item">
                    <p class="meta-label">Ditandatangani oleh:</p>
                    <p class="meta-value">{{ $namaPenandatangan }}</p>
                </div>

                <div class="divider"></div>

                <div class="meta-item">
                    <p class="meta-label">Ditandatangani pada:</p>
                    <p class="meta-value">{{ $signedAt }}</p>
                </div>

                <div class="divider"></div>

                <div class="meta-item">
                    <p class="meta-label">Lokasi:</p>
                    <p class="meta-value">{{ $lokasi }}</p>
                </div>

                <div class="divider"></div>

                <div class="meta-item">
                    <p class="meta-label">Perihal surat:</p>
                    <p class="meta-value">{{ $perihal }}</p>
                </div>

                <div class="action-wrapper">
                    <a href="{{ route('surat.verify.download', $submission->registration_id) }}" target="_blank" class="btn-download">
                        <i class="fa-solid fa-file-arrow-down"></i>
                        <span>Download Surat</span>
                    </a>
                </div>
            @endif
        </main>

        <!-- Footer Identitas -->
        <footer class="site-footer">
            <div class="domain-pill">
                ceksurat.desa-sukamaju.id
            </div>
            <p class="brand-note">
                Sistem Informasi &amp; Keabsahan Surat Digital — Desa Sukamaju &copy; {{ date('Y') }}
            </p>
        </footer>

    </div>

</body>
</html>
