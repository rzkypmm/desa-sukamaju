<!-- MAIN NAVBAR -->
<nav class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-slate-200 shadow-sm" id="main-nav">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-3.5 flex justify-between items-center">

        <!-- Brand -->
        <a href="{{ route('home') ?? '/' }}" class="flex items-center gap-3 group">
            <img src="{{ asset('images/logo.png') }}" alt="Logo Kabupaten Bogor - Desa Sukamaju" class="w-9 h-11 object-contain drop-shadow-sm group-hover:scale-105 transition-transform duration-200">
            <div>
                <div class="flex items-center gap-1.5">
                    <span class="text-slate-900 font-extrabold text-base tracking-tight leading-none">DESA SUKAMAJU</span>
                    <span class="bg-amber-100 text-amber-800 text-[9px] font-extrabold px-1.5 py-0.5 rounded border border-amber-200 leading-none">RESMI</span>
                </div>
                <span class="text-[10px] text-slate-500 font-semibold">Kec. Cibungbulang · Kab. Bogor</span>
            </div>
        </a>

        <!-- Desktop Navigation -->
        <div class="hidden lg:flex items-center gap-1" id="nav-links">
            <a href="#profil"     class="nav-link text-slate-600 hover:text-emerald-800 hover:bg-emerald-50 px-3 py-2 rounded-lg text-xs font-semibold transition">Profil Desa</a>
            <a href="#perangkat" class="nav-link text-slate-600 hover:text-emerald-800 hover:bg-emerald-50 px-3 py-2 rounded-lg text-xs font-semibold transition">Perangkat Desa</a>
            <a href="#layanan"    class="nav-link text-slate-600 hover:text-emerald-800 hover:bg-emerald-50 px-3 py-2 rounded-lg text-xs font-semibold transition">Layanan Surat</a>
            <a href="#cek-status" class="nav-link text-slate-600 hover:text-emerald-800 hover:bg-emerald-50 px-3 py-2 rounded-lg text-xs font-semibold transition">Cek Status</a>
            <a href="#berita"     class="nav-link text-slate-600 hover:text-emerald-800 hover:bg-emerald-50 px-3 py-2 rounded-lg text-xs font-semibold transition">Kabar Desa</a>
        </div>

        <!-- Actions -->
        <div class="flex items-center gap-2">

            <!-- Dark / Light Mode Toggle -->
            <button id="theme-toggle-public" onclick="toggleTheme()" class="theme-toggle-btn relative text-slate-500 hover:text-emerald-700 border-slate-200 hover:border-emerald-300 hover:bg-emerald-50" title="Ganti Mode Tampilan" aria-label="Toggle dark mode">
                <!-- Moon icon (shown in light mode) -->
                <svg class="icon-moon w-4.5 h-4.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" width="18" height="18">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z" />
                </svg>
                <!-- Sun icon (shown in dark mode) -->
                <svg class="icon-sun w-4.5 h-4.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" width="18" height="18">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />
                </svg>
            </button>

            <a href="{{ route('citizen.login') }}"
               class="hidden lg:inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold transition shadow-sm active:scale-95">
                <i class="fa-solid fa-right-to-bracket text-amber-300"></i>
                <span>Masuk Warga</span>
            </a>

            <!-- Mobile menu button -->
            <button id="mobile-menu-btn" onclick="toggleMobileMenu()"
                    class="lg:hidden p-2 rounded-lg hover:bg-slate-100 transition text-slate-600" aria-label="Toggle menu">
                <i class="fa-solid fa-bars text-base"></i>
            </button>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobile-menu" class="hidden lg:hidden border-t border-slate-100 bg-white px-4 py-3 space-y-1">
        <a href="#profil"     onclick="closeMobileMenu()" class="block px-3 py-2 rounded-lg text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">Profil Desa</a>
        <a href="#perangkat" onclick="closeMobileMenu()" class="block px-3 py-2 rounded-lg text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">Perangkat Desa</a>
        <a href="#layanan"    onclick="closeMobileMenu()" class="block px-3 py-2 rounded-lg text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">Layanan Surat</a>
        <a href="#cek-status" onclick="closeMobileMenu()" class="block px-3 py-2 rounded-lg text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">Cek Status NIK</a>
        <a href="#apbdes"     onclick="closeMobileMenu()" class="block px-3 py-2 rounded-lg text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">Transparansi APBDes</a>
        <a href="#berita"     onclick="closeMobileMenu()" class="block px-3 py-2 rounded-lg text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">Kabar Desa</a>
        <div class="pt-2 border-t border-slate-100">
            <a href="{{ route('citizen.login') }}" class="block px-3 py-2.5 rounded-lg text-sm font-bold text-white bg-emerald-700 text-center transition">Masuk Warga / Daftar</a>
        </div>
    </div>
</nav>

<script>
function toggleMobileMenu() {
    const menu = document.getElementById('mobile-menu');
    menu.classList.toggle('hidden');
}
function closeMobileMenu() {
    document.getElementById('mobile-menu').classList.add('hidden');
}

/* ---- Theme (Dark/Light) Logic ---- */
function applyTheme(isDark) {
    document.documentElement.classList.toggle('dark', isDark);
    localStorage.setItem('theme', isDark ? 'dark' : 'light');
}
function toggleTheme() {
    applyTheme(!document.documentElement.classList.contains('dark'));
}
// Apply saved theme immediately on load
(function() {
    const saved = localStorage.getItem('theme');
    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    applyTheme(saved ? saved === 'dark' : prefersDark);
})();
</script>
