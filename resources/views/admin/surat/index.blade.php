@extends('layouts.admin')

@section('title', 'Kelola Permohonan Surat - Pemdes Sukamaju')
@section('page_title', 'Kelola Berkas Permohonan Surat Masuk')

@section('content')

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-6">
        
        <!-- Header & Filter Tabs -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h3 class="font-extrabold text-base text-slate-900">Daftar Berkas Masuk</h3>
                <p class="text-xs text-slate-500">Verifikasi kelengkapan berkas dan cetak surat untuk ditandatangani Kepala Desa</p>
            </div>
            
            <div class="flex items-center gap-2">
                <input type="text" placeholder="Cari NIK / Nama Pemohon..." class="px-3.5 py-2 rounded-xl border border-slate-300 text-xs focus:outline-none focus:ring-2 focus:ring-emerald-600 font-medium">
            </div>
        </div>

        <!-- Filter Status Buttons -->
        <div class="flex flex-wrap gap-2 border-b border-slate-200 pb-3 text-xs">
            <button class="px-3 py-1.5 rounded-lg bg-emerald-800 text-white font-bold">Semua Berkas (128)</button>
            <button class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold">Menunggu Verifikasi (3)</button>
            <button class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold">Siap Cetak / TTd Kades (5)</button>
            <button class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold">Selesai / Ditandatangani (113)</button>
            <button class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold">Ditangguhkan / Ditolak (7)</button>
        </div>

        <!-- Applications Datatable -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 font-extrabold uppercase border-y border-slate-200">
                    <tr>
                        <th class="py-3 px-4 whitespace-nowrap">No. Registrasi</th>
                        <th class="py-3 px-4">Nama Pemohon</th>
                        <th class="py-3 px-4 whitespace-nowrap">NIK</th>
                        <th class="py-3 px-4 whitespace-nowrap">Wilayah RT/RW</th>
                        <th class="py-3 px-4">Jenis Surat</th>
                        <th class="py-3 px-4 whitespace-nowrap">Tanggal Permohonan</th>
                        <th class="py-3 px-4 whitespace-nowrap">Status</th>
                        <th class="py-3 px-4 text-right whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    <tr class="hover:bg-slate-50/50">
                        <td class="py-3.5 px-4 font-mono font-bold text-slate-900 whitespace-nowrap">REG-20260617-982</td>
                        <td class="py-3.5 px-4 font-bold text-slate-900">Ahmad Subagja</td>
                        <td class="py-3.5 px-4 font-mono text-slate-600 whitespace-nowrap">3201012345670001</td>
                        <td class="py-3.5 px-4 text-slate-700 whitespace-nowrap">RT 03 / RW 02</td>
                        <td class="py-3.5 px-4 text-slate-700">Surat Domisili</td>
                        <td class="py-3.5 px-4 text-slate-500 whitespace-nowrap">17 Jun 2026</td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="inline-flex items-center gap-1.5 bg-amber-100 text-amber-800 text-[10px] font-bold px-2.5 py-1 rounded-full border border-amber-200 whitespace-nowrap">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                <span>Menunggu Verifikasi</span>
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-right whitespace-nowrap">
                            <a href="/admin/surat/1" class="px-3 py-1 bg-emerald-800 hover:bg-emerald-900 text-white rounded-lg font-bold text-[11px] transition">Verifikasi Berkas</a>
                        </td>
                    </tr>

                    <tr class="hover:bg-slate-50/50">
                        <td class="py-3.5 px-4 font-mono font-bold text-slate-900 whitespace-nowrap">REG-20260616-412</td>
                        <td class="py-3.5 px-4 font-bold text-slate-900">Siti Rahmawati</td>
                        <td class="py-3.5 px-4 font-mono text-slate-600 whitespace-nowrap">3201012345670002</td>
                        <td class="py-3.5 px-4 text-slate-700 whitespace-nowrap">RT 01 / RW 04</td>
                        <td class="py-3.5 px-4 text-slate-700">Surat Keterangan Usaha (SKU)</td>
                        <td class="py-3.5 px-4 text-slate-500 whitespace-nowrap">16 Jun 2026</td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="inline-flex items-center gap-1.5 bg-blue-100 text-blue-800 text-[10px] font-bold px-2.5 py-1 rounded-full border border-blue-200 whitespace-nowrap">
                                <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
                                <span>Siap Cetak / TTd Kades</span>
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-right whitespace-nowrap">
                            <a href="/admin/surat/2/cetak" class="px-3 py-1 bg-blue-700 hover:bg-blue-800 text-white rounded-lg font-bold text-[11px] transition inline-flex items-center gap-1 justify-center">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                <span>Cetak Surat</span>
                            </a>
                        </td>
                    </tr>

                    <tr class="hover:bg-slate-50/50">
                        <td class="py-3.5 px-4 font-mono font-bold text-slate-900 whitespace-nowrap">REG-20260615-109</td>
                        <td class="py-3.5 px-4 font-bold text-slate-900">Budi Santoso</td>
                        <td class="py-3.5 px-4 font-mono text-slate-600 whitespace-nowrap">3201012345670003</td>
                        <td class="py-3.5 px-4 text-slate-700 whitespace-nowrap">RT 02 / RW 01</td>
                        <td class="py-3.5 px-4 text-slate-700">SKTM Beasiswa</td>
                        <td class="py-3.5 px-4 text-slate-500 whitespace-nowrap">15 Jun 2026</td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="inline-flex items-center gap-1.5 bg-emerald-100 text-emerald-800 text-[10px] font-bold px-2.5 py-1 rounded-full border border-emerald-200 whitespace-nowrap">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                <span>Selesai / Ditandatangani</span>
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-right">
                            <a href="/admin/surat/3/cetak" class="px-3 py-1 bg-slate-100 hover:bg-slate-200 text-slate-800 rounded-lg font-bold text-[11px] transition">Cetak Ulang</a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

@endsection
