@extends('layouts.citizen')

@section('title', 'Pengajuan Saya - Portal Warga Desa Sukamaju')

@section('content')

<!-- PAGE HEADER WITH TEXTURE -->
<section class="bg-emerald-800 text-white py-6 border-b border-emerald-900 relative overflow-hidden">
    <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(#fff 1px, transparent 1px); background-size: 20px 20px;"></div>
    
    <div class="max-w-5xl mx-auto px-4 sm:px-6 relative z-10">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <div class="inline-flex items-center gap-1.5 bg-white/10 border border-white/20 rounded-full px-2.5 py-0.5 text-[10px] text-emerald-100 mb-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                    <span>Riwayat & Pelacakan Berkas</span>
                </div>
                <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight">Pengajuan Surat Saya</h1>
                <p class="text-emerald-100/90 text-xs font-medium mt-0.5">Kelola dan pantau semua permohonan surat administrasi kependudukan Anda.</p>
            </div>
            <button onclick="openRequestModal()" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-amber-400 hover:bg-amber-300 text-slate-900 font-extrabold text-xs transition shadow-md active:scale-95 shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Buat Pengajuan Baru
            </button>
        </div>
    </div>
</section>

<!-- FILTER & SORT SECTION -->
<section class="max-w-5xl mx-auto px-4 sm:px-6 py-4">
    <div class="flex flex-col sm:flex-row gap-3 items-start sm:items-center justify-between bg-white rounded-xl border border-slate-200 p-4">
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('citizen.submissions') }}" class="px-3 py-1.5 rounded-lg {{ !request('status') || request('status') === 'semua' ? 'bg-emerald-800 text-white font-bold' : 'bg-slate-100 text-slate-700 font-bold hover:bg-slate-200' }} text-xs transition">
                Semua
            </a>
            <a href="{{ route('citizen.submissions', ['status' => 'pending']) }}" class="px-3 py-1.5 rounded-lg {{ request('status') === 'pending' ? 'bg-amber-500 text-white font-bold' : 'bg-slate-100 text-slate-700 font-bold hover:bg-slate-200' }} text-xs transition">
                Menunggu
            </a>
            <a href="{{ route('citizen.submissions', ['status' => 'verified']) }}" class="px-3 py-1.5 rounded-lg {{ request('status') === 'verified' ? 'bg-emerald-600 text-white font-bold' : 'bg-slate-100 text-slate-700 font-bold hover:bg-slate-200' }} text-xs transition">
                Selesai
            </a>
            <a href="{{ route('citizen.submissions', ['status' => 'rejected']) }}" class="px-3 py-1.5 rounded-lg {{ request('status') === 'rejected' ? 'bg-rose-600 text-white font-bold' : 'bg-slate-100 text-slate-700 font-bold hover:bg-slate-200' }} text-xs transition">
                Perlu Tindakan
            </a>
        </div>
        
        <form method="GET" action="{{ route('citizen.submissions') }}" class="relative w-full sm:w-64">
            @if(request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif
            <svg class="absolute left-3 top-2.5 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari pengajuan / ID..." class="w-full pl-10 pr-4 py-2 rounded-lg border border-slate-300 text-xs focus:outline-none focus:ring-2 focus:ring-emerald-600 bg-slate-50">
        </form>
    </div>
</section>

<!-- SUBMISSIONS TABLE / LIST -->
<section class="max-w-5xl mx-auto px-4 sm:px-6 pb-12">
    <!-- Desktop Table View -->
    <div class="hidden md:block bg-white rounded-xl border border-slate-200 overflow-hidden shadow-sm">
        <table class="w-full text-xs">
            <thead class="bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3 text-left font-bold text-slate-600">ID Pengajuan</th>
                    <th class="px-4 py-3 text-left font-bold text-slate-600">Jenis Surat</th>
                    <th class="px-4 py-3 text-left font-bold text-slate-600">Tanggal</th>
                    <th class="px-4 py-3 text-left font-bold text-slate-600">Status</th>
                    <th class="px-4 py-3 text-left font-bold text-slate-600">Progress</th>
                    <th class="px-4 py-3 text-center font-bold text-slate-600">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($submissions as $item)
                <tr class="hover:bg-slate-50 transition">
                    <td class="px-4 py-3.5 font-mono font-bold text-slate-900">{{ $item->registration_id }}</td>
                    <td class="px-4 py-3.5">
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            <span class="font-semibold text-slate-900">{{ $item->letter_type }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-3.5 text-slate-600">{{ \Carbon\Carbon::parse($item->created_at)->translatedFormat('d M Y') }}</td>
                    <td class="px-4 py-3.5">
                        @if($item->status === 'pending')
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-amber-100 text-amber-800 font-bold text-[10px]">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                Menunggu
                            </span>
                        @elseif($item->status === 'verified')
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-emerald-100 text-emerald-800 font-extrabold text-[10px] border border-emerald-200">
                                <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                Siap Diunduh
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-rose-100 text-rose-700 font-bold text-[10px]">
                                Perlu Tindakan
                            </span>
                        @endif
                    </td>
                    <td class="px-4 py-3.5">
                        <div class="flex items-center gap-2 text-slate-600">
                            <div class="w-16 bg-slate-200 h-1.5 rounded-full overflow-hidden">
                                <div class="{{ $item->status === 'verified' ? 'bg-emerald-600 w-full' : ($item->status === 'pending' ? 'bg-amber-500 w-1/2' : 'bg-rose-500 w-1/4') }} h-full rounded-full"></div>
                            </div>
                            <span class="text-[10px] font-bold">{{ $item->status === 'verified' ? 'Siap' : ($item->status === 'pending' ? '50%' : 'Ditolak') }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-3.5 text-center">
                        <div class="inline-flex items-center gap-1.5">
                            <a href="{{ route('citizen.submissions.show', $item->id) }}" class="px-2.5 py-1 bg-emerald-700 hover:bg-emerald-800 text-white rounded-lg font-bold text-xs transition inline-block">
                                Detail
                            </a>
                            @if($item->status === 'verified')
                            <a href="{{ route('citizen.submissions.print', $item->id) }}" target="_blank" title="Cetak Surat Digital" class="px-2 py-1 bg-slate-100 hover:bg-emerald-100 text-emerald-700 rounded-lg font-bold text-xs border border-emerald-200 transition inline-flex items-center">
                                <i class="fa-solid fa-print"></i>
                            </a>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-8 text-slate-400 text-xs">
                        Tidak ada berkas pengajuan yang ditemukan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Mobile Card View -->
    <div class="md:hidden space-y-3">
        @forelse($submissions as $item)
        <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
            <div class="flex justify-between items-start mb-2">
                <div>
                    <p class="text-[10px] font-mono font-bold text-slate-400 mb-0.5">{{ $item->registration_id }}</p>
                    <h3 class="font-bold text-slate-900 text-sm">{{ $item->letter_type }}</h3>
                </div>
                @if($item->status === 'pending')
                    <span class="px-2 py-0.5 rounded bg-amber-100 text-amber-800 text-[10px] font-bold">Menunggu</span>
                @elseif($item->status === 'verified')
                    <span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 text-[10px] font-extrabold border border-emerald-200"><i class="fa-solid fa-check mr-0.5"></i>Siap Diunduh</span>
                @else
                    <span class="px-2 py-0.5 rounded bg-rose-100 text-rose-700 text-[10px] font-bold">Perlu Tindakan</span>
                @endif
            </div>
            <p class="text-xs text-slate-500 mb-3">{{ \Carbon\Carbon::parse($item->created_at)->translatedFormat('d M Y') }}</p>
            <div class="flex items-center gap-2">
                <a href="{{ route('citizen.submissions.show', $item->id) }}" class="flex-1 px-3 py-2 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold transition block text-center">
                    Lihat Detail
                </a>
                @if($item->status === 'verified')
                <a href="{{ route('citizen.submissions.print', $item->id) }}" target="_blank" class="px-3 py-2 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-300 text-xs font-bold transition block text-center">
                    <i class="fa-solid fa-file-arrow-down"></i>
                </a>
                @endif
            </div>
        </div>
        @empty
        <div class="text-center py-8 bg-white rounded-xl border border-dashed border-slate-200 text-xs text-slate-400">
            Tidak ada riwayat pengajuan surat.
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($submissions->hasPages())
    <div class="mt-6 flex justify-center">
        {{ $submissions->links() }}
    </div>
    @endif
</section>

<!-- Include Multi-Step Pengajuan Modal -->
@include('components.modal-pengajuan')

@endsection
