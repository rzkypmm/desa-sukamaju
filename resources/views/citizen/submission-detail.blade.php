@extends('layouts.citizen')

@section('title', 'Detail Pengajuan - Portal Warga Desa Sukamaju')

@section('content')

<!-- PAGE HEADER WITH BREADCRUMB & TEXTURE -->
<section class="bg-emerald-800 text-white py-6 border-b border-emerald-900 relative overflow-hidden">
    <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(#fff 1px, transparent 1px); background-size: 20px 20px;"></div>
    
    <div class="max-w-5xl mx-auto px-4 sm:px-6 relative z-10">
        <div class="flex items-center gap-2 text-xs mb-2 text-emerald-200">
            <a href="{{ route('citizen.submissions') }}" class="text-white hover:underline font-bold">Pengajuan Saya</a>
            <span>/</span>
            <span class="text-emerald-300">Detail Pengajuan</span>
        </div>
        <div class="flex flex-wrap justify-between items-center gap-3">
            <div>
                <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight">{{ $submission->letter_type }}</h1>
                <p class="text-emerald-100/90 text-xs font-mono mt-0.5">ID Berkas: {{ $submission->registration_id }} · Diajukan {{ \Carbon\Carbon::parse($submission->created_at)->translatedFormat('d F Y, H:i') }} WIB</p>
            </div>
            @if($submission->status === 'pending')
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-amber-400 text-slate-950 font-bold text-xs shadow-sm">
                    <span class="w-2 h-2 rounded-full bg-slate-900 animate-pulse"></span>
                    Menunggu Verifikasi Operator
                </span>
            @elseif($submission->status === 'verified')
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-emerald-400 text-slate-950 font-bold text-xs shadow-sm">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    Selesai & Disetujui
                </span>
            @else
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-rose-500 text-white font-bold text-xs shadow-sm">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                    Perlu Tindakan / Ditolak
                </span>
            @endif
        </div>
    </div>
</section>

<!-- MAIN CONTENT GRID -->
<section class="max-w-5xl mx-auto px-4 sm:px-6 py-6">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        
        <!-- LEFT COLUMN: Status & Timeline -->
        <div class="lg:col-span-8 space-y-4">

            @php
                $ltDetail = strtolower($submission->letter_type ?? '');
                $isKtpDetail = str_contains($ltDetail, 'ktp');
                $isSkuDetail = str_contains($ltDetail, 'usaha') || str_contains($ltDetail, 'sku');
                $isSktmDetail = str_contains($ltDetail, 'tidak mampu') || str_contains($ltDetail, 'sktm');
                $isDomisiliDetail = str_contains($ltDetail, 'domisili');
            @endphp
            
            @if($submission->status === 'rejected' && $submission->note)
            <div class="p-4 bg-rose-50 rounded-xl border border-rose-200 text-xs space-y-1">
                <p class="font-bold text-rose-900 flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    Catatan dari Petugas / Operator:
                </p>
                <p class="text-rose-800 leading-relaxed font-medium pl-5.5">{{ $submission->note }}</p>
            </div>
            @endif

            @if($submission->status === 'verified')
            <!-- Card Informasi Surat & Tindak Lanjut Pemdes -->
            <div class="bg-gradient-to-br from-emerald-50 via-white to-emerald-50/50 rounded-2xl border-2 border-emerald-300 p-5 shadow-sm space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-emerald-100">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-xl bg-emerald-700 text-white flex items-center justify-center font-bold text-xs shadow-sm">
                            <i class="fa-solid fa-check"></i>
                        </div>
                        <div>
                            <h3 class="font-extrabold text-slate-900 text-sm">Surat Telah Diterbitkan</h3>
                            <p class="text-[11px] text-emerald-700 font-semibold">Tindak lanjut pelayanan kantor desa Sukamaju</p>
                        </div>
                    </div>
                    <span class="px-3 py-1 bg-emerald-100 text-emerald-800 font-extrabold text-[10px] rounded-full border border-emerald-200 uppercase tracking-wider">
                        Terverifikasi
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs">
                    <div class="p-3 bg-white rounded-xl border border-emerald-100 shadow-2xs">
                        <span class="text-slate-400 text-[10px] block font-medium">Nomor Surat</span>
                        <strong class="font-mono text-emerald-900 font-bold text-sm">{{ $submission->nomor_surat ?? '400.10.2/' . $submission->id . ' -umum' }}</strong>
                    </div>

                    <div class="p-3 bg-white rounded-xl border border-emerald-100 shadow-2xs">
                        <span class="text-slate-400 text-[10px] block font-medium">Penandatangan</span>
                        <strong class="text-slate-900 font-bold">{{ $submission->penandatangan ?? 'Sekretaris Desa' }}</strong>
                    </div>

                    <div class="p-3 bg-white rounded-xl border border-emerald-100 shadow-2xs">
                        <span class="text-slate-400 text-[10px] block font-medium">Tanggal Surat</span>
                        <strong class="text-slate-800 font-semibold">
                            {{ $submission->tanggal_surat ? \Carbon\Carbon::parse($submission->tanggal_surat)->translatedFormat('d F Y') : \Carbon\Carbon::parse($submission->updated_at)->translatedFormat('d F Y') }}
                        </strong>
                    </div>

                    <div class="p-3 bg-white rounded-xl border border-emerald-100 shadow-2xs">
                        <span class="text-slate-400 text-[10px] block font-medium">Masa Berlaku</span>
                        <strong class="text-slate-800 font-semibold">
                            @if($submission->tgl_mulai_berlaku && $submission->tgl_akhir_berlaku)
                                {{ \Carbon\Carbon::parse($submission->tgl_mulai_berlaku)->translatedFormat('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($submission->tgl_akhir_berlaku)->translatedFormat('d/m/Y') }}
                            @else
                                Berlaku 30 Hari sejak diterbitkan
                            @endif
                        </strong>
                    </div>

                    @if($submission->catatan || $submission->note)
                    <div class="sm:col-span-2 p-3 bg-emerald-50/70 rounded-xl border border-emerald-200 text-xs">
                        <span class="text-emerald-800 text-[10px] block font-bold uppercase tracking-wider mb-0.5">Catatan Petugas</span>
                        <p class="text-emerald-950 font-medium leading-relaxed">{{ $submission->catatan ?? $submission->note }}</p>
                    </div>
                    @endif
                </div>

                <!-- Kartu Status Dokumen Resmi & Aksi Mandiri (Clean & Kompak) -->
                <div class="p-4 sm:p-5 bg-emerald-50/80 dark:bg-emerald-950/20 rounded-2xl border-2 border-emerald-300 dark:border-emerald-700/50 shadow-sm space-y-3">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-emerald-200 dark:border-emerald-800/40">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-emerald-700 text-white flex items-center justify-center font-bold text-lg shadow-sm shrink-0">
                                <i class="fa-solid fa-check"></i>
                            </div>
                            <div>
                                
                                <p class="text-[11px] text-emerald-800 dark:text-emerald-300/80 font-medium mt-0.5">
                                    Disahkan secara elektronik dengan TTE &amp; QR Code keabsahan resmi.
                                </p>
                            </div>
                        </div>

                        <!-- 1 Set Tombol Aksi Bersih & Kompak -->
                        <div class="flex items-center gap-2 shrink-0">
                            <a href="{{ route('citizen.submissions.print', $submission->id) }}" target="_blank"
                               class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs shadow-sm transition active:scale-95">
                                <i class="fa-solid fa-file-arrow-down text-sm"></i>
                                <span>Unduh / Cetak PDF</span>
                            </a>
                            <a href="{{ route('surat.verify', $submission->registration_id) }}" target="_blank"
                               class="inline-flex items-center justify-center gap-1.5 px-3 py-2.5 rounded-xl bg-white dark:bg-slate-900 hover:bg-slate-50 dark:hover:bg-slate-800 text-emerald-800 dark:text-emerald-300 font-bold text-xs border border-emerald-300 dark:border-emerald-700 transition">
                                <i class="fa-solid fa-qrcode text-sm"></i>
                                <span>Cek QR</span>
                            </a>
                        </div>
                    </div>

                    <div class="text-[11.5px] text-emerald-900/80 dark:text-emerald-300/80 flex items-center gap-2">
                        <i class="fa-solid fa-circle-check text-emerald-600 shrink-0"></i>
                        <span>Sah digunakan langsung untuk keperluan administrasi tanpa perlu mengantre ke loket desa.</span>
                    </div>

                    <!-- Ketentuan Wajib Dokumen Fisik -->
                    <div class="rounded-xl border border-amber-300 dark:border-amber-500/40 bg-amber-50 dark:bg-amber-950/30 p-3.5 text-xs space-y-1.5 shadow-2xs">
                        @if($isKtpDetail)
                            <p class="font-extrabold text-amber-900 dark:text-amber-300 flex items-center gap-1.5 text-[11px]">
                                <i class="fa-solid fa-triangle-exclamation text-amber-500"></i>
                                <span>Ketentuan Wajib Dokumen Fisik Pengurusan KTP:</span>
                            </p>
                            <ul class="list-disc list-inside text-[11px] text-amber-800 dark:text-amber-200/90 space-y-0.5 font-medium pl-1">
                                <li>Wajib membawa <strong class="text-amber-950 dark:text-white">Kartu Keluarga (KK) Asli atau Fotokopi</strong>.</li>
                                <li>Wajib membawa <strong class="text-amber-950 dark:text-white">Pas Foto Fisik 2×3</strong> (untuk ditempelkan sendiri pada Formulir F-1.21).</li>
                                <li>Wajib membawa <strong class="text-amber-950 dark:text-white">KTP Elektronik Lama</strong> (khusus pilihan perpanjangan atau pergantian data/rusak).</li>
                            </ul>
                            <p class="text-[10px] text-amber-700 dark:text-amber-400 font-medium italic pt-0.5">
                                *Bawalah Formulir F-1.21 ini beserta berkas fisik di atas saat datang ke Kantor Kecamatan Cibungbulang / Disdukcapil.
                            </p>
                        @elseif($isDomisiliDetail)
                            <p class="font-extrabold text-amber-900 dark:text-amber-300 flex items-center gap-1.5 text-[11px]">
                                <i class="fa-solid fa-triangle-exclamation text-amber-500"></i>
                                <span>Ketentuan Dokumen Fisik Surat Keterangan Domisili:</span>
                            </p>
                            <ul class="list-disc list-inside text-[11px] text-amber-800 dark:text-amber-200/90 space-y-0.5 font-medium pl-1">
                                <li>Wajib membawa / menyimpan <strong class="text-amber-950 dark:text-white">Kartu Keluarga (KK) Asli atau Fotokopi</strong>.</li>
                                <li>Wajib membawa <strong class="text-amber-950 dark:text-white">KTP Elektronik Asli</strong> pemohon untuk pencocokan data identitas.</li>
                                <li>Wajib membawa / menyimpan <strong class="text-amber-950 dark:text-white">Surat Pengantar Asli dari Ketua RT / RW</strong> setempat (bertanda tangan &amp; stempel basah).</li>
                            </ul>
                        @elseif($isSkuDetail)
                            <p class="font-extrabold text-amber-900 dark:text-amber-300 flex items-center gap-1.5 text-[11px]">
                                <i class="fa-solid fa-triangle-exclamation text-amber-500"></i>
                                <span>Ketentuan Dokumen Fisik Surat Keterangan Usaha (SKU):</span>
                            </p>
                            <ul class="list-disc list-inside text-[11px] text-amber-800 dark:text-amber-200/90 space-y-0.5 font-medium pl-1">
                                <li>Wajib membawa / menyimpan <strong class="text-amber-950 dark:text-white">Kartu Keluarga (KK) Asli atau Fotokopi</strong>.</li>
                                <li>Wajib membawa <strong class="text-amber-950 dark:text-white">KTP Elektronik Asli</strong> pemilik usaha.</li>
                                <li>Wajib membawa <strong class="text-amber-950 dark:text-white">Surat Pengantar RT / RW</strong> yang menerangkan kegiatan usaha aktif.</li>
                                <li>Menyimpan <strong class="text-amber-950 dark:text-white">bukti / foto fisik tempat atau kegiatan usaha</strong> jika diperlukan pihak perbankan/instansi.</li>
                            </ul>
                        @elseif($isSktmDetail)
                            <p class="font-extrabold text-amber-900 dark:text-amber-300 flex items-center gap-1.5 text-[11px]">
                                <i class="fa-solid fa-triangle-exclamation text-amber-500"></i>
                                <span>Ketentuan Dokumen Fisik Surat Keterangan Tidak Mampu (SKTM):</span>
                            </p>
                            <ul class="list-disc list-inside text-[11px] text-amber-800 dark:text-amber-200/90 space-y-0.5 font-medium pl-1">
                                <li>Wajib membawa <strong class="text-amber-950 dark:text-white">Kartu Keluarga (KK) Asli dan Fotokopi</strong>.</li>
                                <li>Wajib membawa <strong class="text-amber-950 dark:text-white">KTP Elektronik Asli</strong> pemohon / kepala keluarga.</li>
                                <li>Wajib membawa <strong class="text-amber-950 dark:text-white">Surat Pengantar Asli RT / RW</strong> yang mencantumkan tujuan permohonan.</li>
                                <li>Membawa <strong class="text-amber-950 dark:text-white">Kartu Jaminan Sosial</strong> (KIS / BPJS PBI / PKH / KKS) apabila telah memilikinya.</li>
                            </ul>
                        @else
                            <p class="font-extrabold text-amber-900 dark:text-amber-300 flex items-center gap-1.5 text-[11px]">
                                <i class="fa-solid fa-triangle-exclamation text-amber-500"></i>
                                <span>Ketentuan Dokumen Fisik Pendukung:</span>
                            </p>
                            <ul class="list-disc list-inside text-[11px] text-amber-800 dark:text-amber-200/90 space-y-0.5 font-medium pl-1">
                                <li>Wajib membawa <strong class="text-amber-950 dark:text-white">Kartu Keluarga (KK) Asli atau Fotokopi</strong>.</li>
                                <li>Wajib membawa <strong class="text-amber-950 dark:text-white">KTP Elektronik Asli</strong> pemohon.</li>
                                <li>Wajib membawa <strong class="text-amber-950 dark:text-white">Surat Pengantar RT / RW</strong> setempat apabila diminta pihak instansi pemeriksa.</li>
                            </ul>
                        @endif
                    </div>
                </div>
            </div>
            @endif

            <!-- Status Timeline Card -->
            <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                    <h2 class="text-sm font-extrabold text-slate-900">Status &amp; Progres Berkas</h2>
                    <span class="text-xs font-bold {{ $submission->status === 'verified' ? 'text-emerald-700' : ($submission->status === 'pending' ? 'text-amber-700' : 'text-rose-700') }}">
                        {{ $submission->status === 'verified' ? '' : ($submission->status === 'pending' ? 'Sedang Diproses' : 'Perlu Perbaikan') }}
                        @if($submission->status === 'verified')<i class="fa-solid fa-check mr-0.5"></i>Surat Terbit (Sah) @endif
                    </span>
                </div>

                <!-- Progress Bar Compact -->
                <div class="w-full bg-slate-100 h-2 rounded-full overflow-hidden mb-5">
                    <div class="{{ $submission->status === 'verified' ? 'bg-emerald-600 w-full' : ($submission->status === 'pending' ? 'bg-amber-500 w-1/2' : 'bg-rose-500 w-1/4') }} h-full rounded-full transition-all duration-500"></div>
                </div>

                <!-- Timeline Compact -->
                <div class="space-y-3">
                    <!-- Step 1 -->
                    <div class="flex gap-3">
                        <div class="flex flex-col items-center">
                            <div class="w-7 h-7 rounded-full bg-emerald-700 text-white flex items-center justify-center font-bold text-xs">
                                <i class="fa-solid fa-check"></i>
                            </div>
                            <div class="w-0.5 h-8 bg-emerald-300 mt-1"></div>
                        </div>
                        <div>
                            <p class="font-bold text-slate-900 text-xs">Pengajuan Berkas Terkirim</p>
                            <p class="text-[11px] text-slate-500">Permohonan telah masuk ke sistem layanan desa</p>
                            <p class="text-[10px] font-mono text-emerald-700 mt-0.5">{{ \Carbon\Carbon::parse($submission->created_at)->translatedFormat('d F Y · H:i') }} WIB</p>
                        </div>
                    </div>

                    <!-- Step 2 -->
                    <div class="flex gap-3">
                        <div class="flex flex-col items-center">
                            <div class="w-7 h-7 rounded-full {{ $submission->status === 'verified' ? 'bg-emerald-700 text-white' : ($submission->status === 'pending' ? 'bg-amber-500 text-white animate-pulse' : 'bg-rose-600 text-white') }} flex items-center justify-center font-bold text-xs">
                                {!! $submission->status === 'verified' ? '<i class="fa-solid fa-check"></i>' : '2' !!}
                            </div>
                            <div class="w-0.5 h-8 bg-slate-200 mt-1"></div>
                        </div>
                        <div>
                            <p class="font-bold text-slate-900 text-xs">Pemeriksaan Berkas &amp; Dokumen</p>
                            <p class="text-[11px] text-slate-500">Operator memverifikasi kelengkapan persyaratan berkas</p>
                            <p class="text-[10px] font-mono {{ $submission->status === 'verified' ? 'text-emerald-700' : 'text-amber-700' }} mt-0.5">
                                {{ $submission->status === 'verified' ? 'Selesai Diverifikasi' : ($submission->status === 'pending' ? 'Sedang Diperiksa Petugas' : 'Perlu Perbaikan') }}
                            </p>
                        </div>
                    </div>

                    <!-- Step 3 -->
                    <div class="flex gap-3">
                        <div class="flex flex-col items-center">
                            <div class="w-7 h-7 rounded-full {{ $submission->status === 'verified' ? 'bg-emerald-700 text-white' : 'bg-slate-200 text-slate-500' }} flex items-center justify-center font-bold text-xs">
                                {!! $submission->status === 'verified' ? '<i class="fa-solid fa-check"></i>' : '3' !!}
                            </div>
                        </div>
                        <div>
                            <p class="font-bold text-slate-900 text-xs">Surat Digital Terbit &amp; Sah</p>
                            <p class="text-[11px] text-slate-500">{{ $submission->status === 'verified' ? 'Surat resmi telah selesai disahkan dan siap dicetak/digunakan mandiri tanpa harus ke kantor desa' : 'Menunggu penyelesaian proses verifikasi' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Data Pengajuan Card -->
            <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
                <h2 class="text-sm font-extrabold text-slate-900 pb-2.5 border-b border-slate-100 mb-3">Informasi Permohonan</h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-2.5 text-xs">
                    <div class="flex items-center gap-2">
                        <span class="text-slate-400 w-28 shrink-0">Nama Pemohon:</span>
                        <strong class="text-slate-900 font-semibold">{{ $submission->name }}</strong>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-slate-400 w-28 shrink-0">NIK:</span>
                        <span class="font-mono font-bold text-slate-900">{{ $submission->nik }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-slate-400 w-28 shrink-0">Wilayah:</span>
                        <span class="text-slate-800 font-semibold">{{ $submission->rt_rw }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-slate-400 w-28 shrink-0">Nomor WhatsApp:</span>
                        <span class="text-slate-800 font-mono">{{ $submission->whatsapp }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-slate-400 w-28 shrink-0">Jenis Kelamin:</span>
                        <span class="text-slate-800 font-semibold capitalize">{{ $submission->gender ?? '-' }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-slate-400 w-28 shrink-0">TTL:</span>
                        <span class="text-slate-800 font-semibold">{{ $submission->birth_place_date ?? '-' }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-slate-400 w-28 shrink-0">Kewarganegaraan:</span>
                        <span class="text-slate-800 font-semibold">{{ $submission->warga_negara ?? 'WNI' }}</span>
                    </div>
                    @if($submission->no_kk)
                    <div class="flex items-center gap-2">
                        <span class="text-slate-400 w-28 shrink-0">Nomor KK:</span>
                        <span class="font-mono font-bold text-slate-900">{{ $submission->no_kk }}</span>
                    </div>
                    @endif
                    @if($submission->ktp_type)
                    <div class="flex items-center gap-2">
                        <span class="text-slate-400 w-28 shrink-0">Opsi KTP:</span>
                        <span class="font-bold text-emerald-800 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200 uppercase text-[10px]">{{ $submission->ktp_type }}</span>
                    </div>
                    @endif
                    @if($submission->jenis_usaha)
                    <div class="flex items-center gap-2">
                        <span class="text-slate-400 w-28 shrink-0">Jenis Usaha:</span>
                        <span class="text-slate-900 font-bold">{{ $submission->jenis_usaha }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-slate-400 w-28 shrink-0">Berdiri Sejak:</span>
                        <span class="text-slate-900 font-bold">{{ $submission->berdiri_sejak }}</span>
                    </div>
                    <div class="col-span-1 sm:col-span-2 flex items-start gap-2">
                        <span class="text-slate-400 w-28 shrink-0">Lokasi Usaha:</span>
                        <span class="text-slate-800 font-medium">{{ $submission->lokasi_usaha }}</span>
                    </div>
                    @endif
                    <div class="col-span-1 sm:col-span-2 pt-2 border-t border-slate-100">
                        <span class="text-slate-400 block mb-1">Alasan & Keperluan:</span>
                        <p class="p-3 bg-slate-50 rounded-xl border border-slate-200 text-slate-800 font-medium leading-relaxed">{{ $submission->purpose }}</p>
                    </div>
                </div>
            </div>

            <!-- Dokumen Unggahan -->
            <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm space-y-3">
                <h2 class="text-sm font-extrabold text-slate-900 pb-2 border-b border-slate-100">Dokumen Lampiran Berkas</h2>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <!-- KK -->
                    <div class="p-3 rounded-xl border border-slate-200 bg-slate-50 text-xs space-y-2 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <span class="font-bold text-slate-800">Scan KK</span>
                                <span class="text-[10px] font-bold text-emerald-700 bg-emerald-100 px-1.5 py-0.5 rounded">Terunggah</span>
                            </div>
                            <p class="text-[10px] text-slate-500">Kartu Keluarga</p>
                        </div>
                        @if($submission->kk_file)
                        <a href="{{ asset('storage/' . $submission->kk_file) }}" target="_blank" class="w-full py-1.5 bg-emerald-700 hover:bg-emerald-800 text-white font-bold rounded-lg text-center text-[11px] transition inline-block">
                            Buka Berkas ↗
                        </a>
                        @endif
                    </div>

                    <!-- KTP -->
                    <div class="p-3 rounded-xl border border-slate-200 bg-slate-50 text-xs space-y-2 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <span class="font-bold text-slate-800">Scan KTP</span>
                                <span class="text-[10px] font-bold text-emerald-700 bg-emerald-100 px-1.5 py-0.5 rounded">Terunggah</span>
                            </div>
                            <p class="text-[10px] text-slate-500">KTP Asli Pemohon</p>
                        </div>
                        @if($submission->ktp_file)
                        <a href="{{ asset('storage/' . $submission->ktp_file) }}" target="_blank" class="w-full py-1.5 bg-emerald-700 hover:bg-emerald-800 text-white font-bold rounded-lg text-center text-[11px] transition inline-block">
                            Buka Berkas ↗
                        </a>
                        @endif
                    </div>

                    <!-- Surat Pengantar -->
                    <div class="p-3 rounded-xl border border-slate-200 bg-slate-50 text-xs space-y-2 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <span class="font-bold text-slate-800">Pengantar RT/RW</span>
                                <span class="text-[10px] font-bold text-emerald-700 bg-emerald-100 px-1.5 py-0.5 rounded">Terunggah</span>
                            </div>
                            <p class="text-[10px] text-slate-500">Surat Pengantar</p>
                        </div>
                        @if($submission->pengantar_file)
                        <a href="{{ asset('storage/' . $submission->pengantar_file) }}" target="_blank" class="w-full py-1.5 bg-emerald-700 hover:bg-emerald-800 text-white font-bold rounded-lg text-center text-[11px] transition inline-block">
                            Buka Berkas ↗
                        </a>
                        @endif
                    </div>
                </div>
            </div>

        </div>

        <!-- RIGHT COLUMN: Ringkasan & Aksi -->
        <div class="lg:col-span-4 space-y-4">
            
            <!-- Summary Box -->
            <div class="bg-gradient-to-br from-emerald-50 to-emerald-100/60 rounded-xl border border-emerald-200 p-4 space-y-3">
                <h3 class="font-bold text-emerald-950 text-xs uppercase tracking-wider pb-2 border-b border-emerald-200">Ringkasan Berkas</h3>
                
                <div class="space-y-2 text-xs">
                    <div class="flex items-center justify-between">
                        <span class="text-emerald-900">Jenis Surat:</span>
                        <strong class="text-emerald-950 font-bold">{{ $submission->letter_type }}</strong>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-emerald-900">Status:</span>
                        <span class="font-bold {{ $submission->status === 'verified' ? 'text-emerald-700' : ($submission->status === 'pending' ? 'text-amber-700' : 'text-rose-700') }}">
                            {{ $submission->status === 'verified' ? 'Disetujui' : ($submission->status === 'pending' ? 'Menunggu Verifikasi' : 'Perlu Tindakan') }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-emerald-900">Diajukan:</span>
                        <span class="text-emerald-950 font-medium">{{ \Carbon\Carbon::parse($submission->created_at)->translatedFormat('d M Y') }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-emerald-900">Estimasi:</span>
                        <span class="text-emerald-950 font-bold">1 Hari Kerja</span>
                    </div>
                </div>
            </div>

            <!-- Action Button -->
            <div class="bg-white rounded-xl border border-slate-200 p-4 space-y-2">
                <a href="{{ route('citizen.submissions') }}" class="w-full px-3 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold text-xs transition flex items-center justify-center gap-2">
                    <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Kembali ke Pengajuan Saya
                </a>
            </div>

            <!-- Catatan Pengajuan -->
            <div class="bg-blue-50 rounded-xl border border-blue-200 p-3.5">
                <div class="flex items-center gap-1.5 mb-1 text-blue-900 font-bold text-xs">
                    <svg class="w-3.5 h-3.5 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Informasi Pelayanan Digital</span>
                </div>
                <p class="text-[11px] text-blue-900 leading-relaxed">
                    Surat resmi yang telah disahkan dilengkapi dengan Tanda Tangan Elektronik &amp; QR Code keabsahan. Dokumen sah dicetak mandiri di rumah tanpa perlu mengantre ke loket desa.
                </p>
            </div>

        </div>
    </div>
</section>

@endsection

@push('scripts')
@if($submission->status === 'verified')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const key = 'swal_verified_{{ $submission->id }}';
    if (!sessionStorage.getItem(key)) {
        sessionStorage.setItem(key, '1');

        const isDark = document.documentElement.classList.contains('dark');

        // Colors adapt to dark/light mode
        const titleColor   = isDark ? '#f1f5f9' : '#0f172a';
        const bodyColor    = isDark ? '#94a3b8' : '#475569';
        const cardBg       = isDark ? '#0f172a' : '#f0fdf4';
        const cardBorder   = isDark ? '#065f46' : '#86efac';
        const labelColor   = isDark ? '#64748b' : '#6b7280';
        const valueColor   = isDark ? '#e2e8f0' : '#0f172a';
        const greenText    = isDark ? '#34d399' : '#16a34a';
        const noteBg       = isDark ? 'rgba(16,185,129,0.12)' : '#ecfdf5';
        const noteBorder   = isDark ? 'rgba(16,185,129,0.4)' : '#a7f3d0';
        const noteText     = isDark ? '#6ee7b7' : '#065f46';
        const popupBg      = isDark ? '#131f35' : '#ffffff';
        const popupBorder  = isDark ? '1px solid #1e293b' : 'none';

        Swal.fire({
            title: `<span style="font-size:1.1rem;font-weight:800;color:${titleColor}"><i class="fa-solid fa-party-horn"></i> Surat Anda Telah Terbit &amp; Sah!</span>`,
            html: `
                <div style="text-align:left;font-size:0.78rem;color:${bodyColor};line-height:1.6">
                    <p style="margin:0 0 12px;font-size:0.8rem;color:${bodyColor}">
                        Selamat! Permohonan surat Anda telah selesai diproses dan disahkan secara resmi oleh Kepala Desa Sukamaju dengan TTE &amp; QR Code keabsahan.
                    </p>
                    <div style="background:${cardBg};border:1.5px solid ${cardBorder};border-radius:12px;padding:14px 16px;margin-bottom:12px">
                        <p style="margin:0 0 8px;font-size:0.65rem;font-weight:700;color:${greenText};text-transform:uppercase;letter-spacing:.05em">Detail Dokumen Resmi</p>
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px 16px">
                            <div>
                                <span style="display:block;font-size:0.63rem;color:${labelColor};margin-bottom:1px">Nama Pemohon</span>
                                <strong style="color:${valueColor}">{{ $submission->name }}</strong>
                            </div>
                            <div>
                                <span style="display:block;font-size:0.63rem;color:${labelColor};margin-bottom:1px">Jenis Surat</span>
                                <strong style="color:${valueColor}">{{ $submission->letter_type }}</strong>
                            </div>
                            <div>
                                <span style="display:block;font-size:0.63rem;color:${labelColor};margin-bottom:1px">No. Registrasi</span>
                                <strong style="color:${valueColor};font-family:monospace">{{ $submission->registration_id }}</strong>
                            </div>
                            <div>
                                <span style="display:block;font-size:0.63rem;color:${labelColor};margin-bottom:1px">Status Dokumen</span>
                                <strong style="color:${greenText}"><i class="fa-solid fa-circle-check"></i> Terbit &amp; Sah Digunakan</strong>
                            </div>
                        </div>
                    </div>
                    <div style="background:${noteBg};border:1px solid ${noteBorder};border-radius:10px;padding:10px 14px;display:flex;gap:8px;align-items:flex-start">
                        <i class="fa-solid fa-file-circle-check" style="color:${noteText};margin-top:2px;font-size:0.9rem"></i>
                        <p style="margin:0;font-size:0.72rem;color:${noteText};font-weight:600">
                            Dokumen sah dicetak mandiri di rumah. <strong>Anda tidak perlu datang ke loket kantor desa.</strong>
                        </p>
                    </div>
                </div>`,
            icon: 'success',
            confirmButtonText: 'Unduh / Cetak Surat',
            confirmButtonColor: '#065f46',
            width: '480px',
            padding: '1.75rem',
            backdrop: 'rgba(15,23,42,0.65)',
            customClass: {
                popup: isDark ? 'swal-citizen-popup swal-citizen-dark' : 'swal-citizen-popup',
            },
            showClass: { popup: 'animate__animated animate__fadeInDown animate__faster' },
            hideClass: { popup: 'animate__animated animate__fadeOutUp animate__faster' },
            timer: 0,
            allowOutsideClick: true,
        });
    }
});
</script>
<style>
/* Base popup style */
.swal2-popup.swal-citizen-popup {
    border-radius: 20px !important;
    font-family: 'Plus Jakarta Sans', sans-serif !important;
    box-shadow: 0 30px 60px rgba(0,0,0,0.25) !important;
}
/* Dark mode popup override */
.swal2-popup.swal-citizen-dark {
    background-color: #131f35 !important;
    border: 1px solid #1e293b !important;
    box-shadow: 0 30px 60px rgba(0,0,0,0.6) !important;
}
.swal2-popup.swal-citizen-dark .swal2-title {
    color: #f1f5f9 !important;
}
.swal2-popup.swal-citizen-dark .swal2-html-container {
    color: #94a3b8 !important;
}
/* Success icon */
.swal2-icon.swal2-success {
    border-color: #059669 !important;
}
.swal2-icon.swal2-success [class^='swal2-success-line'] {
    background-color: #059669 !important;
}
.swal2-icon.swal2-success .swal2-success-ring {
    border-color: rgba(5,150,105,0.3) !important;
}
/* Confirm button stays green */
.swal2-popup.swal-citizen-dark .swal2-confirm {
    background-color: #065f46 !important;
    color: #ffffff !important;
    font-weight: 700 !important;
    border-radius: 12px !important;
}
</style>
@endif
@endpush
