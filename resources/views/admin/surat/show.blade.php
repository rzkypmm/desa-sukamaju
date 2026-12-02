@extends('layouts.admin')

@section('title', 'Verifikasi Permohonan Surat - Pemdes Sukamaju')
@section('page_title', 'Verifikasi Berkas Permohonan REG-20260617-982')

@section('content')

    <div class="space-y-6">
        <!-- Back Link -->
        <a href="/admin/surat" class="inline-flex items-center text-xs font-bold text-slate-600 hover:text-emerald-800 gap-1.5">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali ke Daftar Permohonan
        </a>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            
            <!-- Left: Resident Bio & Request Details -->
            <div class="lg:col-span-7 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-6">
                <div class="flex justify-between items-start pb-4 border-b border-slate-100">
                    <div>
                        <span class="text-[10px] font-extrabold uppercase text-slate-400">Status Berkas</span>
                        <h3 class="text-lg font-extrabold text-slate-900 mt-0.5">Surat Keterangan Domisili</h3>
                        <p class="text-xs text-slate-500 font-mono">No. Registrasi: REG-20260617-982</p>
                    </div>
                    <span class="bg-amber-100 text-amber-800 text-xs font-bold px-3 py-1 rounded-full border border-amber-200">Menunggu Verifikasi</span>
                </div>

                <div class="space-y-4 text-xs">
                    <h4 class="font-extrabold text-slate-900 uppercase text-[11px] tracking-wider">Identitas Pemohon (Warga)</h4>
                    <div class="grid grid-cols-2 gap-4 bg-slate-50 p-4 rounded-xl border border-slate-200">
                        <div>
                            <span class="text-slate-400 text-[10px] block">NIK</span>
                            <strong class="font-mono text-slate-900 text-sm">3201012345670001</strong>
                        </div>
                        <div>
                            <span class="text-slate-400 text-[10px] block">Nama Lengkap</span>
                            <strong class="text-slate-900 text-sm">Ahmad Subagja</strong>
                        </div>
                        <div>
                            <span class="text-slate-400 text-[10px] block">Nomor WhatsApp</span>
                            <strong class="text-slate-900">0812-9876-5432</strong>
                        </div>
                        <div>
                            <span class="text-slate-400 text-[10px] block">Wilayah RT / RW</span>
                            <strong class="text-slate-900">RT 03 / RW 02</strong>
                        </div>
                        <div class="col-span-2">
                            <span class="text-slate-400 text-[10px] block">Alamat Lengkap</span>
                            <strong class="text-slate-900">Kp. Sukamaju RT 03/RW 02, Desa Sukamaju, Kec. Cibungbulang, Kab. Bogor</strong>
                        </div>
                    </div>

                    <div class="space-y-1 pt-2">
                        <span class="text-slate-500 text-xs font-bold">Keperluan Permohonan:</span>
                        <p class="p-3 bg-slate-50 rounded-xl border border-slate-200 text-slate-800 font-medium">
                            Untuk pendaftaran pembukaan rekening tabungan usaha perbankan di Bank Mandiri Cabang Bogor.
                        </p>
                    </div>
                </div>

                <!-- Checklist Verifikasi Operator -->
                <div class="pt-4 border-t border-slate-200 space-y-3">
                    <h4 class="font-extrabold text-slate-900 text-xs uppercase tracking-wider">Checklist Verifikasi Operator</h4>
                    <div class="space-y-2 text-xs">
                        <label class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 hover:border-emerald-400 hover:bg-emerald-50 cursor-pointer transition">
                            <input type="checkbox" id="check-nik" class="w-4 h-4 accent-emerald-700 rounded">
                            <span class="font-semibold text-slate-800">Data NIK sesuai dengan KTP yang diunggah</span>
                        </label>
                        <label class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 hover:border-emerald-400 hover:bg-emerald-50 cursor-pointer transition">
                            <input type="checkbox" id="check-kk" class="w-4 h-4 accent-emerald-700 rounded">
                            <span class="font-semibold text-slate-800">Kartu Keluarga (KK) terbaca jelas dan valid</span>
                        </label>
                        <label class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 hover:border-emerald-400 hover:bg-emerald-50 cursor-pointer transition">
                            <input type="checkbox" id="check-domisili" class="w-4 h-4 accent-emerald-700 rounded">
                            <span class="font-semibold text-slate-800">Warga terdaftar di wilayah Desa Sukamaju</span>
                        </label>
                        <label class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 hover:border-emerald-400 hover:bg-emerald-50 cursor-pointer transition">
                            <input type="checkbox" id="check-keperluan" class="w-4 h-4 accent-emerald-700 rounded">
                            <span class="font-semibold text-slate-800">Keperluan permohonan wajar dan dapat diverifikasi</span>
                        </label>
                    </div>
                </div>

                <!-- Action Form for Operator -->
                <div class="pt-4 border-t border-slate-200 space-y-3">
                    <h4 class="font-extrabold text-slate-900 text-xs uppercase tracking-wider">Keputusan Operator Desk</h4>
                    <p class="text-[11px] text-slate-500">Setelah semua checklist di atas terpenuhi, cetak surat untuk diserahkan ke Kepala Desa untuk penandatanganan fisik.</p>
                    <div class="flex flex-col sm:flex-row gap-3">
                        <!-- Tombol Verifikasi & Cetak — hanya aktif jika semua checkbox dicentang -->
                        <a href="/admin/surat/1/cetak"
                           id="btn-verifikasi-cetak"
                           onclick="return confirmVerifikasi(event)"
                           class="flex-1 py-3 bg-emerald-800 hover:bg-emerald-900 text-white font-extrabold text-xs rounded-xl shadow-md transition flex items-center justify-center gap-2">
                            <svg class="w-4 h-4 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                            </svg>
                            Verifikasi &amp; Cetak Surat
                        </a>
                        <button onclick="showTolakPanel()"
                                class="py-3 px-5 bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold text-xs rounded-xl border border-rose-200 transition">
                            Tolak / Minta Perbaikan
                        </button>
                    </div>

                    <!-- Panel Tolak (tersembunyi) -->
                    <div id="panel-tolak" class="hidden space-y-3 p-4 bg-rose-50 rounded-xl border border-rose-200 text-xs">
                        <p class="font-bold text-rose-800">Catatan Penolakan / Permintaan Perbaikan</p>
                        <textarea id="catatan-tolak" rows="3" placeholder="Tulis alasan penolakan atau dokumen yang perlu diperbaiki warga..."
                            class="w-full px-3 py-2 rounded-xl border border-rose-300 text-slate-900 focus:outline-none focus:ring-2 focus:ring-rose-400 font-medium"></textarea>
                        <div class="flex gap-2">
                            <button onclick="kirimTolak()" class="flex-1 py-2 bg-rose-700 hover:bg-rose-800 text-white font-bold rounded-xl transition">
                                Kirim Notifikasi ke Warga
                            </button>
                            <button onclick="document.getElementById('panel-tolak').classList.add('hidden')" class="py-2 px-4 border border-rose-300 text-rose-700 font-bold rounded-xl hover:bg-white transition">
                                Batal
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: Uploaded KK & KTP Attachments Preview -->
            <div class="lg:col-span-5 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                <h3 class="font-extrabold text-sm text-slate-900">Lampiran Dokumen Unggahan</h3>
                
                <div class="space-y-4 text-xs">
                    <div class="space-y-2">
                        <div class="flex justify-between items-center">
                            <span class="font-bold text-slate-700">1. Scan Kartu Keluarga (KK)</span>
                            <span class="text-emerald-700 font-semibold">Tergambar Jelas</span>
                        </div>
                        <div class="aspect-video bg-slate-100 rounded-xl border border-slate-200 overflow-hidden relative group flex items-center justify-center text-slate-400">
                            <img src="https://images.unsplash.com/photo-1577495508048-b635879837f1?w=500&q=80" alt="KK" class="w-full h-full object-cover">
                        </div>
                    </div>

                    <div class="space-y-2 pt-2">
                        <div class="flex justify-between items-center">
                            <span class="font-bold text-slate-700">2. Scan KTP Asli Pemohon</span>
                            <span class="text-emerald-700 font-semibold">Valid</span>
                        </div>
                        <div class="aspect-video bg-slate-100 rounded-xl border border-slate-200 overflow-hidden relative group flex items-center justify-center text-slate-400">
                            <img src="https://images.unsplash.com/photo-1596178060810-72f53ce9a65c?w=500&q=80" alt="KTP" class="w-full h-full object-cover">
                        </div>
                    </div>
                </div>

                <!-- Info -->
                <div class="p-4 bg-amber-50 rounded-xl border border-amber-200 text-xs space-y-1">
                    <p class="font-bold text-amber-900 flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Catatan Penandatanganan
                    </p>
                    <p class="text-amber-800 leading-relaxed">Surat akan dicetak dalam format A4. Kepala Desa menandatangani secara fisik (tanda tangan basah) dan surat distempel resmi Desa Sukamaju.</p>
                </div>
            </div>

        </div>
    </div>

@endsection

@push('scripts')
<script>
function showTolakPanel() {
    document.getElementById('panel-tolak').classList.remove('hidden');
    document.getElementById('catatan-tolak').focus();
}

function kirimTolak() {
    const catatan = document.getElementById('catatan-tolak').value.trim();
    if (!catatan) {
        showNotifikasi('Mohon tulis catatan penolakan terlebih dahulu.', 'warning');
        return;
    }
    // Simulate sending
    showNotifikasi('<i class="fa-solid fa-circle-check"></i> Notifikasi penolakan berhasil dikirim ke warga via WhatsApp.', 'success');
    document.getElementById('panel-tolak').classList.add('hidden');
}

function confirmVerifikasi(e) {
    const checks = ['check-nik','check-kk','check-domisili','check-keperluan'];
    const allChecked = checks.every(id => document.getElementById(id).checked);
    if (!allChecked) {
        e.preventDefault();
        showNotifikasi('<i class="fa-solid fa-triangle-exclamation"></i> Harap centang semua poin checklist verifikasi sebelum mencetak surat.', 'warning');
        return false;
    }
    return true;
}

function showNotifikasi(pesan, tipe = 'info') {
    const warna = tipe === 'success'
        ? 'bg-emerald-800 text-white'
        : tipe === 'warning'
        ? 'bg-amber-500 text-slate-900'
        : 'bg-blue-700 text-white';

    const el = document.createElement('div');
    el.className = `fixed bottom-6 right-6 z-50 px-5 py-3.5 rounded-2xl shadow-xl text-sm font-bold transition-all ${warna}`;
    el.innerText = pesan;
    document.body.appendChild(el);
    setTimeout(() => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(10px)';
        el.style.transition = 'all 0.4s';
        setTimeout(() => el.remove(), 400);
    }, 3500);
}
</script>
@endpush
