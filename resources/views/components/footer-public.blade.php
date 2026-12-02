<footer class="bg-slate-950 text-slate-400 border-t border-slate-800">

    <!-- Bantuan / Buka Asisten Desa CTA Section (Integrated in Footer) -->
    <div class="bg-gradient-to-b from-slate-900 to-slate-950 py-12 px-4 sm:px-6 border-b border-slate-800/80">
        <div class="max-w-4xl mx-auto text-center">
            
            <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-emerald-900/80 border border-emerald-600/50 text-amber-300 mb-4 shadow-lg">
                <i class="fa-solid fa-headset text-2xl text-amber-300"></i>
            </div>

            <h3 class="text-xl sm:text-3xl font-extrabold text-white mb-2">Butuh Informasi atau Bantuan Pengurusan Surat?</h3>
            <p class="text-xs sm:text-sm text-slate-300 max-w-xl mx-auto mb-6 leading-relaxed">
                Asisten Pelayanan Desa kami siap membantu Anda <strong>24 Jam Mandiri</strong>. Kontak WhatsApp dan telepon kantor desa juga aktif pada jam pelayanan resmi.
            </p>

            <div class="flex flex-wrap gap-3 justify-center">
                <button onclick="window.cbToggle && window.cbToggle()"
                        class="px-5 py-3 bg-emerald-700 hover:bg-emerald-600 text-white font-bold rounded-xl text-xs sm:text-sm transition shadow-md active:scale-95 flex items-center gap-2">
                    <i class="fa-solid fa-robot text-amber-300 text-base"></i>
                    <span>Tanya Asisten Desa (24 Jam)</span>
                </button>

                <a href="https://wa.me/6281234567890" target="_blank"
                   class="px-5 py-3 bg-amber-400 hover:bg-amber-300 text-slate-900 font-extrabold rounded-xl text-xs sm:text-sm transition shadow-md active:scale-95 flex items-center gap-2">
                    <i class="fa-brands fa-whatsapp text-slate-900 text-lg"></i>
                    <span>WhatsApp Desa</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Main Footer Links & Info -->
    <div class="pt-12 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 grid grid-cols-1 md:grid-cols-12 gap-10 mb-10">
            
            <!-- Brand Info -->
            <div class="md:col-span-5 space-y-4">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo Kabupaten Bogor - Desa Sukamaju" class="w-10 h-12 object-contain drop-shadow">
                    <div>
                        <span class="font-extrabold text-white text-base tracking-tight block">PEMERINTAH DESA SUKAMAJU</span>
                        <span class="text-xs text-slate-500 font-semibold">Kecamatan Cibungbulang, Kabupaten Bogor</span>
                    </div>
                </div>
                <p class="text-xs text-slate-400 leading-relaxed max-w-sm">
                    Portal Pelayanan Digital Resmi Warga Desa Sukamaju. Menghadirkan akses informasi 24 jam dan kemudahan pengajuan surat online mandiri.
                </p>
            </div>

            <!-- Quick Links -->
            <div class="md:col-span-3 space-y-3">
                <h4 class="font-extrabold text-xs text-white uppercase tracking-wider">Navigasi Portal</h4>
                <ul class="space-y-2 text-xs">
                    <li><a href="#profil" class="hover:text-emerald-400 transition">Profil & Identitas Desa</a></li>
                    <li><a href="#perangkat" class="hover:text-emerald-400 transition">Perangkat & Staf Desa</a></li>
                    <li><a href="#layanan" class="hover:text-emerald-400 transition">Pengajuan Surat Digital</a></li>
                    <li><a href="#cek-status" class="hover:text-emerald-400 transition">Cek Status NIK</a></li>
                    <li><a href="#apbdes" class="hover:text-emerald-400 transition">Transparansi APBDes</a></li>
                </ul>
            </div>

            <!-- Address & Contact -->
            <div class="md:col-span-4 space-y-3">
                <h4 class="font-extrabold text-xs text-white uppercase tracking-wider">Kantor Pelayanan Desa</h4>
                <p class="text-xs leading-relaxed text-slate-400">
                    Jl. Raya Sukamaju No. 01, RT 01/RW 02<br>
                    Kec. Cibungbulang, Kab. Bogor, Jawa Barat 16630
                </p>
                <div class="text-xs space-y-1.5 pt-1 text-slate-300">
                    <p><i class="fa-solid fa-phone text-emerald-400 w-4 text-center mr-1"></i> (0251) 824-0110</p>
                    <p><i class="fa-brands fa-whatsapp text-emerald-400 w-4 text-center mr-1"></i> 0812-3456-7890</p>
                    <p><i class="fa-solid fa-envelope text-emerald-400 w-4 text-center mr-1"></i> pemdes@desasukamaju.desa.id</p>
                </div>
            </div>

        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 pt-6 border-t border-slate-900 text-center text-xs text-slate-500 flex flex-col sm:flex-row justify-between items-center gap-2">
            <p>© 2026 Pemerintah Desa Sukamaju. Hak Cipta Dilindungi.</p>
            <p class="text-[11px] text-slate-400">Sistem Informasi & Layanan Mandiri Desa</p>
        </div>
    </div>
</footer>
