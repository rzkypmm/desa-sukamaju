@extends('layouts.admin')

@section('title', 'Permohonan Aktif - Pemdes Sukamaju')
@section('page_title', 'Kelola Permohonan Surat Aktif')

@section('content')

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-6">
        
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h3 class="font-extrabold text-base text-slate-900 flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Permohonan Surat Aktif
                </h3>
                <p class="text-xs text-slate-500">Antrean berkas baru dan dalam proses verifikasi (Surat selesai &gt; 7 hari dialihkan ke Arsip)</p>
            </div>
            
            <div class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
                <form method="GET" action="{{ route('admin.submissions.index') }}" class="flex items-center gap-2 w-full sm:w-auto">
                    @if(request('status'))
                        <input type="hidden" name="status" value="{{ request('status') }}">
                    @endif
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari NIK, Nama, No. Reg..." 
                           class="px-3.5 py-2 rounded-xl border border-slate-300 text-xs focus:outline-none focus:ring-2 focus:ring-emerald-600 font-medium w-full sm:w-64 bg-slate-50/50">
                    <button type="submit" class="px-3 py-2 bg-emerald-800 hover:bg-emerald-900 text-white rounded-xl text-xs font-bold transition shadow-sm">Cari</button>
                </form>

                <a href="{{ route('admin.submissions.archive') }}" class="px-3 py-2 bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 rounded-xl text-xs font-bold transition flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
                    <span>Buka Arsip</span>
                </a>
            </div>
        </div>

        <!-- Filter Status Tab -->
        <div class="flex flex-wrap gap-2 border-b border-slate-200 pb-3 text-xs">
            <a href="{{ route('admin.submissions.index') }}" class="px-3 py-1.5 rounded-lg {{ !request('status') || request('status') === 'all' ? 'bg-emerald-800 text-white font-bold' : 'bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold' }} transition">
                Semua Aktif ({{ $counts['all'] ?? 0 }})
            </a>
            <a href="{{ route('admin.submissions.index', ['status' => 'pending']) }}" class="px-3 py-1.5 rounded-lg {{ request('status') === 'pending' ? 'bg-amber-500 text-white font-bold' : 'bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold' }} transition">
                Menunggu Verifikasi ({{ $counts['pending'] ?? 0 }})
            </a>
            <a href="{{ route('admin.submissions.index', ['status' => 'verified']) }}" class="px-3 py-1.5 rounded-lg {{ request('status') === 'verified' ? 'bg-emerald-600 text-white font-bold' : 'bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold' }} transition">
                Terverifikasi Baru ({{ $counts['verified'] ?? 0 }})
            </a>
            <a href="{{ route('admin.submissions.index', ['status' => 'rejected']) }}" class="px-3 py-1.5 rounded-lg {{ request('status') === 'rejected' ? 'bg-rose-600 text-white font-bold' : 'bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold' }} transition">
                Ditolak ({{ $counts['rejected'] ?? 0 }})
            </a>
        </div>

        <!-- Tabel Antrean Aktif (10 Baris per Slide/Halaman) -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 font-extrabold uppercase border-y border-slate-200">
                    <tr>
                        <th class="py-3 px-4 whitespace-nowrap">No. Reg</th>
                        <th class="py-3 px-4">Nama Pemohon</th>
                        <th class="py-3 px-4 whitespace-nowrap">NIK</th>
                        <th class="py-3 px-4">Tipe Surat</th>
                        <th class="py-3 px-4 whitespace-nowrap">No. WhatsApp</th>
                        <th class="py-3 px-4 whitespace-nowrap">Tgl Masuk</th>
                        <th class="py-3 px-4 whitespace-nowrap">Status</th>
                        <th class="py-3 px-4 text-right whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($submissions as $submission)
                    <tr class="hover:bg-slate-50/50">
                        <td class="py-3.5 px-4 font-mono font-bold text-slate-900 whitespace-nowrap">{{ $submission->registration_id }}</td>
                        <td class="py-3.5 px-4 font-bold text-slate-900">{{ $submission->name ?? ($submission->user->name ?? '-') }}</td>
                        <td class="py-3.5 px-4 font-mono text-slate-600 whitespace-nowrap">{{ $submission->nik ?? ($submission->user->nik ?? '-') }}</td>
                        <td class="py-3.5 px-4 text-slate-700">{{ $submission->letter_type }}</td>
                        <td class="py-3.5 px-4 text-slate-600 whitespace-nowrap">{{ $submission->whatsapp }}</td>
                        <td class="py-3.5 px-4 text-slate-500 whitespace-nowrap">{{ $submission->created_at ? $submission->created_at->diffForHumans() : '-' }}</td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            @if($submission->status === 'pending')
                                <span class="inline-flex items-center gap-1.5 bg-amber-100 text-amber-800 text-[10px] font-bold px-2.5 py-1 rounded-full border border-amber-200 whitespace-nowrap">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                    <span>Menunggu</span>
                                </span>
                            @elseif($submission->status === 'verified')
                                <span class="inline-flex items-center gap-1.5 bg-emerald-100 text-emerald-800 text-[10px] font-bold px-2.5 py-1 rounded-full border border-emerald-200 whitespace-nowrap">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                    <span>Siap Diambil</span>
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 bg-rose-100 text-rose-800 text-[10px] font-bold px-2.5 py-1 rounded-full border border-rose-200 whitespace-nowrap">
                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-600"></span>
                                    <span>Ditolak</span>
                                </span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-right whitespace-nowrap">
                            <a href="{{ route('admin.submissions.show', $submission->id) }}"
                               class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-800 hover:bg-emerald-900 active:scale-95 text-white rounded-xl font-bold text-xs shadow-sm transition">
                                <i class="fa-solid fa-file-signature text-amber-300 text-[11px]"></i>
                                <span>Verifikasi</span>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-10 text-slate-400 text-xs">
                            Tidak ada berkas permohonan aktif saat ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($submissions->hasPages())
        <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row justify-between items-center gap-3 text-xs">
            <p class="text-slate-500">
                Menampilkan halaman <strong>{{ $submissions->currentPage() }}</strong> dari <strong>{{ $submissions->lastPage() }}</strong> ({{ $submissions->total() }} data)
            </p>
            <div>
                {{ $submissions->links() }}
            </div>
        </div>
        @endif
    </div>

@endsection