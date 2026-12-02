<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('favicon.png') }}">
    <title>Cetak Surat — REG-{{ $id ?? '00000000-000' }} | Pemdes Sukamaju</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
        /* ─── Base ─── */
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f1f5f9;
            color: #0f172a;
        }

        /* ─── Action Bar (layar saja, hilang saat print) ─── */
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
            box-shadow: 0 2px 8px rgba(0,0,0,0.3);
        }
        #action-bar .bar-left {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 0.85rem;
            font-weight: 700;
        }
        #action-bar .bar-left svg { width: 18px; height: 18px; color: #6ee7b7; }
        #action-bar .bar-right { display: flex; align-items: center; gap: 0.75rem; }
        .btn-back {
            display: inline-flex; align-items: center; gap: 0.4rem;
            padding: 0.5rem 1rem;
            border-radius: 0.6rem;
            border: 1.5px solid rgba(255,255,255,0.3);
            color: #d1fae5;
            font-size: 0.75rem;
            font-weight: 700;
            text-decoration: none;
            transition: background 0.15s;
        }
        .btn-back:hover { background: rgba(255,255,255,0.1); }
        .btn-print {
            display: inline-flex; align-items: center; gap: 0.4rem;
            padding: 0.55rem 1.2rem;
            border-radius: 0.6rem;
            background: #f59e0b;
            color: #1c1917;
            font-size: 0.8rem;
            font-weight: 800;
            border: none;
            cursor: pointer;
            transition: background 0.15s;
        }
        .btn-print:hover { background: #fbbf24; }
        .btn-print svg { width: 16px; height: 16px; }

        /* ─── Print preview wrapper ─── */
        #print-wrapper {
            margin-top: 68px; /* beri ruang action-bar */
            display: flex;
            justify-content: center;
            padding: 2rem 1rem 4rem;
        }

        /* ─── Kertas A4 ─── */
        .paper {
            width: 210mm;
            min-height: 297mm;
            background: white;
            padding: 20mm 22mm 20mm 30mm; /* margin: top right bottom left (30mm kiri = lebih besar untuk arsip) */
            box-shadow: 0 4px 32px rgba(0,0,0,0.12);
            position: relative;
        }

        /* ─── Kop Surat ─── */
        .kop {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding-bottom: 0.75rem;
            border-bottom: 4px solid #0f172a;
            margin-bottom: 0.5rem;
        }
        .kop-logo {
            width: 72px;
            height: 85px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .kop-logo img {
            width: 68px;
            height: auto;
            max-height: 85px;
            object-fit: contain;
        }
        .kop-text { flex: 1; text-align: center; }
        .kop-text .prov { font-size: 9pt; font-weight: 600; color: #374151; letter-spacing: 0.3px; }
        .kop-text .kabupaten { font-size: 10pt; font-weight: 700; color: #0f172a; }
        .kop-text .desa-name { font-size: 18pt; font-weight: 800; color: #0f172a; text-transform: uppercase; letter-spacing: 1px; }
        .kop-text .alamat { font-size: 8pt; color: #374151; margin-top: 2px; }

        .garis-tipis {
            border: none;
            border-top: 1px solid #0f172a;
            margin-top: 4px;
        }

        /* ─── Judul Surat ─── */
        .judul-surat {
            text-align: center;
            margin: 1.5rem 0 1rem;
        }
        .judul-surat .jenis { font-size: 14pt; font-weight: 800; text-transform: uppercase; text-decoration: underline; letter-spacing: 0.5px; }
        .judul-surat .nomor { font-size: 10pt; font-weight: 600; margin-top: 4px; }

        /* ─── Isi Surat ─── */
        .isi {
            font-size: 11pt;
            line-height: 1.9;
            text-align: justify;
        }
        .isi p { margin-bottom: 0.6rem; }
        .isi .data-pemohon {
            margin: 0.8rem 0 0.8rem 1.5rem;
            font-size: 11pt;
        }
        .isi .data-pemohon tr td:first-child {
            width: 160px;
            vertical-align: top;
            font-weight: 600;
        }
        .isi .data-pemohon tr td:nth-child(2) {
            width: 12px;
            text-align: center;
        }

        /* ─── Kolom Tanda Tangan ─── */
        .ttd-section {
            margin-top: 2.5rem;
            display: flex;
            justify-content: flex-end;
        }
        .ttd-block {
            text-align: center;
            width: 220px;
        }
        .ttd-block .ttd-lokasi-tanggal {
            font-size: 10.5pt;
            font-weight: 600;
            margin-bottom: 0.3rem;
        }
        .ttd-block .ttd-jabatan {
            font-size: 10.5pt;
            font-weight: 700;
        }
        .ttd-block .ttd-ruang {
            height: 72px; /* ruang tanda tangan fisik */
            border-bottom: 1.5px solid #0f172a;
            margin: 0.5rem auto;
            width: 180px;
        }
        .ttd-block .ttd-nama {
            font-size: 11pt;
            font-weight: 800;
            text-decoration: underline;
        }
        .ttd-block .ttd-nip {
            font-size: 9pt;
            color: #374151;
            margin-top: 2px;
        }

        /* ─── Placeholder notice (hilang saat print) ─── */
        .template-notice {
            background: #fef3c7;
            border: 2px dashed #f59e0b;
            border-radius: 10px;
            padding: 1.2rem 1.5rem;
            margin-bottom: 1.5rem;
            font-size: 9pt;
            color: #78350f;
        }
        .template-notice strong { font-size: 10pt; display: block; margin-bottom: 0.25rem; }

        /* ─── PRINT MEDIA QUERY ─── */
        @media print {
            @page { size: A4; margin: 20mm 22mm 20mm 30mm; }
            body { background: white !important; }
            #action-bar { display: none !important; }
            #print-wrapper { margin-top: 0 !important; padding: 0 !important; }
            .paper {
                width: 100% !important;
                min-height: auto !important;
                padding: 0 !important;
                box-shadow: none !important;
            }
            .template-notice { display: none !important; }
        }
    </style>
</head>
<body>

    <!-- ─── ACTION BAR (hanya layar) ─── -->
    <div id="action-bar">
        <div class="bar-left">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            <span>Preview Cetak — REG-{{ $id ?? '20260617-982' }} &nbsp;·&nbsp; Surat Keterangan Domisili</span>
        </div>
        <div class="bar-right">
            <a href="/admin/surat/{{ $id ?? '1' }}" class="btn-back">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="14" height="14"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali
            </a>
            <button onclick="window.print()" class="btn-print">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                <i class="fa-solid fa-print mr-1"></i>Cetak Sekarang
            </button>
        </div>
    </div>

    <!-- ─── PRINT PREVIEW ─── -->
    <div id="print-wrapper">
        <div class="paper">

            <!-- PLACEHOLDER NOTICE (tampil di layar saja, hilang saat print) -->
            <div class="template-notice">
                <strong><i class="fa-solid fa-triangle-exclamation mr-1"></i>Template Surat Belum Dikonfigurasi</strong>
                Isi surat di bawah ini adalah contoh placeholder. Template resmi akan diperbarui setelah desain surat dari Anda diterima. Silakan kirimkan template surat dan saya akan sesuaikan.
            </div>

            <!-- KOP SURAT -->
            <div class="kop">
                <div class="kop-logo">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo Kab. Bogor">
                </div>
                <div class="kop-text">
                    <div class="prov">PEMERINTAH KABUPATEN BOGOR</div>
                    <div class="kabupaten">KECAMATAN CIBUNGBULANG</div>
                    <div class="desa-name">Desa Sukamaju</div>
                    <div class="alamat">Kp. Sukamaju, Kec. Cibungbulang, Kab. Bogor 16630 &nbsp;|&nbsp; Telp. (0251) 000-0000</div>
                </div>
            </div>
            <hr class="garis-tipis">

            <!-- JUDUL SURAT -->
            <div class="judul-surat">
                <div class="jenis">Surat Keterangan Domisili</div>
                <div class="nomor">Nomor: 470/&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;/DS.SKM/VI/2026</div>
            </div>

            <!-- ISI SURAT -->
            <div class="isi">
                <p>Yang bertanda tangan di bawah ini, Kepala Desa Sukamaju, Kecamatan Cibungbulang, Kabupaten Bogor, Provinsi Jawa Barat, menerangkan bahwa:</p>

                <table class="data-pemohon">
                    <tr><td>Nama Lengkap</td><td>:</td><td><strong>Ahmad Subagja</strong></td></tr>
                    <tr><td>NIK</td><td>:</td><td><strong>3201012345670001</strong></td></tr>
                    <tr><td>Tempat / Tgl. Lahir</td><td>:</td><td>Bogor, 17 Agustus 1990</td></tr>
                    <tr><td>Jenis Kelamin</td><td>:</td><td>Laki-laki</td></tr>
                    <tr><td>Agama</td><td>:</td><td>Islam</td></tr>
                    <tr><td>Pekerjaan</td><td>:</td><td>Wiraswasta</td></tr>
                    <tr><td>Alamat</td><td>:</td><td>Kp. Sukamaju RT 03/RW 02, Desa Sukamaju,<br>Kec. Cibungbulang, Kab. Bogor 16630</td></tr>
                </table>

                <p>Nama tersebut di atas adalah benar-benar warga yang berdomisili dan terdaftar dalam administrasi kependudukan Desa Sukamaju, Kecamatan Cibungbulang, Kabupaten Bogor.</p>

                <p>Surat keterangan ini dibuat untuk keperluan: <strong>Pendaftaran pembukaan rekening tabungan usaha perbankan di Bank Mandiri Cabang Bogor.</strong></p>

                <p>Demikian surat keterangan ini dibuat dengan sebenarnya, untuk dipergunakan sebagaimana mestinya.</p>
            </div>

            <!-- TANDA TANGAN KEPALA DESA -->
            <div class="ttd-section">
                <div class="ttd-block">
                    <div class="ttd-lokasi-tanggal">Sukamaju, {{ now()->translatedFormat('d F Y') }}</div>
                    <div class="ttd-jabatan">Kepala Desa Sukamaju</div>
                    <div class="ttd-ruang"></div><!-- ruang tanda tangan basah -->
                    <div class="ttd-nama">Hj. CUCUM RATNA SUMINAR, S.IP., M.H.</div>
                </div>
            </div>

        </div>
    </div>

</body>
</html>
