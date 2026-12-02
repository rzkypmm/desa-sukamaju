<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('favicon.png') }}">
    <title>Cetak {{ $submission->letter_type }} — {{ $submission->registration_id }} | Pemdes Sukamaju</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        /* ─── Base Reset ─── */
        * { box-sizing: border-box; margin: 0; padding: 0; }
        
        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #e2e8f0;
            color: #000;
            line-height: 1.45;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        /* ─── Top Action Bar (Screen Only) ─── */
        #action-bar {
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 50;
            background: #064e3b;
            color: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.75rem 1.5rem;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            font-family: 'Plus Jakarta Sans', Arial, sans-serif;
        }
        #action-bar .bar-left {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 0.85rem;
            font-weight: 700;
        }
        #action-bar .bar-right {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        .btn-back {
            display: inline-flex; align-items: center; gap: 0.4rem;
            padding: 0.5rem 1rem;
            border-radius: 0.6rem;
            border: 1.5px solid rgba(255,255,255,0.3);
            color: #d1fae5;
            font-size: 0.75rem;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.15s;
        }
        .btn-back:hover { background: rgba(255,255,255,0.1); }
        .btn-print {
            display: inline-flex; align-items: center; gap: 0.4rem;
            padding: 0.55rem 1.25rem;
            border-radius: 0.6rem;
            background: #10b981;
            color: white;
            font-size: 0.8rem;
            font-weight: 800;
            border: none;
            cursor: pointer;
            box-shadow: 0 2px 6px rgba(0,0,0,0.2);
            transition: all 0.15s;
        }
        .btn-print:hover { background: #059669; }

        /* ─── Preview Wrapper ─── */
        #print-wrapper {
            margin-top: 60px;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 2rem 1rem 4rem;
        }

        /* ─── Kertas A4 Standar Surat Resmi ─── */
        .paper {
            width: 210mm;
            min-height: 297mm;
            background: white;
            padding: 16mm 22mm 18mm 25mm; /* Margin standar persis template */
            box-shadow: 0 4px 25px rgba(0,0,0,0.12);
            position: relative;
            box-sizing: border-box;
        }

        /* ─── Kop Surat Resmi Sesuai Template Asli ─── */
        .kop {
            display: flex;
            align-items: center;
            position: relative;
            padding-bottom: 0.45rem;
            border-bottom: 3.5px solid #000;
            margin-bottom: 1.8px;
        }
        .kop::after {
            content: "";
            position: absolute;
            bottom: -5px;
            left: 0;
            right: 0;
            border-bottom: 1px solid #000;
        }

        .kop-logo {
            width: 78px;
            height: 90px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .kop-logo img {
            width: 100%;
            height: auto;
            max-height: 90px;
            object-fit: contain;
        }

        .kop-text {
            flex: 1;
            text-align: center;
            margin-right: 35px; /* Kompensasi visual agar teks simetris tepat di tengah kertas */
        }
        .kop-text h4 {
            font-size: 13.5pt;
            font-weight: bold;
            letter-spacing: 0.5px;
            margin: 0;
            line-height: 1.25;
            color: #000;
        }
        .kop-text h3 {
            font-size: 13.5pt;
            font-weight: bold;
            letter-spacing: 0.5px;
            margin: 0;
            line-height: 1.25;
            color: #000;
        }
        .kop-text h2 {
            font-size: 17.5pt;
            font-weight: 900;
            letter-spacing: 0.8px;
            margin: 2px 0 1px;
            line-height: 1.2;
            color: #000;
        }
        .kop-text p {
            font-size: 9.5pt;
            font-style: italic;
            margin-top: 1px;
            line-height: 1.2;
            color: #000;
        }

        /* ─── Judul Surat ─── */
        .judul-surat {
            text-align: center;
            margin: 1.8rem 0 1.2rem;
        }
        .judul-surat h1 {
            font-size: 12pt;
            font-weight: bold;
            text-transform: uppercase;
            text-decoration: underline;
            letter-spacing: 0.5px;
            color: #000;
        }
        .judul-surat p {
            font-size: 11pt;
            margin-top: 2px;
            color: #000;
        }

        /* ─── Isi Konten Surat ─── */
        .isi-surat {
            font-size: 11pt;
            line-height: 1.6;
            color: #000;
        }
        .isi-surat p.pembuka {
            margin-bottom: 0.9rem;
            text-align: justify;
            text-indent: 0;
        }

        /* Tabel Data Pemohon */
        .table-data {
            margin: 0.4rem 0 1rem 3.5rem;
            font-size: 11pt;
            width: calc(100% - 3.5rem);
            border-collapse: collapse;
        }
        .table-data td {
            padding: 3px 0;
            vertical-align: top;
        }
        .table-data td.label {
            width: 170px;
        }
        .table-data td.separator {
            width: 22px;
            text-align: left;
        }
        .table-data td.value {
            font-weight: normal;
        }

        .isi-surat p.penjelas {
            margin: 1.2rem 0 0.9rem;
            text-align: justify;
            text-indent: 0;
            line-height: 1.6;
        }

        .isi-surat p.penutup {
            margin: 0.9rem 0 1.5rem;
            text-align: justify;
            text-indent: 0;
            line-height: 1.6;
        }

        /* Highlight Keperluan SKTM */
        .keperluan-box {
            text-align: center;
            margin: 1.3rem 0 1.5rem;
            font-weight: bold;
            text-decoration: underline;
            font-size: 11pt;
            text-transform: uppercase;
            line-height: 1.4;
        }

        /* Berlaku S/d */
        .berlaku-box {
            font-weight: bold;
            font-style: italic;
            font-size: 11pt;
            margin: 1.2rem 0 1.8rem 12rem;
        }

        /* ─── Bagian Tanda Tangan Elektronik & QR Code Keabsahan ─── */
        .ttd-wrapper {
            margin-top: 1.5rem;
            display: flex;
            justify-content: flex-end;
        }

        .ttd-block {
            text-align: center;
            width: 270px;
            position: relative;
        }
        .ttd-block .tgl {
            font-size: 11pt;
            margin-bottom: 3px;
            color: #000;
        }
        .ttd-block .jabatan {
            font-size: 11pt;
            margin-bottom: 2px;
            color: #000;
        }
        .ttd-qr-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            margin: 10px auto 8px;
            background: transparent;
            width: fit-content;
        }
        .ttd-qr-code {
            display: flex;
            align-items: center;
            justify-content: center;
            line-height: 0;
        }
        .ttd-qr-code svg {
            width: 82px;
            height: 82px;
        }
        .ttd-qr-caption {
            margin-top: 4px;
            text-align: center;
        }
        .tte-badge {
            font-size: 6.8pt;
            font-weight: 700;
            color: #065f46;
            display: block;
            letter-spacing: 0.2px;
            text-transform: uppercase;
        }
        .tte-scan {
            font-size: 6pt;
            color: #475569;
            font-style: italic;
            display: block;
        }
        .ttd-block .nama {
            font-size: 11pt;
            font-weight: bold;
            text-decoration: underline;
            color: #000;
            margin-top: 4px;
        }

        /* ─── STYLES FORMULIR PERMOHONAN KTP (F-1.21) ─── */
        .paper.paper-f121 {
            padding: 12mm 16mm 12mm 18mm;
        }
        .f121-topbar {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 2px;
        }
        .f121-badge {
            border: 1.5px solid #000;
            padding: 2px 14px;
            font-weight: 800;
            font-size: 13pt;
            letter-spacing: 0.5px;
            font-family: Arial, Helvetica, sans-serif;
            line-height: 1.1;
        }
        .f121-title {
            text-align: center;
            font-size: 10.5pt;
            font-weight: 800;
            letter-spacing: 0.3px;
            margin: 6px 0 10px;
            text-transform: uppercase;
            font-family: Arial, Helvetica, sans-serif;
        }
        .f121-perhatian {
            border: 1px solid #000;
            padding: 4px 8px 5px;
            font-size: 7.8pt;
            line-height: 1.35;
            margin-bottom: 10px;
            font-style: italic;
        }
        .f121-perhatian .perhatian-title {
            font-weight: normal;
            font-style: normal;
            margin-bottom: 1px;
        }
        .perhatian-table {
            width: 100%;
            border-collapse: collapse;
        }
        .perhatian-table td {
            padding: 0;
            vertical-align: top;
        }
        .perhatian-table td.p-num {
            width: 16px;
            font-style: normal;
        }
        .f121-admin-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
            font-size: 8.5pt;
            font-weight: 700;
        }
        .f121-admin-table td {
            padding: 1.5px 0;
            vertical-align: middle;
        }
        .f121-admin-table td.adm-label {
            width: 220px;
            letter-spacing: 0.2px;
        }
        .f121-admin-table td.adm-colon {
            width: 16px;
            text-align: center;
        }
        .f121-admin-table td.adm-code {
            width: 85px;
        }
        .f121-admin-table td.adm-name {
            width: auto;
        }
        .code-grid {
            display: inline-flex;
            align-items: center;
        }
        .code-cell {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 16px;
            height: 18px;
            border: 1px solid #000;
            border-right: none;
            font-family: Arial, monospace;
            font-size: 8.5pt;
            font-weight: bold;
            background: #fff;
            box-sizing: border-box;
        }
        .code-cell:last-child {
            border-right: 1px solid #000;
        }
        .adm-name-box {
            border: 1px solid #000;
            padding: 1px 8px;
            font-weight: bold;
            letter-spacing: 3px;
            display: block;
            width: 270px;
            background: #fff;
            height: 18px;
            box-sizing: border-box;
            line-height: 15px;
            font-size: 8.5pt;
        }
        .f121-permohonan-row {
            display: flex;
            align-items: center;
            gap: 16px;
            font-size: 8.5pt;
            margin: 8px 0 12px;
        }
        .permohonan-label {
            font-weight: bold;
            font-style: italic;
            text-decoration: underline;
            margin-right: 10px;
        }
        .opt-capsule {
            display: inline-flex;
            align-items: center;
            border: 1px solid #000;
            height: 20px;
            box-sizing: border-box;
        }
        .opt-box {
            width: 20px;
            height: 100%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-right: 1px solid #000;
            font-weight: bold;
            font-size: 8.5pt;
        }
        .opt-text {
            padding: 0 10px;
            font-size: 8.5pt;
            line-height: 18px;
        }
        .f121-data-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 3px;
            margin-bottom: 12px;
        }
        .f121-data-table td {
            vertical-align: middle;
            padding: 0;
        }
        .row-num-box {
            width: 22px;
            height: 20px;
            border: 1px solid #000;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 8.5pt;
            margin-right: 3px;
            box-sizing: border-box;
        }
        .row-label-box {
            width: 130px;
            height: 20px;
            border: 1px solid #000;
            display: flex;
            align-items: center;
            padding-left: 6px;
            font-weight: 500;
            font-size: 8.5pt;
            margin-right: 6px;
            box-sizing: border-box;
        }
        .char-grid {
            display: inline-flex;
            align-items: center;
        }
        .char-cell {
            width: 14.5px;
            height: 20px;
            border: 1px solid #000;
            border-right: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, monospace;
            font-size: 8.5pt;
            font-weight: bold;
            background: #fff;
            box-sizing: border-box;
        }
        .char-cell:last-child {
            border-right: 1px solid #000;
        }
        .address-box {
            width: 100%;
            height: 19px;
            border: 1px solid #000;
            box-sizing: border-box;
            padding: 1px 6px;
            font-size: 8pt;
            font-weight: 500;
            line-height: 16px;
            margin-bottom: 2px;
            background: #fff;
        }
        .rt-rw-row {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 4px;
            font-size: 8.5pt;
        }
        .pill-label {
            border: 1px solid #000;
            padding: 0 10px;
            height: 19px;
            display: inline-flex;
            align-items: center;
            font-weight: bold;
            font-size: 8pt;
            box-sizing: border-box;
        }
        .f121-footer-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-top: 14px;
        }
        .specimen-table {
            border-collapse: collapse;
            border: 1px solid #000;
            width: 350px;
        }
        .specimen-table th {
            background: #e2e8f0;
            border: 1px solid #000;
            font-size: 8pt;
            font-weight: bold;
            padding: 3px 4px;
            text-align: center;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .specimen-table td {
            border: 1px solid #000;
            height: 105px;
            vertical-align: top;
            padding: 4px;
            box-sizing: border-box;
        }
        .photo-cell {
            width: 85px;
            text-align: center;
            position: relative;
        }
        .photo-oval-frame {
            width: 58px;
            height: 78px;
            border: 1.5px dashed #444;
            border-radius: 50%;
            margin: 8px auto 0;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            background: #fff;
        }
        .photo-oval-frame img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .jempol-cell {
            width: 85px;
            text-align: center;
            position: relative;
        }
        .jempol-arrow {
            margin-top: 30px;
            font-size: 8.5pt;
            font-weight: bold;
        }
        .jempol-note {
            position: absolute;
            bottom: 4px;
            left: 6px;
            font-size: 7.5pt;
            font-style: italic;
        }
        .specimen-cell {
            width: 180px;
            background: #fff;
        }
        .pemohon-col {
            width: 220px;
            text-align: center;
            font-size: 8.5pt;
        }
        .pemohon-date {
            text-align: center;
            font-size: 8.5pt;
            margin-bottom: 2px;
        }
        .pemohon-title {
            font-size: 8.5pt;
        }
        .pemohon-sign-space {
            height: 60px;
        }
        .pemohon-line {
            border-bottom: 1px solid #000;
            width: 190px;
            margin: 0 auto;
        }
        .pemohon-name {
            font-size: 8.5pt;
            text-align: center;
            margin-top: 3px;
        }
        .f121-footer-bottom {
            display: flex;
            justify-content: space-between;
            margin-top: 32px;
            padding: 0 45px;
            font-size: 8.5pt;
            text-align: center;
        }
        .officer-box {
            width: 240px;
        }
        .officer-role {
            font-weight: bold;
            font-size: 8.5pt;
        }
        .officer-sign-space {
            height: 55px;
        }
        .officer-name {
            font-size: 8.5pt;
        }

        /* ─── PRINT MEDIA QUERY ─── */
        @media print {
            @page {
                size: A4;
                margin: 10mm 15mm 10mm 15mm;
            }
            body {
                background: white !important;
                color: black !important;
            }
            #action-bar {
                display: none !important;
            }
            #print-wrapper {
                margin-top: 0 !important;
                padding: 0 !important;
            }
            .paper {
                width: 100% !important;
                min-height: auto !important;
                padding: 0 !important;
                box-shadow: none !important;
            }
            .paper.paper-f121 {
                padding: 0 !important;
            }
            .specimen-table th {
                background: #e2e8f0 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }
    </style>
</head>
<body>

    <!-- ─── Action Bar (Hanya Muncul di Layar) ─── -->
    <div id="action-bar">
        <div class="bar-left">
            <svg class="w-5 h-5 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" width="18" height="18">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            <span>Pratinjau Cetak Surat Resmi — {{ $submission->registration_id }}</span>
        </div>
        <div class="bar-right">
            @if(request()->is('admin/*'))
                <a href="{{ route('admin.submissions.show', $submission->id ?? $submission->registration_id) }}" class="btn-back">← Kembali ke Detail</a>
            @elseif(Session::has('citizen_logged_in') || Session::has('citizen_nik'))
                <a href="{{ route('citizen.submissions.show', $submission->id ?? $submission->registration_id) }}" class="btn-back">← Kembali</a>
            @else
                <a href="{{ route('surat.verify', $submission->registration_id) }}" class="btn-back">← Kembali ke Validasi</a>
            @endif

            <button onclick="window.print()" class="btn-print">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="16" height="16">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                </svg>
                <i class="fa-solid fa-print mr-1"></i>Cetak / Simpan PDF
            </button>
        </div>
    </div>

    <!-- ─── Print Wrapper ─── -->
    <div id="print-wrapper">

        @php
            $letterTypeLower = strtolower($submission->letter_type ?? '');

            // Cek apakah jenis surat adalah Pengantar KTP / Formulir F-1.21
            $isKtp = str_contains($letterTypeLower, 'ktp') || 
                     str_contains($letterTypeLower, 'f-1.21') || 
                     str_contains($letterTypeLower, 'permohonan ktp');

            // Cek apakah jenis surat adalah SKTM / Keluarga Miskin
            $isSktm = !$isKtp && (str_contains($letterTypeLower, 'tidak mampu') || 
                      str_contains($letterTypeLower, 'sktm') || 
                      str_contains($letterTypeLower, 'keluarga miskin') ||
                      str_contains($letterTypeLower, 'miskin'));

            // Cek apakah jenis surat adalah SKU (Surat Keterangan Usaha)
            $isSku = !$isKtp && !$isSktm && (
                str_contains($letterTypeLower, 'usaha') ||
                str_contains($letterTypeLower, 'sku')
            );

            // Ambil data Citizen jika ada
            $citizen = $submission->citizen ?? \App\Models\Citizen::where('nik', $submission->nik)->first();

            // Alamat pemohon: pakai field alamat jika ada, fallback ke rt_rw
            $rawAlamat = trim($submission->alamat ?? $submission->rt_rw ?? '');
            $alamatDisplay = !empty($rawAlamat) ? $rawAlamat : 'Desa Sukamaju';

            // Backward compat: masih siapkan $rtRwDisplay untuk template lama
            $rawRtRw = trim($submission->rt_rw ?? '');
            $cleanRtRw = preg_replace('/^rt\s*/i', '', $rawRtRw);
            $rtRwDisplay = !empty($cleanRtRw) ? 'RT ' . $cleanRtRw : $alamatDisplay;

            // Ekstraksi angka RT dan RW untuk kotak formulir F-1.21
            $rawRt = $citizen->rt ?? '';
            $rawRw = $citizen->rw ?? '';
            if (empty($rawRt) || empty($rawRw)) {
                if (preg_match('/rt\s*[:.]?\s*(\d+)/i', $submission->rt_rw ?? '', $mRt)) {
                    $rawRt = $mRt[1];
                }
                if (preg_match('/rw\s*[:.]?\s*(\d+)/i', $submission->rt_rw ?? '', $mRw)) {
                    $rawRw = $mRw[1];
                }
                if (empty($rawRt) && preg_match('/(\d+)\s*[\/\-]\s*(\d+)/', $submission->rt_rw ?? '', $mBoth)) {
                    $rawRt = $mBoth[1];
                    $rawRw = $mBoth[2];
                }
            }
            $rtDigits = str_split(str_pad(substr(preg_replace('/\D/', '', (string)($rawRt ?: '0')), 0, 2), 2, '0', STR_PAD_LEFT));
            $rwDigits = str_split(str_pad(substr(preg_replace('/\D/', '', (string)($rawRw ?: '0')), 0, 2), 2, '0', STR_PAD_LEFT));

            // NIK (16 digit)
            $nikClean = preg_replace('/\D/', '', $submission->nik ?? ($citizen->nik ?? ''));
            $nikDigits = str_split(str_pad(substr($nikClean, 0, 16), 16, ' '));

            // No KK (16 digit)
            $noKk = $submission->no_kk ?? ($citizen->no_kk ?? '');
            if (empty($noKk) && preg_match('/(?:kk|kartu keluarga)\s*[:.]?\s*(\d{16})/i', ($submission->purpose ?? '') . ' ' . ($submission->note ?? ''), $mKk)) {
                $noKk = $mKk[1];
            }
            $kkClean = preg_replace('/\D/', '', (string)$noKk);
            $kkDigits = str_split(str_pad(substr($kkClean, 0, 16), 16, ' '));

            // Nama Lengkap (33 kotak)
            $namaUpper = strtoupper($submission->name ?? ($citizen->name ?? ''));
            $namaChars = mb_str_split(mb_substr($namaUpper, 0, 33));
            while (count($namaChars) < 33) {
                $namaChars[] = '';
            }

            // Jenis Permohonan KTP (A. Baru, B. Perpanjangan, C. Pergantian)
            $ktpTypeLower = strtolower($submission->ktp_type ?? '');
            $purposeLower = strtolower($submission->purpose ?? '');

            $isPerpanjangan = $ktpTypeLower === 'perpanjangan' || str_contains($purposeLower, 'perpanjang');
            $isPergantian   = $ktpTypeLower === 'pergantian' || 
                              str_contains($purposeLower, 'ganti') || 
                              str_contains($purposeLower, 'hilang') || 
                              str_contains($purposeLower, 'rusak') || 
                              str_contains($purposeLower, 'ubah') || 
                              str_contains($purposeLower, 'perubahan');
            $isBaru = ($ktpTypeLower === 'baru') || (!$isPerpanjangan && !$isPergantian);

            // Alamat
            $alamat1 = 'KP. SUKAMAJU, DESA SUKAMAJU';
            if (!empty($submission->rt_rw)) {
                $alamat1 = 'KP. SUKAMAJU ' . strtoupper($rtRwDisplay) . ', DESA SUKAMAJU';
            }
            $alamat2 = 'KECAMATAN CIBUNGBULANG, KABUPATEN BOGOR';

            // Bersihkan singkatan dalam kurung untuk jenis surat lainnya
            $cleanLetterType = $isSktm 
                ? 'SURAT KETERANGAN KELUARGA MISKIN' 
                : trim(preg_replace('/\s*\([^)]*\)/', '', $submission->letter_type ?? 'SURAT KETERANGAN DOMISILI'));

            // Format tanggal surat: Sukamaju, 15 JULI 2025 (Uppercase nama bulan)
            $tglSurat = $submission->tanggal_surat ? \Carbon\Carbon::parse($submission->tanggal_surat) : now();
            $namaBulanKapital = [
                1 => 'JANUARI', 2 => 'FEBRUARI', 3 => 'MARET', 4 => 'APRIL', 5 => 'MEI', 6 => 'JUNI',
                7 => 'JULI', 8 => 'AGUSTUS', 9 => 'SEPTEMBER', 10 => 'OKTOBER', 11 => 'NOVEMBER', 12 => 'DESEMBER'
            ];
            $tglSuratFormatted = $tglSurat->format('d') . ' ' . ($namaBulanKapital[(int)$tglSurat->format('m')] ?? strtoupper($tglSurat->format('F'))) . ' ' . $tglSurat->format('Y');

            $penandatanganRaw = strtolower(trim($submission->penandatangan ?? ''));
            $isKepalaDesa = ($penandatanganRaw === 'kepala desa');

            if ($isKepalaDesa) {
                $namaPejabat = 'Hj. Cucum Ratna Suminar, S.IP., M.H.';
                $jabatanText = 'a/n Kepala Desa Sukamaju';
            } else {
                $namaPejabat = 'ZULFI IRFANI';
                $jabatanText = 'a/n Kepala Desa Sukamaju';
            }

            $namaBulanIndo = [
                1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni',
                7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
            ];
            $tglSuratIndo = $tglSurat->format('d') . ' ' . ($namaBulanIndo[(int)$tglSurat->format('m')] ?? $tglSurat->format('F')) . ' ' . $tglSurat->format('Y');
            $tglAkhirCarbon = $submission->tgl_akhir_berlaku ? \Carbon\Carbon::parse($submission->tgl_akhir_berlaku) : now()->addMonths(3);
            $tglAkhirFormatted = $tglAkhirCarbon->format('d') . ' ' . ($namaBulanIndo[(int)$tglAkhirCarbon->format('m')] ?? $tglAkhirCarbon->format('F')) . ' ' . $tglAkhirCarbon->format('Y');

            // Resolusi Gender, TTL, dan Kewarganegaraan
            $genderDisplay = strtoupper($submission->gender ?? ($citizen->gender ?? 'LAKI-LAKI'));

            $ttlDisplay = $submission->birth_place_date;
            if (empty($ttlDisplay) && $citizen) {
                $bp = $citizen->birth_place ? trim($citizen->birth_place) : '';
                $bd = $citizen->birth_date ? $citizen->birth_date->format('d-m-Y') : '';
                $ttlDisplay = ($bp && $bd) ? ($bp . ', ' . $bd) : ($bp ?: $bd);
            }
            if (empty($ttlDisplay)) {
                $ttlDisplay = 'BOGOR, 12-08-1995';
            }
            $ttlDisplay = strtoupper($ttlDisplay);

            $wargaNegaraDisplay = strtoupper($submission->warga_negara ?? 'WNI');
        @endphp

        <div class="paper {{ $isKtp ? 'paper-f121' : '' }}">

            @if(!$isKtp)
                <!-- KOP SURAT RESMI PEMKAB BOGOR DESA SUKAMAJU -->
                <div class="kop">
                    <div class="kop-logo">
                        <img src="{{ asset('images/logo_bogor.png') }}" alt="Logo Kabupaten Bogor">
                    </div>
                    <div class="kop-text">
                        <h4>PEMERINTAH KABUPATEN BOGOR</h4>
                        <h3>KECAMATAN CIBUNGBULANG</h3>
                        <h2>DESA SUKAMAJU</h2>
                        <p>Jalan KH. Abdul Hamid, Sukamaju &nbsp;Kode Pos 16630 Cibungbulang - Bogor</p>
                    </div>
                </div>
            @endif

            @if($isKtp)
                <!-- ════════════════════════════════════════════════════════════════ -->
                <!-- TEMPLATE KHUSUS: FORMULIR PERMOHONAN KTP (F-1.21)                -->
                <!-- ════════════════════════════════════════════════════════════════ -->
                <div class="f121-topbar">
                    <div class="f121-badge">F-1.21</div>
                </div>

                <div class="f121-title">
                    FORMULIR PERMOHONAN KARTU TANDA PENDUDUK (KTP) WARGA NEGARA INDONESIA
                </div>

                <!-- Kotak Perhatian -->
                <div class="f121-perhatian">
                    <div class="perhatian-title">Perhatian</div>
                    <table class="perhatian-table">
                        <tr>
                            <td class="p-num">1</td>
                            <td>Harap diisi dengan huruf cetak dan menggunakan tinta hitam</td>
                        </tr>
                        <tr>
                            <td class="p-num">2</td>
                            <td>Untuk kolom pilihan, harap memberi tanda silang (X) pada kolom pilihan</td>
                        </tr>
                        <tr>
                            <td class="p-num">3</td>
                            <td>setelah formulir ini diisi dan ditandatangani, harap diserahkan kembali ke kantor Desa/Kelurahan</td>
                        </tr>
                    </table>
                </div>

                <!-- Wilayah Administratif -->
                <table class="f121-admin-table">
                    <tr>
                        <td class="adm-label">PEMERINTAH PROPINSI</td>
                        <td class="adm-colon">:</td>
                        <td class="adm-code">
                            <span class="code-grid">
                                <span class="code-cell">3</span><span class="code-cell">2</span>
                            </span>
                        </td>
                        <td class="adm-name">
                            <div class="adm-name-box">J A W A &nbsp; B A R A T</div>
                        </td>
                    </tr>
                    <tr>
                        <td class="adm-label">PEMERINTAH KABUPATEN/KOTA</td>
                        <td class="adm-colon">:</td>
                        <td class="adm-code">
                            <span class="code-grid">
                                <span class="code-cell">0</span><span class="code-cell">1</span>
                            </span>
                        </td>
                        <td class="adm-name">
                            <div class="adm-name-box">B O G O R</div>
                        </td>
                    </tr>
                    <tr>
                        <td class="adm-label">KECAMATAN</td>
                        <td class="adm-colon">:</td>
                        <td class="adm-code">
                            <span class="code-grid">
                                <span class="code-cell">1</span><span class="code-cell">6</span>
                            </span>
                        </td>
                        <td class="adm-name">
                            <div class="adm-name-box">C I B U N G B U L A N G</div>
                        </td>
                    </tr>
                    <tr>
                        <td class="adm-label">KELURAHAN/DESA</td>
                        <td class="adm-colon">:</td>
                        <td class="adm-code">
                            <span class="code-grid">
                                <span class="code-cell">2</span><span class="code-cell">0</span><span class="code-cell">1</span><span class="code-cell">3</span>
                            </span>
                        </td>
                        <td class="adm-name">
                            <div class="adm-name-box">S U K A M A J U</div>
                        </td>
                    </tr>
                </table>

                <!-- Pilihan Permohonan KTP (Otomatis Tanda Silang X) -->
                <div class="f121-permohonan-row">
                    <span class="permohonan-label"><u>PERMOHONAN KTP</u></span>
                    <div class="opt-capsule">
                        <span class="opt-box">{{ $isBaru ? 'X' : '' }}</span>
                        <span class="opt-text">A. Baru</span>
                    </div>
                    <div class="opt-capsule">
                        <span class="opt-box">{{ $isPerpanjangan ? 'X' : '' }}</span>
                        <span class="opt-text">B. Perpanjangan</span>
                    </div>
                    <div class="opt-capsule">
                        <span class="opt-box">{{ $isPergantian ? 'X' : '' }}</span>
                        <span class="opt-text">C. Pergantian</span>
                    </div>
                </div>

                <!-- Tabel Data Pemohon -->
                <table class="f121-data-table">
                    <tr>
                        <td style="width: 25px;">
                            <div class="row-num-box">1</div>
                        </td>
                        <td style="width: 135px;">
                            <div class="row-label-box">Nama Lengkap</div>
                        </td>
                        <td>
                            <div class="char-grid">
                                @foreach($namaChars as $ch)
                                    <span class="char-cell">{{ $ch !== '' ? $ch : "\u{00A0}" }}</span>
                                @endforeach
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class="row-num-box">2</div>
                        </td>
                        <td>
                            <div class="row-label-box">No. KK</div>
                        </td>
                        <td>
                            <div class="char-grid">
                                @foreach($kkDigits as $kd)
                                    <span class="char-cell">{{ trim($kd) !== '' ? $kd : "\u{00A0}" }}</span>
                                @endforeach
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class="row-num-box">3</div>
                        </td>
                        <td>
                            <div class="row-label-box">NIK</div>
                        </td>
                        <td>
                            <div class="char-grid">
                                @foreach($nikDigits as $nd)
                                    <span class="char-cell">{{ trim($nd) !== '' ? $nd : "\u{00A0}" }}</span>
                                @endforeach
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td style="vertical-align: top;">
                            <div class="row-num-box" style="margin-top: 2px;">4</div>
                        </td>
                        <td style="vertical-align: top;">
                            <div class="row-label-box" style="margin-top: 2px;">Alamat</div>
                        </td>
                        <td>
                            <div class="address-box">{{ $alamat1 }}</div>
                            <div class="address-box">{{ $alamat2 }}</div>
                            <div class="rt-rw-row">
                                <div class="pill-label">RT</div>
                                <div class="char-grid">
                                    <span class="char-cell">{{ $rtDigits[0] }}</span>
                                    <span class="char-cell">{{ $rtDigits[1] }}</span>
                                </div>
                                <div class="pill-label" style="margin-left: 6px;">RW</div>
                                <div class="char-grid">
                                    <span class="char-cell">{{ $rwDigits[0] }}</span>
                                    <span class="char-cell">{{ $rwDigits[1] }}</span>
                                </div>
                                <div class="pill-label" style="margin-left: 14px;">Kode Pos :</div>
                                <div class="char-grid">
                                    <span class="char-cell">1</span>
                                    <span class="char-cell">6</span>
                                    <span class="char-cell">6</span>
                                    <span class="char-cell">3</span>
                                    <span class="char-cell">0</span>
                                </div>
                            </div>
                        </td>
                    </tr>
                </table>

                <!-- Verifikasi Bawah: Pas Photo, Jempol, Specimen, Pemohon -->
                <div class="f121-footer-top">
                    <table class="specimen-table">
                        <thead>
                            <tr>
                                <th style="width: 85px;">Pas Photo (2 x 3)</th>
                                <th style="width: 85px;">Cap Jempol</th>
                                <th style="width: 180px;">Specimen Tanda Tangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="photo-cell">
                                    <div class="photo-oval-frame">
                                        {{-- Pas photo dikosongkan karena akan ditempel fisik 2x3 sendiri oleh pemohon --}}
                                    </div>
                                </td>
                                <td class="jempol-cell">
                                    {{-- Kolom Cap Jempol fisik pemohon --}}
                                </td>
                                <td class="specimen-cell"></td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="pemohon-col">
                        <div class="pemohon-date">Sukamaju, {{ $tglSuratIndo }}</div>
                        <div class="pemohon-title">Pemohon</div>
                        <div class="pemohon-sign-space"></div>
                        <div class="pemohon-line"></div>
                        <div class="pemohon-name">( <strong>{{ strtoupper($submission->name ?? ($submission->user->name ?? '')) }}</strong> )</div>
                    </div>
                </div>

                <!-- Tanda Tangan Pejabat (Camat dan Desa) -->
                <div class="f121-footer-bottom">
                    <div class="officer-box">
                        <div class="officer-role">Camat Cibungbulang</div>
                        <div class="officer-sign-space"></div>
                        <div class="officer-name">( ..................................... )</div>
                    </div>

                      <div class="officer-box">
                          @php
                              $verifyUrlF121 = route('surat.verify', $submission->registration_id);
                          @endphp
                          @if($isKepalaDesa)
                             <div class="officer-role">a/n Kepala Desa Sukamaju</div>
                             <div class="officer-sign-space" style="display:flex;align-items:center;justify-content:center;height:55px;">
                                 {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size(50)->margin(0)->generate($verifyUrlF121) !!}
                             </div>
                             <div class="officer-name"><u><strong>({{ $namaPejabat }})</strong></u></div>
                         @else
                             <div class="officer-role">a/n Kepala Desa Sukamaju</div>
                             <div class="officer-role">Sekretaris</div>
                             <div class="officer-sign-space" style="display:flex;align-items:center;justify-content:center;height:45px;">
                                 {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size(42)->margin(0)->generate($verifyUrlF121) !!}
                             </div>
                             <div class="officer-name"><u><strong>({{ $namaPejabat }})</strong></u></div>
                         @endif
                     </div>
                </div>

            @elseif($isSktm)
                <!-- ════════════════════════════════════════════════════════════════ -->
                <!-- TEMPLATE KHUSUS: SURAT KETERANGAN KELUARGA MISKIN (SKTM)        -->
                <!-- ════════════════════════════════════════════════════════════════ -->

                <!-- JUDUL SURAT -->
                <div class="judul-surat">
                    <h1>SURAT KETERANGAN KELUARGA TIDAK MAMPU</h1>
                    <p>Nomor : {{ $submission->nomor_surat ?? \App\Models\Submission::generateNextNomorSurat($submission->letter_type) }}</p>
                </div>

                <!-- ISI SURAT -->
                <div class="isi-surat">
                    <p class="pembuka">
                        Yang bertanda tangan dibawah ini, Kepala Desa Sukamaju Kecamatan Cibungbulang Kabupaten Bogor, dengan ini menerangkan bahwa :
                    </p>

                    <table class="table-data">
                        <tr>
                            <td class="label">Nama</td>
                            <td class="separator">:</td>
                            <td class="value"><strong>{{ strtoupper($submission->name ?? ($submission->user->name ?? '-')) }}</strong></td>
                        </tr>
                        <tr>
                            <td class="label">No NIK</td>
                            <td class="separator">:</td>
                            <td class="value">{{ $submission->nik ?? ($submission->user->nik ?? '-') }}</td>
                        </tr>
                        <tr>
                            <td class="label">Jenis Kelamin</td>
                            <td class="separator">:</td>
                            <td class="value">{{ $genderDisplay }}</td>
                        </tr>
                        <tr>
                            <td class="label">Tempat/Tanggal Lahir</td>
                            <td class="separator">:</td>
                            <td class="value">{{ $ttlDisplay }}</td>
                        </tr>
                        <tr>
                            <td class="label">Kewarganegaraan</td>
                            <td class="separator">:</td>
                            <td class="value">{{ $wargaNegaraDisplay }}</td>
                        </tr>
                        <tr>
                            <td class="label">Agama</td>
                            <td class="separator">:</td>
                            <td class="value">{{ strtoupper($submission->agama ?? ($submission->religion ?? ($citizen->religion ?? 'ISLAM'))) }}</td>
                        </tr>
                        <tr>
                            <td class="label">Alamat</td>
                            <td class="separator">:</td>
                            <td class="value">
                                {{ strtoupper($submission->alamat ?? ($rtRwDisplay . ' DESA SUKAMAJU')) }}<br>
                                KECAMATAN CIBUNGBULANG
                            </td>
                        </tr>
                    </table>

                    <p class="penjelas">
                        Bahwa berdasarkan data yang ada pada kami bahwa nama tersebut benar warga Desa kami dari <strong><em>Keluarga Miskin/Tidak Mampu.</em></strong><br>
                        Surat Keterangan ini kami berikan untuk :
                    </p>

                    <!-- Baris Keperluan Keringanan Biaya -->
                    <div class="keperluan-box">
                        {{ strtoupper($submission->purpose ?? 'PERMOHONAN KERINGANAN BIAYA KULIAH/BIAYA SEKOLAH/BIAYA LAINNYA') }}
                    </div>

                    <p class="penutup">
                        Demikian surat keterangan ini kami buat dengan sebenarnya-benarnya, untuk itu dimohon kepada pihak bersangkutan untuk dapat Membantunya, atas segala perhatian dan pertimbangnnya diucapkan terima kasih
                    </p>
                </div>

            @elseif($isSku)
                <!-- ════════════════════════════════════════════════════════════════ -->
                <!-- TEMPLATE KHUSUS: SURAT KETERANGAN USAHA (SKU)                  -->
                <!-- ════════════════════════════════════════════════════════════════ -->

                <!-- JUDUL SURAT -->
                <div class="judul-surat">
                    <h1>SURAT KETERANGAN USAHA</h1>
                    <p>NOMOR : {{ $submission->nomor_surat ?? \App\Models\Submission::generateNextNomorSurat($submission->letter_type) }}</p>
                </div>

                <!-- ISI SURAT -->
                <div class="isi-surat">
                    <p class="pembuka">
                        Yang bertanda tangan dibawah ini Kepala Desa Sukamaju Kecamatan Cibungbulang Kabupaten Bogor menerangkan dengan sesungguhnya:
                    </p>

                    <table class="table-data">
                        <tr>
                            <td class="label">Nama</td>
                            <td class="separator">:</td>
                            <td class="value"><strong>{{ strtoupper($submission->name ?? ($submission->user->name ?? '-')) }}</strong></td>
                        </tr>
                        <tr>
                            <td class="label">NIK</td>
                            <td class="separator">:</td>
                            <td class="value">{{ $submission->nik ?? ($submission->user->nik ?? '-') }}</td>
                        </tr>
                        <tr>
                            <td class="label">Jenis Kelamin</td>
                            <td class="separator">:</td>
                            <td class="value">{{ $genderDisplay }}</td>
                        </tr>
                        <tr>
                            <td class="label">Tempat/Tanggal Lahir</td>
                            <td class="separator">:</td>
                            <td class="value">{{ $ttlDisplay }}</td>
                        </tr>
                        <tr>
                            <td class="label">Kewarganegaraan</td>
                            <td class="separator">:</td>
                            <td class="value">{{ $wargaNegaraDisplay }}</td>
                        </tr>
                        <tr>
                            <td class="label">Alamat</td>
                            <td class="separator">:</td>
                            <td class="value">
                                {{ strtoupper($submission->alamat ?? ($rtRwDisplay . '  DESA SUKAMAJU')) }}  <br>
                                KECAMATAN CIBUNGBULANG
                            </td>
                        </tr>
                    </table>

                    <p class="penjelas">
                        Nama tersebut di atas benar adalah warga kami yang bersangkutan mempunyai :
                    </p>

                    <table class="table-data">
                        <tr>
                            <td class="label">Jenis Usaha</td>
                            <td class="separator">:</td>
                            <td class="value"><strong>{{ strtoupper($submission->jenis_usaha ?? '-') }}</strong></td>
                        </tr>
                        <tr>
                            <td class="label">Berdiri Sejak</td>
                            <td class="separator">:</td>
                            <td class="value">{{ $submission->berdiri_sejak ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="label">Yang Berlokasi di</td>
                            <td class="separator">:</td>
                            <td class="value">
                                {{ strtoupper($submission->lokasi_usaha ?? $rtRwDisplay . '  DESA SUKAMAJU') }}<br>
                                KECAMATAN CIBUNGBULANG
                            </td>
                        </tr>
                    </table>

                    @php
                        $tglAkhirSku = $submission->tgl_akhir_berlaku
                            ? \Carbon\Carbon::parse($submission->tgl_akhir_berlaku)
                            : now()->addYear();
                        $berlakuSku = $tglAkhirSku->format('d') . ' ' .
                            strtoupper($namaBulanIndo[(int)$tglAkhirSku->format('m')] ?? $tglAkhirSku->format('F')) . ' ' .
                            $tglAkhirSku->format('Y');
                    @endphp

                    <p style="text-align:center; font-weight:bold; margin: 1rem 0 0.8rem;">
                        Berlaku s/d {{ $berlakuSku }}
                    </p>

                    <p class="penutup">
                        Demikian surat ini kami buat dengan sebenarnya, mengingat sumpah dan jabatan dan untuk diperlukan seperlunya.
                    </p>
                </div>

            @else
                <!-- ════════════════════════════════════════════════════════════════ -->
                <!-- TEMPLATE SURAT KETERANGAN DOMISILI                              -->
                <!-- ════════════════════════════════════════════════════════════════ -->

                <!-- JUDUL SURAT -->
                <div class="judul-surat">
                    <h1>SURAT KETERANGAN DOMISILI</h1>
                    <p>No : {{ $submission->nomor_surat ?? \App\Models\Submission::generateNextNomorSurat($submission->letter_type) }}</p>
                </div>

                <!-- ISI SURAT -->
                <div class="isi-surat">
                    <p class="pembuka">
                        Kepala Desa Sukamaju Kecamatan Cibungbulang Kabupaten Bogor, dengan ini menerangkan bahwa
                    </p>

                    <table class="table-data">
                        <tr>
                            <td class="label">Nama</td>
                            <td class="separator">:</td>
                            <td class="value"><strong>{{ strtoupper($submission->name ?? ($submission->user->name ?? '-')) }}</strong></td>
                        </tr>
                        <tr>
                            <td class="label">NIK</td>
                            <td class="separator">:</td>
                            <td class="value">{{ $submission->nik ?? ($submission->user->nik ?? '-') }}</td>
                        </tr>
                        <tr>
                            <td class="label">Jenis Kelamin</td>
                            <td class="separator">:</td>
                            <td class="value">{{ $genderDisplay }}</td>
                        </tr>
                        <tr>
                            <td class="label">Tempat/Tanggal Lahir</td>
                            <td class="separator">:</td>
                            <td class="value">{{ $ttlDisplay }}</td>
                        </tr>
                        <tr>
                            <td class="label">Kewarganegaraan</td>
                            <td class="separator">:</td>
                            <td class="value">{{ $wargaNegaraDisplay }}</td>
                        </tr>
                        <tr>
                            <td class="label">Agama</td>
                            <td class="separator">:</td>
                            <td class="value">{{ strtoupper($submission->agama ?? ($submission->religion ?? ($citizen->religion ?? 'ISLAM'))) }}</td>
                        </tr>
                        <tr>
                            <td class="label">Alamat sesuai ktp</td>
                            <td class="separator">:</td>
                            <td class="value">
                                {{ strtoupper($submission->alamat_ktp ?? ($rtRwDisplay . ' DESA SUKAMAJU KECAMATAN CIBUNGBULANG')) }}
                            </td>
                        </tr>
                    </table>

                    <p class="penjelas">
                        Bahwa nama tersebut benar saat ini bertempat tinggal dan beralamat di <strong>{{ $submission->alamat_domisili ?? ($rtRwDisplay . ' Desa Sukamaju Kecamatan Cibungbulang Kab Bogor Jawa Barat') }}</strong>
                    </p>

                    <p class="penutup" style="text-indent: 3rem;">
                        Demikian Surat Keterangan ini dibuat dengan sebenar-benarnya untuk dapat dipergunaakan sebagaimana mestinya.
                    </p>

                    @php
                        $bulanTahunBerlaku = ($namaBulanIndo[(int)$tglAkhirCarbon->format('m')] ?? $tglAkhirCarbon->format('F')) . ' ' . $tglAkhirCarbon->format('Y');
                    @endphp

                    <div class="berlaku-box">
                        Berlaku Sd &nbsp;{{ $bulanTahunBerlaku }}
                    </div>
                </div>
            @endif

            @if(!$isKtp)
                <!-- TANDA TANGAN & PENGESAHAN ELEKTRONIK (QR CODE KEABSAHAN) -->
                @php
                    $verifyUrl = route('surat.verify', $submission->registration_id);
                @endphp
                <div class="ttd-wrapper">
                    <div class="ttd-block">
                        <div class="tgl">
                            Sukamaju, {{ $tglSuratFormatted }}
                        </div>
                        @if($isKepalaDesa)
                            <div class="jabatan">
                                Kepala Desa Sukamaju
                            </div>
                        @else
                            <div class="jabatan">
                                a/n. Kepala Desa Sukamaju
                            </div>
                            <div class="jabatan">
                                Sekretaris
                            </div>
                        @endif

                        <div class="ttd-qr-container">
                            <div class="ttd-qr-code">
                                {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size(82)->margin(0)->generate($verifyUrl) !!}
                            </div>
                        </div>

                        <div class="nama">{{ $namaPejabat }}</div>
                    </div>
                </div>
            @endif

        </div>
    </div>

</body>
</html>
