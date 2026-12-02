<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('favicon.png') }}">
    <title>@yield('title', 'Dashboard Staf Desa - Pemdes Sukamaju')</title>
    
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome 6 Free -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">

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
            background-color: #f1f5f9;
        }
    </style>

    {{-- Stack untuk assets tambahan per halaman (misal: Quill.js, chart libs, dll) --}}
    @stack('head')
    @stack('styles')
</head>
<body class="bg-slate-100 text-slate-800 antialiased selection:bg-emerald-600 selection:text-white flex min-h-screen">

    <!-- MOBILE SIDEBAR OVERLAY -->
    <div id="admin-sidebar-overlay" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-40 hidden md:hidden" onclick="closeAdminSidebar()"></div>

    <!-- ADMIN SIDEBAR -->
    <aside id="admin-sidebar" class="w-64 bg-slate-900 text-slate-300 flex flex-col shrink-0 border-r border-slate-800 fixed inset-y-0 left-0 z-50 -translate-x-full md:translate-x-0 md:static md:flex transition-transform duration-300 ease-in-out">
        <!-- Sidebar Brand Header -->
        <div class="p-5 border-b border-slate-800 flex items-center gap-3">
            <img src="{{ asset('images/logo.png') }}" alt="Logo Kab. Bogor" class="w-9 h-11 object-contain drop-shadow">
            <div>
                <span class="font-extrabold text-white text-sm block">PEMDES SUKAMAJU</span>
                <span class="text-[10px] text-amber-400 font-bold uppercase tracking-wider">PORTAL STAF DESA</span>
            </div>
        </div>

        <!-- Sidebar Navigation Menu -->
        <nav class="flex-1 p-4 space-y-1 text-xs font-semibold overflow-y-auto">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.dashboard') ? 'bg-emerald-800 text-white font-bold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }} transition shadow-sm">
                <i class="fa-solid fa-gauge-high text-amber-300 w-4 text-center"></i>
                <span>Dashboard Overview</span>
            </a>

            <div class="pt-4 pb-1 px-3 text-[10px] uppercase font-extrabold text-slate-500 tracking-wider">Pelayanan Surat</div>

            <!-- Permohonan Surat Aktif -->
            <a href="{{ route('admin.submissions.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.submissions.index') && !request()->routeIs('admin.submissions.archive') ? 'bg-emerald-800 text-white font-bold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }} transition">
                <div class="flex items-center gap-3">
                    <i class="fa-solid fa-file-lines text-emerald-400 w-4 text-center"></i>
                    <span>Permohonan Aktif</span>
                </div>
            </a>

            <!-- Arsip Surat Selesai (> 7 Hari) -->
            <a href="{{ route('admin.submissions.archive') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.submissions.archive') ? 'bg-emerald-800 text-white font-bold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }} transition">
                <div class="flex items-center gap-3">
                    <i class="fa-solid fa-box-archive text-amber-400 w-4 text-center"></i>
                    <span>Arsip Surat</span>
                </div>
            </a>

            <!-- Live Chat & Antrean Loket Pelayanan -->
            <a href="{{ route('admin.livechat.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.livechat*') ? 'bg-emerald-800 text-white font-bold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }} transition">
                <div class="flex items-center gap-3">
                    <i class="fa-solid fa-headset text-emerald-400 w-4 text-center"></i>
                    <span>Live Chat &amp; Antrean</span>
                </div>
                @php
                    $pendingChatCount = \App\Models\LiveChatSession::where('status', 'queued')->count();
                @endphp
                @if($pendingChatCount > 0)
                    <span class="bg-amber-400 text-slate-950 text-[10px] font-black px-1.5 py-0.5 rounded-full animate-pulse">{{ $pendingChatCount }}</span>
                @else
                    <span class="bg-slate-800 text-slate-400 text-[10px] px-1.5 py-0.5 rounded border border-slate-700 font-mono">LIVE</span>
                @endif
            </a>

            @if(session('admin_role') === 'superadmin')
            <div class="pt-4 pb-1 px-3 text-[10px] uppercase font-extrabold text-slate-500 tracking-wider">Konten Publik</div>

            <!-- Kelola Berita & Kegiatan Desa -->
            <a href="{{ route('admin.activities.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.activities*') ? 'bg-emerald-800 text-white font-bold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }} transition">
                <i class="fa-solid fa-newspaper text-blue-400 w-4 text-center"></i>
                <span>Upload Kegiatan Desa</span>
            </a>

            <!-- Kelola Pengumuman & Event Desa -->
            <a href="{{ route('admin.announcements.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.announcements*') ? 'bg-emerald-800 text-white font-bold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }} transition">
                <div class="flex items-center gap-3">
                    <i class="fa-solid fa-bullhorn text-amber-400 w-4 text-center"></i>
                    <span>Pengumuman &amp; Event</span>
                </div>
                <span class="bg-amber-400/20 text-amber-300 text-[9px] font-extrabold px-1.5 py-0.5 rounded border border-amber-400/40">INFO</span>
            </a>

            <!-- Kelola Aparatur & Anggota Desa -->
            <a href="{{ route('admin.officials.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.officials*') ? 'bg-emerald-800 text-white font-bold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }} transition">
                <i class="fa-solid fa-users text-teal-400 w-4 text-center"></i>
                <span>Upload Anggota Desa</span>
            </a>

            <!-- Kelola Dana Desa & APBDes -->
            <a href="{{ route('admin.budgets.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.budgets*') ? 'bg-emerald-800 text-white font-bold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }} transition">
                <i class="fa-solid fa-coins text-amber-400 w-4 text-center"></i>
                <span>Dana Desa & APBDes</span>
            </a>

            <!-- Kelola Chatbot AI Pelayanan -->
            <a href="{{ route('admin.chatbot.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.chatbot*') ? 'bg-emerald-800 text-white font-bold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }} transition">
                <div class="flex items-center gap-3">
                    <i class="fa-solid fa-robot text-emerald-400 w-4 text-center"></i>
                    <span>Respon Chatbot AI</span>
                </div>
                <span class="bg-emerald-950/80 text-emerald-300 text-[9px] font-extrabold px-1.5 py-0.5 rounded border border-emerald-700/60">AI BOT</span>
            </a>

            <div class="pt-4 pb-1 px-3 text-[10px] uppercase font-extrabold text-slate-500 tracking-wider">Manajemen Akses</div>

            <!-- Kelola Staf & Operator -->
            <a href="{{ route('admin.operators.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.operators*') ? 'bg-purple-900/80 text-purple-200 border border-purple-700 font-bold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }} transition">
                <div class="flex items-center gap-3">
                    <i class="fa-solid fa-user-shield text-purple-400 w-4 text-center"></i>
                    <span>Kelola Staf &amp; Operator</span>
                </div>
                <span class="bg-purple-900 text-purple-300 text-[9px] font-extrabold px-1.5 py-0.5 rounded border border-purple-700">SUPER</span>
            </a>
            @endif
        </nav>

        <!-- Sidebar Bottom: Logout -->
        <div class="p-3 border-t border-slate-800 shrink-0">
            <button type="button" onclick="confirmAdminLogout()"
                    class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-rose-400 hover:bg-rose-500/10 hover:text-rose-300 transition text-xs font-bold text-left">
                <i class="fa-solid fa-right-from-bracket text-rose-500 w-4 text-center"></i>
                <span>Keluar / Logout</span>
            </button>
        </div>
    </aside>

    <!-- MAIN CONTENT AREA -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Admin Topbar Header -->
        <header class="bg-white border-b border-slate-200 px-4 sm:px-6 py-3 flex justify-between items-center shrink-0">
            <div class="flex items-center gap-3">
                <!-- Mobile Sidebar Toggle -->
                <button onclick="openAdminSidebar()" class="md:hidden p-2 -ml-1 rounded-lg hover:bg-slate-100 transition text-slate-600" aria-label="Open sidebar">
                    <i class="fa-solid fa-bars text-base"></i>
                </button>
                <h1 class="text-sm sm:text-base font-extrabold text-slate-900">@yield('page_title', 'Dashboard Staf Desa')</h1>
            </div>
            
            <div class="flex items-center gap-3 text-xs">

                <!-- Dark / Light Mode Toggle -->
                <button id="theme-toggle-admin" onclick="toggleTheme()" class="theme-toggle-btn relative text-slate-500 hover:text-emerald-700 border-slate-200 hover:border-emerald-300 hover:bg-slate-100" title="Ganti Mode Tampilan" aria-label="Toggle dark mode">
                    <svg class="icon-moon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" width="18" height="18">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z" />
                    </svg>
                    <svg class="icon-sun" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" width="18" height="18">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />
                    </svg>
                </button>

                <!-- Link Web Publik -->
                <a href="/" target="_blank" class="hidden sm:inline-flex px-3 py-1.5 rounded-xl border border-slate-300 text-slate-700 font-bold hover:bg-slate-50 transition items-center gap-1.5">
                    <svg class="w-3.5 h-3.5 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    <span>Web Publik</span>
                </a>

                <div class="h-6 w-px bg-slate-200 hidden sm:block"></div>

                <!-- Admin Profile Dropdown (Top-Right) -->
                <div class="relative" id="admin-profile-container">
                    <button type="button" onclick="toggleAdminProfileMenu()" id="btn-admin-profile"
                            class="flex items-center gap-2 p-1 sm:px-2.5 sm:py-1.5 rounded-xl hover:bg-slate-100 border border-slate-200 transition focus:outline-none shadow-xs">
                        @if(session('admin_avatar') && \Illuminate\Support\Facades\Storage::disk('public')->exists(session('admin_avatar')))
                            <img src="{{ asset('storage/' . session('admin_avatar')) }}" alt="{{ session('admin_name') }}"
                                 class="w-7 h-7 rounded-full object-cover border border-emerald-400 shadow-xs shrink-0">
                        @else
                            <div class="w-7 h-7 rounded-full {{ session('admin_role') === 'superadmin' ? 'bg-purple-700' : 'bg-emerald-700' }} text-white font-black text-[11px] flex items-center justify-center shrink-0 shadow-xs">
                                {{ strtoupper(substr(session('admin_name', 'SA'), 0, 2)) }}
                            </div>
                        @endif
                        <div class="hidden sm:block text-left pr-1">
                            <p class="text-xs font-extrabold text-slate-800 leading-tight truncate max-w-[120px]">{{ session('admin_name', 'Super Admin') }}</p>
                            <span class="inline-block text-[9px] font-bold px-1.5 py-0 rounded {{ session('admin_role') === 'superadmin' ? 'bg-purple-100 text-purple-800' : 'bg-emerald-100 text-emerald-800' }}">
                                {{ session('admin_role_label', 'Super Admin') }}
                            </span>
                        </div>
                        <i class="fa-solid fa-chevron-down text-[10px] text-slate-400 hidden sm:block transition-transform duration-200" id="chevron-admin-profile"></i>
                    </button>

                    <!-- Dropdown Menu -->
                    <div id="dropdown-admin-profile" class="hidden absolute right-0 mt-2 w-64 bg-white rounded-2xl shadow-xl border border-slate-200 py-2 z-50 animate-in fade-in zoom-in-95 duration-150">
                        <!-- User Header in Dropdown -->
                        <div class="px-4 py-3 border-b border-slate-100 flex items-center gap-3 bg-slate-50/70 rounded-t-2xl">
                            @if(session('admin_avatar') && \Illuminate\Support\Facades\Storage::disk('public')->exists(session('admin_avatar')))
                                <img src="{{ asset('storage/' . session('admin_avatar')) }}" alt="{{ session('admin_name') }}"
                                     class="w-10 h-10 rounded-full object-cover border border-emerald-400 shrink-0">
                            @else
                                <div class="w-10 h-10 rounded-full {{ session('admin_role') === 'superadmin' ? 'bg-purple-700' : 'bg-emerald-700' }} text-white font-black text-sm flex items-center justify-center shrink-0">
                                    {{ strtoupper(substr(session('admin_name', 'SA'), 0, 2)) }}
                                </div>
                            @endif
                            <div class="min-w-0 flex-1">
                                <p class="text-xs font-extrabold text-slate-900 truncate">{{ session('admin_name', 'Super Admin') }}</p>
                                <p class="text-[10px] text-slate-500 truncate">{{ session('admin_email', 'admin@desasukamaju.id') }}</p>
                                <span class="inline-block text-[9px] font-extrabold text-emerald-700 mt-0.5">
                                    {{ session('admin_role_label', 'Super Admin') }}
                                </span>
                            </div>
                        </div>

                        <!-- Dropdown Menu Links -->
                        <div class="p-1.5 space-y-1 text-xs font-semibold">
                            <button type="button" onclick="openModalProfile()" class="w-full flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-slate-700 hover:bg-slate-100 transition text-left">
                                <i class="fa-solid fa-user-gear text-emerald-700 w-4 text-center"></i>
                                <span>Pengaturan Profil</span>
                            </button>
                        </div>

                        <div class="border-t border-slate-100 my-1"></div>

                        <div class="p-1.5">
                            <button type="button" onclick="confirmAdminLogout()"
                               class="w-full flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-rose-600 hover:bg-rose-50 font-bold transition text-xs text-left">
                                <i class="fa-solid fa-right-from-bracket text-rose-500 w-4 text-center"></i>
                                <span>Keluar / Logout</span>
                            </button>
                        </div>
                    </div>
                </div>

            </div>
        </header>

        <!-- Admin Content Body -->
        <main class="p-4 sm:p-6 flex-1 overflow-y-auto">

        @yield('content')
        </main>
    </div>

    <!-- MODAL PENGATURAN PROFIL & PASSWORD ADMIN -->
    <div id="modal-admin-profile" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm overflow-y-auto">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg border border-slate-200 overflow-hidden my-6">
            
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/70">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold">
                        <i class="fa-solid fa-user-gear text-sm"></i>
                    </div>
                    <div>
                        <h5 class="font-extrabold text-slate-900 text-sm">Pengaturan Profil & Keamanan</h5>
                        <p class="text-[11px] text-slate-400">Perbarui foto profil, data diri, dan kata sandi admin.</p>
                    </div>
                </div>
                <button type="button" onclick="closeModalProfile()" class="w-8 h-8 rounded-xl bg-white hover:bg-slate-200 border border-slate-200 flex items-center justify-center text-slate-500 transition">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>

            <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-5">
                @csrf

                <!-- Upload Foto Profil -->
                <div class="flex flex-col sm:flex-row items-center gap-4 p-4 rounded-2xl bg-slate-50 border border-slate-200/80">
                    <div class="relative shrink-0">
                        <div class="w-20 h-20 rounded-full overflow-hidden border-2 border-emerald-500 shadow-sm bg-white flex items-center justify-center">
                            @if(session('admin_avatar') && \Illuminate\Support\Facades\Storage::disk('public')->exists(session('admin_avatar')))
                                <img id="profile-preview-avatar" src="{{ asset('storage/' . session('admin_avatar')) }}" alt="Foto Profil" class="w-full h-full object-cover">
                                <div id="profile-default-avatar" class="w-full h-full {{ session('admin_role') === 'superadmin' ? 'bg-purple-700' : 'bg-emerald-700' }} text-white font-black text-2xl flex items-center justify-center hidden">
                                    {{ strtoupper(substr(session('admin_name', 'SA'), 0, 2)) }}
                                </div>
                            @else
                                <img id="profile-preview-avatar" src="" alt="Foto Profil" class="w-full h-full object-cover hidden">
                                <div id="profile-default-avatar" class="w-full h-full {{ session('admin_role') === 'superadmin' ? 'bg-purple-700' : 'bg-emerald-700' }} text-white font-black text-2xl flex items-center justify-center">
                                    {{ strtoupper(substr(session('admin_name', 'SA'), 0, 2)) }}
                                </div>
                            @endif
                        </div>
                        <label for="admin-avatar-input" class="absolute bottom-0 right-0 w-7 h-7 rounded-full bg-emerald-800 hover:bg-emerald-900 text-white flex items-center justify-center shadow-md cursor-pointer transition active:scale-95" title="Ganti Foto">
                            <i class="fa-solid fa-camera text-[11px] text-amber-300"></i>
                        </label>
                    </div>

                    <div class="text-center sm:text-left flex-1 space-y-1.5">
                        <p class="text-xs font-extrabold text-slate-800">Foto Profil Admin</p>
                        <p class="text-[11px] text-slate-400">Format JPG, PNG, atau WEBP. Maksimal 2 MB.</p>
                        <div class="flex items-center gap-2 pt-1 justify-center sm:justify-start">
                            <input type="file" name="avatar" id="admin-avatar-input" accept="image/*" class="hidden" onchange="previewAdminAvatar(this)">
                            <button type="button" onclick="document.getElementById('admin-avatar-input').click()"
                                    class="px-3 py-1.5 bg-white hover:bg-slate-100 text-slate-700 text-xs font-bold rounded-xl border border-slate-300 transition shadow-xs">
                                <i class="fa-solid fa-upload mr-1 text-slate-400"></i> Pilih Foto Baru
                            </button>
                            @if(session('admin_avatar'))
                                <label class="inline-flex items-center gap-1.5 text-[11px] text-rose-600 font-semibold cursor-pointer ml-1">
                                    <input type="checkbox" name="remove_avatar" value="1" class="rounded text-rose-600 focus:ring-rose-500">
                                    <span>Hapus Foto</span>
                                </label>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Data Diri -->
                <div class="space-y-3">
                    <p class="text-xs font-extrabold text-slate-700 uppercase tracking-wider flex items-center gap-1.5">
                        <i class="fa-solid fa-id-card text-emerald-600"></i> Informasi Akun
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div class="sm:col-span-2">
                            <label class="block text-[11px] font-bold text-slate-600 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                            <input type="text" name="name" value="{{ old('name', session('admin_name')) }}" required maxlength="100"
                                   class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-xs font-bold text-slate-900 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 transition">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 mb-1">Email <span class="text-red-500">*</span></label>
                            <input type="email" name="email" value="{{ old('email', session('admin_email')) }}" required maxlength="100"
                                   class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-xs font-bold text-slate-900 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 transition">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 mb-1">NIK Petugas (16 Digit)</label>
                            <input type="text" name="nip" value="{{ old('nip', session('admin_nip')) }}" inputmode="numeric" maxlength="16" oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,16)" placeholder="3201xxxxxxxxxxxx"
                                   class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-xs font-mono text-slate-900 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 transition">
                        </div>
                    </div>
                </div>

                <!-- Ganti Password -->
                <div class="space-y-3 pt-2 border-t border-slate-100">
                    <div class="flex items-center justify-between">
                        <p class="text-xs font-extrabold text-slate-700 uppercase tracking-wider flex items-center gap-1.5">
                            <i class="fa-solid fa-lock text-emerald-600"></i> Ubah Kata Sandi
                        </p>
                        <span class="text-[10px] text-slate-400 font-semibold">(Opsional)</span>
                    </div>
                    <p class="text-[11px] text-slate-400 -mt-1">Biarkan kosong jika Anda tidak ingin mengubah kata sandi.</p>

                    <div class="space-y-2.5">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 mb-1">Kata Sandi Saat Ini</label>
                            <input type="password" name="current_password" id="input-current-password" placeholder="Masukkan kata sandi saat ini"
                                   class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-xs text-slate-900 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 transition">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 mb-1">Kata Sandi Baru</label>
                            <input type="password" name="new_password" id="input-new-password" placeholder="Minimal 6 karakter"
                                   class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-xs text-slate-900 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 transition">
                        </div>
                    </div>
                </div>

                <!-- Footer Buttons -->
                <div class="flex justify-end gap-2.5 pt-3 border-t border-slate-100">
                    <button type="button" onclick="closeModalProfile()"
                            class="px-4 py-2 text-xs font-bold text-slate-600 bg-white border border-slate-300 rounded-xl hover:bg-slate-100 transition">
                        Batal
                    </button>
                    <button type="submit"
                            class="px-5 py-2 text-xs font-bold text-white bg-emerald-800 hover:bg-emerald-900 rounded-xl shadow transition active:scale-95 flex items-center gap-1.5">
                        <i class="fa-solid fa-floppy-disk text-amber-300"></i>
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </form>

        </div>
    </div>

</body>

<script>
    /* ---- Admin Mobile Sidebar Toggle ---- */
    function openAdminSidebar() {
        document.getElementById('admin-sidebar').classList.remove('-translate-x-full');
        document.getElementById('admin-sidebar-overlay').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }
    function closeAdminSidebar() {
        document.getElementById('admin-sidebar').classList.add('-translate-x-full');
        document.getElementById('admin-sidebar-overlay').classList.add('hidden');
        document.body.style.overflow = '';
    }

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

    /* ---- Admin Topbar Profile Dropdown & Modal Logic ---- */
    function toggleAdminProfileMenu() {
        const dropdown = document.getElementById('dropdown-admin-profile');
        const chevron = document.getElementById('chevron-admin-profile');
        if (dropdown) {
            dropdown.classList.toggle('hidden');
        }
        if (chevron) {
            chevron.classList.toggle('rotate-180');
        }
    }

    document.addEventListener('click', function(e) {
        const container = document.getElementById('admin-profile-container');
        const dropdown = document.getElementById('dropdown-admin-profile');
        const chevron = document.getElementById('chevron-admin-profile');
        if (container && !container.contains(e.target) && dropdown && !dropdown.classList.contains('hidden')) {
            dropdown.classList.add('hidden');
            if (chevron) chevron.classList.remove('rotate-180');
        }
    });

    function openModalProfile(focusAvatar = false, focusPassword = false) {
        const dropdown = document.getElementById('dropdown-admin-profile');
        const chevron = document.getElementById('chevron-admin-profile');
        if (dropdown) dropdown.classList.add('hidden');
        if (chevron) chevron.classList.remove('rotate-180');

        const modal = document.getElementById('modal-admin-profile');
        if (modal) modal.classList.remove('hidden');

        if (focusAvatar) {
            setTimeout(() => {
                const avatarInput = document.getElementById('admin-avatar-input');
                if (avatarInput) avatarInput.click();
            }, 150);
        } else if (focusPassword) {
            setTimeout(() => {
                const pwdInput = document.getElementById('input-current-password');
                if (pwdInput) pwdInput.focus();
            }, 150);
        }
    }

    function closeModalProfile() {
        const modal = document.getElementById('modal-admin-profile');
        if (modal) modal.classList.add('hidden');
    }

    const modalProfileEl = document.getElementById('modal-admin-profile');
    if (modalProfileEl) {
        modalProfileEl.addEventListener('click', function(e) {
            if (e.target === this) closeModalProfile();
        });
    }

    function previewAdminAvatar(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('profile-preview-avatar');
                const defaultDiv = document.getElementById('profile-default-avatar');
                if (preview) {
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                }
                if (defaultDiv) {
                    defaultDiv.classList.add('hidden');
                }
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    /* ---- SweetAlert2 Admin Logout Confirmation ---- */
    function confirmAdminLogout() {
        const dropdown = document.getElementById('dropdown-admin-profile');
        const chevron = document.getElementById('chevron-admin-profile');
        if (dropdown) dropdown.classList.add('hidden');
        if (chevron) chevron.classList.remove('rotate-180');

        Swal.fire({
            title: 'Konfirmasi Keluar',
            text: 'Apakah Anda yakin ingin mengakhiri sesi login staf Desa Sukamaju?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#065f46',
            cancelButtonColor: '#94a3b8',
            confirmButtonText: '<i class="fa-solid fa-right-from-bracket mr-1.5"></i> Ya, Keluar',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            customClass: {
                popup: 'rounded-2xl shadow-2xl border border-slate-100 font-sans',
                confirmButton: 'rounded-xl font-bold text-xs px-4 py-2.5 shadow-sm',
                cancelButton: 'rounded-xl font-bold text-xs px-4 py-2.5',
                title: 'text-base font-extrabold text-slate-800',
                htmlContainer: 'text-xs text-slate-600'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "{{ route('admin.logout') }}";
            }
        });
    }

    /* ---- Global SweetAlert2 Confirm Helper ---- */
    // Gunakan: swalConfirm('Pesan?', function(){ form.submit() })
    function swalConfirm(message, onConfirm, options = {}) {
        Swal.fire({
            title: options.title || 'Konfirmasi Aksi',
            text: message,
            icon: options.icon || 'warning',
            showCancelButton: true,
            confirmButtonColor: options.confirmColor || '#065f46',
            cancelButtonColor: '#94a3b8',
            confirmButtonText: options.confirmText || '<i class="fa-solid fa-check mr-1"></i> Ya, Lanjutkan',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            customClass: {
                popup: 'rounded-2xl shadow-2xl font-sans',
                confirmButton: 'rounded-xl font-bold text-xs px-4 py-2.5 shadow-sm',
                cancelButton: 'rounded-xl font-bold text-xs px-4 py-2.5',
                title: 'text-base font-extrabold text-slate-800',
                htmlContainer: 'text-xs text-slate-500'
            }
        }).then((result) => {
            if (result.isConfirmed && typeof onConfirm === 'function') {
                onConfirm();
            }
        });
    }

    /* ---- Global SweetAlert2 Interceptor for [data-confirm] Forms / Buttons ---- */
    document.addEventListener('click', function (e) {
        const trigger = e.target.closest('[data-confirm]');
        if (!trigger) return;

        e.preventDefault();
        e.stopPropagation();

        const form = trigger.closest('form');
        const message = trigger.getAttribute('data-confirm') || 'Apakah Anda yakin ingin melanjutkan?';
        const title = trigger.getAttribute('data-confirm-title') || 'Konfirmasi Tindakan';
        const icon = trigger.getAttribute('data-confirm-icon') || 'warning';
        const confirmBtnText = trigger.getAttribute('data-confirm-btn') || '<i class="fa-solid fa-check mr-1"></i> Ya, Lanjutkan';
        const confirmBtnColor = trigger.getAttribute('data-confirm-color') || (icon === 'warning' || icon === 'error' ? '#e11d48' : '#065f46');

        Swal.fire({
            title: title,
            text: message,
            icon: icon,
            showCancelButton: true,
            confirmButtonColor: confirmBtnColor,
            cancelButtonColor: '#94a3b8',
            confirmButtonText: confirmBtnText,
            cancelButtonText: 'Batal',
            reverseButtons: true,
            customClass: {
                popup: 'rounded-3xl shadow-2xl font-sans p-6',
                confirmButton: 'rounded-xl font-bold text-xs px-5 py-2.5 shadow-sm',
                cancelButton: 'rounded-xl font-bold text-xs px-5 py-2.5',
                title: 'text-base font-extrabold text-slate-900',
                htmlContainer: 'text-xs text-slate-600 mt-1'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                if (form) {
                    form.submit();
                } else if (trigger.tagName === 'A' && trigger.href) {
                    window.location.href = trigger.href;
                }
            }
        });
    });

    /* ---- SweetAlert2 Popup Notifications (Flash Session) ---- */
    document.addEventListener('DOMContentLoaded', function () {
        @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: {!! json_encode(session('success')) !!},
            showConfirmButton: true,
            confirmButtonText: 'Tutup',
            confirmButtonColor: '#065f46',
            timer: 3500,
            timerProgressBar: true,
            customClass: {
                popup: 'rounded-3xl shadow-2xl p-6 font-sans',
                confirmButton: 'rounded-xl font-bold text-xs px-6 py-2.5 shadow-md',
                title: 'text-lg font-black text-slate-800 mt-2',
                htmlContainer: 'text-xs text-slate-600 mt-1 font-medium'
            }
        });
        @endif

        @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Perhatian / Terjadi Kesalahan',
            text: {!! json_encode(session('error')) !!},
            showConfirmButton: true,
            confirmButtonText: 'Mengerti',
            confirmButtonColor: '#e11d48',
            customClass: {
                popup: 'rounded-3xl shadow-2xl p-6 font-sans',
                confirmButton: 'rounded-xl font-bold text-xs px-6 py-2.5 shadow-md',
                title: 'text-lg font-black text-slate-800 mt-2',
                htmlContainer: 'text-xs text-slate-600 mt-1 font-medium'
            }
        });
        @elseif(isset($errors) && $errors->any())
        Swal.fire({
            icon: 'error',
            title: 'Data Belum Lengkap / Tidak Valid',
            html: {!! json_encode('<ul style="text-align:left;list-style:disc;padding-left:18px;margin:0;"><li>' . implode('</li><li>', array_map('e', $errors->all())) . '</li></ul>') !!},
            showConfirmButton: true,
            confirmButtonText: 'Perbaiki',
            confirmButtonColor: '#e11d48',
            customClass: {
                popup: 'rounded-3xl shadow-2xl p-6 font-sans',
                confirmButton: 'rounded-xl font-bold text-xs px-6 py-2.5 shadow-md',
                title: 'text-lg font-black text-slate-800 mt-2',
                htmlContainer: 'text-xs text-slate-600 mt-2 font-medium'
            }
        });
        @endif

        @if(session('info'))
        Swal.fire({
            icon: 'info',
            title: 'Informasi',
            text: {!! json_encode(session('info')) !!},
            showConfirmButton: true,
            confirmButtonText: 'Baik',
            confirmButtonColor: '#0284c7',
            timer: 3500,
            timerProgressBar: true,
            customClass: {
                popup: 'rounded-3xl shadow-2xl p-6 font-sans',
                confirmButton: 'rounded-xl font-bold text-xs px-6 py-2.5 shadow-md',
                title: 'text-lg font-black text-slate-800 mt-2',
                htmlContainer: 'text-xs text-slate-600 mt-1 font-medium'
            }
        });
        @endif
    });
</script>

@stack('scripts')
</html>
