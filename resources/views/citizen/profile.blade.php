@extends('layouts.citizen')

@section('title', 'Profil Saya - Portal Warga Desa Sukamaju')

@push('styles')
<style>
    .tab-btn.active {
        border-bottom-color: #065f46;
        color: #065f46;
        background-color: #f0fdf4;
    }
    .doc-card-saved {
        border: 2px solid #10b981;
        background: #f0fdf4;
    }
    .doc-card-empty {
        border: 2px dashed #cbd5e1;
    }
    .doc-card-empty:hover {
        border-color: #059669;
    }
    .avatar-preview {
        width: 88px;
        height: 88px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #d1fae5;
    }
    .avatar-initials {
        width: 88px;
        height: 88px;
        border-radius: 50%;
        background: #065f46;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.6rem;
        font-weight: 800;
        border: 3px solid #d1fae5;
    }
</style>
@endpush

@section('content')

<!-- PAGE HEADER -->
<section class="bg-emerald-800 text-white py-6 border-b border-emerald-900 relative overflow-hidden">
    <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(#fff 1px, transparent 1px); background-size: 20px 20px;"></div>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 relative z-10">
        <div class="inline-flex items-center gap-1.5 bg-white/10 border border-white/20 rounded-full px-2.5 py-0.5 text-[10px] text-emerald-100 mb-1">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
            <span>Data Kependudukan Resmi</span>
        </div>
        <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight">Profil Saya</h1>
        <p class="text-emerald-100/90 text-xs font-medium mt-0.5">Kelola identitas, dokumen bawaan, dan keamanan akun Anda.</p>
    </div>
</section>

<!-- MAIN CONTENT -->
<section class="max-w-4xl mx-auto px-4 sm:px-6 py-6">

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="mb-4 p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold flex items-center gap-2">
            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            {{ session('success') }}
        </div>
    @endif
    @if(session('success_docs'))
        <div class="mb-4 p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold flex items-center gap-2" id="flash-docs">
            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            {{ session('success_docs') }}
        </div>
    @endif
    @if(session('success_password'))
        <div class="mb-4 p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold flex items-center gap-2" id="flash-pass">
            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            {{ session('success_password') }}
        </div>
    @endif

    <!-- TABS -->
    <div class="flex gap-1 mb-6 border-b border-slate-200 overflow-x-auto">
        <button id="tab-btn-profile" onclick="switchTab('profile')"
            class="tab-btn active px-4 py-3 text-xs font-bold border-b-2 transition whitespace-nowrap">
            <svg class="w-4 h-4 inline mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            Profil Saya
        </button>
        <button id="tab-btn-documents" onclick="switchTab('documents')"
            class="tab-btn px-4 py-3 text-xs font-bold border-b-2 border-transparent text-slate-500 transition whitespace-nowrap hover:text-slate-900">
            <svg class="w-4 h-4 inline mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            Dokumen Bawaan
            @if($citizen && ($citizen->doc_kk || $citizen->doc_ktp || $citizen->doc_pengantar))
                <span class="inline-flex items-center justify-center w-4 h-4 bg-emerald-600 text-white text-[9px] font-black rounded-full ml-1">
                    {{ ($citizen->doc_kk ? 1 : 0) + ($citizen->doc_ktp ? 1 : 0) + ($citizen->doc_pengantar ? 1 : 0) }}
                </span>
            @endif
        </button>
        <button id="tab-btn-security" onclick="switchTab('security')"
            class="tab-btn px-4 py-3 text-xs font-bold border-b-2 border-transparent text-slate-500 transition whitespace-nowrap hover:text-slate-900">
            <svg class="w-4 h-4 inline mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
            Keamanan
        </button>
    </div>

    <!-- ═══════════════════════════════════════ -->
    <!-- TAB 1: PROFIL SAYA                      -->
    <!-- ═══════════════════════════════════════ -->
    <div id="tab-profile" class="tab-content">
        <form method="POST" action="{{ route('citizen.profile.update') }}" enctype="multipart/form-data">
            @csrf
            <div class="bg-white rounded-xl border border-slate-200 p-6 mb-4">

                <!-- Avatar & Identitas Utama -->
                <div class="flex flex-col sm:flex-row gap-6 items-start pb-6 mb-6 border-b border-slate-100">

                    <!-- Avatar Upload -->
                    <div class="flex flex-col items-center gap-2 shrink-0">
                        <div class="relative">
                            @if($citizen && $citizen->photo)
                                <img id="avatar-preview" src="{{ Storage::url($citizen->photo) }}"
                                     alt="Foto Profil" class="avatar-preview shadow-md">
                            @else
                                <div id="avatar-initials" class="avatar-initials shadow-md">
                                    {{ strtoupper(substr($citizen_name, 0, 2)) }}
                                </div>
                                <img id="avatar-preview" src="" alt="Foto Profil"
                                     class="avatar-preview shadow-md hidden">
                            @endif
                            <label for="photo-input"
                                   class="absolute bottom-0 right-0 w-7 h-7 bg-emerald-700 hover:bg-emerald-800 text-white rounded-full flex items-center justify-center cursor-pointer shadow transition">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </label>
                            <input type="file" id="photo-input" name="photo" class="hidden" accept="image/jpeg,image/png,image/jpg"
                                   onchange="previewPhoto(this)">
                        </div>
                        <p class="text-[10px] text-slate-400 text-center">JPG/PNG · Max 2MB</p>
                    </div>

                    <!-- Identitas Tetap (read-only) -->
                    <div class="flex-1 space-y-3">
                        <div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Nama Lengkap</p>
                            <p class="text-base font-extrabold text-slate-900">{{ $citizen_name }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">NIK</p>
                            <p class="text-sm font-mono font-bold text-slate-900">{{ $citizen_nik }}</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-3">
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">WhatsApp</p>
                                <div class="flex items-center gap-2">
                                    <p class="text-sm font-bold text-slate-900">{{ $citizen_wa }}</p>
                                    @if($citizen && $citizen->wa_verified_at)
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-emerald-100 text-emerald-700 text-[10px] font-bold">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                            Terverifikasi WA
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-amber-100 text-amber-700 text-[10px] font-bold">
                                            <i class="fa-solid fa-circle-exclamation text-amber-500 mr-1"></i>Belum Terverifikasi
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Data Kependudukan -->
                <h3 class="text-sm font-extrabold text-slate-700 mb-4">Data Kependudukan</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-slate-600 mb-1.5 uppercase tracking-wider">Alamat</label>
                        <textarea name="address"
                                  placeholder="Contoh: Jl. Merdeka No. 123, Desa Sukamaju"
                                  class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-600 bg-slate-50 resize-none"
                                  rows="3">{{ old('address', $citizen->address ?? '') }}</textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1.5 uppercase tracking-wider">Tempat Lahir</label>
                        <input type="text" name="birth_place"
                               value="{{ old('birth_place', $citizen->birth_place ?? '') }}"
                               placeholder="Contoh: Bogor"
                               class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-600 bg-slate-50">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1.5 uppercase tracking-wider">Tanggal Lahir</label>
                        <input type="date" name="birth_date"
                               value="{{ old('birth_date', $citizen && $citizen->birth_date ? $citizen->birth_date->format('Y-m-d') : '') }}"
                               class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-600 bg-slate-50">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1.5 uppercase tracking-wider">Jenis Kelamin</label>
                        <select name="gender" class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-600 bg-slate-50">
                            <option value="">-- Pilih --</option>
                            <option value="Laki-laki"  {{ old('gender', $citizen->gender ?? '') === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="Perempuan"  {{ old('gender', $citizen->gender ?? '') === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1.5 uppercase tracking-wider">Agama</label>
                        <select name="religion" class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-600 bg-slate-50">
                            <option value="">-- Pilih --</option>
                            @foreach(['Islam','Kristen','Katolik','Hindu','Buddha','Konghucu'] as $agama)
                                <option value="{{ $agama }}" {{ old('religion', $citizen->religion ?? '') === $agama ? 'selected' : '' }}>{{ $agama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1.5 uppercase tracking-wider">Status Perkawinan</label>
                        <select name="marital_status" class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-600 bg-slate-50">
                            <option value="">-- Pilih --</option>
                            @foreach(['Belum Kawin','Kawin','Cerai Hidup','Cerai Mati'] as $status)
                                <option value="{{ $status }}" {{ old('marital_status', $citizen->marital_status ?? '') === $status ? 'selected' : '' }}>{{ $status }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Tombol Simpan -->
                <div class="mt-6 pt-5 border-t border-slate-100 flex gap-3">
                    <button type="submit"
                            class="px-5 py-2.5 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-sm transition shadow-sm active:scale-95">
                        Simpan Perubahan
                    </button>
                    <a href="{{ route('citizen.submissions') }}"
                       class="px-5 py-2.5 rounded-lg border border-slate-300 hover:bg-slate-50 text-slate-700 font-bold text-sm transition">
                        Kembali
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- ═══════════════════════════════════════ -->
    <!-- TAB 2: DOKUMEN BAWAAN                   -->
    <!-- ═══════════════════════════════════════ -->
    <div id="tab-documents" class="tab-content hidden">
        <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 mb-5 flex gap-3">
            <svg class="w-5 h-5 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <div>
                <p class="text-xs font-bold text-amber-800">Apa itu Dokumen Bawaan?</p>
                <p class="text-xs text-amber-700 mt-0.5">Upload dokumen Anda sekali di sini (KK, KTP, Pengantar RT/RW). Saat membuat pengajuan baru, Anda cukup <strong>mencentang</strong> dokumen yang sudah tersimpan — tidak perlu upload ulang!</p>
            </div>
        </div>

        <form method="POST" action="{{ route('citizen.profile.documents.update') }}" enctype="multipart/form-data">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                <!-- KK -->
                <div class="bg-white rounded-xl border border-slate-200 p-5">
                    <div class="flex items-center gap-2.5 mb-4">
                        <div class="w-9 h-9 rounded-lg bg-blue-100 text-blue-700 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                        </div>
                        <div>
                            <p class="font-bold text-slate-900 text-sm">Kartu Keluarga</p>
                            <p class="text-[10px] text-slate-500">Scan / foto KK Asli</p>
                        </div>
                    </div>

                    @if($citizen && $citizen->doc_kk)
                        <div class="mb-3 p-3 bg-emerald-50 border border-emerald-200 rounded-lg flex items-center gap-2">
                            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            <div class="flex-1 min-w-0">
                                <p class="text-[10px] font-bold text-emerald-700">Sudah Tersimpan</p>
                                <p class="text-[10px] text-emerald-600 truncate">{{ $citizen->doc_kk_name ?? 'kartu_keluarga.pdf' }}</p>
                            </div>
                        </div>
                        <p class="text-[10px] text-slate-400 mb-2">Upload baru untuk mengganti:</p>
                    @endif

                    <div class="border-2 border-dashed border-slate-200 rounded-lg p-3 text-center hover:border-emerald-500 transition cursor-pointer"
                         onclick="document.getElementById('doc-kk-input').click()">
                        <svg class="w-8 h-8 text-slate-300 mx-auto mb-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                        <p class="text-[10px] font-bold text-slate-500">{{ $citizen && $citizen->doc_kk ? 'Klik untuk Ganti' : 'Klik untuk Upload' }}</p>
                        <p class="text-[9px] text-slate-400">JPG / PNG / PDF · Max 5MB</p>
                    </div>
                    <input type="file" id="doc-kk-input" name="doc_kk" class="hidden" accept=".jpg,.jpeg,.png,.pdf"
                           onchange="showDocFilename(this, 'kk-filename')">
                    <p id="kk-filename" class="text-[10px] text-emerald-700 font-bold mt-1.5 hidden"></p>
                </div>

                <!-- KTP -->
                <div class="bg-white rounded-xl border border-slate-200 p-5">
                    <div class="flex items-center gap-2.5 mb-4">
                        <div class="w-9 h-9 rounded-lg bg-purple-100 text-purple-700 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 012-2h2a2 2 0 012 2v1m-6 0h6"/></svg>
                        </div>
                        <div>
                            <p class="font-bold text-slate-900 text-sm">KTP Elektronik</p>
                            <p class="text-[10px] text-slate-500">Scan / foto KTP Asli</p>
                        </div>
                    </div>

                    @if($citizen && $citizen->doc_ktp)
                        <div class="mb-3 p-3 bg-emerald-50 border border-emerald-200 rounded-lg flex items-center gap-2">
                            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            <div class="flex-1 min-w-0">
                                <p class="text-[10px] font-bold text-emerald-700">Sudah Tersimpan</p>
                                <p class="text-[10px] text-emerald-600 truncate">{{ $citizen->doc_ktp_name ?? 'ktp.pdf' }}</p>
                            </div>
                        </div>
                        <p class="text-[10px] text-slate-400 mb-2">Upload baru untuk mengganti:</p>
                    @endif

                    <div class="border-2 border-dashed border-slate-200 rounded-lg p-3 text-center hover:border-emerald-500 transition cursor-pointer"
                         onclick="document.getElementById('doc-ktp-input').click()">
                        <svg class="w-8 h-8 text-slate-300 mx-auto mb-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                        <p class="text-[10px] font-bold text-slate-500">{{ $citizen && $citizen->doc_ktp ? 'Klik untuk Ganti' : 'Klik untuk Upload' }}</p>
                        <p class="text-[9px] text-slate-400">JPG / PNG / PDF · Max 5MB</p>
                    </div>
                    <input type="file" id="doc-ktp-input" name="doc_ktp" class="hidden" accept=".jpg,.jpeg,.png,.pdf"
                           onchange="showDocFilename(this, 'ktp-filename')">
                    <p id="ktp-filename" class="text-[10px] text-emerald-700 font-bold mt-1.5 hidden"></p>
                </div>

                <!-- Surat Pengantar -->
                <div class="bg-white rounded-xl border border-slate-200 p-5">
                    <div class="flex items-center gap-2.5 mb-4">
                        <div class="w-9 h-9 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </div>
                        <div>
                            <p class="font-bold text-slate-900 text-sm">Surat Pengantar RT/RW</p>
                            <p class="text-[10px] text-slate-500">Pengantar dari Ketua RT/RW</p>
                        </div>
                    </div>

                    @if($citizen && $citizen->doc_pengantar)
                        <div class="mb-3 p-3 bg-emerald-50 border border-emerald-200 rounded-lg flex items-center gap-2">
                            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            <div class="flex-1 min-w-0">
                                <p class="text-[10px] font-bold text-emerald-700">Sudah Tersimpan</p>
                                <p class="text-[10px] text-emerald-600 truncate">{{ $citizen->doc_pengantar_name ?? 'pengantar.pdf' }}</p>
                            </div>
                        </div>
                        <p class="text-[10px] text-slate-400 mb-2">Upload baru untuk mengganti:</p>
                    @endif

                    <div class="border-2 border-dashed border-slate-200 rounded-lg p-3 text-center hover:border-emerald-500 transition cursor-pointer"
                         onclick="document.getElementById('doc-pengantar-input').click()">
                        <svg class="w-8 h-8 text-slate-300 mx-auto mb-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                        <p class="text-[10px] font-bold text-slate-500">{{ $citizen && $citizen->doc_pengantar ? 'Klik untuk Ganti' : 'Klik untuk Upload' }}</p>
                        <p class="text-[9px] text-slate-400">JPG / PNG / PDF · Max 5MB</p>
                    </div>
                    <input type="file" id="doc-pengantar-input" name="doc_pengantar" class="hidden" accept=".jpg,.jpeg,.png,.pdf"
                           onchange="showDocFilename(this, 'pengantar-filename')">
                    <p id="pengantar-filename" class="text-[10px] text-emerald-700 font-bold mt-1.5 hidden"></p>
                </div>

            </div>

            <!-- Tombol Simpan Dokumen -->
            <div class="mt-5 flex gap-3">
                <button type="submit"
                        class="px-5 py-2.5 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-sm transition shadow-sm active:scale-95">
                    Simpan Dokumen Bawaan
                </button>
            </div>
        </form>
    </div>

    <!-- ═══════════════════════════════════════ -->
    <!-- TAB 3: KEAMANAN                         -->
    <!-- ═══════════════════════════════════════ -->
    <div id="tab-security" class="tab-content hidden">

        <!-- Ganti Password -->
        <div class="bg-white rounded-xl border border-slate-200 p-6 mb-4">
            <h2 class="text-sm font-extrabold text-slate-900 mb-5 flex items-center gap-2">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                Ganti Password
            </h2>

            @error('current_password')
                <div class="mb-4 p-3 bg-rose-50 border border-rose-200 rounded-lg text-xs font-bold text-rose-700">{{ $message }}</div>
            @enderror

            <form method="POST" action="{{ route('citizen.profile.password.update') }}">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1.5 uppercase tracking-wider">Password Saat Ini</label>
                        <input type="password" name="current_password" required
                               class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-600 bg-slate-50"
                               placeholder="Masukkan password lama">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1.5 uppercase tracking-wider">Password Baru</label>
                        <input type="password" name="new_password" required minlength="6"
                               class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-600 bg-slate-50"
                               placeholder="Minimal 6 karakter">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1.5 uppercase tracking-wider">Konfirmasi Password Baru</label>
                        <input type="password" name="new_password_confirmation" required
                               class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-600 bg-slate-50"
                               placeholder="Ketik ulang password baru">
                    </div>
                    <div class="pt-2">
                        <button type="submit"
                                class="px-5 py-2.5 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-sm transition shadow-sm active:scale-95">
                            Perbarui Password
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Sesi Aktif -->
        <div class="bg-white rounded-xl border border-slate-200 p-6">
            <h2 class="text-sm font-extrabold text-slate-900 mb-5 flex items-center gap-2">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17H3a2 2 0 01-2-2V5a2 2 0 012-2h14a2 2 0 012 2v10a2 2 0 01-2 2h-2"/></svg>
                Sesi Aktif
            </h2>

            <div class="flex items-center justify-between p-4 rounded-xl border border-emerald-200 bg-emerald-50">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-emerald-700 rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17H3a2 2 0 01-2-2V5a2 2 0 012-2h14a2 2 0 012 2v10a2 2 0 01-2 2h-2"/></svg>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-slate-900">Sesi Ini (Aktif Sekarang)</p>
                        <p class="text-xs text-slate-500">Browser — Desa Sukamaju Portal · Login sebagai <strong>{{ $citizen_name }}</strong></p>
                    </div>
                </div>
                <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-emerald-600 text-white text-[10px] font-bold rounded-full">
                    <span class="w-1.5 h-1.5 bg-white rounded-full animate-pulse"></span>
                    AKTIF
                </span>
            </div>

            <div class="mt-4 pt-4 border-t border-slate-100">
                <a href="{{ route('citizen.logout') }}"
                   onclick="return confirm('Keluar dari semua sesi? Anda perlu login kembali.')"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-lg border border-rose-200 text-rose-700 hover:bg-rose-50 font-bold text-xs transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    Keluar Akun
                </a>
            </div>
        </div>
    </div>

</section>

@push('scripts')
<script>
    // Inisialisasi tab dari session jika ada
    const initTab = '{{ session("tab", "profile") }}';
    @if(session('success_docs'))
        switchTab('documents');
    @elseif(session('success_password') || session('tab') === 'security')
        switchTab('security');
    @endif

    function switchTab(name) {
        // Sembunyikan semua konten tab
        document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
        // Reset semua tombol tab
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.classList.remove('active');
            btn.classList.add('border-transparent', 'text-slate-500');
        });

        // Tampilkan tab yang dipilih
        const content = document.getElementById('tab-' + name);
        if (content) content.classList.remove('hidden');

        // Aktifkan tombol tab
        const btn = document.getElementById('tab-btn-' + name);
        if (btn) {
            btn.classList.add('active');
            btn.classList.remove('border-transparent', 'text-slate-500');
        }
    }

    // Preview foto profil sebelum upload
    function previewPhoto(input) {
        if (!input.files || !input.files[0]) return;
        const file = input.files[0];
        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran foto maksimal 2MB!');
            input.value = '';
            return;
        }
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('avatar-preview');
            const initials = document.getElementById('avatar-initials');
            preview.src = e.target.result;
            preview.classList.remove('hidden');
            if (initials) initials.classList.add('hidden');
        };
        reader.readAsDataURL(file);
    }

    // Tampilkan nama file dokumen yang dipilih
    function showDocFilename(input, targetId) {
        const el = document.getElementById(targetId);
        if (!input.files || !input.files[0]) return;
        const file = input.files[0];
        if (file.size > 5 * 1024 * 1024) {
            alert('Ukuran file maksimal 5MB!');
            input.value = '';
            return;
        }
        if (el) {
            el.textContent = String.fromCharCode(10003) + ' ' + file.name;
            el.classList.remove('hidden');
        }
    }
</script>
@endpush

@endsection
