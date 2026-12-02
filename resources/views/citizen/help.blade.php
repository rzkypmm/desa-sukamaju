@extends('layouts.citizen')

@section('title', 'Bantuan & FAQ - Portal Warga Desa Sukamaju')

@section('content')

<!-- PAGE HEADER WITH TEXTURE -->
<section class="bg-emerald-800 text-white py-6 border-b border-emerald-900 relative overflow-hidden">
    <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(#fff 1px, transparent 1px); background-size: 20px 20px;"></div>
    
    <div class="max-w-5xl mx-auto px-4 sm:px-6 relative z-10">
        <div class="inline-flex items-center gap-1.5 bg-white/10 border border-white/20 rounded-full px-2.5 py-0.5 text-[10px] text-emerald-100 mb-1">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
            <span>Panduan & FAQ Layanan</span>
        </div>
        <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight">Pusat Bantuan Warga</h1>
        <p class="text-emerald-100/90 text-xs font-medium mt-0.5">Temukan panduan pengajuan surat, format berkas, atau gunakan chatbot AI di pojok kanan bawah.</p>
    </div>
</section>

<!-- CONTENT SECTION -->
<section class="max-w-5xl mx-auto px-4 sm:px-6 py-8">
    <!-- FAQ SECTION -->
    <div class="mb-12">
        <h2 class="text-xl font-extrabold text-slate-900 dark:text-white mb-6">Pertanyaan yang Sering Diajukan</h2>

        <div class="space-y-3">
            <!-- FAQ Item 1 -->
            <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 overflow-hidden hover:shadow-md transition">
                <button onclick="toggleFaq(this)" class="w-full flex items-center justify-between p-4 hover:bg-slate-50 dark:hover:bg-slate-800/60 transition">
                    <div class="flex items-start gap-3 text-left">
                        <div class="w-5 h-5 rounded-full bg-emerald-100 dark:bg-emerald-950/80 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0 font-bold text-xs mt-0.5">
                            ?
                        </div>
                        <p class="font-semibold text-slate-900 dark:text-white">Bagaimana cara membuat pengajuan surat baru?</p>
                    </div>
                    <svg class="w-5 h-5 text-slate-400 transition transform" style="transform: rotate(0deg);">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
                    </svg>
                </button>
                <div class="faq-answer hidden border-t border-slate-200 dark:border-slate-800 px-4 py-4 text-sm text-slate-600 dark:text-slate-300 bg-slate-50 dark:bg-slate-950/70">
                    <ol class="list-decimal list-inside space-y-2">
                        <li>Klik tombol "Pengajuan Baru" di dashboard Anda</li>
                        <li>Pilih jenis surat yang Anda butuhkan</li>
                        <li>Isi formulir dengan data pribadi yang akurat</li>
                        <li>Upload dokumen pendukung sesuai persyaratan</li>
                        <li>Tekan tombol "Kirim Pengajuan"</li>
                        <li>Anda akan menerima konfirmasi via email</li>
                    </ol>
                </div>
            </div>

            <!-- FAQ Item 2 -->
            <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 overflow-hidden hover:shadow-md transition">
                <button onclick="toggleFaq(this)" class="w-full flex items-center justify-between p-4 hover:bg-slate-50 dark:hover:bg-slate-800/60 transition">
                    <div class="flex items-start gap-3 text-left">
                        <div class="w-5 h-5 rounded-full bg-emerald-100 dark:bg-emerald-950/80 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0 font-bold text-xs mt-0.5">
                            ?
                        </div>
                        <p class="font-semibold text-slate-900 dark:text-white">Berapa lama waktu pemrosesan surat?</p>
                    </div>
                    <svg class="w-5 h-5 text-slate-400 transition transform" style="transform: rotate(0deg);">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
                    </svg>
                </button>
                <div class="faq-answer hidden border-t border-slate-200 dark:border-slate-800 px-4 py-4 text-sm text-slate-600 dark:text-slate-300 bg-slate-50 dark:bg-slate-950/70">
                    <p class="mb-2">Waktu pemrosesan tergantung pada jenis surat dan kelengkapan dokumen:</p>
                    <ul class="list-disc list-inside space-y-1">
                        <li><strong>Surat Domisili:</strong> 1 hari kerja</li>
                        <li><strong>SKTM:</strong> 1 hari kerja</li>
                        <li><strong>SKU:</strong> 1 hari kerja</li>
                        <li><strong>Pengantar KTP:</strong> 1-2 hari kerja</li>
                    </ul>
                    <p class="mt-2 text-xs text-emerald-700 dark:text-emerald-400 font-semibold">Proses dimulai setelah dokumen terverifikasi lengkap oleh operator.</p>
                </div>
            </div>

            <!-- FAQ Item 3 -->
            <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 overflow-hidden hover:shadow-md transition">
                <button onclick="toggleFaq(this)" class="w-full flex items-center justify-between p-4 hover:bg-slate-50 dark:hover:bg-slate-800/60 transition">
                    <div class="flex items-start gap-3 text-left">
                        <div class="w-5 h-5 rounded-full bg-emerald-100 dark:bg-emerald-950/80 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0 font-bold text-xs mt-0.5">
                            ?
                        </div>
                        <p class="font-semibold text-slate-900 dark:text-white">Apa saja persyaratan dokumen untuk Surat Domisili?</p>
                    </div>
                    <svg class="w-5 h-5 text-slate-400 transition transform" style="transform: rotate(0deg);">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
                    </svg>
                </button>
                <div class="faq-answer hidden border-t border-slate-200 dark:border-slate-800 px-4 py-4 text-sm text-slate-600 dark:text-slate-300 bg-slate-50 dark:bg-slate-950/70">
                    <p class="mb-2 font-semibold text-slate-900 dark:text-white">Dokumen yang diperlukan:</p>
                    <ul class="list-disc list-inside space-y-1 mb-3">
                        <li>Fotokopi atau scan KTP asli</li>
                        <li>Fotokopi atau scan Kartu Keluarga</li>
                    </ul>
                    <p class="text-xs text-amber-700 dark:text-amber-400 font-semibold"><i class="fa-solid fa-triangle-exclamation text-amber-500 mr-1"></i>Pastikan dokumen terlihat jelas dan semua data terbaca. Dokumen buram dapat ditolak.</p>
                </div>
            </div>

            <!-- FAQ Item 4 -->
            <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 overflow-hidden hover:shadow-md transition">
                <button onclick="toggleFaq(this)" class="w-full flex items-center justify-between p-4 hover:bg-slate-50 dark:hover:bg-slate-800/60 transition">
                    <div class="flex items-start gap-3 text-left">
                        <div class="w-5 h-5 rounded-full bg-emerald-100 dark:bg-emerald-950/80 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0 font-bold text-xs mt-0.5">
                            ?
                        </div>
                        <p class="font-semibold text-slate-900 dark:text-white">Apakah layanan ini gratis atau ada biaya?</p>
                    </div>
                    <svg class="w-5 h-5 text-slate-400 transition transform" style="transform: rotate(0deg);">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
                    </svg>
                </button>
                <div class="faq-answer hidden border-t border-slate-200 dark:border-slate-800 px-4 py-4 text-sm text-slate-600 dark:text-slate-300 bg-slate-50 dark:bg-slate-950/70">
                    <p class="mb-2"><strong class="text-emerald-700 dark:text-emerald-400 text-lg">GRATIS 100% (Rp 0)</strong></p>
                    <p>Semua layanan pengajuan surat digital di Portal Warga Desa Sukamaju dijamin sepenuhnya gratis dan bebas pungutan liar. Anda tidak akan dikenakan biaya apapun.</p>
                </div>
            </div>

            <!-- FAQ Item 5 -->
            <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 overflow-hidden hover:shadow-md transition">
                <button onclick="toggleFaq(this)" class="w-full flex items-center justify-between p-4 hover:bg-slate-50 dark:hover:bg-slate-800/60 transition">
                    <div class="flex items-start gap-3 text-left">
                        <div class="w-5 h-5 rounded-full bg-emerald-100 dark:bg-emerald-950/80 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0 font-bold text-xs mt-0.5">
                            ?
                        </div>
                        <p class="font-semibold text-slate-900 dark:text-white">Bagaimana cara melacak status pengajuan saya?</p>
                    </div>
                    <svg class="w-5 h-5 text-slate-400 transition transform" style="transform: rotate(0deg);">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
                    </svg>
                </button>
                <div class="faq-answer hidden border-t border-slate-200 dark:border-slate-800 px-4 py-4 text-sm text-slate-600 dark:text-slate-300 bg-slate-50 dark:bg-slate-950/70">
                    <ol class="list-decimal list-inside space-y-2">
                        <li>Buka halaman "Pengajuan Saya" dari dashboard</li>
                        <li>Cari pengajuan yang ingin Anda lacak</li>
                        <li>Klik "Lihat Detail" untuk melihat status terbaru</li>
                        <li>Anda juga akan menerima notifikasi otomatis via email setiap ada perubahan status</li>
                    </ol>
                </div>
            </div>

            <!-- FAQ Item 6 -->
            <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 overflow-hidden hover:shadow-md transition">
                <button onclick="toggleFaq(this)" class="w-full flex items-center justify-between p-4 hover:bg-slate-50 dark:hover:bg-slate-800/60 transition">
                    <div class="flex items-start gap-3 text-left">
                        <div class="w-5 h-5 rounded-full bg-emerald-100 dark:bg-emerald-950/80 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0 font-bold text-xs mt-0.5">
                            ?
                        </div>
                        <p class="font-semibold text-slate-900 dark:text-white">Bagaimana jika dokumen saya ditolak?</p>
                    </div>
                    <svg class="w-5 h-5 text-slate-400 transition transform" style="transform: rotate(0deg);">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
                    </svg>
                </button>
                <div class="faq-answer hidden border-t border-slate-200 dark:border-slate-800 px-4 py-4 text-sm text-slate-600 dark:text-slate-300 bg-slate-50 dark:bg-slate-950/70">
                    <p class="mb-2">Jika dokumen Anda ditolak, kami akan memberikan alasan spesifik. Anda dapat:</p>
                    <ol class="list-decimal list-inside space-y-1 mb-3">
                        <li>Melihat catatan penolakan di halaman detail pengajuan</li>
                        <li>Memperbaiki dan mengunggah dokumen baru</li>
                        <li>Menghubungi tim operator untuk bantuan lebih lanjut</li>
                    </ol>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Tidak ada biaya tambahan untuk mengajukan ulang.</p>
                </div>
            </div>

            <!-- FAQ Item 7 -->
            <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 overflow-hidden hover:shadow-md transition">
                <button onclick="toggleFaq(this)" class="w-full flex items-center justify-between p-4 hover:bg-slate-50 dark:hover:bg-slate-800/60 transition">
                    <div class="flex items-start gap-3 text-left">
                        <div class="w-5 h-5 rounded-full bg-emerald-100 dark:bg-emerald-950/80 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0 font-bold text-xs mt-0.5">
                            ?
                        </div>
                        <p class="font-semibold text-slate-900 dark:text-white">Dapatkah saya membatalkan pengajuan yang sudah dikirim?</p>
                    </div>
                    <svg class="w-5 h-5 text-slate-400 transition transform" style="transform: rotate(0deg);">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
                    </svg>
                </button>
                <div class="faq-answer hidden border-t border-slate-200 dark:border-slate-800 px-4 py-4 text-sm text-slate-600 dark:text-slate-300 bg-slate-50 dark:bg-slate-950/70">
                    <p class="mb-2">Pengajuan dapat dibatalkan selama belum mencapai tahap verifikasi. Setelah memasuki tahap verifikasi, hubungi tim operator untuk bantuan pembatalan.</p>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Hubungi: (0251) 824-0110 atau 0812-3456-7890</p>
                </div>
            </div>
        </div>
    </div>

    <!-- CONTACT SUPPORT SECTION -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-10">

        <!-- Phone Support -->
        <div class="contact-card group relative bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-6 shadow-sm hover:shadow-md hover:border-blue-400 dark:hover:border-blue-500 transition overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-br from-blue-500/5 to-transparent pointer-events-none rounded-2xl"></div>
            <div class="w-12 h-12 rounded-xl bg-blue-600 text-white flex items-center justify-center mb-4 shadow-md">
                <i class="fa-solid fa-phone text-lg"></i>
            </div>
            <h3 class="font-extrabold text-slate-900 dark:text-white text-sm mb-1">Telepon Kantor</h3>
            <p class="text-xs text-slate-500 dark:text-slate-400 mb-4 leading-relaxed">Hubungi kami langsung untuk bantuan cepat selama jam pelayanan</p>
            <a href="tel:02518240110" class="inline-flex items-center gap-2 text-blue-600 dark:text-blue-400 font-extrabold text-sm hover:text-blue-700 dark:hover:text-blue-300 transition group-hover:underline">
                <i class="fa-solid fa-phone-volume text-xs"></i>
                (0251) 824-0110
            </a>
        </div>

        <!-- WhatsApp Support -->
        <div class="contact-card group relative bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-6 shadow-sm hover:shadow-md hover:border-emerald-400 dark:hover:border-emerald-500 transition overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-br from-emerald-500/5 to-transparent pointer-events-none rounded-2xl"></div>
            <div class="w-12 h-12 rounded-xl bg-emerald-600 text-white flex items-center justify-center mb-4 shadow-md">
                <i class="fa-brands fa-whatsapp text-xl"></i>
            </div>
            <h3 class="font-extrabold text-slate-900 dark:text-white text-sm mb-1">WhatsApp</h3>
            <p class="text-xs text-slate-500 dark:text-slate-400 mb-4 leading-relaxed">Chat langsung dengan tim support & operator desa kami</p>
            <a href="https://wa.me/628123456789" target="_blank" class="inline-flex items-center gap-2 text-emerald-600 dark:text-emerald-400 font-extrabold text-sm hover:text-emerald-700 dark:hover:text-emerald-300 transition group-hover:underline">
                <i class="fa-brands fa-whatsapp text-xs"></i>
                0812-3456-7890
            </a>
        </div>

        <!-- Email Support -->
        <div class="contact-card group relative bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-6 shadow-sm hover:shadow-md hover:border-amber-400 dark:hover:border-amber-500 transition overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-br from-amber-500/5 to-transparent pointer-events-none rounded-2xl"></div>
            <div class="w-12 h-12 rounded-xl bg-amber-500 text-white flex items-center justify-center mb-4 shadow-md">
                <i class="fa-solid fa-envelope text-lg"></i>
            </div>
            <h3 class="font-extrabold text-slate-900 dark:text-white text-sm mb-1">Email Resmi</h3>
            <p class="text-xs text-slate-500 dark:text-slate-400 mb-4 leading-relaxed">Kirim pertanyaan, saran, atau keluhan secara tertulis</p>
            <a href="mailto:pemdes@desasukamaju.desa.id" class="inline-flex items-center gap-2 text-amber-600 dark:text-amber-400 font-extrabold text-sm hover:text-amber-700 dark:hover:text-amber-300 transition group-hover:underline break-all">
                <i class="fa-solid fa-paper-plane text-xs"></i>
                pemdes@desasukamaju.desa.id
            </a>
        </div>
    </div>

    <!-- OFFICE HOURS -->
    <div class="jam-ops bg-emerald-950 rounded-2xl border border-emerald-800/60 p-6 text-center shadow-sm">
        <div class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-emerald-800/80 text-amber-300 mb-3">
            <i class="fa-solid fa-clock text-lg"></i>
        </div>
        <h3 class="font-extrabold text-white text-sm mb-4">Jam Operasional Pelayanan Kantor Desa</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 max-w-lg mx-auto text-xs">
            <div class="p-4 bg-emerald-900/60 rounded-xl border border-emerald-700/50 text-left">
                <div class="flex items-center gap-2 mb-1.5">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 shrink-0"></span>
                    <p class="font-extrabold text-emerald-300">Senin – Jumat</p>
                </div>
                <p class="text-slate-300 font-medium">08:00 – 15:00 WIB</p>
                <span class="inline-block mt-2 text-[10px] font-bold text-emerald-300 bg-emerald-800/70 border border-emerald-700 px-2.5 py-0.5 rounded-md">
                    <i class="fa-solid fa-circle-check mr-1"></i>Loket Buka
                </span>
            </div>
            <div class="p-4 bg-rose-950/40 rounded-xl border border-rose-900/50 text-left">
                <div class="flex items-center gap-2 mb-1.5">
                    <span class="w-2 h-2 rounded-full bg-rose-400 shrink-0"></span>
                    <p class="font-extrabold text-rose-300">Sabtu, Minggu &amp; Libur Nasional</p>
                </div>
                <p class="text-slate-300 font-medium">Tutup / Libur</p>
                <span class="inline-block mt-2 text-[10px] font-bold text-rose-300 bg-rose-950/60 border border-rose-800/50 px-2.5 py-0.5 rounded-md">
                    <i class="fa-solid fa-circle-xmark mr-1"></i>Loket Tutup
                </span>
            </div>
        </div>
        <p class="text-xs text-emerald-400/80 mt-5 flex items-center justify-center gap-1.5">
            <i class="fa-solid fa-globe"></i>
            <span><strong class="text-emerald-300">Portal Layanan Digital Mandiri</strong> tetap aktif 24 jam untuk pengajuan surat dari rumah.</span>
        </p>
    </div>
</section>


<script>
function toggleFaq(button) {
    const answer = button.nextElementSibling;
    const icon = button.querySelector('svg');
    
    answer.classList.toggle('hidden');
    
    if (answer.classList.contains('hidden')) {
        icon.style.transform = 'rotate(0deg)';
    } else {
        icon.style.transform = 'rotate(180deg)';
    }
}
</script>

@endsection
