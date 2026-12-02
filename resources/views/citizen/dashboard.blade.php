@extends('layouts.citizen')

@section('title', 'Dashboard Warga - Portal Pelayanan Desa Sukamaju')

@section('content')

<!-- WELCOME HERO SECTION -->
<section class="bg-emerald-800 text-white py-6 border-b border-emerald-900 relative overflow-hidden">
    <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(#fff 1px, transparent 1px); background-size: 20px 20px;"></div>
    
    <div class="max-w-5xl mx-auto px-4 sm:px-6 relative z-10">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <div class="inline-flex items-center gap-1.5 bg-white/10 border border-white/20 rounded-full px-2.5 py-0.5 text-[10px] text-emerald-100 mb-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span>Portal Layanan Digital Warga</span>
                </div>
                <h1 class="text-xl font-extrabold tracking-tight">Selamat Datang, {{ $citizen_name }}</h1>
                <p class="text-xs text-emerald-100/90 font-medium mt-0.5">
                    NIK: <span class="font-mono text-white font-bold">{{ $citizen_nik }}</span> · RT {{ $citizen_rt }}/RW {{ $citizen_rw }} · Desa Sukamaju
                </p>
            </div>

            <button onclick="openRequestModal()"
                    class="px-4 py-2 bg-amber-400 hover:bg-amber-300 text-slate-900 font-extrabold rounded-xl text-xs transition shadow-md active:scale-95 flex items-center gap-2 shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                </svg>
                Buat Pengajuan Surat
            </button>
        </div>
    </div>
</section>

<!-- QUICK STATS AS INTERACTIVE FILTER BUTTONS -->
<section class="max-w-5xl mx-auto px-4 sm:px-6 -mt-3 relative z-20">
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
        
        <!-- Filter Card 1: Pengajuan Berjalan -->
        <button type="button" onclick="setFilter('berjalan', this)"
                id="filter-card-berjalan"
                class="stat-filter-btn text-left bg-white rounded-xl border border-slate-200 p-3 shadow-sm hover:border-blue-400 hover:shadow transition flex items-center gap-3 active:scale-[0.98] focus:outline-none">
            <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-700 flex items-center justify-center border border-blue-100 shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <span class="text-lg font-black text-slate-900 leading-none block">{{ $count_berjalan ?? 0 }}</span>
                <p class="text-[11px] font-bold text-slate-700 leading-tight mt-0.5">Pengajuan Berjalan</p>
            </div>
        </button>

        <!-- Filter Card 2: Surat Selesai -->
        <button type="button" onclick="setFilter('selesai', this)"
                id="filter-card-selesai"
                class="stat-filter-btn text-left bg-white rounded-xl border border-slate-200 p-3 shadow-sm hover:border-emerald-400 hover:shadow transition flex items-center gap-3 active:scale-[0.98] focus:outline-none">
            <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center border border-emerald-100 shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <span class="text-lg font-black text-emerald-700 leading-none block">{{ $count_selesai ?? 0 }}</span>
                <p class="text-[11px] font-bold text-slate-700 leading-tight mt-0.5">Surat Selesai</p>
            </div>
        </button>

        <!-- Filter Card 3: Verifikasi Petugas -->
        <button type="button" onclick="setFilter('verifikasi', this)"
                id="filter-card-verifikasi"
                class="stat-filter-btn text-left bg-white rounded-xl border border-slate-200 p-3 shadow-sm hover:border-amber-400 hover:shadow transition flex items-center gap-3 active:scale-[0.98] focus:outline-none">
            <div class="w-8 h-8 rounded-lg bg-amber-50 text-amber-700 flex items-center justify-center border border-amber-100 shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            </div>
            <div>
                <span class="text-lg font-black text-amber-700 leading-none block">{{ $count_verifikasi ?? 0 }}</span>
                <p class="text-[11px] font-bold text-slate-700 leading-tight mt-0.5">Verifikasi Berkas</p>
            </div>
        </button>

        <!-- Filter Card 4: Perlu Tindakan -->
        <button type="button" onclick="setFilter('tindakan', this)"
                id="filter-card-tindakan"
                class="stat-filter-btn text-left bg-white rounded-xl border border-slate-200 p-3 shadow-sm hover:border-rose-400 hover:shadow transition flex items-center gap-3 active:scale-[0.98] focus:outline-none">
            <div class="w-8 h-8 rounded-lg bg-rose-50 text-rose-700 flex items-center justify-center border border-rose-100 shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            </div>
            <div>
                <span class="text-lg font-black text-rose-600 leading-none block">{{ $count_tindakan ?? 0 }}</span>
                <p class="text-[11px] font-bold text-slate-700 leading-tight mt-0.5">Perlu Tindakan</p>
            </div>
        </button>

    </div>
</section>

<!-- MAIN CONTENT: DAFTAR PENGAJUAN -->
<section class="max-w-5xl mx-auto px-4 sm:px-6 py-6">
    <div class="space-y-3.5">
        
        <!-- Header & Filter Reset Indicator -->
        <div class="flex flex-wrap items-center justify-between gap-2 pb-1">
            <div>
                <div class="flex items-center gap-2">
                    <h2 class="text-base font-extrabold text-slate-900" id="section-title">Pengajuan Surat Terbaru</h2>
                    <span id="active-filter-badge" class="hidden text-[10px] font-bold bg-slate-100 text-slate-700 px-2 py-0.5 rounded-full border border-slate-300">
                        Filter Aktif
                    </span>
                </div>
                <p class="text-xs text-slate-500" id="section-desc">Pantau status berkas permohonan surat Anda secara berkala.</p>
            </div>

            <div class="flex items-center gap-2">
                <button id="btn-reset-filter" onclick="setFilter('semua', null)"
                        class="hidden text-xs font-bold text-rose-600 hover:text-rose-800 transition bg-rose-50 px-2.5 py-1 rounded-lg border border-rose-200">
                    <i class="fa-solid fa-xmark mr-0.5"></i> Reset Filter
                </button>
                <a href="{{ route('citizen.submissions') }}" class="text-xs font-bold text-emerald-700 hover:text-emerald-800 flex items-center gap-1 transition">
                    <span>Lihat Semua</span>
                    <span aria-hidden="true">→</span>
                </a>
            </div>
        </div>

        <!-- LIST PENGAJUAN (DESAIN HARMONIS & SELARAS) -->
        <div class="space-y-3" id="submission-list">
            @forelse($submissions as $submission)
            <div class="submission-card bg-white rounded-xl border border-slate-200 p-4 shadow-sm hover:border-slate-300 transition"
                 data-status="{{ $submission->status === 'pending' ? 'berjalan verifikasi' : ($submission->status === 'verified' ? 'selesai' : 'tindakan') }}">
                <!-- Header -->
                <div class="flex items-start justify-between gap-3 pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl {{ $submission->letter_type === 'Surat Keterangan Usaha (SKU)' ? 'bg-amber-50 border border-amber-200 text-amber-700' : 'bg-emerald-50 border border-emerald-200 text-emerald-700' }} flex items-center justify-center shrink-0">
                            <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="font-extrabold text-slate-900 text-sm">{{ $submission->letter_type }}</h3>
                                <span class="{{ $submission->status === 'pending' ? 'bg-amber-100 text-amber-800' : ($submission->status === 'verified' ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800') }} text-[10px] font-bold px-2 py-0.5 rounded-md border border-slate-200">
                                    {{ $submission->status === 'pending' ? 'Menunggu' : ($submission->status === 'verified' ? 'Selesai' : 'Perlu Tindakan') }}
                                </span>
                            </div>
                            <p class="text-[11px] text-slate-400 font-mono mt-0.5">{{ $submission->registration_id }} · Diajukan {{ \Carbon\Carbon::parse($submission->created_at)->format('d M Y') }}</p>
                        </div>
                    </div>
                    <span class="text-xs font-semibold text-slate-500 shrink-0">Estimasi: Besok</span>
                </div>

                <!-- Body Keterangan -->
                <div class="py-2.5">
                    <div class="p-2.5 bg-slate-50 rounded-lg border border-slate-100 text-xs flex flex-wrap items-center gap-x-6 gap-y-1">
                        <div class="flex items-center gap-1.5">
                            <span class="text-slate-400">Nama Pemohon:</span>
                            <strong class="text-slate-800 font-semibold">{{ $submission->name }}</strong>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span class="text-slate-400">Lokasi:</span>
                            <span class="text-slate-700">{{ $submission->rt_rw }}</span>
                        </div>
                    </div>
                </div>

                <!-- Footer Action & Progress -->
                <div class="pt-2.5 border-t border-slate-100 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
                    <div class="w-full sm:w-60 flex items-center gap-2.5">
                        <span class="text-[11px] font-bold text-slate-600 whitespace-nowrap">Progres {{ $submission->status === 'verified' ? '100' : '50' }}%</span>
                        <div class="flex-1 bg-slate-100 rounded-full h-1.5 overflow-hidden">
                            <div class="{{ $submission->status === 'verified' ? 'bg-emerald-600' : 'bg-amber-500' }} h-1.5 rounded-full" style="width:{{ $submission->status === 'verified' ? '100' : '50' }}%"></div>
                        </div>
                    </div>
                    <a href="{{ route('citizen.submissions.show', ['submission' => $submission]) }}"
                       class="px-3.5 py-1.5 bg-emerald-700 hover:bg-emerald-800 text-white font-bold rounded-lg text-xs transition ml-auto sm:ml-0">
                        Lihat Detail Berkas
                    </a>
                </div>
            </div>
            @empty
            <div id="empty-filter-state" class="text-center py-8 bg-white rounded-xl border border-dashed border-slate-200">
                <div class="w-10 h-10 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-2 text-lg">
                    <i class="fa-solid fa-file-lines"></i>
                </div>
                <p class="text-xs font-bold text-slate-700">Tidak ada pengajuan surat</p>
                <p class="text-[11px] text-slate-400 mt-0.5">Silakan ajukan surat baru menggunakan tombol di atas.</p>
            </div>
            @endforelse

            <!-- EMPTY STATE (Shown when no items match) -->
            <div id="empty-filter-state" class="hidden text-center py-8 bg-white rounded-xl border border-dashed border-slate-200">
                <div class="w-10 h-10 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-2 text-lg">
                    <i class="fa-solid fa-file-lines"></i>
                </div>
                <p class="text-xs font-bold text-slate-700">Tidak ada pengajuan pada kategori ini</p>
                <p class="text-[11px] text-slate-400 mt-0.5">Silakan pilih kategori status lain atau reset filter.</p>
                <button onclick="setFilter('semua', null)" class="mt-3 text-xs font-bold text-emerald-700 hover:text-emerald-900 bg-emerald-50 px-3 py-1.5 rounded-lg border border-emerald-200">
                    Tampilkan Semua Berkas
                </button>
            </div>

        </div>

    </div>
</section>

<!-- Include Multi-Step Pengajuan Modal -->
@include('components.modal-pengajuan')

@endsection

@push('scripts')
<script>
    let currentActiveFilter = 'semua';

    function setFilter(statusKey, btnElement) {
        // Toggle if clicking the same active filter
        if (currentActiveFilter === statusKey && statusKey !== 'semua') {
            statusKey = 'semua';
            btnElement = null;
        }

        currentActiveFilter = statusKey;

        // Reset visual state of all cards
        document.querySelectorAll('.stat-filter-btn').forEach(btn => {
            btn.classList.remove('ring-2', 'ring-emerald-500', 'border-emerald-500', 'bg-emerald-50/40', 'ring-blue-500', 'border-blue-500', 'bg-blue-50/40', 'ring-amber-500', 'border-amber-500', 'bg-amber-50/40', 'ring-rose-500', 'border-rose-500', 'bg-rose-50/40');
            btn.classList.add('border-slate-200', 'bg-white');
        });

        const resetBtn = document.getElementById('btn-reset-filter');
        const filterBadge = document.getElementById('active-filter-badge');

        if (statusKey === 'semua') {
            resetBtn.classList.add('hidden');
            filterBadge.classList.add('hidden');
        } else {
            resetBtn.classList.remove('hidden');
            filterBadge.classList.remove('hidden');

            const labelMap = {
                'berjalan': 'Pengajuan Berjalan',
                'selesai': 'Surat Selesai',
                'verifikasi': 'Verifikasi Berkas',
                'tindakan': 'Perlu Tindakan'
            };
            filterBadge.textContent = 'Filter: ' + (labelMap[statusKey] || statusKey);

            // Add active highlight
            if (btnElement) {
                btnElement.classList.remove('border-slate-200', 'bg-white');
                if (statusKey === 'selesai') {
                    btnElement.classList.add('ring-2', 'ring-emerald-500', 'border-emerald-500', 'bg-emerald-50/40');
                } else if (statusKey === 'berjalan') {
                    btnElement.classList.add('ring-2', 'ring-blue-500', 'border-blue-500', 'bg-blue-50/40');
                } else if (statusKey === 'verifikasi') {
                    btnElement.classList.add('ring-2', 'ring-amber-500', 'border-amber-500', 'bg-amber-50/40');
                } else if (statusKey === 'tindakan') {
                    btnElement.classList.add('ring-2', 'ring-rose-500', 'border-rose-500', 'bg-rose-50/40');
                }
            }
        }

        // Filter list items
        const cards = document.querySelectorAll('#submission-list .submission-card');
        let visibleCount = 0;

        cards.forEach(card => {
            const cardStatuses = (card.getAttribute('data-status') || '').split(' ');
            if (statusKey === 'semua' || cardStatuses.includes(statusKey)) {
                card.classList.remove('hidden');
                visibleCount++;
            } else {
                card.classList.add('hidden');
            }
        });

        // Show/hide empty state
        const emptyState = document.getElementById('empty-filter-state');
        if (emptyState) {
            if (visibleCount === 0) {
                emptyState.classList.remove('hidden');
            } else {
                emptyState.classList.add('hidden');
            }
        }
    }
</script>
@endpush
