@extends('layouts.admin')

@section('title', 'Dashboard Overview - Pemdes Sukamaju')
@section('page_title', 'Dashboard & Statistik Pelayanan Desa')

@push('head')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
@endpush

@section('content')

    <!-- Stats Summary Row -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <!-- Total Masuk -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-[11px] text-slate-500 font-bold uppercase tracking-wider">Total Permohonan</p>
                <p class="text-2xl font-black text-slate-900 mt-1">{{ $totalSubmissions }}</p>
                <span class="text-[10px] text-emerald-600 font-bold">Semua Berkas Masuk</span>
            </div>
            <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-800 flex items-center justify-center font-bold">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </div>
        </div>

        <!-- Pending -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-[11px] text-slate-500 font-bold uppercase tracking-wider">Menunggu Verifikasi</p>
                <p class="text-2xl font-black text-amber-600 mt-1">{{ $pendingCount }}</p>
                <span class="text-[10px] text-amber-700 font-bold">Perlu Tindakan Operator</span>
            </div>
            <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center font-bold">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>

        <!-- Verified / Selesai -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-[11px] text-slate-500 font-bold uppercase tracking-wider">Selesai & Siap Diambil</p>
                <p class="text-2xl font-black text-emerald-700 mt-1">{{ $verifiedCount }}</p>
                <span class="text-[10px] text-emerald-600 font-bold">Telah Diterbitkan</span>
            </div>
            <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center font-bold">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            </div>
        </div>

        <!-- Pengunjung Hari Ini -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-[11px] text-slate-500 font-bold uppercase tracking-wider">Trafik Web Hari Ini</p>
                <p class="text-2xl font-black text-blue-600 mt-1">{{ $totalVisitorsToday }}</p>
                <span class="text-[10px] text-blue-600 font-bold">{{ $totalNikChecksToday }} Pengecekan NIK</span>
            </div>
            <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
            </div>
        </div>
    </div>

    <!-- Analytics Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-8">
        
        <!-- Chart 1: Statistik Pengajuan Surat Per Hari -->
        <div class="lg:col-span-7 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <div class="flex justify-between items-center pb-2 border-b border-slate-100">
                <div>
                    <h3 class="font-extrabold text-sm text-slate-900 flex items-center gap-2">
                        <svg class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        Tren Pengajuan Surat Harian
                    </h3>
                    <p class="text-[11px] text-slate-500">Perbandingan permohonan selesai vs dalam proses (7 hari terakhir)</p>
                </div>
                <span class="text-[10px] font-bold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-full border border-emerald-200">Realtime</span>
            </div>
            <div class="h-64 relative">
                <canvas id="chart-submissions"></canvas>
            </div>
        </div>

        <!-- Chart 2: Trafik Web & Pengecekan Berkas NIK -->
        <div class="lg:col-span-5 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <div class="flex justify-between items-center pb-2 border-b border-slate-100">
                <div>
                    <h3 class="font-extrabold text-sm text-slate-900 flex items-center gap-2">
                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                        Trafik Kunjungan &amp; Cek NIK
                    </h3>
                    <p class="text-[11px] text-slate-500">Aktivitas warga mengakses portal desa</p>
                </div>
                <span class="text-[10px] font-bold text-blue-700 bg-blue-50 px-2.5 py-1 rounded-full border border-blue-200">7 Hari</span>
            </div>
            <div class="h-64 relative">
                <canvas id="chart-traffic"></canvas>
            </div>
        </div>

    </div>

    <!-- Recent Surat Applications Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden space-y-4 p-6">
        <div class="flex justify-between items-center">
            <div>
                <h3 class="font-extrabold text-sm text-slate-900">Permohonan Surat Masuk Terbaru</h3>
                <p class="text-xs text-slate-500">Antrean permohonan aktif yang siap diverifikasi operator</p>
            </div>
            <a href="{{ route('admin.submissions.index') }}" class="text-xs font-bold text-emerald-800 hover:underline flex items-center gap-1">
                <span>Buka Permohonan Aktif</span>
                <span>→</span>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 font-extrabold uppercase border-y border-slate-200">
                    <tr>
                        <th class="py-3 px-4">No. Registrasi</th>
                        <th class="py-3 px-4">Nama Pemohon</th>
                        <th class="py-3 px-4">NIK</th>
                        <th class="py-3 px-4">Jenis Surat</th>
                        <th class="py-3 px-4">Tanggal Masuk</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($recentSubmissions as $sub)
                    <tr class="hover:bg-slate-50/50">
                        <td class="py-3.5 px-4 font-mono font-bold text-slate-900">{{ $sub->registration_id }}</td>
                        <td class="py-3.5 px-4 font-bold text-slate-900">{{ $sub->name ?? '-' }}</td>
                        <td class="py-3.5 px-4 font-mono text-slate-600">{{ $sub->nik ?? '-' }}</td>
                        <td class="py-3.5 px-4 text-slate-700">{{ $sub->letter_type }}</td>
                        <td class="py-3.5 px-4 text-slate-500">{{ $sub->created_at ? $sub->created_at->diffForHumans() : '-' }}</td>
                        <td class="py-3.5 px-4">
                            @if($sub->status === 'pending')
                                <span class="bg-amber-100 text-amber-800 text-[10px] font-bold px-2 py-0.5 rounded border border-amber-200">Menunggu</span>
                            @elseif($sub->status === 'verified')
                                <span class="bg-emerald-100 text-emerald-800 text-[10px] font-bold px-2 py-0.5 rounded border border-emerald-200">Siap Diambil</span>
                            @else
                                <span class="bg-rose-100 text-rose-800 text-[10px] font-bold px-2 py-0.5 rounded border border-rose-200">Ditolak</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-right">
                            <a href="{{ route('admin.submissions.show', $sub->id) }}" class="px-3 py-1 bg-emerald-800 hover:bg-emerald-900 text-white rounded-lg font-bold text-[11px] transition">Detail &amp; Verifikasi</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-8 text-slate-400 text-xs">
                            Belum ada permohonan surat masuk.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    if (typeof Chart === 'undefined') {
        console.error('Chart.js gagal dimuat.');
        return;
    }

    const isDark = document.documentElement.classList.contains('dark');
    const textColor = isDark ? '#cbd5e1' : '#475569';
    const gridColor = isDark ? 'rgba(148, 163, 184, 0.14)' : 'rgba(148, 163, 184, 0.2)';

    // 1. Chart Pengajuan Surat (Bar Chart)
    const ctxSub = document.getElementById('chart-submissions');
    if (ctxSub) {
        new Chart(ctxSub, {
            type: 'bar',
            data: {
                labels: {!! json_encode($dailyLabels) !!},
                datasets: [
                    {
                        label: 'Selesai / Terverifikasi',
                        data: {!! json_encode($dailyVerified) !!},
                        backgroundColor: '#10b981',
                        borderRadius: 6,
                    },
                    {
                        label: 'Dalam Proses (Pending)',
                        data: {!! json_encode($dailyPending) !!},
                        backgroundColor: '#f59e0b',
                        borderRadius: 6,
                    },
                    {
                        label: 'Ditolak',
                        data: {!! json_encode($dailyRejected) !!},
                        backgroundColor: '#f43f5e',
                        borderRadius: 6,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            color: textColor,
                            font: { size: 11, family: 'Plus Jakarta Sans' },
                            boxWidth: 12
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { color: textColor, font: { size: 11 } }
                    },
                    y: {
                        beginAtZero: true,
                        grid: { color: gridColor },
                        ticks: { precision: 0, color: textColor, font: { size: 11 } }
                    }
                }
            }
        });
    }

    // 2. Chart Trafik Web (Line Chart)
    const ctxTraf = document.getElementById('chart-traffic');
    if (ctxTraf) {
        new Chart(ctxTraf, {
            type: 'line',
            data: {
                labels: {!! json_encode($trafficLabels) !!},
                datasets: [
                    {
                        label: 'Pengunjung Web',
                        data: {!! json_encode($trafficVisitors) !!},
                        borderColor: '#3b82f6',
                        backgroundColor: 'rgba(59, 130, 246, 0.12)',
                        fill: true,
                        tension: 0.35,
                        borderWidth: 2,
                        pointRadius: 4,
                    },
                    {
                        label: 'Pengecekan NIK',
                        data: {!! json_encode($trafficNikChecks) !!},
                        borderColor: '#8b5cf6',
                        backgroundColor: 'transparent',
                        borderDash: [4, 4],
                        tension: 0.35,
                        borderWidth: 2,
                        pointRadius: 3,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            color: textColor,
                            font: { size: 11, family: 'Plus Jakarta Sans' },
                            boxWidth: 12
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { color: textColor, font: { size: 11 } }
                    },
                    y: {
                        beginAtZero: true,
                        grid: { color: gridColor },
                        ticks: { precision: 0, color: textColor, font: { size: 11 } }
                    }
                }
            }
        });
    }
});
</script>
@endpush
