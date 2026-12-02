@extends('layouts.admin')

@section('title', 'Detail Pengajuan - Pemdes Sukamaju')
@section('page_title', 'Detail Pengajuan ' . ($submission->registration_id ?? ''))

@section('content')

    <div class="space-y-6">
        <a href="{{ route('admin.submissions.index') }}" class="inline-flex items-center text-xs font-bold text-slate-600 hover:text-emerald-800 gap-1.5">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali ke Daftar Pengajuan
        </a>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            
            <!-- Left Column: Identitas & Tindak Lanjut -->
            <div class="lg:col-span-7 space-y-6">

                <!-- Card 1: Identitas Pemohon -->
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-6">
                    <div class="flex justify-between items-start pb-4 border-b border-slate-100">
                        <div>
                            <span class="text-[10px] font-extrabold uppercase text-slate-400">Status Pengajuan</span>
                            <h3 class="text-lg font-extrabold text-slate-900 mt-0.5">{{ $submission->letter_type }}</h3>
                            <p class="text-xs text-slate-500 font-mono">No. Registrasi: {{ $submission->registration_id }}</p>
                        </div>
                        @if($submission->status === 'pending')
                            <span class="bg-amber-100 text-amber-800 text-xs font-bold px-3 py-1 rounded-full border border-amber-200">Pending</span>
                        @elseif($submission->status === 'verified')
                            <span class="bg-emerald-100 text-emerald-800 text-xs font-bold px-3 py-1 rounded-full border border-emerald-200">Verified</span>
                        @else
                            <span class="bg-rose-100 text-rose-800 text-xs font-bold px-3 py-1 rounded-full border border-rose-200">Rejected</span>
                        @endif
                    </div>

                    <div class="space-y-4 text-xs">
                        <h4 class="font-extrabold text-slate-900 uppercase text-[11px] tracking-wider">Identitas Pemohon</h4>
                        <div class="grid grid-cols-2 gap-4 bg-slate-50 p-4 rounded-xl border border-slate-200">
                            <div>
                                <span class="text-slate-400 text-[10px] block">NIK</span>
                                <strong class="font-mono text-slate-900 text-sm">{{ $submission->nik ?? ($submission->user->nik ?? '-') }}</strong>
                            </div>
                            <div>
                                <span class="text-slate-400 text-[10px] block">Nama Lengkap</span>
                                <strong class="text-slate-900 text-sm">{{ $submission->name ?? ($submission->user->name ?? '-') }}</strong>
                            </div>
                            <div>
                                <span class="text-slate-400 text-[10px] block">Nomor WhatsApp</span>
                                <strong class="text-slate-900">{{ $submission->whatsapp }}</strong>
                            </div>
                            <div class="col-span-2">
                                <span class="text-slate-400 text-[10px] block">Alamat</span>
                                <strong class="text-slate-900">{{ $submission->alamat ?? ($submission->rt_rw ?? '-') }}</strong>
                            </div>
                            <div>
                                <span class="text-slate-400 text-[10px] block">Tipe Surat</span>
                                <strong class="text-slate-900">{{ $submission->letter_type }}</strong>
                            </div>
                            <div>
                                <span class="text-slate-400 text-[10px] block">Jenis Kelamin</span>
                                <strong class="text-slate-900 capitalize">{{ $submission->gender ?? '-' }}</strong>
                            </div>
                            <div>
                                <span class="text-slate-400 text-[10px] block">Tempat / Tanggal Lahir</span>
                                <strong class="text-slate-900">{{ $submission->birth_place_date ?? '-' }}</strong>
                            </div>
                            <div>
                                <span class="text-slate-400 text-[10px] block">Kewarganegaraan</span>
                                <strong class="text-slate-900">{{ $submission->warga_negara ?? 'WNI' }}</strong>
                            </div>
                            @if($submission->no_kk)
                            <div>
                                <span class="text-slate-400 text-[10px] block">Nomor KK</span>
                                <strong class="font-mono text-slate-900 text-sm">{{ $submission->no_kk }}</strong>
                            </div>
                            @endif
                            @if($submission->ktp_type)
                            <div>
                                <span class="text-slate-400 text-[10px] block">Pilihan Permohonan KTP</span>
                                <span class="inline-block px-2 py-0.5 bg-emerald-100 text-emerald-800 font-bold rounded text-[11px] uppercase">{{ $submission->ktp_type }}</span>
                            </div>
                            @endif
                            @if($submission->jenis_usaha)
                            <div>
                                <span class="text-slate-400 text-[10px] block">Jenis Usaha (SKU)</span>
                                <strong class="text-slate-900">{{ $submission->jenis_usaha }}</strong>
                            </div>
                            <div>
                                <span class="text-slate-400 text-[10px] block">Berdiri Sejak (SKU)</span>
                                <strong class="text-slate-900">{{ $submission->berdiri_sejak }}</strong>
                            </div>
                            <div class="col-span-2">
                                <span class="text-slate-400 text-[10px] block">Lokasi Usaha (SKU)</span>
                                <strong class="text-slate-900">{{ $submission->lokasi_usaha }}</strong>
                            </div>
                            @endif
                        </div>

                        @if($submission->purpose || $submission->reason)
                        <div class="space-y-1 pt-2">
                            <span class="text-slate-500 text-xs font-bold">Keperluan & Alasan:</span>
                            <p class="p-3 bg-slate-50 rounded-xl border border-slate-200 text-slate-800 font-medium">{{ $submission->purpose ?? $submission->reason }}</p>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Card 2: FORM TINDAK LANJUT (Sesuai Referensi Gambar) -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 bg-slate-50 border-b border-slate-200 flex items-center justify-between">
                        <h4 class="font-extrabold text-xs uppercase tracking-wider text-slate-800">TINDAK LANJUT</h4>
                        @if($submission->status === 'verified')
                            <span class="text-[10px] font-bold text-emerald-700 bg-emerald-100 px-2.5 py-0.5 rounded-full border border-emerald-200">Surat Telah Diterbitkan</span>
                        @endif
                    </div>

                    <div class="p-6">
                        @if($submission->status === 'pending')
                            <!-- Form input tindak lanjut sebelum verifikasi -->
                            <form id="form-verifikasi" action="{{ route('admin.submissions.verify', $submission->id) }}" method="POST" class="space-y-5 text-xs">
                                @csrf
                                <input type="hidden" name="status" value="verified">

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                    <!-- Kolom Kiri -->
                                    <div class="space-y-4">
                                        <div>
                                            <label class="block font-bold text-slate-700 mb-1">Tanggal Mulai Berlaku</label>
                                            <input type="datetime-local" name="tgl_mulai_berlaku" id="tgl_mulai_berlaku"
                                                   value="{{ old('tgl_mulai_berlaku', now()->format('Y-m-d\TH:i')) }}"
                                                   class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-600 focus:outline-none text-slate-800 font-medium bg-slate-50/50">
                                        </div>

                                        <div>
                                            <label class="block font-bold text-slate-700 mb-1">Tanggal Akhir Berlaku</label>
                                            <input type="datetime-local" name="tgl_akhir_berlaku" id="tgl_akhir_berlaku"
                                                   value="{{ old('tgl_akhir_berlaku', now()->addMonth()->format('Y-m-d\TH:i')) }}"
                                                   class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-600 focus:outline-none text-slate-800 font-medium bg-slate-50/50">
                                        </div>

                                        <div>
                                            <label class="block font-bold text-slate-700 mb-1">Nomor Surat</label>
                                            @php
                                                $defaultNomor = $submission->nomor_surat 
                                                    ?: \App\Models\Submission::generateNextNomorSurat($submission->letter_type);
                                            @endphp
                                            <input type="text" name="nomor_surat" id="nomor_surat"
                                                   value="{{ old('nomor_surat', $submission->nomor_surat ?? $defaultNomor) }}"
                                                   placeholder="Contoh: {{ $defaultNomor }}"
                                                   class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-600 focus:outline-none text-slate-800 font-bold font-mono bg-slate-50/50">
                                            <p class="text-[11px] text-slate-500 mt-1">Otomatis urutan surat keluar: <span class="font-semibold text-emerald-700 font-mono">{{ $defaultNomor }}</span> (dapat diubah jika perlu).</p>
                                        </div>

                                        <div>
                                            <label class="block font-bold text-slate-700 mb-1">Tanggal Surat</label>
                                            <input type="datetime-local" name="tanggal_surat" id="tanggal_surat"
                                                   value="{{ old('tanggal_surat', now()->format('Y-m-d\TH:i')) }}"
                                                   class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-600 focus:outline-none text-slate-800 font-medium bg-slate-50/50">
                                        </div>
                                    </div>

                                    <!-- Kolom Kanan -->
                                    <div class="space-y-4">
                                        <div>
                                            <label class="block font-bold text-slate-700 mb-1">Penandatangan</label>
                                            <select name="penandatangan" id="penandatangan"
                                                    class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-600 focus:outline-none text-slate-800 font-bold bg-slate-50/50">
                                                <option value="Sekretaris Desa" {{ old('penandatangan', $submission->penandatangan) === 'Kepala Desa' ? '' : 'selected' }}>Sekretaris Desa (Zulfi Irfani)</option>
                                                <option value="Kepala Desa" {{ old('penandatangan', $submission->penandatangan) === 'Kepala Desa' ? 'selected' : '' }}>Kepala Desa (Hj. Cucum Ratna Suminar, S.IP., M.H.)</option>
                                            </select>
                                        </div>

                                        <div>
                                            <label class="block font-bold text-slate-700 mb-1">Catatan</label>
                                            <textarea name="catatan" id="catatan" rows="4"
                                                      placeholder="Tulis catatan atau 'ok'..."
                                                      class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-600 focus:outline-none text-slate-800 font-medium bg-slate-50/50 resize-none">ok</textarea>
                                        </div>
                                    </div>
                                </div>

                                <!-- Action Buttons -->
                                <div class="pt-4 border-t border-slate-200 flex flex-col sm:flex-row gap-3">
                                    <button type="button" onclick="konfirmasiVerifikasi()" class="flex-1 py-3 bg-emerald-800 hover:bg-emerald-900 text-white font-extrabold text-xs rounded-xl shadow-md transition flex items-center justify-center gap-2">
                                        <svg class="w-4 h-4 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        Verifikasi &amp; Setujui Berkas
                                    </button>
                                    
                                    <button type="button" onclick="showRejectModal()" class="py-3 px-5 bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold text-xs rounded-xl border border-rose-200 transition flex items-center justify-center gap-1.5">
                                        <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                        Tolak Pengajuan
                                    </button>
                                </div>
                            </form>
                        @else
                            <!-- View mode jika sudah diverifikasi / ditolak -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs bg-slate-50 p-4 rounded-xl border border-slate-200">
                                <div>
                                    <span class="text-slate-400 text-[10px] block">Nomor Surat</span>
                                    <strong class="font-mono text-slate-900 text-sm">{{ $submission->nomor_surat ?? '-' }}</strong>
                                </div>
                                <div>
                                    <span class="text-slate-400 text-[10px] block">Penandatangan</span>
                                    <strong class="text-slate-900">
                                        @if(strtolower(trim($submission->penandatangan ?? '')) === 'kepala desa')
                                            Kepala Desa — Hj. Cucum Ratna Suminar, S.IP., M.H.
                                        @else
                                            Sekretaris Desa — Zulfi Irfani
                                        @endif
                                    </strong>
                                </div>
                                <div>
                                    <span class="text-slate-400 text-[10px] block">Tanggal Surat</span>
                                    <strong class="text-slate-900">{{ $submission->tanggal_surat ? \Carbon\Carbon::parse($submission->tanggal_surat)->translatedFormat('d F Y') : '-' }}</strong>
                                </div>

                                <div>
                                    <span class="text-slate-400 text-[10px] block">Masa Berlaku</span>
                                    <strong class="text-slate-900">
                                        {{ $submission->tgl_mulai_berlaku ? \Carbon\Carbon::parse($submission->tgl_mulai_berlaku)->translatedFormat('d/m/Y') : '-' }}
                                        s/d
                                        {{ $submission->tgl_akhir_berlaku ? \Carbon\Carbon::parse($submission->tgl_akhir_berlaku)->translatedFormat('d/m/Y') : '-' }}
                                    </strong>
                                </div>
                                <div>
                                    <span class="text-slate-400 text-[10px] block">Catatan Petugas</span>
                                    <strong class="text-slate-900">{{ $submission->catatan ?? ($submission->note ?? '-') }}</strong>
                                </div>
                            </div>

                            @if($submission->status === 'verified')
                            @php
                                $cleanWa = preg_replace('/[^0-9]/', '', $submission->whatsapp ?? '');
                                if (str_starts_with($cleanWa, '0')) {
                                    $cleanWa = '62' . substr($cleanWa, 1);
                                }
                                $namaPemohon = $submission->name ?? ($submission->user->name ?? 'Warga');
                                $jenisSurat = $submission->letter_type ?? 'Surat Keterangan';
                                $waText = urlencode("Halo Bapak/Ibu {$namaPemohon},\n\nPermohonan *{$jenisSurat}* Anda telah *SELESAI DIPROSES* dan *SIAP DIAMBIL* di Kantor Desa Sukamaju.\n\nSilakan datang ke Loket Pelayanan Kantor Desa Sukamaju pada jam kerja dengan cukup *menunjukkan pesan WhatsApp ini* dan *KTP asli* Anda.\n\nTerima kasih.\n_Pemerintah Desa Sukamaju_");
                                $waUrl = "https://wa.me/{$cleanWa}?text={$waText}";
                            @endphp

                            <div class="pt-4 border-t border-slate-200 space-y-2.5">
                                <a href="{{ route('admin.submissions.print', $submission->id) }}" target="_blank"
                                   class="w-full py-3 bg-emerald-800 hover:bg-emerald-900 text-white font-extrabold text-xs rounded-xl shadow-md transition flex items-center justify-center gap-2 active:scale-98">
                                    <svg class="w-4 h-4 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                                    </svg>
                                    <span><i class="fa-solid fa-print mr-1"></i>Cetak Dokumen Surat Fisik Resmi (A4)</span>
                                </a>

                                <a href="{{ $waUrl }}" target="_blank"
                                   class="w-full py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow-sm transition flex items-center justify-center gap-2 active:scale-98">
                                   <span><i class="fa-solid fa-mobile-screen-button mr-1"></i>Kirim Notifikasi WhatsApp ke Pemohon (Surat Siap Diambil)</span>
                                </a>

                                <form action="{{ route('admin.submissions.notify-email', $submission->id) }}"
                                     method="POST"
                                     class="w-full py-2.5 bg-sky-600 hover:bg-sky-700 text-white font-bold text-xs rounded-xl shadow-sm transition flex items-center justify-center gap-2 active:scale-98">
                                   @csrf
                                   <input type="hidden" name="email" value="{{ $submission->email ?? '' }}">
                                   <button type="submit" class="flex-1 flex items-center justify-center gap-1.5">
                                       <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                           <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.8 5.7a2 2 0 002.05 0l7.8-5.7M3 8v8a2 2 0 002 2h14a2 2 0 002-2V8M3 8h18"/>
                                       </svg>
                                       <span><i class="fa-solid fa-envelope mr-1"></i>Kirim Notifikasi Email ke Pemohon (Surat Siap Diambil)</span>
                                   </button>
                                </form>
                                </div>
                            @endif
                        @endif
                    </div>
                </div>

            </div>

            <!-- Right Column: Lampiran Dokumen -->
            <div class="lg:col-span-5 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                <h3 class="font-extrabold text-sm text-slate-900">Dokumen yang Diunggah</h3>
                
                <div class="space-y-4 text-xs">
                    @if($submission->kk_file)
                    <div class="space-y-2">
                        <div class="flex justify-between items-center">
                            <span class="font-bold text-slate-700">1. Kartu Keluarga (KK)</span>
                            <a href="{{ asset('storage/' . $submission->kk_file) }}" target="_blank" class="text-emerald-700 hover:underline font-semibold">Buka Tab Baru ↗</a>
                        </div>
                        <div class="aspect-video bg-slate-100 rounded-xl border border-slate-200 overflow-hidden relative group flex items-center justify-center text-slate-400">
                            <img src="{{ asset('storage/' . $submission->kk_file) }}" alt="KK" class="w-full h-full object-cover">
                        </div>
                    </div>
                    @else
                    <div class="p-3 bg-slate-50 rounded-xl border border-slate-200 text-slate-400">
                        Scan KK tidak dilampirkan
                    </div>
                    @endif

                    @if($submission->ktp_file)
                    <div class="space-y-2 pt-2">
                        <div class="flex justify-between items-center">
                            <span class="font-bold text-slate-700">2. KTP Asli Pemohon</span>
                            <a href="{{ asset('storage/' . $submission->ktp_file) }}" target="_blank" class="text-emerald-700 hover:underline font-semibold">Buka Tab Baru ↗</a>
                        </div>
                        <div class="aspect-video bg-slate-100 rounded-xl border border-slate-200 overflow-hidden relative group flex items-center justify-center text-slate-400">
                            <img src="{{ asset('storage/' . $submission->ktp_file) }}" alt="KTP" class="w-full h-full object-cover">
                        </div>
                    </div>
                    @endif

                    @if($submission->pengantar_file)
                    <div class="space-y-2 pt-2">
                        <div class="flex justify-between items-center">
                            <span class="font-bold text-slate-700">3. Surat Pengantar RT/RW</span>
                            <a href="{{ asset('storage/' . $submission->pengantar_file) }}" target="_blank" class="text-emerald-700 hover:underline font-semibold">Buka Tab Baru ↗</a>
                        </div>
                        <div class="aspect-video bg-slate-100 rounded-xl border border-slate-200 overflow-hidden relative group flex items-center justify-center text-slate-400">
                            <img src="{{ asset('storage/' . $submission->pengantar_file) }}" alt="Pengantar" class="w-full h-full object-cover">
                        </div>
                    </div>
                    @endif

                    @if($submission->foto_usaha)
                    <div class="space-y-2 pt-2">
                        <div class="flex justify-between items-center">
                            <span class="font-bold text-slate-700">4. Foto Usaha / Toko</span>
                            <a href="{{ asset('storage/' . $submission->foto_usaha) }}" target="_blank" class="text-emerald-700 hover:underline font-semibold">Buka Tab Baru ↗</a>
                        </div>
                        <div class="aspect-video bg-slate-100 rounded-xl border border-slate-200 overflow-hidden relative group flex items-center justify-center text-slate-400">
                            <img src="{{ asset('storage/' . $submission->foto_usaha) }}" alt="Foto Usaha" class="w-full h-full object-cover">
                        </div>
                    </div>
                    @endif
                </div>

                @if($submission->status === 'rejected' && ($submission->note || $submission->reject_note))
                <div class="p-4 bg-rose-50 rounded-xl border border-rose-200 text-xs space-y-1">
                    <p class="font-bold text-rose-900 flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Catatan Penolakan:
                    </p>
                    <p class="text-rose-800 leading-relaxed font-medium">{{ $submission->note ?? $submission->reject_note }}</p>
                </div>
                @endif
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script>
function konfirmasiVerifikasi() {
    const noSurat = document.getElementById('nomor_surat') ? document.getElementById('nomor_surat').value : '-';
    const penandatangan = document.getElementById('penandatangan') ? document.getElementById('penandatangan').value : '-';
    const catatan = document.getElementById('catatan') ? document.getElementById('catatan').value : '-';

    const isDark = document.documentElement.classList.contains('dark');
    const titleColor = isDark ? '#f8fafc' : '#0f172a';
    const subColor   = isDark ? '#94a3b8' : '#64748b';
    const cardBg     = isDark ? '#0f172a' : '#f8fafc';
    const cardBorder = isDark ? '#334155' : '#e2e8f0';
    const valColor   = isDark ? '#f1f5f9' : '#0f172a';
    const popupBg    = isDark ? '#1e293b' : '#ffffff';
    const noteBg     = isDark ? 'rgba(16,185,129,0.15)' : '#ecfdf5';
    const noteBorder = isDark ? 'rgba(16,185,129,0.35)' : '#a7f3d0';
    const noteText   = isDark ? '#6ee7b7' : '#065f46';

    Swal.fire({
        title: `<span style="font-size:1.15rem;font-weight:800;color:${titleColor}">Konfirmasi Verifikasi &amp; Terbitkan Surat</span>`,
        html: `
            <div style="text-align:left;font-size:0.8rem;line-height:1.6;color:${subColor}">
                <p style="margin:0 0 12px;font-size:0.8rem;color:${subColor}">
                    Periksa kembali data penetapan surat sebelum diterbitkan dan disahkan ke warga.
                </p>
                <div style="background:${cardBg};border:1.5px solid ${cardBorder};border-radius:14px;padding:14px 16px;margin-bottom:12px">
                    <p style="margin:0 0 10px;font-size:0.68rem;font-weight:800;color:${subColor};text-transform:uppercase;letter-spacing:.05em">Ringkasan Penetapan Surat</p>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px 16px">
                        <div>
                            <span style="display:block;font-size:0.65rem;color:${subColor};margin-bottom:2px">Nama Pemohon</span>
                            <strong style="color:${valColor};font-size:0.82rem">{{ $submission->name ?? ($submission->user->name ?? '-') }}</strong>
                        </div>
                        <div>
                            <span style="display:block;font-size:0.65rem;color:${subColor};margin-bottom:2px">Jenis Surat</span>
                            <strong style="color:${valColor};font-size:0.82rem">{{ $submission->letter_type }}</strong>
                        </div>
                        <div>
                            <span style="display:block;font-size:0.65rem;color:${subColor};margin-bottom:2px">Nomor Surat Resmi</span>
                            <strong style="color:${valColor};font-family:monospace;font-size:0.8rem">${noSurat}</strong>
                        </div>
                        <div>
                            <span style="display:block;font-size:0.65rem;color:${subColor};margin-bottom:2px">Penandatangan</span>
                            <strong style="color:${valColor};font-size:0.8rem">${penandatangan}</strong>
                        </div>
                    </div>
                </div>
                <div style="background:${noteBg};border:1px solid ${noteBorder};border-radius:10px;padding:10px 14px;display:flex;align-items:flex-start;gap:8px">
                    <i class="fa-solid fa-circle-check" style="color:${noteText};margin-top:2px;font-size:0.95rem"></i>
                    <p style="margin:0;font-size:0.75rem;color:${noteText};font-weight:600;line-height:1.45">
                        Status permohonan akan menjadi <strong>Selesai &amp; Terbit</strong>. Surat digital dan QR Code resmi akan otomatis dapat diakses warga serta dikirim ke email pemohon.
                    </p>
                </div>
            </div>`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: '<i class="fa-solid fa-check-circle mr-1.5"></i> Ya, Setujui &amp; Terbitkan',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#059669',
        cancelButtonColor: '#64748b',
        background: popupBg,
        reverseButtons: true,
        width: '500px',
        padding: '1.75rem',
        backdrop: 'rgba(15,23,42,0.65)',
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('form-verifikasi').submit();
        }
    });
}

function showRejectModal() {
    const isDark = document.documentElement.classList.contains('dark');
    const titleColor = isDark ? '#f8fafc' : '#0f172a';
    const subColor   = isDark ? '#94a3b8' : '#64748b';
    const popupBg    = isDark ? '#1e293b' : '#ffffff';
    const inputBg    = isDark ? '#0f172a' : '#ffffff';
    const inputBorder= isDark ? '#334155' : '#cbd5e1';
    const inputText  = isDark ? '#f8fafc' : '#0f172a';
    const alertBg    = isDark ? 'rgba(239,68,68,0.12)' : '#fff1f2';
    const alertBorder= isDark ? 'rgba(239,68,68,0.35)' : '#fecdd3';
    const alertText  = isDark ? '#fca5a5' : '#9f1239';

    Swal.fire({
        title: `<span style="font-size:1.15rem;font-weight:800;color:${titleColor}"><i class="fa-solid fa-circle-xmark text-rose-500 mr-1.5"></i> Tolak Pengajuan Surat</span>`,
        html: `
            <div style="text-align:left;font-size:0.8rem;color:${subColor};line-height:1.6">
                <p style="margin:0 0 10px;color:${subColor}">
                    Tuliskan alasan penolakan secara jelas. Alasan ini akan <strong>langsung dikirimkan ke email warga</strong> agar mereka dapat segera memperbaiki berkasnya.
                </p>
                <div style="margin-bottom:12px">
                    <label style="display:block;font-size:0.7rem;font-weight:800;color:${subColor};text-transform:uppercase;margin-bottom:4px">Alasan Penolakan / Catatan Perbaikan <span style="color:#f43f5e">*</span></label>
                    <textarea id="swal-reject-note" rows="4"
                        placeholder="Contoh: Lampiran foto KK buram atau tidak terbaca. Mohon unggah ulang foto/scan KK yang jelas dan beresolusi tinggi..."
                        style="width:100%;padding:10px 12px;border:1.5px solid ${inputBorder};border-radius:12px;font-size:0.8rem;font-family:inherit;background:${inputBg};color:${inputText};resize:vertical;outline:none;box-sizing:border-box;line-height:1.5"></textarea>
                </div>
                <div style="background:${alertBg};border:1px solid ${alertBorder};border-radius:10px;padding:10px 12px;display:flex;align-items:flex-start;gap:8px">
                    <i class="fa-solid fa-envelope-circle-check" style="color:${alertText};margin-top:2px;font-size:0.9rem"></i>
                    <p style="margin:0;font-size:0.73rem;color:${alertText};font-weight:600;line-height:1.4">
                        Pemberitahuan penolakan beserta catatan di atas akan <strong>otomatis diblast ke email: {{ $submission->email ?: 'pemohon' }}</strong>.
                    </p>
                </div>
            </div>`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: '<i class="fa-solid fa-paper-plane mr-1.5"></i> Tolak &amp; Kirim Email',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#e11d48',
        cancelButtonColor: '#64748b',
        background: popupBg,
        reverseButtons: true,
        width: '490px',
        padding: '1.75rem',
        backdrop: 'rgba(15,23,42,0.65)',
        preConfirm: () => {
            const note = document.getElementById('swal-reject-note').value.trim();
            if (!note) {
                Swal.showValidationMessage('Alasan penolakan wajib diisi agar warga memahami perbaikan yang dibutuhkan!');
                return false;
            }
            return note;
        },
    }).then((result) => {
        if (result.isConfirmed && result.value) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '{{ route("admin.submissions.reject", $submission->id) }}';

            const csrf = document.createElement('input');
            csrf.type = 'hidden'; csrf.name = '_token'; csrf.value = '{{ csrf_token() }}';

            const noteInput = document.createElement('input');
            noteInput.type = 'hidden'; noteInput.name = 'note'; noteInput.value = result.value;

            form.appendChild(csrf);
            form.appendChild(noteInput);
            document.body.appendChild(form);
            form.submit();
        }
    });
}
</script>

<style>
.swal2-popup.swal-custom-popup {
    border-radius: 20px !important;
    font-family: 'Plus Jakarta Sans', sans-serif !important;
    box-shadow: 0 25px 50px rgba(0,0,0,0.18) !important;
}
.swal2-icon.swal2-question {
    border-color: #059669 !important;
    color: #059669 !important;
}
.swal2-icon.swal2-warning {
    border-color: #f59e0b !important;
    color: #d97706 !important;
}
</style>
@endpush