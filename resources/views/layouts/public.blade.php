<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('favicon.png') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Desa Sukamaju - Portal Resmi Pelayanan Digital')</title>
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="Portal pelayanan publik digital resmi Pemerintah Desa Sukamaju, Kecamatan Cibungbulang, Kabupaten Bogor. Pengajuan surat online mandiri, transparansi APBDes, dan informasi desa terintegrasi.">
    <meta name="keywords" content="Desa Sukamaju, Sukamaju Bogor, Pemdes Sukamaju, Pelayanan Digital Desa, Surat Online Desa, APBDes Sukamaju, Cibungbulang">
    <meta name="author" content="Pemerintah Desa Sukamaju">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome 6 Free -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Anti-FOUC: Apply saved theme before render -->
    <script>
        (function(){
            var t = localStorage.getItem('theme');
            var p = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (t === 'dark' || (!t && p)) document.documentElement.classList.add('dark');
        })();
    </script>
    
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            color: #0f172a;
        }
        ::-webkit-scrollbar { width: 7px; }
        ::-webkit-scrollbar-track { background: #f1f5f9; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
        
        .hero-pattern {
            background-color: #064e3b;
            background-image: radial-gradient(rgba(16, 185, 129, 0.12) 1px, transparent 1px);
            background-size: 24px 24px;
        }
    </style>

    <style>
        /* ── Dark mode: SEMUA section warna background sama persis ── */
        html.dark body {
            background-color: #111827 !important;
            color: #e2e8f0;
        }

        html.dark section {
            background-color: #111827 !important;
            border-color: rgba(55, 65, 81, 0.5) !important;
        }

        /* Override semua variant bg-white dan bg-slate-* di dalam section */
        html.dark .bg-white,
        html.dark [class*="bg-white"] {
            background-color: #1f2937 !important;
            border-color: #374151 !important;
        }

        html.dark .bg-slate-50,
        html.dark [class*="bg-slate-50"] {
            background-color: #1f2937 !important;
        }

        html.dark .bg-slate-100,
        html.dark [class*="bg-slate-100"] {
            background-color: #374151 !important;
        }

        /* Teks */
        html.dark .text-slate-900 { color: #f9fafb !important; }
        html.dark .text-slate-800 { color: #f3f4f6 !important; }
        html.dark .text-slate-700 { color: #d1d5db !important; }
        html.dark .text-slate-600 { color: #9ca3af !important; }
        html.dark .text-slate-500 { color: #6b7280 !important; }
        html.dark .text-slate-400 { color: #6b7280 !important; }

        /* Border */
        html.dark .border-slate-100 { border-color: #374151 !important; }
        html.dark .border-slate-200 { border-color: #374151 !important; }
        html.dark .border-slate-300 { border-color: #4b5563 !important; }
        html.dark .divide-slate-100 > * + * { border-color: #374151 !important; }

        /* Input */
        html.dark input,
        html.dark textarea,
        html.dark select {
            background-color: #1f2937 !important;
            border-color: #374151 !important;
            color: #f3f4f6 !important;
        }

        /* Tracker result/loading box */
        html.dark #tracker-result-box,
        html.dark #tracker-loading-box {
            background-color: #1f2937 !important;
            border-color: #374151 !important;
        }
    </style>

    @stack('styles')
</head>
<body class="bg-slate-50 text-slate-800 antialiased selection:bg-emerald-600 selection:text-white">

    <!-- NAVBAR COMPONENT -->
    @include('components.navbar-public')

    <!-- MAIN CONTENT INJECTION -->
    <main>
        @yield('content')
    </main>

    <!-- FOOTER COMPONENT -->
    @include('components.footer-public')

    <!-- MODAL PENGAJUAN COMPONENT -->
    @include('components.modal-pengajuan')

    <!-- FLOATING CHATBOT WIDGET -->
    @include('components.chatbot')

    <!-- Chart.js CDN for Population Statistics Charts -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Scripts stack (must come after Chart.js) -->
    @stack('scripts')
</body>
</html>
