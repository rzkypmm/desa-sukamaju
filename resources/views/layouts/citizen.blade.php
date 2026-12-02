<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('favicon.png') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Portal Warga - Desa Sukamaju')</title>
    
    <!-- Cegah browser cache (back button setelah logout) -->
    <meta http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate, max-age=0">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="Portal Warga Desa Sukamaju untuk mengelola pengajuan surat, melacak status berkas, dan layanan digital.">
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
        ::-webkit-scrollbar {
            width: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }
    </style>
    @stack('styles')
</head>
<body class="bg-slate-50 text-slate-800 antialiased selection:bg-emerald-600 selection:text-white">

    <!-- MAIN NAVBAR -->
    <nav class="sticky top-0 z-40 bg-white/95 backdrop-blur-sm border-b border-slate-200 shadow-sm" id="citizen-nav">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-3.5 flex justify-between items-center">
            
            <!-- Brand -->
            <a href="{{ route('citizen.submissions') }}" class="flex items-center gap-3 group">
                <img src="{{ asset('images/logo.png') }}" alt="Logo Kab. Bogor" class="w-8 h-10 object-contain drop-shadow-sm group-hover:scale-105 transition-transform duration-200">
                <div>
                    <div class="flex items-center gap-1.5">
                        <span class="text-slate-900 font-extrabold text-sm tracking-tight leading-none">PORTAL WARGA</span>
                        <span class="bg-emerald-100 text-emerald-800 text-[9px] font-bold px-1.5 py-0.5 rounded border border-emerald-200 leading-none">ONLINE</span>
                    </div>
                    <span class="text-[10px] text-slate-400 font-medium">Desa Sukamaju · Kec. Cibungbulang</span>
                </div>
            </a>

            <!-- Navigation Links (Desktop) -->
            <div class="hidden md:flex items-center gap-1">
                <a href="{{ route('citizen.submissions') }}"
                   class="px-3.5 py-2 rounded-xl text-xs font-bold transition {{ request()->routeIs('citizen.submissions*') ? 'bg-emerald-50 text-emerald-800' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                    Pengajuan Saya
                </a>
                <a href="{{ route('citizen.help') }}"
                   class="px-3.5 py-2 rounded-xl text-xs font-bold transition {{ request()->routeIs('citizen.help') ? 'bg-emerald-50 text-emerald-800' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                    Pusat Bantuan
                </a>
            </div>

            <!-- Mobile Menu Button (visible < md) -->
            <button id="citizen-mobile-menu-btn" onclick="toggleCitizenMobileMenu()"
                    class="md:hidden p-2 rounded-lg hover:bg-slate-100 transition text-slate-600 mr-1" aria-label="Toggle menu">
                <i class="fa-solid fa-bars text-base"></i>
            </button>

            <!-- User Menu & Notifications -->
            <div class="flex items-center gap-3">

                <!-- Dark / Light Mode Toggle -->
                <button id="theme-toggle-citizen" onclick="toggleTheme()" class="theme-toggle-btn relative text-slate-500 hover:text-emerald-700 border-slate-200 hover:border-emerald-300 hover:bg-emerald-50" title="Ganti Mode Tampilan" aria-label="Toggle dark mode">
                    <svg class="icon-moon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" width="18" height="18">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z" />
                    </svg>
                    <svg class="icon-sun" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" width="18" height="18">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />
                    </svg>
                </button>



                <!-- User Dropdown -->
                <div class="relative" id="user-menu-wrapper">
                    <button onclick="toggleUserMenu()" class="flex items-center gap-2.5 p-1 rounded-2xl hover:bg-slate-100 transition">
                        @if(session('citizen_avatar'))
                            <img src="{{ session('citizen_avatar') }}" class="w-8 h-8 rounded-xl object-cover shadow-sm">
                        @else
                            <div class="w-8 h-8 rounded-xl bg-emerald-700 text-white flex items-center justify-center font-bold text-xs shadow-sm">
                                {{ strtoupper(substr(session('citizen_name', 'W'), 0, 2)) }}
                            </div>
                        @endif
                        <div class="hidden sm:block text-left">
                            <p class="text-xs font-bold text-slate-900 leading-tight">{{ session('citizen_name', 'Warga Desa') }}</p>
                            <p class="text-[10px] text-slate-400 font-medium">RT {{ session('citizen_rt', '-') }} / RW {{ session('citizen_rw', '-') }}</p>
                        </div>
                        <i class="fa-solid fa-chevron-down text-slate-400 text-xs"></i>
                    </button>

                    <!-- Dropdown Content -->
                    <div id="user-menu" class="hidden absolute right-0 mt-2 w-56 bg-white rounded-2xl shadow-xl border border-slate-200 z-50 overflow-hidden">
                        <div class="p-4 bg-slate-50 border-b border-slate-100">
                            <p class="text-xs font-extrabold text-slate-900">{{ session('citizen_name', 'Warga Desa') }}</p>
                            <p class="text-[11px] font-mono text-slate-500 mt-0.5">{{ chunk_split(session('citizen_nik', '----------------'), 4, ' ') }}</p>
                            <span class="inline-block mt-2 text-[9px] font-bold bg-emerald-100 text-emerald-800 px-2 py-0.5 rounded-md border border-emerald-200">Warga Terverifikasi</span>
                        </div>
                        <div class="p-1.5 space-y-0.5 text-xs">
                            <a href="{{ route('citizen.profile') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-slate-700 hover:bg-slate-50 font-semibold transition">
                                <i class="fa-solid fa-id-badge text-slate-400 w-4 text-center"></i>
                                <span>Profil Kependudukan</span>
                            </a>
                            <a href="{{ route('home') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-slate-700 hover:bg-slate-50 font-semibold transition">
                                <i class="fa-solid fa-house text-slate-400 w-4 text-center"></i>
                                <span>Halaman Utama Desa</span>
                            </a>
                        </div>
                        <div class="p-1.5 border-t border-slate-100">
                            <a href="{{ route('citizen.logout') }}"
                               onclick="return confirm('Apakah Anda yakin ingin keluar dari akun Portal Warga Desa Sukamaju?')"
                               class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-red-600 hover:bg-red-50 font-bold transition text-xs">
                                <i class="fa-solid fa-right-from-bracket text-red-500 w-4 text-center"></i>
                                <span>Keluar Akun</span>
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        <!-- Citizen Mobile Menu -->
        <div id="citizen-mobile-menu" class="hidden md:hidden border-t border-slate-100 bg-white px-4 py-3 space-y-1">
            <a href="{{ route('citizen.submissions') }}" class="block px-3 py-2.5 rounded-lg text-sm font-semibold {{ request()->routeIs('citizen.submissions*') ? 'bg-emerald-50 text-emerald-800' : 'text-slate-700 hover:bg-slate-50' }} transition">
                <i class="fa-solid fa-file-lines w-5 text-center mr-1.5 text-emerald-600"></i> Pengajuan Saya
            </a>
            <a href="{{ route('citizen.help') }}" class="block px-3 py-2.5 rounded-lg text-sm font-semibold {{ request()->routeIs('citizen.help') ? 'bg-emerald-50 text-emerald-800' : 'text-slate-700 hover:bg-slate-50' }} transition">
                <i class="fa-solid fa-circle-question w-5 text-center mr-1.5 text-emerald-600"></i> Pusat Bantuan
            </a>
            <a href="{{ route('citizen.profile') }}" class="block px-3 py-2.5 rounded-lg text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
                <i class="fa-solid fa-id-badge w-5 text-center mr-1.5 text-slate-400"></i> Profil Kependudukan
            </a>
            <a href="{{ route('home') }}" class="block px-3 py-2.5 rounded-lg text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
                <i class="fa-solid fa-house w-5 text-center mr-1.5 text-slate-400"></i> Halaman Utama Desa
            </a>
            <div class="pt-2 border-t border-slate-100">
                <a href="{{ route('citizen.logout') }}"
                   onclick="return confirm('Apakah Anda yakin ingin keluar?')"
                   class="block px-3 py-2.5 rounded-lg text-sm font-bold text-red-600 hover:bg-red-50 transition">
                    <i class="fa-solid fa-right-from-bracket w-5 text-center mr-1.5"></i> Keluar Akun
                </a>
            </div>
        </div>
    </nav>

    <!-- MAIN CONTENT INJECTION -->
    <main class="min-h-[calc(100vh-160px)]">
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="bg-slate-900 text-slate-400 py-10 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 flex flex-col sm:flex-row justify-between items-center gap-4 text-xs">
            <div>
                <p class="font-bold text-white">Portal Resmi Warga Desa Sukamaju</p>
                <p class="text-slate-500 mt-0.5">Kecamatan Cibungbulang, Kabupaten Bogor 16630</p>
            </div>
            <p class="text-slate-600">© 2026 Pemerintah Desa Sukamaju. Hak Cipta Dilindungi.</p>
        </div>
    </footer>

    <!-- FLOATING CHATBOT WIDGET -->
    @include('components.chatbot')

    <!-- SHARED JAVASCRIPT -->

    <script>
        /* ---- Citizen Mobile Menu Toggle ---- */
        function toggleCitizenMobileMenu() {
            document.getElementById('citizen-mobile-menu').classList.toggle('hidden');
        }

        function toggleUserMenu() {
            document.getElementById('user-menu').classList.toggle('hidden');
        }

        /* ---- Close dropdown on outside click ---- */
        document.addEventListener('click', function(e) {
            const userMenu  = document.getElementById('user-menu');
            const userBtn   = e.target.closest('button[onclick*="toggleUserMenu"]');

            if (userMenu && !userMenu.contains(e.target) && !userBtn) {
                userMenu.classList.add('hidden');
            }
        });

        /* ---- Theme (Dark/Light) Logic ---- */
        function applyTheme(isDark) {
            document.documentElement.classList.toggle('dark', isDark);
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
        }
        function toggleTheme() {
            applyTheme(!document.documentElement.classList.contains('dark'));
        }
        (function() {
            const saved = localStorage.getItem('theme');
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            applyTheme(saved ? saved === 'dark' : prefersDark);
        })();
    </script>
    @stack('scripts')
</body>
</html>
