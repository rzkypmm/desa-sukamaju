@extends('layouts.admin')

@section('title', 'Arsip Surat Masuk - Pemdes Sukamaju')
@section('page_title', 'Arsip & Rekapitulasi Surat Selesai')

@section('content')

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-6">
        
        <!-- Header & Info -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h3 class="font-extrabold text-base text-slate-900 flex items-center gap-2">
                    <i class="fa-solid fa-box-archive text-amber-500"></i>
                    Arsip Dokumen Surat
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">Kumpulan permohonan surat yang telah selesai/diverifikasi untuk pencarian data lampau</p>
            </div>
            
            <div class="flex items-center gap-2">
                <span class="text-xs font-bold text-slate-500">Total Arsip:</span>
                <span class="px-3 py-1 bg-emerald-50 text-emerald-800 border border-emerald-200 font-extrabold rounded-xl text-xs">{{ $totalArchived }} Berkas</span>
            </div>
        </div>

        <!-- Filter Bar -->
        <form method="GET" action="{{ route('admin.submissions.archive') }}" class="p-4 bg-slate-50 rounded-2xl border border-slate-200 grid grid-cols-1 sm:grid-cols-12 gap-3 text-xs">
            
            <div class="sm:col-span-4">
                <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Cari Berkas / NIK / Nama</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Ketik NIK, Nama, No. Surat, atau No. Reg..."
                       class="w-full px-3 py-2 rounded-xl border border-slate-300 font-medium focus:ring-2 focus:ring-emerald-600 focus:outline-none bg-white">
            </div>

            <div class="sm:col-span-3">
                <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Dari Tanggal</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}"
                       class="w-full px-3 py-2 rounded-xl border border-slate-300 font-medium focus:ring-2 focus:ring-emerald-600 focus:outline-none bg-white">
            </div>

            <div class="sm:col-span-3">
                <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Sampai Tanggal</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}"
                       class="w-full px-3 py-2 rounded-xl border border-slate-300 font-medium focus:ring-2 focus:ring-emerald-600 focus:outline-none bg-white">
            </div>

            <div class="sm:col-span-2 flex items-end gap-2">
                <button type="submit" class="w-full py-2 bg-emerald-800 hover:bg-emerald-900 active:scale-95 text-white font-bold rounded-xl transition text-xs shadow-sm flex items-center justify-center gap-1.5">
                    <i class="fa-solid fa-filter text-amber-300 text-[11px]"></i>
                    <span>Filter</span>
                </button>
                @if(request()->hasAny(['search', 'date_from', 'date_to', 'status']))
                <a href="{{ route('admin.submissions.archive') }}" class="p-2 bg-slate-200 hover:bg-slate-300 active:scale-95 text-slate-700 font-bold rounded-xl transition text-xs flex items-center justify-center" title="Reset Filter">
                    <i class="fa-solid fa-rotate-left"></i>
                </a>
                @endif
            </div>
        </form>

        <!-- Tabel Arsip -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 font-extrabold uppercase border-y border-slate-200">
                    <tr>
                        <th class="py-3 px-4">No. Registrasi</th>
                        <th class="py-3 px-4">Nomor Surat Resmi</th>
                        <th class="py-3 px-4">Nama Pemohon</th>
                        <th class="py-3 px-4">NIK</th>
                        <th class="py-3 px-4">Jenis Surat</th>
                        <th class="py-3 px-4">Tgl Diterbitkan</th>
                        <th class="py-3 px-4 text-center w-36">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($submissions as $submission)
                    <tr class="hover:bg-slate-50/50">
                        <td class="py-3.5 px-4 font-mono font-bold text-slate-900">{{ $submission->registration_id }}</td>
                        <td class="py-3.5 px-4 font-mono font-bold text-emerald-800">{{ $submission->nomor_surat ?? '-' }}</td>
                        <td class="py-3.5 px-4 font-bold text-slate-900">{{ $submission->name ?? ($submission->user->name ?? '-') }}</td>
                        <td class="py-3.5 px-4 font-mono text-slate-600">{{ $submission->nik ?? ($submission->user->nik ?? '-') }}</td>
                        <td class="py-3.5 px-4 text-slate-700">{{ $submission->letter_type }}</td>
                        <td class="py-3.5 px-4 text-slate-500">
                            {{ $submission->tanggal_surat ? \Carbon\Carbon::parse($submission->tanggal_surat)->translatedFormat('d M Y') : $submission->updated_at->translatedFormat('d M Y') }}
                        </td>
                        <td class="py-3 px-4 text-center whitespace-nowrap">
                            <div class="inline-flex items-center justify-center gap-1.5">
                                <a href="{{ route('admin.submissions.show', $submission->id) }}"
                                   class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-[11px] rounded-lg transition"
                                   title="Lihat Detail Permohonan">
                                    <i class="fa-solid fa-eye text-[10px] text-slate-500"></i>
                                    <span>Detail</span>
                                </a>
                                <a href="{{ route('admin.submissions.print', $submission->id) }}" target="_blank"
                                   class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-emerald-800 hover:bg-emerald-900 text-white font-bold text-[11px] rounded-lg transition shadow-xs"
                                   title="Cetak Surat Resmi">
                                    <i class="fa-solid fa-print text-[10px] text-amber-300"></i>
                                    <span>Cetak</span>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-10 text-slate-400 text-xs">
                            Tidak ada arsip dokumen yang cocok dengan filter pencarian.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($submissions->hasPages())
        <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
            <p class="text-xs text-slate-500">
                Menampilkan {{ $submissions->firstItem() ?? 0 }} - {{ $submissions->lastItem() ?? 0 }} dari total {{ $submissions->total() }} arsip
            </p>
            <div>
                {{ $submissions->links() }}
            </div>
        </div>
        @endif
    </div>

@endsection
