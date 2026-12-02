<!-- =====================================================
     HERO SECTION — Slogan & Akses 24 Jam
====================================================== -->
<section class="relative bg-gradient-to-b from-emerald-900 via-emerald-800 to-emerald-900 text-white overflow-hidden">
    <!-- Subtle SVG background grid pattern -->
    <div class="absolute inset-0 opacity-[0.05]"
         style="background-image: url(&quot;data:image/svg+xml,%3Csvg width='40' height='40' viewBox='0 0 40 40' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23ffffff' fill-opacity='1' fill-rule='evenodd'%3E%3Ccircle cx='20' cy='20' r='1'/%3E%3C/g%3E%3C/svg%3E&quot;);">
    </div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 lg:py-20">

        <!-- RUNNING TEXT STRIP -->
        <div class="mb-6 bg-emerald-950/90 border border-emerald-700/60 rounded-xl py-2 px-3 text-xs shadow-xl backdrop-blur-md overflow-hidden">
            <div class="flex items-center gap-2">
                <span class="bg-amber-400 text-slate-900 font-extrabold px-2.5 py-1 rounded-lg shrink-0 text-[10px] uppercase tracking-wider shadow-sm flex items-center gap-1">
                    <i class="fa-solid fa-bullhorn text-slate-900 text-[9px]"></i>
                    <span class="hidden sm:inline">INFO</span> LAYANAN
                </span>
                <marquee behavior="scroll" direction="left" scrollamount="4" class="text-emerald-100 font-semibold text-[11px] leading-none">
                    <i class="fa-solid fa-location-dot text-amber-300 mr-1"></i> Lokasi: Kantor Pelayanan Desa Sukamaju, Kec. Cibungbulang, Kab. Bogor &nbsp;&nbsp;•&nbsp;&nbsp; <i class="fa-solid fa-clock text-amber-300 mr-1"></i> Jam Pelayanan: <strong>Senin – Jumat 08.00 – 15.00 WIB</strong> &nbsp;&nbsp;•&nbsp;&nbsp; <i class="fa-solid fa-globe text-amber-300 mr-1"></i> Pengajuan Surat Digital Aktif <strong>24 Jam</strong>
                </marquee>
            </div>
        </div>

        {{-- Mobile: flex row (teks kiri, foto kanan). Desktop: grid 12-col --}}
        <div class="flex flex-col lg:grid lg:grid-cols-12 lg:gap-10 lg:items-center">

            {{-- MOBILE: baris atas = teks kiri + foto kanan berdampingan --}}
            <div class="lg:col-span-7 lg:text-left">

                {{-- Mobile layout: 2 kolom (teks | foto) --}}
                <div class="flex gap-4 items-center lg:block">

                    {{-- KIRI: Teks Hero --}}
                    <div class="flex-1 min-w-0">
                        <h1 class="text-2xl sm:text-4xl lg:text-5xl font-extrabold text-white leading-tight mb-2 sm:mb-5 tracking-tight">
                            Pelayanan Administrasi &amp; Informasi Desa <span class="text-amber-300">Sukamaju</span>
                        </h1>

                        <p class="text-emerald-100/90 text-[11px] sm:text-base leading-relaxed mb-4 sm:mb-8 font-medium">
                            <em class="hidden sm:inline">"Mewujudkan pelayanan publik desa yang cepat, transparan, dan mudah diakses 24 jam mandiri dari rumah Anda."</em>
                            <em class="sm:hidden">Layanan administrasi desa cepat, transparan &amp; mudah 24 jam.</em>
                        </p>

                        <a href="{{ route('citizen.login') }}"
                           class="inline-flex items-center gap-1.5 px-4 py-2.5 sm:px-8 sm:py-4 bg-amber-400 hover:bg-amber-300 text-slate-900 font-extrabold rounded-xl sm:rounded-2xl text-xs sm:text-base transition duration-200 shadow-lg active:scale-95">
                            <i class="fa-solid fa-file-pen text-slate-900 text-xs sm:text-base"></i>
                            <span>Ajukan Surat Online</span>
                        </a>
                    </div>

                    {{-- KANAN (mobile only): Foto kecil --}}
                    <div class="w-28 sm:w-36 shrink-0 lg:hidden">
                        <div class="relative rounded-2xl overflow-hidden shadow-xl border border-emerald-500/30 bg-emerald-950" style="height:120px;">
                            <img src="{{ asset('images/kantor-desa.jpg') }}"
                                 alt="Kantor Desa Sukamaju"
                                 class="w-full h-full object-cover object-center">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 to-transparent"></div>
                            <p class="absolute bottom-1.5 left-2 right-2 text-[8px] sm:text-[9px] text-white font-bold leading-tight">Kantor Desa Sukamaju</p>
                        </div>
                    </div>
                </div>

                {{-- Stats: 4 kolom di bawah teks --}}
                <div class="mt-5 sm:mt-10 pt-4 sm:pt-6 border-t border-emerald-700/60 grid grid-cols-4 gap-2 sm:gap-4 text-left">
                    <div>
                        <p class="text-base sm:text-2xl font-black text-amber-300">4.850+</p>
                        <p class="text-[9px] sm:text-xs text-emerald-200 font-medium leading-tight">Penduduk</p>
                    </div>
                    <div>
                        <p class="text-base sm:text-2xl font-black text-amber-300">1.280+</p>
                        <p class="text-[9px] sm:text-xs text-emerald-200 font-medium leading-tight">Surat Terbit</p>
                    </div>
                    <div>
                        <p class="text-base sm:text-2xl font-black text-amber-300">1 Hari</p>
                        <p class="text-[9px] sm:text-xs text-emerald-200 font-medium leading-tight">Est. Selesai</p>
                    </div>
                    <div>
                        <p class="text-base sm:text-2xl font-black text-amber-300">Gratis</p>
                        <p class="text-[9px] sm:text-xs text-emerald-200 font-medium leading-tight">Tanpa Biaya</p>
                    </div>
                </div>
            </div>

            {{-- RIGHT COLUMN: Foto Kantor — hanya tampil di tablet/desktop (di mobile sudah ada inline) --}}
            <div class="col-span-12 lg:col-span-5 hidden lg:flex mt-0">
                <div class="relative group w-full min-h-[200px] sm:min-h-[360px] lg:min-h-[460px] rounded-2xl sm:rounded-3xl overflow-hidden shadow-2xl border-2 border-emerald-500/30 bg-emerald-950 flex flex-col justify-end">

                    <!-- Background Photo -->
                    <div class="absolute inset-0 overflow-hidden">
                        <img src="{{ asset('images/kantor-desa.jpg') }}"
                             alt="Kantor Desa Sukamaju"
                             class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/30 to-transparent"></div>
                        <div class="absolute inset-0 ring-1 ring-inset ring-white/10 rounded-2xl sm:rounded-3xl"></div>
                    </div>

                    <!-- Bottom Info -->
                    <div class="relative z-10 p-4 sm:p-7 text-white space-y-1">
                        <h3 class="text-base sm:text-3xl font-extrabold text-white tracking-tight leading-tight">
                            Kantor Desa Sukamaju
                        </h3>
                        <p class="text-[11px] sm:text-sm text-slate-200/90 leading-relaxed hidden sm:block">
                            Pusat pelayanan administrasi kependudukan dan balai musyawarah warga Kecamatan Cibungbulang.
                        </p>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>


<!-- =====================================================
     PROFIL DESA SECTION
====================================================== -->
<section id="profil" class="bg-white py-16 sm:py-20 border-b border-slate-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center max-w-3xl mx-auto mb-12">
            <p class="text-xs font-bold tracking-widest text-emerald-700 uppercase mb-2">Profil & Visi Desa</p>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Mengenal Desa Sukamaju</h2>
            <p class="text-slate-600 text-sm mt-3 leading-relaxed">
                Desa Sukamaju terus berinovasi dalam memberikan pelayanan publik yang ramah, efisien, dan transparan bagi seluruh warga Kecamatan Cibungbulang, Kabupaten Bogor.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Visi -->
            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm hover:shadow-md hover:border-emerald-400 transition">
                <div class="w-12 h-12 rounded-xl bg-emerald-100 flex items-center justify-center mb-4 shadow-xs">
                    <i class="fa-solid fa-eye text-xl text-emerald-700"></i>
                </div>
                <h3 class="text-base font-bold text-slate-900 mb-2">Visi Desa</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    "Mewujudkan Desa Sukamaju yang Mandiri, Sejahtera, dan Terdepan dalam Pelayanan Digital yang Transparan."
                </p>
            </div>

            <!-- Misi 1 -->
            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm hover:shadow-md hover:border-emerald-400 transition">
                <div class="w-12 h-12 rounded-xl bg-emerald-100 flex items-center justify-center mb-4 shadow-xs">
                    <i class="fa-solid fa-bolt-lightning text-xl text-emerald-700"></i>
                </div>
                <h3 class="text-base font-bold text-slate-900 mb-2">Pelayanan Cepat &amp; Mudah</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Memberikan kemudahan pengurusan surat secara mandiri dengan kejelasan status dan tanpa pungutan biaya.
                </p>
            </div>

            <!-- Misi 2 -->
            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm hover:shadow-md hover:border-emerald-400 transition">
                <div class="w-12 h-12 rounded-xl bg-emerald-100 flex items-center justify-center mb-4 shadow-xs">
                    <i class="fa-solid fa-scale-balanced text-xl text-emerald-700"></i>
                </div>
                <h3 class="text-base font-bold text-slate-900 mb-2">Transparansi Anggaran</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Mewujudkan keterbukaan informasi publik terkait penggunaan APBDes untuk pembangunan dan kesejahteraan warga.
                </p>
            </div>
        </div>

    </div>
</section>


<!-- =====================================================
     PERANGKAT & STAF DESA SECTION (GRID RESMI)
====================================================== -->
<section id="perangkat" class="bg-white py-16 sm:py-20 border-b border-slate-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center max-w-2xl mx-auto mb-12">
            <p class="text-xs font-bold tracking-widest text-emerald-700 uppercase mb-2">Pemerintahan Desa</p>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Perangkat &amp; Staf Desa Sukamaju</h2>
            <p class="text-slate-500 text-sm mt-2">Periode 2021 – 2027 • Kenali para pelayan publik yang siap membantu warga dalam proses administrasi dan pelayanan desa.</p>
        </div>

        @php
            $headOfficial = $officials->first(fn($o) => str_contains(strtolower($o->position), 'kepala desa')) ?? $officials->first();
            $otherOfficials = $officials->filter(fn($o) => $headOfficial ? $o->id !== $headOfficial->id : true);
        @endphp

        @if($headOfficial)
        <!-- Kepala Desa (Featured Utama) -->
        <div class="flex justify-center mb-10">
            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm text-center max-w-xs w-full hover:shadow-md hover:border-emerald-400 transition">
                <div class="w-28 h-36 rounded-2xl bg-gradient-to-br from-emerald-700 to-emerald-900 flex items-center justify-center mx-auto mb-4 shadow-lg border-2 border-emerald-500 overflow-hidden">
                    @if($headOfficial->image)
                        <img src="{{ asset('storage/' . $headOfficial->image) }}" alt="{{ $headOfficial->name }}" class="w-full h-full object-cover object-center">
                    @else
                        <i class="fa-solid fa-user-tie text-4xl text-amber-300"></i>
                    @endif
                </div>
                <span class="inline-block bg-amber-100 text-amber-800 text-[10px] font-extrabold px-3 py-1 rounded-full border border-amber-300 mb-2 uppercase tracking-wider">
                    {{ $headOfficial->position }}
                </span>
                <h3 class="font-extrabold text-slate-900 text-base mt-1">{{ $headOfficial->name }}</h3>
                @if($headOfficial->nip)
                    <p class="text-[10px] text-slate-400 font-mono mt-0.5">NIP: {{ $headOfficial->nip }}</p>
                @endif
            </div>
        </div>
        @endif

        <!-- Grid Perangkat & Staf Desa (Otomatis Bertambah dari Admin) -->
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-5">
            @forelse($otherOfficials as $off)
                <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm text-center hover:shadow-md hover:border-emerald-400 transition flex flex-col justify-between">
                    <div>
                        <div class="w-24 h-32 rounded-2xl bg-emerald-100 flex items-center justify-center mx-auto mb-3 overflow-hidden shadow-sm border border-slate-100">
                            @if($off->image)
                                <img src="{{ asset('storage/' . $off->image) }}" alt="{{ $off->name }}" class="w-full h-full object-cover object-center">
                            @else
                                <i class="fa-solid fa-user text-2xl text-emerald-700"></i>
                            @endif
                        </div>
                        <span class="text-[10px] font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 rounded-full inline-block mb-1.5 truncate max-w-full">
                            {{ $off->position }}
                        </span>
                        <h4 class="font-bold text-slate-900 text-xs sm:text-sm mt-0.5 leading-snug">
                            {{ $off->name }}
                        </h4>
                        @if($off->nip)
                            <p class="text-[9px] text-slate-400 font-mono mt-1">NIP: {{ $off->nip }}</p>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-8 text-slate-400 text-xs">
                    Data perangkat desa akan segera diperbarui.
                </div>
            @endforelse
        </div>

        <p class="text-center text-xs text-slate-400 mt-10">Data perangkat desa dapat berubah. Untuk informasi terkini hubungi kantor desa.</p>

    </div>
</section>





<!-- =====================================================
     LAYANAN SURAT — Persyaratan & Pengajuan
====================================================== -->
<section id="layanan" class="bg-white py-16 sm:py-20 border-b border-slate-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="mb-12 text-center max-w-2xl mx-auto">
            <p class="text-xs font-bold tracking-widest text-emerald-700 uppercase mb-2">Layanan Administrasi</p>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Jenis &amp; Persyaratan Surat</h2>
            <p class="text-slate-500 text-sm mt-2">Daftar &amp; isi formulir surat yang Anda perlukan secara online. Setelah disetujui, surat fisik resmi siap diambil di kantor desa.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

            <!-- Card 1: Surat Domisili -->
            <div class="bg-slate-50/70 border border-slate-200 rounded-2xl p-6 shadow-sm flex flex-col justify-between hover:border-emerald-500 transition">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-11 h-11 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold">
                            <i class="fa-solid fa-house-chimney text-lg text-emerald-800"></i>
                        </div>
                        <span class="text-[11px] font-bold bg-emerald-100 text-emerald-800 px-3 py-1 rounded-full">Prosedur: 1 Hari Kerja</span>
                    </div>
                    <h3 class="font-bold text-slate-900 text-base mb-2">Surat Keterangan Domisili</h3>
                    <p class="text-xs text-slate-600 leading-relaxed mb-4">
                        Keterangan tempat tinggal resmi warga untuk keperluan perbankan, pendaftaran sekolah/kerja, dan administrasi lainnya.
                    </p>
                    
                    <div class="bg-white p-3.5 rounded-xl border border-slate-200 text-xs mb-4 space-y-1.5">
                        <p class="font-bold text-slate-800 mb-1"><i class="fa-solid fa-clipboard-list text-emerald-600 mr-1"></i> Dokumen Persyaratan:</p>
                        <p class="text-slate-600">• Surat Pengantar RT/RW Setempat</p>
                        <p class="text-slate-600">• Scan KTP Asli Pemohon</p>
                        <p class="text-slate-600">• Scan Kartu Keluarga (KK) Asli</p>
                    </div>
                </div>

                <a href="{{ route('citizen.login') }}"
                   class="inline-flex items-center justify-between w-full px-4 py-3 bg-emerald-700 hover:bg-emerald-800 text-white font-bold rounded-xl text-xs transition">
                    <span>Isi Form Surat Domisili</span>
                    <i class="fa-solid fa-arrow-right text-xs"></i>
                </a>
            </div>

            <!-- Card 2: Pengantar KTP/KK -->
            <div class="bg-slate-50/70 border border-slate-200 rounded-2xl p-6 shadow-sm flex flex-col justify-between hover:border-emerald-500 transition">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-11 h-11 rounded-xl bg-blue-100 text-blue-800 flex items-center justify-center font-bold">
                            <i class="fa-solid fa-id-card text-lg text-blue-800"></i>
                        </div>
                        <span class="text-[11px] font-bold bg-emerald-100 text-emerald-800 px-3 py-1 rounded-full">Prosedur: 1 Hari Kerja</span>
                    </div>
                    <h3 class="font-bold text-slate-900 text-base mb-2">Surat Pengantar KTP / KK</h3>
                    <p class="text-xs text-slate-600 leading-relaxed mb-4">
                        Pengantar resmi desa untuk penerbitan KTP-el baru, perpanjangan, atau perubahan data Kartu Keluarga di Kecamatan.
                    </p>

                    <div class="bg-white p-3.5 rounded-xl border border-slate-200 text-xs mb-4 space-y-1.5">
                        <p class="font-bold text-slate-800 mb-1"><i class="fa-solid fa-clipboard-list text-blue-600 mr-1"></i> Dokumen Persyaratan:</p>
                        <p class="text-slate-600">• Surat Pengantar RT/RW Setempat</p>
                        <p class="text-slate-600">• Scan Kartu Keluarga (KK) Asli</p>
                        <p class="text-slate-600">• KTP Lama (jika perpanjangan)</p>
                    </div>
                </div>

                <a href="{{ route('citizen.login') }}"
                   class="inline-flex items-center justify-between w-full px-4 py-3 bg-emerald-700 hover:bg-emerald-800 text-white font-bold rounded-xl text-xs transition">
                    <span>Isi Form Pengantar KTP/KK</span>
                    <i class="fa-solid fa-arrow-right text-xs"></i>
                </a>
            </div>

            <!-- Card 3: SKTM -->
            <div class="bg-slate-50/70 border border-slate-200 rounded-2xl p-6 shadow-sm flex flex-col justify-between hover:border-emerald-500 transition">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-11 h-11 rounded-xl bg-amber-100 text-amber-800 flex items-center justify-center font-bold">
                            <i class="fa-solid fa-hand-holding-heart text-lg text-amber-800"></i>
                        </div>
                        <span class="text-[11px] font-bold bg-emerald-100 text-emerald-800 px-3 py-1 rounded-full">Prosedur: 1 Hari Kerja</span>
                    </div>
                    <h3 class="font-bold text-slate-900 text-base mb-2">Surat Keterangan Tidak Mampu (SKTM)</h3>
                    <p class="text-xs text-slate-600 leading-relaxed mb-4">
                        Diperlukan untuk pengajuan beasiswa sekolah/kuliah, pengobatan RS/BPJS, dan program bantuan sosial.
                    </p>

                    <div class="bg-white p-3.5 rounded-xl border border-slate-200 text-xs mb-4 space-y-1.5">
                        <p class="font-bold text-slate-800 mb-1"><i class="fa-solid fa-clipboard-list text-amber-600 mr-1"></i> Dokumen Persyaratan:</p>
                        <p class="text-slate-600">• Surat Pengantar RT/RW Setempat</p>
                        <p class="text-slate-600">• Scan KTP & KK Pemohon</p>
                        <p class="text-slate-600">• Keterangan Tujuan SKTM</p>
                    </div>
                </div>

                <a href="{{ route('citizen.login') }}"
                   class="inline-flex items-center justify-between w-full px-4 py-3 bg-emerald-700 hover:bg-emerald-800 text-white font-bold rounded-xl text-xs transition">
                    <span>Isi Form SKTM Online</span>
                    <i class="fa-solid fa-arrow-right text-xs"></i>
                </a>
            </div>

            <!-- Card 4: SKU -->
            <div class="bg-slate-50/70 border border-slate-200 rounded-2xl p-6 shadow-sm flex flex-col justify-between hover:border-emerald-500 transition">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-11 h-11 rounded-xl bg-purple-100 text-purple-800 flex items-center justify-center font-bold">
                            <i class="fa-solid fa-store text-lg text-purple-800"></i>
                        </div>
                        <span class="text-[11px] font-bold bg-emerald-100 text-emerald-800 px-3 py-1 rounded-full">Prosedur: 1 Hari Kerja</span>
                    </div>
                    <h3 class="font-bold text-slate-900 text-base mb-2">Surat Keterangan Usaha (SKU)</h3>
                    <p class="text-xs text-slate-600 leading-relaxed mb-4">
                        Keterangan kepemilikan usaha UMKM warga untuk syarat pengajuan Kredit Usaha Rakyat (KUR) bank atau legalitas usaha.
                    </p>

                    <div class="bg-white p-3.5 rounded-xl border border-slate-200 text-xs mb-4 space-y-1.5">
                        <p class="font-bold text-slate-800 mb-1"><i class="fa-solid fa-clipboard-list text-purple-600 mr-1"></i> Dokumen Persyaratan:</p>
                        <p class="text-slate-600">• Surat Pengantar RT/RW Setempat</p>
                        <p class="text-slate-600">• Scan KTP & KK Pemilik Usaha</p>
                        <p class="text-slate-600">• Detail Nama & Lokasi Usaha</p>
                    </div>
                </div>

                <a href="{{ route('citizen.login') }}"
                   class="inline-flex items-center justify-between w-full px-4 py-3 bg-emerald-700 hover:bg-emerald-800 text-white font-bold rounded-xl text-xs transition">
                    <span>Isi Form SKU Usaha</span>
                    <i class="fa-solid fa-arrow-right text-xs"></i>
                </a>
            </div>

        </div>

    </div>
</section>


<!-- =====================================================
     ALUR PENGAJUAN SURAT (4 Langkah Mudah)
====================================================== -->
<section id="cara-kerja" class="bg-slate-50/70 py-16 sm:py-20 border-b border-slate-200/80">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center mb-12">
            <p class="text-xs font-bold tracking-widest text-emerald-700 uppercase mb-2">Panduan Prosedur</p>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Alur Pengajuan Surat Digital</h2>
            <p class="text-slate-500 text-sm mt-2">Proses pengajuan online mandiri dari rumah hingga pengambilan surat fisik resmi di kantor desa.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

            <!-- Step 1 -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm relative">
                <div class="w-10 h-10 rounded-xl bg-emerald-700 text-amber-300 font-extrabold text-base flex items-center justify-center mb-4">1</div>
                <h3 class="font-bold text-slate-900 text-sm mb-2">Daftar & Login Akun</h3>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Mendaftar akun warga menggunakan NIK dan No. WhatsApp untuk mengakses formulir.
                </p>
            </div>

            <!-- Step 2 -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm relative">
                <div class="w-10 h-10 rounded-xl bg-emerald-700 text-amber-300 font-extrabold text-base flex items-center justify-center mb-4">2</div>
                <h3 class="font-bold text-slate-900 text-sm mb-2">Isi Form & Unggah Berkas</h3>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Lengkapi formulir data diri dan unggah lampiran dokumen pendukung (KTP/KK + Surat Pengantar RT/RW).
                </p>
            </div>

            <!-- Step 3 -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm relative">
                <div class="w-10 h-10 rounded-xl bg-emerald-700 text-amber-300 font-extrabold text-base flex items-center justify-center mb-4">3</div>
                <h3 class="font-bold text-slate-900 text-sm mb-2">Verifikasi Admin Desa</h3>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Staf desa memeriksa keabsahan berkas. Setelah valid, admin menyetujui pengajuan.
                </p>
            </div>

            <!-- Step 4 -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm relative">
                <div class="w-10 h-10 rounded-xl bg-emerald-700 text-amber-300 font-extrabold text-base flex items-center justify-center mb-4">4</div>
                <h3 class="font-bold text-slate-900 text-sm mb-2">Ambil Surat di Kantor</h3>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Cukup datang membawa KTP asli &amp; tunjukkan notifikasi Email atau Whatsapp bahwa surat telah siap diambil di loket pelayanan desa.
                </p>
            </div>

        </div>

    </div>
</section>


<!-- =====================================================
     CEK STATUS NIK
====================================================== -->
<section id="cek-status" class="bg-white py-16 sm:py-20 border-b border-slate-200/80">
    <div class="max-w-xl mx-auto px-6">

        <div class="text-center mb-10">
            <p class="text-xs font-bold tracking-widest text-emerald-700 uppercase mb-2">Pelacakan Berkas</p>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Cek Status Pengajuan NIK</h2>
            <p class="text-slate-500 text-sm mt-2">Masukkan 16 digit NIK Anda untuk memantau progres verifikasi surat.</p>
        </div>

        <div class="bg-slate-50/80 rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-6 space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Nomor Induk Kependudukan (NIK)</label>
                    <input id="nik-input" type="text" maxlength="16"
                           placeholder="Masukkan 16 digit NIK Anda"
                           class="w-full px-4 py-3.5 rounded-xl border border-slate-300 font-mono text-sm font-bold text-slate-900 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 transition placeholder:font-normal placeholder:text-slate-400">
                    <p id="nik-error" class="hidden text-xs text-red-500 mt-2 font-medium flex items-center gap-1.5">
                        <i class="fa-solid fa-triangle-exclamation text-rose-500"></i>
                        <span>NIK harus terdiri dari 16 digit angka.</span>
                    </p>
                </div>
                <button onclick="checkNikStatus()"
                        class="w-full py-3.5 bg-emerald-700 hover:bg-emerald-800 text-white font-bold rounded-xl transition active:scale-95 text-sm shadow-md flex items-center justify-center gap-2">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <span>Lacak Status Berkas</span>
                </button>
                <div class="flex flex-wrap items-center gap-2 pt-2 border-t border-slate-200">
                    <span class="text-[11px] text-slate-400 font-medium">Demo NIK:</span>
                    <button onclick="fillNikDemo('3201012345670001')" class="px-2.5 py-1 text-[11px] bg-emerald-100 text-emerald-800 rounded-lg font-bold border border-emerald-300 hover:bg-emerald-200 transition">Selesai (PDF Ready)</button>
                    <button onclick="fillNikDemo('3201012345670002')" class="px-2.5 py-1 text-[11px] bg-amber-100 text-amber-900 rounded-lg font-bold border border-amber-300 hover:bg-amber-200 transition">Proses Verifikasi</button>
                </div>
            </div>

            <!-- Loading -->
            <div id="tracker-loading-box" class="hidden border-t border-slate-200 px-6 py-8 text-center bg-white">
                <div class="w-8 h-8 border-3 border-emerald-200 border-t-emerald-700 rounded-full animate-spin mx-auto mb-3"></div>
                <p class="text-sm text-slate-500 font-semibold">Memeriksa status pengajuan ke server desa...</p>
            </div>

            <!-- Not Found Box -->
            <div id="tracker-not-found-box" class="hidden border-t border-slate-200 px-6 py-6 bg-rose-50/50 text-center space-y-2">
                <div class="w-10 h-10 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center mx-auto text-lg">
                    <i class="fa-solid fa-file-circle-xmark"></i>
                </div>
                <h4 class="text-xs font-bold text-slate-800">Data Pengajuan Tidak Ditemukan</h4>
                <p id="tracker-not-found-msg" class="text-xs text-slate-600 max-w-sm mx-auto leading-relaxed"></p>
                <div class="pt-2">
                    <a href="{{ route('citizen.login') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-700 hover:bg-emerald-800 text-white rounded-lg text-[11px] font-bold shadow-sm transition">
                        <i class="fa-solid fa-plus-circle"></i> Ajukan Surat di Portal Warga
                    </a>
                </div>
            </div>

            <!-- Result -->
            <div id="tracker-result-box" class="hidden border-t border-slate-200 bg-white">
                <div class="px-6 py-5 flex justify-between items-start">
                    <div>
                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">NIK PEMOHON</p>
                        <p id="tracker-nik" class="text-sm font-mono font-extrabold text-slate-900 mt-0.5"></p>
                        <p id="tracker-reg-id" class="text-[10px] font-mono text-slate-500 mt-0.5"></p>
                    </div>
                    <div class="text-right">
                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">JENIS SURAT</p>
                        <p id="tracker-type" class="text-sm font-bold text-emerald-700 mt-0.5"></p>
                        <span id="tracker-status-badge" class="inline-block mt-1 text-[10px] px-2 py-0.5 rounded font-bold"></span>
                    </div>
                </div>

                <!-- Progress -->
                <div class="px-6 pb-2">
                    <div class="flex items-start">
                        @foreach([['1','Diajukan'],['2','Verifikasi'],['3','Disetujui'],['4','Siap Cetak']] as $index => $step)

                        {{-- Step circle + label --}}
                        <div class="flex flex-col items-center gap-1.5 shrink-0" style="width:32px;">
                            <div id="track-step-{{ $step[0] }}"
                                 class="w-8 h-8 rounded-full bg-slate-200 text-slate-400 flex items-center justify-center font-bold text-xs border-2 border-white shadow-sm z-10 relative">
                                {{ $step[0] }}
                            </div>
                            <p class="text-[10px] font-bold text-slate-600 text-center leading-tight whitespace-nowrap -mx-4">{{ $step[1] }}</p>
                            <p id="track-step-{{ $step[0] }}-date" class="text-[9px] text-slate-400 text-center">—</p>
                        </div>

                        {{-- Connector line (tidak ada setelah step terakhir) --}}
                        @if($index < 3)
                        <div class="flex-1 flex items-center" style="padding-top:14px;">
                            <div id="track-line-{{ $step[0] }}"
                                 class="h-0.5 w-full bg-slate-200 rounded-full transition-colors duration-500"></div>
                        </div>
                        @endif

                        @endforeach
                    </div>
                </div>

                <!-- Note box -->
                <div class="mx-6 mb-4 p-4 bg-emerald-800 border border-emerald-700 rounded-xl flex items-start gap-3">
                    <i class="fa-solid fa-circle-info text-emerald-300 mt-0.5 shrink-0"></i>
                    <p class="text-xs text-white leading-relaxed font-medium" id="tracker-status-desc"></p>
                </div>

                <!-- Action Button (Cetak / Unduh Surat jika sudah Verified) -->
                <div id="tracker-action-area" class="px-6 pb-6 hidden">
                    <a id="tracker-download-btn" href="#" target="_blank"
                       class="w-full py-3 bg-emerald-700 hover:bg-emerald-800 text-white font-bold rounded-xl transition text-xs flex items-center justify-center gap-2 shadow-md active:scale-95">
                        <i class="fa-solid fa-file-arrow-down text-emerald-200 text-sm"></i>
                        <span>Unduh / Cetak Surat Digital (PDF Mandiri)</span>
                    </a>
                </div>
            </div>
        </div>

    </div>
</section>


<!-- =====================================================
     TRANSPARANSI APBDes 2026
====================================================== -->
<section id="apbdes" class="bg-slate-50/70 py-16 sm:py-20 border-b border-slate-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="mb-10">
            <p class="text-xs font-bold tracking-widest text-emerald-700 uppercase mb-2">Keterbukaan Informasi</p>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">{{ $budget->title }}</h2>
            <p class="text-slate-500 text-sm mt-2 max-w-3xl leading-relaxed">{{ $budget->description }}</p>
        </div>

        @php
            $publicColors = ['#047857', '#0d9488', '#f59e0b', '#0284c7', '#8b5cf6', '#ec4899', '#10b981', '#6366f1'];
            $items = $budget->items;
        @endphp

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            {{-- Left Side: Summary Card + Grid of Dana Items (7 Cols) --}}
            <div class="lg:col-span-7 space-y-5">
                
                {{-- Total Budget Overview Card --}}
                <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <div>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-extrabold bg-emerald-50 text-emerald-800 border border-emerald-200 mb-2">
                            <i class="fa-solid fa-coins text-emerald-600"></i> Total Anggaran APBDes {{ $budget->year }}
                        </span>
                        <p class="text-2xl sm:text-3xl font-black text-slate-900">{{ $budget->total_revenue }}</p>
                        <p class="text-xs text-slate-400 mt-1">Transparansi anggaran desa untuk pembangunan dan kesejahteraan masyarakat.</p>
                    </div>
                    <div class="px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-center shrink-0 w-full sm:w-auto">
                        <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider block">Alokasi Dana</span>
                        <span class="text-sm font-black text-slate-800">{{ $items->count() }} Pos Anggaran</span>
                    </div>
                </div>

                {{-- Dynamic Items Grid --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @forelse($items as $idx => $item)
                        @php $c = $publicColors[$idx % count($publicColors)]; @endphp
                        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm hover:shadow-md transition flex flex-col justify-between">
                            <div>
                                <div class="flex items-start justify-between gap-2 mb-2">
                                    <div class="flex items-center gap-2">
                                        <span class="w-2.5 h-2.5 rounded-full shrink-0" style="background-color: {{ $c }};"></span>
                                        <h4 class="text-xs font-extrabold text-slate-800 line-clamp-1">{{ $item->name }}</h4>
                                    </div>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black text-emerald-800 bg-emerald-50 border border-emerald-200 shrink-0">
                                        {{ $item->percentage }}%
                                    </span>
                                </div>
                                <p class="text-xl font-black text-slate-900 mb-1.5">{{ $item->formatted_amount }}</p>
                                @if($item->description)
                                    <p class="text-xs text-slate-500 leading-relaxed line-clamp-2">{{ $item->description }}</p>
                                @endif
                            </div>
                            <div class="mt-4 w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                                <div class="h-2 rounded-full" style="width: {{ $item->percentage }}%; background-color: {{ $c }};"></div>
                            </div>
                        </div>
                    @empty
                        <div class="sm:col-span-2 p-8 text-center bg-white rounded-2xl border border-slate-200 text-slate-400">
                            <p class="text-sm font-bold text-slate-600">Data Alokasi Dana Belum Tersedia</p>
                            <p class="text-xs mt-1">Data anggaran akan segera diperbarui oleh Pemerintah Desa.</p>
                        </div>
                    @endforelse
                </div>

            </div>

            {{-- Right Side: Doughnut Chart Visualization (5 Cols) --}}
            <div class="lg:col-span-5">
                <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm flex flex-col items-center">
                    <div class="w-full flex items-center justify-between pb-3 mb-2 border-b border-slate-100">
                        <span class="text-xs font-extrabold text-slate-800 flex items-center gap-2">
                            <i class="fa-solid fa-chart-pie text-emerald-700"></i> Diagram Proporsi APBDes
                        </span>
                        <span class="text-[10px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200">
                            Tahun {{ $budget->year }}
                        </span>
                    </div>

                    <div class="relative w-56 h-56 my-3">
                        <canvas id="publicBudgetChart" width="224" height="224"></canvas>
                        <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none text-center px-4">
                            <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider">Total Dana</span>
                            <span class="text-xs font-black text-slate-900 leading-tight">
                                {{ $budget->total_revenue }}
                            </span>
                            <span class="text-[9px] font-bold text-emerald-600 mt-0.5">100% Terpetakan</span>
                        </div>
                    </div>

                    {{-- Chart Legend --}}
                    <div class="w-full space-y-2 pt-3 border-t border-slate-100">
                        @foreach($items as $idx => $item)
                        @php $c = $publicColors[$idx % count($publicColors)]; @endphp
                        <div class="flex items-center justify-between text-xs py-1">
                            <div class="flex items-center gap-2 min-w-0 pr-2">
                                <span class="w-2.5 h-2.5 rounded-full shrink-0" style="background-color: {{ $c }};"></span>
                                <span class="text-slate-600 font-semibold truncate">{{ $item->name }}</span>
                            </div>
                            <span class="font-black text-slate-900 shrink-0">{{ $item->percentage }}%</span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

        </div>

    </div>
</section>


<!-- =====================================================
     ANNOUNCEMENT & PENGUMUMAN DESA
======================================================= -->
<section id="pengumuman" class="bg-slate-50/70 py-16 sm:py-20 border-b border-slate-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-10 gap-3">
            <div>
                <p class="text-xs font-bold tracking-widest text-emerald-700 uppercase mb-2">Agenda &amp; Informasi Resmi</p>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Pengumuman &amp; Event Desa</h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">Jadwal kegiatan masyarakat, posyandu keliling, dan edaran terkini Pemdes Sukamaju</p>
            </div>
            @if(count($announcements ?? []) > 0)
            <div class="hidden sm:flex items-center gap-2">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 font-bold text-xs">
                    <span class="w-2 h-2 rounded-full bg-emerald-600 animate-pulse"></span>
                    {{ count($announcements) }} Pengumuman Aktif
                </span>
            </div>
            @endif
        </div>

        @php
            $announcementsData = ($announcements ?? collect())->mapWithKeys(function($a) {
                return [$a->id => [
                    'id' => $a->id,
                    'title' => $a->title,
                    'content' => $a->content,
                    'type' => $a->type,
                    'type_label' => match($a->type) {
                        'event' => 'Event Kegiatan Desa',
                        'posyandu' => 'Layanan Posyandu',
                        'informasi' => 'Informasi Pelayanan',
                        default => 'Pengumuman Resmi',
                    },
                    'badge_class' => match($a->type) {
                        'event' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                        'posyandu' => 'bg-teal-50 text-teal-800 border-teal-200',
                        'informasi' => 'bg-blue-50 text-blue-800 border-blue-200',
                        default => 'bg-amber-50 text-amber-800 border-amber-200',
                    },
                    'event_date' => $a->event_date ? $a->event_date->translatedFormat('l, d F Y - H:i') : null,
                    'event_end_date' => $a->event_end_date ? ($a->event_end_date->isSameDay($a->event_date) ? $a->event_end_date->format('H:i') : $a->event_end_date->translatedFormat('l, d F Y - H:i')) : null,
                    'location' => $a->location,
                    'image_url' => $a->image ? asset('storage/' . $a->image) : null,
                    'created_date' => $a->created_at ? $a->created_at->translatedFormat('d F Y') : null,
                ]];
            });
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($announcements as $item)
            @php
                $typeInfo = match($item->type) {
                    'event' => [
                        'label' => 'Event Desa',
                        'icon' => 'fa-calendar-days',
                        'pill' => 'bg-emerald-600/95 text-white border-emerald-400/50',
                        'icon_color' => 'text-emerald-400',
                    ],
                    'posyandu' => [
                        'label' => 'Layanan Posyandu',
                        'icon' => 'fa-heart-pulse',
                        'pill' => 'bg-teal-600/95 text-white border-teal-400/50',
                        'icon_color' => 'text-teal-400',
                    ],
                    'informasi' => [
                        'label' => 'Informasi Pelayanan',
                        'icon' => 'fa-circle-info',
                        'pill' => 'bg-blue-600/95 text-white border-blue-400/50',
                        'icon_color' => 'text-blue-400',
                    ],
                    default => [
                        'label' => 'Pengumuman Resmi',
                        'icon' => 'fa-bullhorn',
                        'pill' => 'bg-amber-600/95 text-white border-amber-400/50',
                        'icon_color' => 'text-amber-400',
                    ],
                };
            @endphp
            <div onclick="openDetailPengumuman({{ $item->id }})"
                 class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden flex flex-col justify-between hover:shadow-xl hover:border-emerald-500/60 transition-all duration-300 group cursor-pointer">
                
                {{-- Banner Header (Uniform height h-48) --}}
                <div class="h-48 w-full relative overflow-hidden bg-slate-900 shrink-0 border-b border-slate-100">
                    @if($item->image)
                        <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        {{-- Bottom subtle gradient for contrast --}}
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-slate-950/20 to-transparent"></div>
                    @else
                        {{-- Elegant branded dark graphic banner when no photo exists --}}
                        <div class="w-full h-full bg-gradient-to-br from-slate-900 via-emerald-950 to-slate-900 relative flex items-center justify-center overflow-hidden">
                            {{-- Ambient background watermark --}}
                            <div class="absolute -right-4 -bottom-6 text-emerald-500/10 text-8xl pointer-events-none select-none">
                                <i class="fa-solid {{ $typeInfo['icon'] }}"></i>
                            </div>
                            <div class="relative z-10 flex flex-col items-center justify-center text-center px-4">
                                <div class="w-14 h-14 rounded-2xl bg-white/10 backdrop-blur-md border border-white/15 flex items-center justify-center text-2xl {{ $typeInfo['icon_color'] }} shadow-inner group-hover:scale-110 group-hover:text-amber-300 transition-all duration-300">
                                    <i class="fa-solid {{ $typeInfo['icon'] }}"></i>
                                </div>
                                <span class="text-[9px] font-extrabold uppercase tracking-widest text-emerald-300/80 mt-2">Pemdes Sukamaju</span>
                            </div>
                        </div>
                    @endif

                    {{-- Floating Type Badge on top-left --}}
                    <div class="absolute top-3 left-3 z-10">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-extrabold shadow-md backdrop-blur-md border {{ $typeInfo['pill'] }}">
                            <i class="fa-solid {{ $typeInfo['icon'] }} text-[9px]"></i>
                            {{ $typeInfo['label'] }}
                        </span>
                    </div>

                    {{-- Hover expand icon on top-right --}}
                    <div class="absolute top-3 right-3 z-10 opacity-0 group-hover:opacity-100 transition-opacity">
                        <span class="w-8 h-8 rounded-full bg-slate-900/70 backdrop-blur-md text-white flex items-center justify-center text-xs shadow-md">
                            <i class="fa-solid fa-expand"></i>
                        </span>
                    </div>
                </div>

                {{-- Card Content Body --}}
                <div class="p-5 flex-1 flex flex-col justify-between">
                    <div>
                        {{-- Date or Agenda Badge --}}
                        <div class="flex items-center gap-2 mb-2.5 flex-wrap">
                            @if($item->event_date)
                                <span class="text-[10px] font-bold text-emerald-800 bg-emerald-50 border border-emerald-200/80 px-2.5 py-1 rounded-lg inline-flex items-center">
                                    <i class="fa-regular fa-clock text-emerald-600 mr-1.5"></i>
                                    {{ $item->event_date->translatedFormat('d M Y, H:i') }}
                                    @if($item->event_end_date)
                                        &ndash; {{ $item->event_end_date->isSameDay($item->event_date) ? $item->event_end_date->format('H:i') : $item->event_end_date->translatedFormat('d M Y, H:i') }}
                                    @endif
                                    WIB
                                </span>
                            @else
                                <span class="text-[10px] font-semibold text-slate-500 bg-slate-100 px-2.5 py-1 rounded-lg inline-flex items-center">
                                    <i class="fa-regular fa-calendar text-slate-400 mr-1.5"></i>
                                    {{ $item->created_at ? $item->created_at->translatedFormat('d F Y') : 'Pengumuman Resmi' }}
                                </span>
                            @endif
                        </div>

                        {{-- Title with min-h for strict alignment --}}
                        <h3 class="font-extrabold text-slate-900 text-sm sm:text-base leading-snug mb-2 group-hover:text-emerald-700 transition line-clamp-2 min-h-[2.6rem]">
                            {{ $item->title }}
                        </h3>

                        {{-- Excerpt --}}
                        <p class="text-xs text-slate-600 leading-relaxed line-clamp-2 mb-3">
                            {{ $item->content }}
                        </p>
                    </div>

                    <div>
                        {{-- Location if exists --}}
                        @if($item->location)
                        <div class="flex items-center text-[11px] text-slate-500 font-medium truncate mb-3">
                            <i class="fa-solid fa-location-dot text-rose-500 mr-1.5 shrink-0"></i>
                            <span class="truncate">{{ $item->location }}</span>
                        </div>
                        @endif

                        {{-- Card Footer --}}
                        <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                            <span class="text-[10px] font-bold text-slate-400 flex items-center gap-1">
                                <i class="fa-solid fa-circle-check text-emerald-600 text-[9px]"></i> Resmi Desa
                            </span>
                            <span class="text-xs font-bold text-emerald-700 group-hover:text-emerald-800 flex items-center gap-1.5 shrink-0 group-hover:translate-x-1 transition-transform">
                                Baca Selengkapnya <i class="fa-solid fa-arrow-right text-[10px]"></i>
                            </span>
                        </div>
                    </div>
                </div>

            </div>
            @empty
            <div class="col-span-full bg-white rounded-2xl border border-slate-200 p-10 text-center shadow-sm">
                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-700 flex items-center justify-center mx-auto mb-3 text-lg">
                    <i class="fa-solid fa-bullhorn"></i>
                </div>
                <h4 class="font-bold text-slate-800 text-sm mb-1">Belum Ada Pengumuman Baru</h4>
                <p class="text-xs text-slate-500 max-w-md mx-auto">Semua agenda desa dan jadwal pelayanan publik akan dipublikasikan di sini secara berkala.</p>
            </div>
            @endforelse
        </div>

    </div>
</section>


<!-- =====================================================
     KABAR & KEGIATAN DESA
====================================================== -->
<section id="berita" class="bg-white py-16 sm:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex items-end justify-between mb-10">
            <div>
                <p class="text-xs font-bold tracking-widest text-emerald-700 uppercase mb-2">Informasi Terkini</p>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Kabar & Kegiatan Desa Sukamaju</h2>
            </div>
        </div>

        @php
            $activitiesData = ($activities ?? collect())->mapWithKeys(function($act) {
                return [$act->id => [
                    'id' => $act->id,
                    'title' => $act->title,
                    'category' => $act->category ?? 'Kabar Desa',
                    'date_formatted' => $act->activity_date ? $act->activity_date->translatedFormat('l, d F Y') : ($act->created_at ? $act->created_at->translatedFormat('l, d F Y') : now()->translatedFormat('l, d F Y')),
                    'image_url' => $act->image ? asset('storage/' . $act->image) : null,
                    'description' => $act->description,
                ]];
            });
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($activities as $act)
            <!-- Berita Card -->
            <article onclick="openDetailKegiatan({{ $act->id }})"
                     class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden hover:shadow-xl hover:border-emerald-500/60 transition-all duration-300 flex flex-col justify-between cursor-pointer group">
                
                {{-- Banner Header (Uniform height h-48 matching Pengumuman) --}}
                <div class="h-48 w-full relative overflow-hidden bg-slate-900 shrink-0 border-b border-slate-100">
                    @if($act->image)
                        <img src="{{ asset('storage/' . $act->image) }}" alt="{{ $act->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-slate-950/20 to-transparent"></div>
                    @else
                        {{-- Elegant branded dark graphic banner when no photo exists --}}
                        <div class="w-full h-full bg-gradient-to-br from-slate-900 via-emerald-950 to-slate-900 relative flex items-center justify-center overflow-hidden">
                            <div class="absolute -right-4 -bottom-6 text-emerald-500/10 text-8xl pointer-events-none select-none">
                                <i class="fa-solid fa-newspaper"></i>
                            </div>
                            <div class="relative z-10 flex flex-col items-center justify-center text-center px-4">
                                <div class="w-14 h-14 rounded-2xl bg-white/10 backdrop-blur-md border border-white/15 flex items-center justify-center text-2xl text-emerald-400 shadow-inner group-hover:scale-110 group-hover:text-amber-300 transition-all duration-300">
                                    <i class="fa-solid fa-camera-retro"></i>
                                </div>
                                <span class="text-[9px] font-extrabold uppercase tracking-widest text-emerald-300/80 mt-2">Dokumentasi Desa</span>
                            </div>
                        </div>
                    @endif

                    {{-- Floating Category Badge on top-left --}}
                    <div class="absolute top-3 left-3 z-10">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-extrabold shadow-md backdrop-blur-md bg-slate-900/80 text-emerald-300 border border-emerald-500/40">
                            <i class="fa-solid fa-tag text-[9px] text-amber-300"></i>
                            {{ $act->category ?? 'Kegiatan Desa' }}
                        </span>
                    </div>

                    {{-- Hover expand icon on top-right --}}
                    <div class="absolute top-3 right-3 z-10 opacity-0 group-hover:opacity-100 transition-opacity">
                        <span class="w-8 h-8 rounded-full bg-slate-900/70 backdrop-blur-md text-white flex items-center justify-center text-xs shadow-md">
                            <i class="fa-solid fa-expand"></i>
                        </span>
                    </div>
                </div>

                {{-- Card Content Body --}}
                <div class="p-5 flex-1 flex flex-col justify-between">
                    <div>
                        {{-- Date Badge --}}
                        <div class="flex items-center gap-2 mb-2.5">
                            <span class="text-[10px] font-semibold text-slate-500 bg-slate-100 px-2.5 py-1 rounded-lg inline-flex items-center">
                                <i class="fa-regular fa-calendar-check text-emerald-600 mr-1.5"></i>
                                {{ $act->activity_date ? $act->activity_date->translatedFormat('d F Y') : ($act->created_at ? $act->created_at->translatedFormat('d F Y') : now()->translatedFormat('d F Y')) }}
                            </span>
                        </div>

                        {{-- Title with min-h for strict alignment --}}
                        <h3 class="font-extrabold text-slate-900 text-sm sm:text-base leading-snug mb-2 group-hover:text-emerald-700 transition line-clamp-2 min-h-[2.6rem]">
                            {{ $act->title }}
                        </h3>

                        {{-- Description --}}
                        <p class="text-xs text-slate-600 leading-relaxed line-clamp-3 mb-3">
                            {{ $act->description }}
                        </p>
                    </div>

                    {{-- Card Footer --}}
                    <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                        <span class="text-xs font-bold text-emerald-700 group-hover:text-emerald-800 flex items-center gap-1.5 group-hover:translate-x-1 transition-transform">
                            Baca Selengkapnya <i class="fa-solid fa-arrow-right text-[10px]"></i>
                        </span>
                        <span class="text-[10px] font-semibold text-slate-400 flex items-center gap-1">
                            <i class="fa-regular fa-eye mr-0.5"></i> Detail Kegiatan
                        </span>
                    </div>
                </div>

            </article>
            @empty
            <div class="col-span-full bg-white rounded-2xl border border-slate-200 p-10 text-center shadow-sm">
                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-700 flex items-center justify-center mx-auto mb-3 text-lg">
                    <i class="fa-solid fa-newspaper"></i>
                </div>
                <h4 class="font-bold text-slate-800 text-sm mb-1">Belum Ada Kabar Kegiatan</h4>
                <p class="text-xs text-slate-500 max-w-md mx-auto">Dokumentasi dan informasi kegiatan desa terbaru akan ditampilkan di sini.</p>
            </div>
            @endforelse
        </div>

    </div>
</section>

<!-- =====================================================
     MODAL DETAIL PENGUMUMAN & EVENT DESA
====================================================== -->
<div id="modalDetailPengumuman" class="hidden fixed inset-0 z-50 bg-slate-950/70 backdrop-blur-sm flex items-center justify-center p-3 sm:p-4">
    <div class="w-full max-w-2xl bg-white dark:bg-slate-900 rounded-3xl shadow-2xl overflow-hidden flex flex-col max-h-[90vh] border border-slate-200 dark:border-slate-800 animate-in fade-in zoom-in-95 duration-200">
        
        <!-- Header / Banner Image (Responsive, tidak terpotong & bisa diklik perbesar) -->
        <div id="ann_modal_img_container" class="relative w-full bg-slate-950 flex items-center justify-center overflow-hidden shrink-0 hidden group/img">
            <img id="ann_modal_img" src="" alt="Banner Pengumuman"
                 onclick="openImageLightbox(this.src, document.getElementById('ann_modal_title').textContent)"
                 class="w-full h-auto max-h-[45vh] sm:max-h-[52vh] object-contain cursor-zoom-in transition duration-300 group-hover/img:opacity-95">
            <span class="pointer-events-none absolute bottom-3 left-3 px-2.5 py-1 rounded-full bg-slate-900/75 text-white text-[10px] font-bold backdrop-blur-md flex items-center gap-1.5 opacity-90 sm:opacity-0 sm:group-hover/img:opacity-100 transition">
                <i class="fa-solid fa-magnifying-glass-plus text-emerald-400"></i> Klik foto untuk perbesar
            </span>
            <button type="button" onclick="closeDetailPengumuman()" class="absolute top-3 right-3 w-9 h-9 rounded-full bg-slate-900/75 hover:bg-slate-900 text-white flex items-center justify-center backdrop-blur-md transition shadow-md">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        <!-- Top bar if no image -->
        <div id="ann_modal_header_no_img" class="p-5 border-b border-slate-100 dark:border-slate-800 flex justify-between items-center shrink-0 bg-slate-50 dark:bg-slate-800/80">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center text-sm font-bold">
                    <i class="fa-solid fa-bullhorn"></i>
                </div>
                <div>
                    <h4 class="font-extrabold text-sm text-slate-900 dark:text-white">Pengumuman Resmi Desa</h4>
                    <p class="text-[11px] text-slate-500">Pemerintah Desa Sukamaju</p>
                </div>
            </div>
            <button type="button" onclick="closeDetailPengumuman()" class="text-slate-400 hover:text-slate-700 dark:hover:text-slate-200 text-lg transition p-1">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <!-- Scrollable Content Body -->
        <div class="flex-1 overflow-y-auto p-6 space-y-4 text-slate-700 dark:text-slate-200">
            <!-- Badges -->
            <div class="flex items-center gap-2 flex-wrap">
                <span id="ann_modal_badge" class="text-xs font-extrabold px-3 py-1 rounded-full border"></span>
                <span id="ann_modal_date_badge" class="text-xs text-slate-600 bg-slate-100 px-3 py-1 rounded-full font-semibold hidden">
                    <i class="fa-regular fa-clock text-emerald-600 mr-1.5"></i><span id="ann_modal_date_text"></span>
                </span>
            </div>

            <!-- Title -->
            <h2 id="ann_modal_title" class="text-xl sm:text-2xl font-black text-slate-900 dark:text-white leading-snug"></h2>

            <!-- Location info box (if available) -->
            <div id="ann_modal_location_box" class="p-3.5 rounded-2xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200/80 dark:border-rose-800/60 text-slate-700 dark:text-slate-200 flex items-center gap-2.5 text-xs font-semibold hidden">
                <div class="w-7 h-7 rounded-lg bg-rose-100 dark:bg-rose-900/60 text-rose-600 dark:text-rose-300 flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-location-dot"></i>
                </div>
                <div>
                    <span class="text-[10px] uppercase font-bold text-rose-700 dark:text-rose-300 tracking-wider block">Lokasi Kegiatan:</span>
                    <span id="ann_modal_location_text" class="text-xs text-slate-800 dark:text-white font-bold"></span>
                </div>
            </div>

            <!-- Full Announcement Content -->
            <div class="pt-2 border-t border-slate-100 dark:border-slate-800">
                <div id="ann_modal_content" class="text-xs sm:text-sm text-slate-700 dark:text-slate-300 leading-relaxed whitespace-pre-line font-medium"></div>
            </div>
        </div>

        <!-- Modal Footer -->
        <div class="shrink-0 px-6 py-4 border-t border-slate-100 dark:border-slate-800 bg-slate-50 dark:bg-slate-800/80 flex items-center justify-between">
            <span class="text-xs text-slate-400 font-medium">
                <i class="fa-solid fa-shield-halved text-emerald-600 mr-1"></i> Informasi Resmi Desa Sukamaju
            </span>
            <button type="button" onclick="closeDetailPengumuman()" class="px-5 py-2.5 bg-slate-200 hover:bg-slate-300 text-slate-700 dark:bg-slate-700 dark:text-slate-200 font-bold rounded-xl text-xs transition">
                Tutup
            </button>
        </div>
    </div>
</div>

<!-- =====================================================
     MODAL DETAIL KABAR & KEGIATAN DESA (GALERI)
====================================================== -->
<div id="modalDetailKegiatan" class="hidden fixed inset-0 z-50 bg-slate-950/70 backdrop-blur-sm flex items-center justify-center p-3 sm:p-4">
    <div class="w-full max-w-2xl bg-white dark:bg-slate-900 rounded-3xl shadow-2xl overflow-hidden flex flex-col max-h-[90vh] border border-slate-200 dark:border-slate-800 animate-in fade-in zoom-in-95 duration-200">
        
        <!-- Header / Activity Image (Responsive, tidak terpotong & bisa diklik perbesar) -->
        <div id="act_modal_img_container" class="relative w-full bg-slate-950 flex items-center justify-center overflow-hidden shrink-0 hidden group/img">
            <img id="act_modal_img" src="" alt="Foto Kegiatan"
                 onclick="openImageLightbox(this.src, document.getElementById('act_modal_title').textContent)"
                 class="w-full h-auto max-h-[45vh] sm:max-h-[52vh] object-contain cursor-zoom-in transition duration-300 group-hover/img:opacity-95">
            <span class="pointer-events-none absolute bottom-3 left-3 px-2.5 py-1 rounded-full bg-slate-900/75 text-white text-[10px] font-bold backdrop-blur-md flex items-center gap-1.5 opacity-90 sm:opacity-0 sm:group-hover/img:opacity-100 transition">
                <i class="fa-solid fa-magnifying-glass-plus text-emerald-400"></i> Klik foto untuk perbesar
            </span>
            <button type="button" onclick="closeDetailKegiatan()" class="absolute top-3 right-3 w-9 h-9 rounded-full bg-slate-900/75 hover:bg-slate-900 text-white flex items-center justify-center backdrop-blur-md transition shadow-md">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        <!-- Top bar if no image -->
        <div id="act_modal_header_no_img" class="p-5 border-b border-slate-100 dark:border-slate-800 flex justify-between items-center shrink-0 bg-slate-50 dark:bg-slate-800/80">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center text-sm font-bold">
                    <i class="fa-regular fa-newspaper"></i>
                </div>
                <div>
                    <h4 class="font-extrabold text-sm text-slate-900 dark:text-white">Kabar & Kegiatan Desa</h4>
                    <p class="text-[11px] text-slate-500">Pemerintah Desa Sukamaju</p>
                </div>
            </div>
            <button type="button" onclick="closeDetailKegiatan()" class="text-slate-400 hover:text-slate-700 dark:hover:text-slate-200 text-lg transition p-1">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <!-- Scrollable Content Body -->
        <div class="flex-1 overflow-y-auto p-6 space-y-4 text-slate-700 dark:text-slate-200">
            <!-- Badges -->
            <div class="flex items-center gap-2 flex-wrap">
                <span id="act_modal_category" class="text-xs font-extrabold px-3 py-1 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200"></span>
                <span id="act_modal_date" class="text-xs text-slate-600 bg-slate-100 px-3 py-1 rounded-full font-semibold">
                    <i class="fa-regular fa-calendar text-emerald-600 mr-1.5"></i><span id="act_modal_date_text"></span>
                </span>
            </div>

            <!-- Title -->
            <h2 id="act_modal_title" class="text-xl sm:text-2xl font-black text-slate-900 dark:text-white leading-snug"></h2>

            <!-- Full Description -->
            <div class="pt-2 border-t border-slate-100 dark:border-slate-800">
                <div id="act_modal_description" class="text-xs sm:text-sm text-slate-700 dark:text-slate-300 leading-relaxed whitespace-pre-line font-medium"></div>
            </div>
        </div>

        <!-- Modal Footer -->
        <div class="shrink-0 px-6 py-4 border-t border-slate-100 dark:border-slate-800 bg-slate-50 dark:bg-slate-800/80 flex items-center justify-between">
            <span class="text-xs text-slate-400 font-medium">
                <i class="fa-solid fa-camera-retro text-emerald-600 mr-1"></i> Dokumentasi Kegiatan Desa Sukamaju
            </span>
            <button type="button" onclick="closeDetailKegiatan()" class="px-5 py-2.5 bg-slate-200 hover:bg-slate-300 text-slate-700 dark:bg-slate-700 dark:text-slate-200 font-bold rounded-xl text-xs transition">
                Tutup
            </button>
        </div>
    </div>
</div>


<!-- =====================================================
     LIGHTBOX FULLSCREEN FOTO (EVENT & GALERI)
====================================================== -->
<div id="modalImageLightbox" onclick="if(event.target === this) closeImageLightbox()" class="hidden fixed inset-0 z-[60] bg-slate-950/90 backdrop-blur-md flex flex-col items-center justify-center p-3 sm:p-6">
    <button type="button" onclick="closeImageLightbox()" class="absolute top-4 right-4 w-10 h-10 rounded-full bg-white/15 hover:bg-white/25 text-white flex items-center justify-center transition shadow-lg">
        <i class="fa-solid fa-xmark text-base"></i>
    </button>
    <img id="lightbox_img" src="" alt="Preview Foto" class="max-w-full max-h-[85vh] w-auto h-auto object-contain rounded-2xl shadow-2xl">
    <p id="lightbox_caption" class="mt-3 text-xs sm:text-sm font-bold text-slate-200 text-center max-w-2xl px-4"></p>
</div>

@push('scripts')
<script>
    const mockDatabase = {
        '3201012345670001': {
            nik: '3201012345670001', type: 'Surat Keterangan Domisili', step: 4,
            dates: ['20 Aug', '20 Aug', '20 Aug', 'Hari ini'],
            desc: 'Surat telah selesai diverifikasi & disahkan! Notifikasi WhatsApp telah dikirim. Cukup datang ke loket pelayanan kantor desa dengan membawa KTP asli dan menunjukkan notifikasi WhatsApp untuk mengambil surat.'
        },
        '3201012345670002': {
            nik: '3201012345670002', type: 'Surat Keterangan Usaha (SKU)', step: 2,
            dates: ['20 Aug', 'Hari ini', '—', '—'],
            desc: 'Berkas pengajuan telah masuk dan saat ini sedang dalam pemeriksaan validitas data KTP & KK oleh Operator Desa Sukamaju.'
        }
    };

    function fillNikDemo(nik) {
        document.getElementById('nik-input').value = nik;
        checkNikStatus();
        document.getElementById('cek-status').scrollIntoView({ behavior: 'smooth' });
    }

    function checkNikStatus() {
        const input = document.getElementById('nik-input').value.trim();
        const error = document.getElementById('nik-error');
        const resultBox = document.getElementById('tracker-result-box');
        const notFoundBox = document.getElementById('tracker-not-found-box');
        const loadingBox = document.getElementById('tracker-loading-box');
        const actionArea = document.getElementById('tracker-action-area');
        const downloadBtn = document.getElementById('tracker-download-btn');

        if (!/^\d{16}$/.test(input)) {
            error.classList.remove('hidden');
            resultBox.classList.add('hidden');
            if (notFoundBox) notFoundBox.classList.add('hidden');
            return;
        }

        error.classList.add('hidden');
        resultBox.classList.add('hidden');
        if (notFoundBox) notFoundBox.classList.add('hidden');
        loadingBox.classList.remove('hidden');

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

        fetch('{{ route('public.check-nik-status') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({ nik: input })
        })
        .then(res => res.json())
        .then(data => {
            loadingBox.classList.add('hidden');

            if (!data.success || !data.found) {
                if (notFoundBox) {
                    notFoundBox.classList.remove('hidden');
                    document.getElementById('tracker-not-found-msg').innerText = data.message || 'Data pengajuan dengan NIK tersebut tidak ditemukan.';
                }
                return;
            }

            resultBox.classList.remove('hidden');

            const maskedNik = data.nik.substring(0, 6) + ' **** **** ' + data.nik.slice(-2);
            document.getElementById('tracker-nik').innerText = maskedNik;
            document.getElementById('tracker-reg-id').innerText = data.registration_id ? 'No. Reg: ' + data.registration_id : '';
            document.getElementById('tracker-type').innerText = data.type;
            document.getElementById('tracker-status-desc').innerText = data.desc;

            const badgeEl = document.getElementById('tracker-status-badge');
            if (badgeEl) {
                badgeEl.innerText = data.status_text;
                if (data.status === 'verified') {
                    badgeEl.className = 'inline-block mt-1 text-[10px] px-2 py-0.5 rounded font-extrabold bg-emerald-100 text-emerald-800 border border-emerald-300';
                } else if (data.status === 'rejected') {
                    badgeEl.className = 'inline-block mt-1 text-[10px] px-2 py-0.5 rounded font-extrabold bg-rose-100 text-rose-800 border border-rose-300';
                } else {
                    badgeEl.className = 'inline-block mt-1 text-[10px] px-2 py-0.5 rounded font-extrabold bg-amber-100 text-amber-800 border border-amber-300';
                }
            }

            // Garis penghubung antar step
            for (let i = 1; i <= 3; i++) {
                const lineEl = document.getElementById('track-line-' + i);
                if (lineEl) {
                    lineEl.className = i < data.step
                        ? 'h-0.5 w-full bg-emerald-600 rounded-full transition-colors duration-500'
                        : 'h-0.5 w-full bg-slate-200 rounded-full transition-colors duration-500';
                }
            }

            // Step status & tanggal
            for (let i = 1; i <= 4; i++) {
                const stepEl = document.getElementById('track-step-' + i);
                const dateEl = document.getElementById('track-step-' + i + '-date');
                if (dateEl && data.dates && data.dates[i - 1]) {
                    dateEl.innerText = data.dates[i - 1];
                }

                if (i <= data.step) {
                    stepEl.className = 'w-8 h-8 rounded-full bg-emerald-700 text-white flex items-center justify-center font-bold text-xs border-2 border-white shadow-sm z-10';
                    stepEl.innerHTML = '<i class="fa-solid fa-check"></i>';
                } else {
                    stepEl.className = 'w-8 h-8 rounded-full bg-slate-200 text-slate-400 flex items-center justify-center font-bold text-xs border-2 border-white shadow-sm z-10';
                    stepEl.innerText = i;
                }
            }

            // Tombol download jika surat sudah terverifikasi
            if (data.download_url && actionArea && downloadBtn) {
                downloadBtn.href = data.download_url;
                actionArea.classList.remove('hidden');
            } else if (actionArea) {
                actionArea.classList.add('hidden');
            }
        })
        .catch(err => {
            console.error('Error tracking NIK:', err);
            loadingBox.classList.add('hidden');
            if (notFoundBox) {
                notFoundBox.classList.remove('hidden');
                document.getElementById('tracker-not-found-msg').innerText = 'Gagal memuat status pengajuan. Silakan coba beberapa saat lagi.';
            }
        });
    }

    // Public APBDes Chart Initialization
    document.addEventListener('DOMContentLoaded', function() {
        const publicChartEl = document.getElementById('publicBudgetChart');
        if (publicChartEl) {
            const ctx = publicChartEl.getContext('2d');
            const pLabels = @json($items->pluck('name'));
            const pData = @json($items->pluck('amount')->map(fn($v) => (float)$v));
            const pPcts = @json($items->pluck('percentage'));
            const pColors = @json(array_slice($publicColors, 0, count($items)));

            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: pLabels,
                    datasets: [{
                        data: pData,
                        backgroundColor: pColors,
                        borderWidth: 2,
                        borderColor: '#ffffff',
                        hoverOffset: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    cutout: '72%',
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#0f172a',
                            titleColor: '#ffffff',
                            bodyColor: '#e2e8f0',
                            padding: 10,
                            cornerRadius: 8,
                            callbacks: {
                                label: function(context) {
                                    const idx = context.dataIndex;
                                    const val = context.raw;
                                    const formatted = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(val);
                                    const pct = pPcts[idx] !== undefined ? ` (${pPcts[idx]}%)` : '';
                                    return ` ${formatted}${pct}`;
                                }
                            }
                        }
                    }
                }
            });
        }
    });

    /* ---- Modal Detail Pengumuman & Event ---- */
    const announcementsData = @json($announcementsData ?? []);
    const activitiesData = @json($activitiesData ?? []);

    function openDetailPengumuman(id) {
        const data = announcementsData[id];
        if (!data) return;

        document.getElementById('ann_modal_title').textContent = data.title;
        document.getElementById('ann_modal_content').textContent = data.content;

        // Badge
        const badgeEl = document.getElementById('ann_modal_badge');
        badgeEl.textContent = data.type_label;
        badgeEl.className = 'text-xs font-extrabold px-3 py-1 rounded-full border ' + data.badge_class;

        // Date
        const dateBadge = document.getElementById('ann_modal_date_badge');
        const dateText = document.getElementById('ann_modal_date_text');
        if (data.event_date) {
            dateText.textContent = data.event_date + (data.event_end_date ? ' s/d ' + data.event_end_date : '') + ' WIB';
            dateBadge.classList.remove('hidden');
        } else {
            dateBadge.classList.add('hidden');
        }

        // Location
        const locBox = document.getElementById('ann_modal_location_box');
        const locText = document.getElementById('ann_modal_location_text');
        if (data.location) {
            locText.textContent = data.location;
            locBox.classList.remove('hidden');
        } else {
            locBox.classList.add('hidden');
        }

        // Banner Image
        const imgContainer = document.getElementById('ann_modal_img_container');
        const headerNoImg = document.getElementById('ann_modal_header_no_img');
        const imgEl = document.getElementById('ann_modal_img');
        if (data.image_url) {
            imgEl.src = data.image_url;
            imgContainer.classList.remove('hidden');
            headerNoImg.classList.add('hidden');
        } else {
            imgContainer.classList.add('hidden');
            headerNoImg.classList.remove('hidden');
        }

        const modal = document.getElementById('modalDetailPengumuman');
        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }

    function closeDetailPengumuman() {
        const modal = document.getElementById('modalDetailPengumuman');
        if (modal) modal.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    /* ---- Modal Detail Kegiatan / Galeri ---- */
    function openDetailKegiatan(id) {
        const data = activitiesData[id];
        if (!data) return;

        document.getElementById('act_modal_title').textContent = data.title;
        document.getElementById('act_modal_description').textContent = data.description;
        document.getElementById('act_modal_category').textContent = data.category;
        document.getElementById('act_modal_date_text').textContent = data.date_formatted;

        const imgContainer = document.getElementById('act_modal_img_container');
        const headerNoImg = document.getElementById('act_modal_header_no_img');
        const imgEl = document.getElementById('act_modal_img');
        if (data.image_url) {
            imgEl.src = data.image_url;
            imgContainer.classList.remove('hidden');
            headerNoImg.classList.add('hidden');
        } else {
            imgContainer.classList.add('hidden');
            headerNoImg.classList.remove('hidden');
        }

        const modal = document.getElementById('modalDetailKegiatan');
        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }

    function closeDetailKegiatan() {
        const modal = document.getElementById('modalDetailKegiatan');
        if (modal) modal.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    function openImageLightbox(src, caption) {
        if (!src) return;
        const modal = document.getElementById('modalImageLightbox');
        const img = document.getElementById('lightbox_img');
        const cap = document.getElementById('lightbox_caption');
        if (img) img.src = src;
        if (cap) cap.textContent = caption || '';
        if (modal) modal.classList.remove('hidden');
    }

    function closeImageLightbox() {
        const modal = document.getElementById('modalImageLightbox');
        if (modal) modal.classList.add('hidden');
    }

    // Close on backdrop click & ESC
    document.addEventListener('DOMContentLoaded', function() {
        const annModal = document.getElementById('modalDetailPengumuman');
        if (annModal) {
            annModal.addEventListener('click', function(e) {
                if (e.target === this) closeDetailPengumuman();
            });
        }

        const actModal = document.getElementById('modalDetailKegiatan');
        if (actModal) {
            actModal.addEventListener('click', function(e) {
                if (e.target === this) closeDetailKegiatan();
            });
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                const lb = document.getElementById('modalImageLightbox');
                if (lb && !lb.classList.contains('hidden')) {
                    closeImageLightbox();
                    return;
                }
                closeDetailPengumuman();
                closeDetailKegiatan();
            }
        });
    });
</script>
@endpush
