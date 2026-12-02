@php
    $citizenId = session('citizen_id');
    $ctz = $citizenId ? \App\Models\Citizen::find($citizenId) : null;
    if (!$ctz && session('citizen_nik')) {
        $ctz = \App\Models\Citizen::where('nik', session('citizen_nik'))->first();
    }
    $hasSavedDocs = $ctz && ($ctz->doc_kk || $ctz->doc_ktp || $ctz->doc_pengantar);
    $isCitizenLoggedIn = session('citizen_logged_in') || $ctz !== null;

    $defaultTtl = session('citizen_birth_place_date', '');
    if (empty($defaultTtl) && $ctz && ($ctz->birth_place || $ctz->birth_date)) {
        $bp = $ctz->birth_place ? trim($ctz->birth_place) : '';
        $bd = $ctz->birth_date ? $ctz->birth_date->format('d-m-Y') : '';
        $defaultTtl = ($bp && $bd) ? ($bp . ', ' . $bd) : ($bp ?: $bd);
    }

    $selectedGender = strtolower(session('citizen_gender', $ctz->gender ?? 'laki-laki'));
    $selectedReligion = session('citizen_religion', $ctz->religion ?? 'Islam');
@endphp

<!-- INTERACTIVE MULTI-STEP REQUEST MODAL -->
<div id="request-modal" class="hidden fixed inset-0 z-50 bg-slate-950/60 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="w-full max-w-2xl bg-white rounded-2xl shadow-2xl overflow-hidden flex flex-col max-h-[90vh]">
        
        <!-- Modal Header -->
        <div class="p-5 border-b border-slate-200 flex justify-between items-center shrink-0 bg-slate-50">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold text-xs">
                    <svg class="w-5 h-5 text-emerald-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <div>
                    <h3 class="text-base font-extrabold text-slate-900">Formulir Permohonan Surat Online</h3>
                    <p class="text-xs text-slate-500">Isi kelengkapan berkas mandiri Desa Sukamaju</p>
                </div>
            </div>
            <button onclick="closeRequestModal()" class="text-slate-400 hover:text-slate-700 font-bold text-xl p-1 transition"><i class="fa-solid fa-xmark"></i></button>
        </div>

        <!-- Modal Stepper Indicator -->
        <div class="px-6 py-3.5 bg-emerald-900 text-white shrink-0">
            <div class="flex justify-between items-center text-center gap-2">
                <div class="flex-1 flex flex-col items-center">
                    <div id="modal-step-badge-1" class="w-7 h-7 rounded-full bg-amber-400 text-slate-950 flex items-center justify-center font-extrabold text-xs mb-1">1</div>
                    <span class="text-[9px] font-bold uppercase tracking-wider text-emerald-100">1. Jenis Surat</span>
                </div>
                <div class="flex-1 h-0.5 bg-emerald-700"></div>
                <div class="flex-1 flex flex-col items-center">
                    <div id="modal-step-badge-2" class="w-7 h-7 rounded-full bg-emerald-950 text-emerald-400 flex items-center justify-center font-bold text-xs mb-1">2</div>
                    <span class="text-[9px] font-bold uppercase tracking-wider text-emerald-300">2. Data Diri</span>
                </div>
                <div class="flex-1 h-0.5 bg-emerald-700"></div>
                <div class="flex-1 flex flex-col items-center">
                    <div id="modal-step-badge-3" class="w-7 h-7 rounded-full bg-emerald-950 text-emerald-400 flex items-center justify-center font-bold text-xs mb-1">3</div>
                    <span class="text-[9px] font-bold uppercase tracking-wider text-emerald-300">3. Berkas Upload</span>
                </div>
                <div class="flex-1 h-0.5 bg-emerald-700"></div>
                <div class="flex-1 flex flex-col items-center">
                    <div id="modal-step-badge-4" class="w-7 h-7 rounded-full bg-emerald-950 text-emerald-400 flex items-center justify-center font-bold text-xs mb-1">4</div>
                    <span class="text-[9px] font-bold uppercase tracking-wider text-emerald-300">4. Bukti Resi</span>
                </div>
            </div>
        </div>

        <!-- Modal Form Steps Container -->
        <div id="modal-steps-container" class="overflow-y-auto p-6 space-y-4 flex-1">
            
            <!-- STEP 1: PILIH JENIS SURAT -->
            <div id="modal-step-1" class="space-y-4">
                <p class="text-xs font-extrabold text-slate-500 uppercase tracking-wider">Langkah 1: Pilih Jenis Layanan Surat</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <label class="p-4 rounded-xl border-2 border-slate-200 hover:border-emerald-600 cursor-pointer flex gap-3 items-start transition bg-slate-50/50">
                        <input type="radio" name="modal_letter_type" value="Surat Keterangan Domisili" checked class="mt-1 accent-emerald-800">
                        <div>
                            <span class="font-bold text-sm text-slate-900 block">Surat Domisili</span>
                            <p class="text-slate-500 text-xs mt-0.5">Keterangan tempat tinggal warga</p>
                        </div>
                    </label>

                    <label class="p-4 rounded-xl border-2 border-slate-200 hover:border-emerald-600 cursor-pointer flex gap-3 items-start transition bg-slate-50/50">
                        <input type="radio" name="modal_letter_type" value="Pengantar KTP/KK" class="mt-1 accent-emerald-800">
                        <div>
                            <span class="font-bold text-sm text-slate-900 block">Pengantar KTP</span>
                            <p class="text-slate-500 text-xs mt-0.5">Pengurusan KTP</p>
                        </div>
                    </label>

                    <label class="p-4 rounded-xl border-2 border-slate-200 hover:border-emerald-600 cursor-pointer flex gap-3 items-start transition bg-slate-50/50">
                        <input type="radio" name="modal_letter_type" value="Surat Keterangan Tidak Mampu (SKTM)" class="mt-1 accent-emerald-800">
                        <div>
                            <span class="font-bold text-sm text-slate-900 block">Surat Keterangan Tidak Mampu</span>
                            <p class="text-slate-500 text-xs mt-0.5">Pengajuan bantuan </p>
                        </div>
                    </label>

                    <label class="p-4 rounded-xl border-2 border-slate-200 hover:border-emerald-600 cursor-pointer flex gap-3 items-start transition bg-slate-50/50">
                        <input type="radio" name="modal_letter_type" value="Surat Keterangan Usaha (SKU)" class="mt-1 accent-emerald-800">
                        <div>
                            <span class="font-bold text-sm text-slate-900 block">Surat Keterangan Usaha</span>
                            <p class="text-slate-500 text-xs mt-0.5">Keterangan Umkm</p>
                        </div>
                    </label>
                </div>
            </div>

            <!-- STEP 2: DATA DIRI PEMOHON -->
            <div id="modal-step-2" class="hidden space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                    <p class="text-xs font-extrabold text-slate-500 uppercase tracking-wider">Langkah 2: Kelengkapan Identitas Pemohon</p>
                    <span id="badge-biodata-mode" class="self-start sm:self-auto text-[9.5px] font-extrabold bg-emerald-100 text-emerald-800 px-2.5 py-0.5 rounded-full border border-emerald-200">
                        Biodata Profil Saya
                    </span>
                </div>

                <!-- SELECTOR SUMBER BIODATA PEMOHON (OPSIONAL: PROFIL ATAU MANUAL UNTUK ORANG LAIN) -->
                @if($isCitizenLoggedIn)
                <div class="p-3 bg-slate-50 border border-slate-200 rounded-2xl space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-extrabold text-slate-700 uppercase tracking-wider flex items-center gap-1.5">
                            <i class="fa-solid fa-users text-emerald-600"></i> Pengajuan Ini Ditujukan Untuk:
                        </span>
                        <span class="text-[10px] text-slate-500 italic">Bisa untuk diri sendiri atau keluarga</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        <!-- Opsi A: Biodata Profil Sendiri (Otomatis) -->
                        <label id="label-mode-profile" class="flex items-start gap-2.5 p-3 rounded-xl border-2 border-emerald-600 bg-emerald-50/50 cursor-pointer transition shadow-xs">
                            <input type="radio" name="biodata_mode" id="mode-profile" value="profile" checked onchange="handleBiodataModeChange('profile')" class="mt-0.5 accent-emerald-700">
                            <div class="min-w-0 flex-1">
                                <span class="text-xs font-black text-slate-900 block flex items-center gap-1.5">
                                    <i class="fa-solid fa-user-check text-emerald-600"></i>
                                    Gunakan Biodata Profil Saya
                                </span>
                                <p class="text-[10.5px] text-slate-600 mt-0.5 font-bold truncate">
                                    {{ session('citizen_name', $ctz->name ?? 'Pemilik Akun') }}
                                </p>
                                <p class="text-[9.5px] text-emerald-700 font-semibold font-mono">
                                    Otomatis terisi dari profil akun
                                </p>
                            </div>
                        </label>

                        <!-- Opsi B: Isi Manual (Orang Lain / Anggota Keluarga) -->
                        <label id="label-mode-manual" class="flex items-start gap-2.5 p-3 rounded-xl border-2 border-slate-200 hover:border-slate-300 bg-white cursor-pointer transition">
                            <input type="radio" name="biodata_mode" id="mode-manual" value="manual" onchange="handleBiodataModeChange('manual')" class="mt-0.5 accent-emerald-700">
                            <div class="min-w-0 flex-1">
                                <span class="text-xs font-black text-slate-900 block flex items-center gap-1.5">
                                    <i class="fa-solid fa-user-pen text-amber-600"></i>
                                    Daftarkan Orang Lain / Keluarga
                                </span>
                                <p class="text-[10.5px] text-slate-500 mt-0.5">
                                    Isi data identitas manual
                                </p>
                                <p class="text-[9.5px] text-amber-700 font-semibold">
                                    Untuk anak, pasangan, atau orang tua
                                </p>
                            </div>
                        </label>
                    </div>

                    <!-- Notis Ramah saat Memilih Mode Manual / Keluarga -->
                    <div id="notice-manual-mode" class="hidden p-2.5 bg-amber-50 border border-amber-200 rounded-xl text-amber-900 text-[11px] flex items-start gap-2">
                        <i class="fa-solid fa-circle-info text-amber-600 shrink-0 mt-0.5"></i>
                        <div class="leading-relaxed">
                            <strong>Mode Pengajuan Orang Lain / Keluarga Aktif:</strong> Formulir di bawah telah dikosongkan. Silakan isi NIK dan nama pemohon sesuai dokumen identitas orang yang bersangkutan. Pengajuan akan tetap tercatat di akun Anda.
                        </div>
                    </div>
                </div>
                @endif

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <label class="text-xs font-bold text-slate-700">NIK (16 Digit) *</label>
                        <input id="form-nik" type="text" value="{{ session('citizen_nik', '') }}" placeholder="320101xxxxxxxxxx" maxlength="16" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-mono font-bold focus:outline-none focus:ring-2 focus:ring-emerald-600 text-slate-900">
                    </div>
                    <div class="space-y-1">
                        <label class="text-xs font-bold text-slate-700">Nama Lengkap Pemohon *</label>
                        <input id="form-nama" type="text" value="{{ session('citizen_name', '') }}" placeholder="Sesuai KTP" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-bold focus:outline-none focus:ring-2 focus:ring-emerald-600 text-slate-900">
                    </div>
                    <div class="space-y-1">
                        <label class="text-xs font-bold text-slate-700">Nomor WhatsApp Aktif *</label>
                        <input id="form-wa" type="text" value="{{ session('citizen_wa', '') }}" placeholder="08xxxxxxxxxx" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-bold focus:outline-none focus:ring-2 focus:ring-emerald-600 text-slate-900">
                    </div>
                </div>

                {{-- Alamat Lengkap --}}
                <div class="space-y-1">
                    <label class="text-xs font-bold text-slate-700">Alamat Lengkap *</label>
                    <textarea id="form-alamat" rows="2" placeholder="Contoh: Kp. Sukamaju RT 001/004, Desa Sukamaju, Kecamatan Cibungbulang, Kab. Bogor" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-emerald-600 text-slate-900"></textarea>
                    <p class="text-[10px] text-slate-500">Tuliskan alamat lengkap sesuai tempat tinggal saat ini (Kampung/Jalan, RT/RW, Desa, Kecamatan).</p>
                </div>

                {{-- Baris kedua: TTL, JK, Kewarganegaraan --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <label class="text-xs font-bold text-slate-700 dark:text-slate-300">Tempat / Tanggal Lahir *</label>
                        <input id="form-ttl" type="text"
                               value="{{ $defaultTtl }}"
                               placeholder="Contoh: Bogor, 12-05-1990"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-emerald-600 text-slate-900 dark:text-white bg-white dark:bg-slate-800">
                        <p class="text-[10px] text-slate-500 dark:text-slate-400">Format: Kota, DD-MM-YYYY (sesuai KTP)</p>
                    </div>
                    <div class="space-y-1">
                        <label class="text-xs font-bold text-slate-700 dark:text-slate-300">Jenis Kelamin *</label>
                        <div class="flex gap-3 pt-1">
                            <label class="flex items-center gap-2 px-3 py-2.5 bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 hover:border-emerald-500 cursor-pointer transition flex-1">
                                <input type="radio" id="gender-laki" name="gender" value="laki-laki"
                                       {{ $selectedGender === 'laki-laki' ? 'checked' : '' }}
                                       class="accent-emerald-700">
                                <span class="text-xs font-bold text-slate-800 dark:text-slate-200">Laki-Laki</span>
                            </label>
                            <label class="flex items-center gap-2 px-3 py-2.5 bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 hover:border-emerald-500 cursor-pointer transition flex-1">
                                <input type="radio" id="gender-perempuan" name="gender" value="perempuan"
                                       {{ $selectedGender === 'perempuan' ? 'checked' : '' }}
                                       class="accent-emerald-700">
                                <span class="text-xs font-bold text-slate-800 dark:text-slate-200">Perempuan</span>
                            </label>
                        </div>
                    </div>
                    @php
                        $selectedReligion = session('citizen_religion', $ctz->religion ?? 'Islam');
                    @endphp
                    <div class="space-y-1">
                        <label class="text-xs font-bold text-slate-700 dark:text-slate-300">Agama *</label>
                        <select id="form-agama"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-emerald-600 text-slate-900 dark:text-white bg-white dark:bg-slate-800">
                            <option value="Islam" {{ strcasecmp($selectedReligion, 'Islam') === 0 ? 'selected' : '' }}>Islam</option>
                            <option value="Kristen Protestan" {{ strcasecmp($selectedReligion, 'Kristen Protestan') === 0 || strcasecmp($selectedReligion, 'Kristen') === 0 ? 'selected' : '' }}>Kristen Protestan</option>
                            <option value="Katolik" {{ strcasecmp($selectedReligion, 'Katolik') === 0 ? 'selected' : '' }}>Katolik</option>
                            <option value="Hindu" {{ strcasecmp($selectedReligion, 'Hindu') === 0 ? 'selected' : '' }}>Hindu</option>
                            <option value="Buddha" {{ strcasecmp($selectedReligion, 'Buddha') === 0 ? 'selected' : '' }}>Buddha</option>
                            <option value="Konghucu" {{ strcasecmp($selectedReligion, 'Konghucu') === 0 ? 'selected' : '' }}>Konghucu</option>
                        </select>
                    </div>
                    <div class="space-y-1">
                        <label class="text-xs font-bold text-slate-700 dark:text-slate-300">Kewarganegaraan *</label>
                        <select id="form-kewarganegaraan"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-emerald-600 text-slate-900 dark:text-white bg-white dark:bg-slate-800">
                            <option value="WNI" selected>WNI (Warga Negara Indonesia)</option>
                            <option value="WNA">WNA (Warga Negara Asing)</option>
                        </select>
                    </div>
                </div>

                <div class="space-y-1">
                    <label class="text-xs font-bold text-slate-700">Alasan &amp; Keperluan Permohonan *</label>
                    <textarea id="form-keperluan" rows="3" placeholder="Tuliskan tujuan spesifik penggunaan surat ini (contoh: Untuk pendaftaran KIP Kuliah di kampus)..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-medium focus:outline-none focus:ring-2 focus:ring-emerald-600 text-slate-900"></textarea>
                </div>

                <!-- Kelengkapan Khusus Permohonan KTP (F-1.21) -->
                <div id="ktp-extra-fields" class="hidden p-4 rounded-xl bg-emerald-50/70 dark:bg-emerald-950/30 border border-emerald-200 dark:border-emerald-700/50 space-y-3">
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-emerald-600 dark:bg-emerald-400"></span>
                        <p class="text-xs font-extrabold text-emerald-900 dark:text-emerald-300">Kelengkapan Formulir KTP (F-1.21)</p>
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700 dark:text-slate-300 block">Pilihan Permohonan KTP *</label>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                            <label class="flex items-center gap-2 p-2.5 bg-white dark:bg-slate-800 rounded-lg border border-slate-200 dark:border-slate-700 hover:border-emerald-500 dark:hover:border-emerald-500 cursor-pointer transition">
                                <input type="radio" name="ktp_type" value="baru" checked class="accent-emerald-700">
                                <span class="text-xs font-bold text-slate-800 dark:text-slate-200">A. Baru</span>
                            </label>
                            <label class="flex items-center gap-2 p-2.5 bg-white dark:bg-slate-800 rounded-lg border border-slate-200 dark:border-slate-700 hover:border-emerald-500 dark:hover:border-emerald-500 cursor-pointer transition">
                                <input type="radio" name="ktp_type" value="perpanjangan" class="accent-emerald-700">
                                <span class="text-xs font-bold text-slate-800 dark:text-slate-200">B. Perpanjangan</span>
                            </label>
                            <label class="flex items-center gap-2 p-2.5 bg-white dark:bg-slate-800 rounded-lg border border-slate-200 dark:border-slate-700 hover:border-emerald-500 dark:hover:border-emerald-500 cursor-pointer transition">
                                <input type="radio" name="ktp_type" value="pergantian" class="accent-emerald-700">
                                <span class="text-xs font-bold text-slate-800 dark:text-slate-200">C. Pergantian</span>
                            </label>
                        </div>
                    </div>

                    <div class="space-y-1">
                        <label class="text-xs font-bold text-slate-700 dark:text-slate-300">Nomor Kartu Keluarga (KK) (16 Digit) *</label>
                        <input id="form-no-kk" type="text" value="{{ session('citizen_no_kk', $ctz->no_kk ?? '') }}" placeholder="320101xxxxxxxxxx" maxlength="16" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 text-xs font-mono font-bold focus:outline-none focus:ring-2 focus:ring-emerald-600 text-slate-900 dark:text-white bg-white dark:bg-slate-800">
                        <p class="text-[10px] text-slate-500 dark:text-slate-400">Nomor KK akan otomatis mengisi 16 kotak pada Formulir F-1.21.</p>
                    </div>
                </div>

                <!-- Kelengkapan Khusus SKU (Surat Keterangan Usaha) -->
                <div id="sku-extra-fields" class="hidden p-4 rounded-xl bg-blue-50/70 dark:bg-blue-950/30 border border-blue-200 dark:border-blue-700/50 space-y-3">
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-blue-600 dark:bg-blue-400"></span>
                        <p class="text-xs font-extrabold text-blue-900 dark:text-blue-300">Kelengkapan Surat Keterangan Usaha (SKU)</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div class="space-y-1">
                            <label class="text-xs font-bold text-slate-700 dark:text-slate-300">Jenis Usaha *</label>
                            <input id="form-jenis-usaha" name="jenis_usaha" type="text" placeholder="Contoh: Warung Sembako, Bengkel Motor, Jahit..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-blue-500 text-slate-900 dark:text-white bg-white dark:bg-slate-800">
                            <p class="text-[10px] text-slate-500 dark:text-slate-400">Tulis jenis usaha yang dijalankan.</p>
                        </div>
                        <div class="space-y-1">
                            <label class="text-xs font-bold text-slate-700 dark:text-slate-300">Berdiri Sejak (Tahun) *</label>
                            <input id="form-berdiri-sejak" name="berdiri_sejak" type="text" placeholder="Contoh: 2018" maxlength="10" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 text-xs font-mono font-bold focus:outline-none focus:ring-2 focus:ring-blue-500 text-slate-900 dark:text-white bg-white dark:bg-slate-800">
                        </div>
                    </div>
                    <div class="space-y-1">
                        <label class="text-xs font-bold text-slate-700 dark:text-slate-300">Lokasi / Alamat Usaha *</label>
                        <input id="form-lokasi-usaha" name="lokasi_usaha" type="text" placeholder="Contoh: KP. Sukamaju RT 002/005, Desa Sukamaju" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-blue-500 text-slate-900 dark:text-white bg-white dark:bg-slate-800">
                        <p class="text-[10px] text-slate-500 dark:text-slate-400">Alamat tempat usaha beroperasi (bisa sama dengan alamat KTP).</p>
                    </div>
                </div>

                <!-- Kelengkapan Khusus Surat Keterangan Domisili -->
                <div id="domisili-extra-fields" class="hidden p-4 rounded-xl bg-emerald-50/80 dark:bg-emerald-950/30 border border-emerald-300 dark:border-emerald-700/50 space-y-3">
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-emerald-600 dark:bg-emerald-400"></span>
                        <p class="text-xs font-extrabold text-emerald-950 dark:text-emerald-300">Kelengkapan Surat Keterangan Domisili</p>
                    </div>

                    <div class="space-y-1">
                        <label class="text-xs font-bold text-slate-700 dark:text-slate-300">Alamat Asal Sesuai KTP *</label>
                        <textarea id="form-alamat-ktp" name="alamat_ktp" rows="2" placeholder="Contoh: CIPINANG BALI RT 007/003 DESA CIPINANG MELAYU KECAMATAN MAKASAR" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-emerald-600 text-slate-900 dark:text-white bg-white dark:bg-slate-800"></textarea>
                        <p class="text-[10px] text-slate-500 dark:text-slate-400">Tuliskan alamat asal lengkap persis sesuai yang tertera pada KTP fisik Anda.</p>
                    </div>

                    <div class="space-y-1">
                        <label class="text-xs font-bold text-slate-700 dark:text-slate-300">Alamat Domisili Saat Ini (di Desa Sukamaju) *</label>
                        <textarea id="form-alamat-domisili" name="alamat_domisili" rows="2" placeholder="Contoh: Kp. Jakimun RT 001/008 Desa Sukamaju Kecamatan Cibungbulang Kab Bogor Jawa Barat" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-emerald-600 text-slate-900 dark:text-white bg-white dark:bg-slate-800"></textarea>
                        <p class="text-[10px] text-slate-500 dark:text-slate-400">Tuliskan alamat tempat tinggal saat ini di wilayah Desa Sukamaju (Kampung/Jalan, RT/RW).</p>
                    </div>
                </div>

            </div><!-- end modal-step-2 -->

            <!-- STEP 3: BERKAS DOKUMEN -->
            <div id="modal-step-3" class="hidden space-y-4">
                <p class="text-xs font-extrabold text-slate-500 uppercase tracking-wider">Langkah 3: Berkas Dokumen Pendukung</p>

                {{-- Pilihan Gunakan Dokumen Profil (Simpel: Centang untuk gunakan, disabled jika belum ada file) --}}
                <div class="bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-2xl p-4 space-y-3">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="w-7 h-7 rounded-lg bg-emerald-600 text-white flex items-center justify-center text-xs font-black shadow-xs">
                                <i class="fa-solid fa-folder-open"></i>
                            </span>
                            <div>
                                <h4 class="text-xs font-black text-slate-900 dark:text-white uppercase tracking-wider">Gunakan Dokumen Profil</h4>
                                <p class="text-[10.5px] text-slate-500 dark:text-slate-400">Centang dokumen yang ingin dilampirkan langsung dari profil akun</p>
                            </div>
                        </div>
                        @if($ctz && ($ctz->doc_kk || $ctz->doc_ktp || $ctz->doc_pengantar))
                        <div class="flex items-center gap-1.5 text-[10px]">
                            <button type="button" onclick="setAllSavedDocs(true)" class="font-extrabold text-emerald-800 hover:underline">Centang Semua</button>
                            <span class="text-slate-300">•</span>
                            <button type="button" onclick="setAllSavedDocs(false)" class="font-bold text-slate-500 hover:text-rose-600 hover:underline">Batal Semua</button>
                        </div>
                        @endif
                    </div>

                    <div class="space-y-2">
                        <!-- Opsi 1: KK -->
                        @if($ctz && $ctz->doc_kk)
                        <label class="flex items-center gap-3 p-3 bg-white dark:bg-slate-800 rounded-xl border border-emerald-300 dark:border-emerald-700 cursor-pointer hover:border-emerald-500 transition shadow-xs">
                            <input type="checkbox" name="use_saved_kk" id="use-saved-kk" value="1" checked
                                   class="w-4 h-4 accent-emerald-700 rounded cursor-pointer" onchange="toggleSavedDoc('kk', this.checked)">
                            <div class="flex items-center gap-2.5 flex-1 min-w-0">
                                <div class="w-8 h-8 rounded-lg bg-blue-100 text-blue-700 flex items-center justify-center shrink-0 font-bold text-xs">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-xs font-extrabold text-slate-900 dark:text-white">Kartu Keluarga (KK)</p>
                                    <p class="text-[10.5px] text-emerald-700 font-semibold truncate">{{ $ctz->doc_kk_name ?? 'kartu_keluarga.pdf' }}</p>
                                </div>
                            </div>
                            <span class="inline-flex items-center gap-1 text-[10px] font-extrabold bg-emerald-100 text-emerald-800 px-2.5 py-1 rounded-full shrink-0 border border-emerald-300">
                                <i class="fa-solid fa-check text-[9px]"></i> Siap Pakai
                            </span>
                        </label>
                        @else
                        <div class="flex items-center gap-3 p-3 bg-slate-100/70 dark:bg-slate-800/40 rounded-xl border border-slate-200 dark:border-slate-700 opacity-60">
                            <input type="checkbox" id="use-saved-kk" name="use_saved_kk" disabled class="w-4 h-4 rounded cursor-not-allowed">
                            <div class="flex items-center gap-2.5 flex-1 min-w-0">
                                <div class="w-8 h-8 rounded-lg bg-slate-200 dark:bg-slate-700 text-slate-500 flex items-center justify-center shrink-0 font-bold text-xs">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-xs font-bold text-slate-700 dark:text-slate-300">Kartu Keluarga (KK)</p>
                                    <p class="text-[10.5px] text-slate-500 italic">Belum ada di profil akun (Upload berkas di bawah)</p>
                                </div>
                            </div>
                            <span class="text-[10px] font-semibold text-slate-500 bg-slate-200 dark:bg-slate-700 px-2 py-0.5 rounded-full">
                                Tidak Tersedia
                            </span>
                        </div>
                        @endif

                        <!-- Opsi 2: KTP -->
                        @if($ctz && $ctz->doc_ktp)
                        <label class="flex items-center gap-3 p-3 bg-white dark:bg-slate-800 rounded-xl border border-emerald-300 dark:border-emerald-700 cursor-pointer hover:border-emerald-500 transition shadow-xs">
                            <input type="checkbox" name="use_saved_ktp" id="use-saved-ktp" value="1" checked
                                   class="w-4 h-4 accent-emerald-700 rounded cursor-pointer" onchange="toggleSavedDoc('ktp', this.checked)">
                            <div class="flex items-center gap-2.5 flex-1 min-w-0">
                                <div class="w-8 h-8 rounded-lg bg-purple-100 text-purple-700 flex items-center justify-center shrink-0 font-bold text-xs">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 012-2h2a2 2 0 012 2v1m-6 0h6"/></svg>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-xs font-extrabold text-slate-900 dark:text-white">KTP Elektronik</p>
                                    <p class="text-[10.5px] text-emerald-700 font-semibold truncate">{{ $ctz->doc_ktp_name ?? 'ktp.pdf' }}</p>
                                </div>
                            </div>
                            <span class="inline-flex items-center gap-1 text-[10px] font-extrabold bg-emerald-100 text-emerald-800 px-2.5 py-1 rounded-full shrink-0 border border-emerald-300">
                                <i class="fa-solid fa-check text-[9px]"></i> Siap Pakai
                            </span>
                        </label>
                        @else
                        <div class="flex items-center gap-3 p-3 bg-slate-100/70 dark:bg-slate-800/40 rounded-xl border border-slate-200 dark:border-slate-700 opacity-60">
                            <input type="checkbox" id="use-saved-ktp" name="use_saved_ktp" disabled class="w-4 h-4 rounded cursor-not-allowed">
                            <div class="flex items-center gap-2.5 flex-1 min-w-0">
                                <div class="w-8 h-8 rounded-lg bg-slate-200 dark:bg-slate-700 text-slate-500 flex items-center justify-center shrink-0 font-bold text-xs">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 012-2h2a2 2 0 012 2v1m-6 0h6"/></svg>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-xs font-bold text-slate-700 dark:text-slate-300">KTP Elektronik</p>
                                    <p class="text-[10.5px] text-slate-500 italic">Belum ada di profil akun (Upload berkas di bawah)</p>
                                </div>
                            </div>
                            <span class="text-[10px] font-semibold text-slate-500 bg-slate-200 dark:bg-slate-700 px-2 py-0.5 rounded-full">
                                Tidak Tersedia
                            </span>
                        </div>
                        @endif

                        <!-- Opsi 3: Surat Pengantar -->
                        @if($ctz && $ctz->doc_pengantar)
                        <label class="flex items-center gap-3 p-3 bg-white dark:bg-slate-800 rounded-xl border border-emerald-300 dark:border-emerald-700 cursor-pointer hover:border-emerald-500 transition shadow-xs">
                            <input type="checkbox" name="use_saved_pengantar" id="use-saved-pengantar" value="1" checked
                                   class="w-4 h-4 accent-emerald-700 rounded cursor-pointer" onchange="toggleSavedDoc('pengantar', this.checked)">
                            <div class="flex items-center gap-2.5 flex-1 min-w-0">
                                <div class="w-8 h-8 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center shrink-0 font-bold text-xs">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-xs font-extrabold text-slate-900 dark:text-white">Surat Pengantar RT / RW</p>
                                    <p class="text-[10.5px] text-emerald-700 font-semibold truncate">{{ $ctz->doc_pengantar_name ?? 'pengantar_rt_rw.pdf' }}</p>
                                </div>
                            </div>
                            <span class="inline-flex items-center gap-1 text-[10px] font-extrabold bg-emerald-100 text-emerald-800 px-2.5 py-1 rounded-full shrink-0 border border-emerald-300">
                                <i class="fa-solid fa-check text-[9px]"></i> Siap Pakai
                            </span>
                        </label>
                        @else
                        <div class="flex items-center gap-3 p-3 bg-slate-100/70 dark:bg-slate-800/40 rounded-xl border border-slate-200 dark:border-slate-700 opacity-60">
                            <input type="checkbox" id="use-saved-pengantar" name="use_saved_pengantar" disabled class="w-4 h-4 rounded cursor-not-allowed">
                            <div class="flex items-center gap-2.5 flex-1 min-w-0">
                                <div class="w-8 h-8 rounded-lg bg-slate-200 dark:bg-slate-700 text-slate-500 flex items-center justify-center shrink-0 font-bold text-xs">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-xs font-bold text-slate-700 dark:text-slate-300">Surat Pengantar RT / RW</p>
                                    <p class="text-[10.5px] text-slate-500 italic">Belum ada di profil akun (Upload berkas di bawah)</p>
                                </div>
                            </div>
                            <span class="text-[10px] font-semibold text-slate-500 bg-slate-200 dark:bg-slate-700 px-2 py-0.5 rounded-full">
                                Tidak Tersedia
                            </span>
                        </div>
                        @endif
                    </div>
                </div>

                {{-- Upload baru (tampil jika belum centang / belum ada dokumen tersimpan) --}}
                <div class="grid grid-cols-1 gap-4" id="upload-section-new">

                    <!-- KK Upload -->
                    <div id="upload-area-kk" class="{{ ($ctz && $ctz->doc_kk) ? 'hidden' : '' }} space-y-2">
                        <div id="preview-kk" class="hidden"></div>
                        <div id="upload-kk" class="p-4 border-2 border-dashed border-slate-300 rounded-xl hover:border-emerald-600 transition text-center space-y-2 bg-slate-50/50">
                            <div class="w-9 h-9 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center mx-auto">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                            </div>
                            <p class="text-xs font-bold text-slate-800">Scan Kartu Keluarga (KK) *</p>
                            <p class="text-[10px] text-slate-500">Format JPG / PNG / PDF (Max 5MB)</p>
                            <input type="file" id="file-kk" class="hidden" accept=".jpg,.jpeg,.png,.pdf" onchange="handleFileUpload('file-kk', 'kk')">
                            <button type="button" onclick="document.getElementById('file-kk').click()" class="px-3 py-1.5 text-xs font-bold bg-emerald-800 text-white rounded-lg transition hover:bg-emerald-900">Pilih Berkas KK</button>
                        </div>
                    </div>

                    <!-- KTP Upload -->
                    <div id="upload-area-ktp" class="{{ ($ctz && $ctz->doc_ktp) ? 'hidden' : '' }} space-y-2">
                        <div id="preview-ktp" class="hidden"></div>
                        <div id="upload-ktp" class="p-4 border-2 border-dashed border-slate-300 rounded-xl hover:border-emerald-600 transition text-center space-y-2 bg-slate-50/50">
                            <div class="w-9 h-9 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center mx-auto">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 012-2h2a2 2 0 012 2v1m-6 0h6"/></svg>
                            </div>
                            <p class="text-xs font-bold text-slate-800">Scan KTP Asli Pemohon *</p>
                            <p class="text-[10px] text-slate-500">Format JPG / PNG / PDF (Max 5MB)</p>
                            <input type="file" id="file-ktp" class="hidden" accept=".jpg,.jpeg,.png,.pdf" onchange="handleFileUpload('file-ktp', 'ktp')">
                            <button type="button" onclick="document.getElementById('file-ktp').click()" class="px-3 py-1.5 text-xs font-bold bg-emerald-800 text-white rounded-lg transition hover:bg-emerald-900">Pilih Berkas KTP</button>
                        </div>
                    </div>

                    <!-- Pengantar Upload -->
                    <div id="upload-area-pengantar" class="{{ ($ctz && $ctz->doc_pengantar) ? 'hidden' : '' }} space-y-2">
                        <div id="preview-pengantar" class="hidden"></div>
                        <div id="upload-pengantar" class="p-4 border-2 border-dashed border-slate-300 rounded-xl hover:border-emerald-600 transition text-center space-y-2 bg-slate-50/50">
                            <div class="w-9 h-9 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center mx-auto">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            </div>
                            <p class="text-xs font-bold text-slate-800">Surat Pengantar RT / RW *</p>
                            <p class="text-[10px] text-slate-500">Format JPG / PNG / PDF (Max 5MB)</p>
                            <input type="file" id="file-pengantar" class="hidden" accept=".jpg,.jpeg,.png,.pdf" onchange="handleFileUpload('file-pengantar', 'pengantar')">
                            <button type="button" onclick="document.getElementById('file-pengantar').click()" class="px-3 py-1.5 text-xs font-bold bg-emerald-800 text-white rounded-lg transition hover:bg-emerald-900">Pilih Berkas Pengantar</button>
                        </div>
                    </div>

                    <!-- Foto Usaha Upload (untuk SKU) -->
                    <div id="upload-area-foto-usaha" class="hidden space-y-2">
                        <div id="preview-foto-usaha" class="hidden"></div>
                        <div id="upload-foto-usaha" class="p-4 border-2 border-dashed border-slate-300 rounded-xl hover:border-blue-600 transition text-center space-y-2 bg-slate-50/50">
                            <div class="w-9 h-9 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center mx-auto">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                            <p class="text-xs font-bold text-slate-800">Foto Usaha / Toko *</p>
                            <p class="text-[10px] text-slate-500">Format JPG / PNG (Max 5MB)</p>
                            <input type="file" id="file-foto-usaha" class="hidden" accept=".jpg,.jpeg,.png" onchange="handleFileUpload('file-foto-usaha', 'foto-usaha')">
                            <button type="button" onclick="document.getElementById('file-foto-usaha').click()" class="px-3 py-1.5 text-xs font-bold bg-blue-800 text-white rounded-lg transition hover:bg-blue-900">Pilih Foto Usaha</button>
                        </div>
                    </div>

                </div>
            </div>


            <!-- STEP 4: BUKTI RESI SELESAI -->
            <div id="modal-step-4" class="hidden space-y-4 text-center py-4">
                <div class="w-16 h-16 rounded-full bg-emerald-100 text-emerald-800 flex items-center justify-center mx-auto text-2xl font-black">
                    <i class="fa-solid fa-check"></i>
                </div>
                <div class="space-y-1">
                    <h3 class="text-lg font-extrabold text-slate-900">Permohonan Berhasil Terkirim!</h3>
                    <p class="text-xs text-slate-600">Nomor registrasi berkas pengajuan Anda adalah:</p>
                </div>
                
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 max-w-sm mx-auto space-y-2 text-left text-xs">
                    <div class="flex justify-between">
                        <span class="text-slate-500">No. Registrasi:</span>
                        <strong id="receipt-id" class="font-mono text-emerald-800">-</strong>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Nama Pemohon:</span>
                        <strong id="receipt-name" class="text-slate-900">-</strong>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Jenis Surat:</span>
                        <strong id="receipt-type" class="text-slate-900">-</strong>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Status:</span>
                        <span class="font-bold text-amber-700 bg-amber-50 px-2 py-0.5 rounded border border-amber-200">Menunggu Verifikasi</span>
                    </div>
                </div>

                <p class="text-xs text-emerald-800 font-medium max-w-md mx-auto">
                    Simpan nomor registrasi & NIK Anda. Berkas Anda telah masuk antrean operator desa.
                </p>
            </div>

        </div>

        <!-- Modal Controls Footer -->
        <div class="p-4 border-t border-slate-200 flex justify-between items-center shrink-0 bg-slate-50">
            <button id="modal-btn-prev" onclick="moveModalStep(-1)" class="hidden px-4 py-2 rounded-xl border border-slate-300 text-slate-700 font-bold text-xs hover:bg-slate-100 transition">
                Kembali
            </button>
            <div class="ml-auto flex gap-2">
                <button id="modal-btn-cancel" onclick="closeRequestModal()" class="px-4 py-2 rounded-xl text-slate-600 font-bold text-xs hover:text-slate-900 transition">
                    Batal
                </button>
                <button id="modal-btn-next" onclick="handleNextStepButton()" class="px-5 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs transition">
                    Lanjutkan →
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    let currentModalStep = 1;
    let submittedDetailUrl = null;
    let currentBiodataMode = 'profile';

    // Data profil akun saat ini (untuk auto-fill / reset)
    const myProfileData = {
        nik: @json(session('citizen_nik', $ctz->nik ?? '')),
        name: @json(session('citizen_name', $ctz->name ?? '')),
        whatsapp: @json(session('citizen_wa', $ctz->whatsapp ?? '')),
        alamat: @json($ctz->address ?? ''),
        ttl: @json($defaultTtl),
        gender: @json($selectedGender),
        agama: @json($selectedReligion),
        no_kk: @json(session('citizen_no_kk', $ctz->no_kk ?? '')),
    };
    
    let uploadedFiles = {
        kk: null,
        ktp: null,
        pengantar: null,
        'foto-usaha': null
    };

    function handleBiodataModeChange(mode) {
        currentBiodataMode = mode;
        const labelProfile = document.getElementById('label-mode-profile');
        const labelManual = document.getElementById('label-mode-manual');
        const noticeManual = document.getElementById('notice-manual-mode');
        const badgeMode = document.getElementById('badge-biodata-mode');

        if (mode === 'profile') {
            if (labelProfile) {
                labelProfile.className = "flex items-start gap-2.5 p-3 rounded-xl border-2 border-emerald-600 bg-emerald-50/50 cursor-pointer transition shadow-xs";
            }
            if (labelManual) {
                labelManual.className = "flex items-start gap-2.5 p-3 rounded-xl border-2 border-slate-200 hover:border-slate-300 bg-white cursor-pointer transition";
            }
            if (noticeManual) noticeManual.classList.add('hidden');
            if (badgeMode) {
                badgeMode.innerText = "Biodata Profil Saya";
                badgeMode.className = "self-start sm:self-auto text-[9.5px] font-extrabold bg-emerald-100 text-emerald-800 px-2.5 py-0.5 rounded-full border border-emerald-200";
            }

            // Auto-fill dari profil pemilik akun
            document.getElementById('form-nik').value = myProfileData.nik || '';
            document.getElementById('form-nama').value = myProfileData.name || '';
            document.getElementById('form-wa').value = myProfileData.whatsapp || '';
            const alamatEl = document.getElementById('form-alamat');
            if (alamatEl && myProfileData.alamat) alamatEl.value = myProfileData.alamat;
            const ttlEl = document.getElementById('form-ttl');
            if (ttlEl && myProfileData.ttl) ttlEl.value = myProfileData.ttl;
            const noKkEl = document.getElementById('form-no-kk');
            if (noKkEl && myProfileData.no_kk) noKkEl.value = myProfileData.no_kk;

            if (myProfileData.gender === 'perempuan') {
                const femaleRadio = document.getElementById('gender-perempuan');
                if (femaleRadio) femaleRadio.checked = true;
            } else {
                const maleRadio = document.getElementById('gender-laki');
                if (maleRadio) maleRadio.checked = true;
            }

            const agamaEl = document.getElementById('form-agama');
            if (agamaEl && myProfileData.agama) agamaEl.value = myProfileData.agama;

            // Dokumen profil otomatis dicentang kembali
            setAllSavedDocs(true);
        } else {
            // Mode Manual: Mendaftarkan orang lain / keluarga
            if (labelProfile) {
                labelProfile.className = "flex items-start gap-2.5 p-3 rounded-xl border-2 border-slate-200 hover:border-slate-300 bg-white cursor-pointer transition";
            }
            if (labelManual) {
                labelManual.className = "flex items-start gap-2.5 p-3 rounded-xl border-2 border-amber-500 bg-amber-50/50 cursor-pointer transition shadow-xs";
            }
            if (noticeManual) noticeManual.classList.remove('hidden');
            if (badgeMode) {
                badgeMode.innerText = "Data Manual / Anggota Keluarga";
                badgeMode.className = "self-start sm:self-auto text-[9.5px] font-extrabold bg-amber-100 text-amber-800 px-2.5 py-0.5 rounded-full border border-amber-300";
            }

            // Kosongkan NIK dan Nama pemohon agar diisi data orang lain
            document.getElementById('form-nik').value = '';
            document.getElementById('form-nama').value = '';
            document.getElementById('form-ttl').value = '';
            // Nomor WA tetap default nomor akun agar notifikasi tetap masuk ke HP pemilik akun
            if (!document.getElementById('form-wa').value) {
                document.getElementById('form-wa').value = myProfileData.whatsapp || '';
            }

            // Karena mendaftarkan orang lain, KTP orang lain pasti beda → uncheck KTP profil
            const chkKtp = document.getElementById('use-saved-ktp');
            if (chkKtp) {
                chkKtp.checked = false;
                toggleSavedDoc('ktp', false);
            }
        }
    }

    function setAllSavedDocs(isChecked) {
        ['kk', 'ktp', 'pengantar'].forEach(type => {
            const chk = document.getElementById(`use-saved-${type}`);
            if (chk && !chk.disabled) {
                chk.checked = isChecked;
                toggleSavedDoc(type, isChecked);
            }
        });
    }

    function openRequestModal() {
        currentModalStep = 1;
        submittedDetailUrl = null;
        uploadedFiles = { kk: null, ktp: null, pengantar: null, 'foto-usaha': null };
        
        ['kk', 'ktp', 'pengantar', 'foto-usaha'].forEach(type => {
            const input = document.getElementById(`file-${type}`);
            if (input) input.value = '';
            const preview = document.getElementById(`preview-${type}`);
            if (preview) {
                preview.innerHTML = '';
                preview.classList.add('hidden');
            }
            const uploadBox = document.getElementById(`upload-${type}`);
            if (uploadBox) uploadBox.classList.remove('hidden');
        });

        // Set radio mode default ke profile jika elemennya ada
        const modeProfileRadio = document.getElementById('mode-profile');
        if (modeProfileRadio) {
            modeProfileRadio.checked = true;
            handleBiodataModeChange('profile');
        } else {
            setAllSavedDocs(true);
        }

        updateModalUI();
        document.getElementById('request-modal').classList.remove('hidden');
    }

    function closeRequestModal() {
        document.getElementById('request-modal').classList.add('hidden');
    }
    
    function handleFileUpload(fileInputId, fileType) {
        const fileInput = document.getElementById(fileInputId);
        const file = fileInput.files[0];
        
        if (!file) return;
        
        const maxSize = 5 * 1024 * 1024; // 5MB
        if (file.size > maxSize) {
            alert('Ukuran berkas tidak boleh lebih dari 5MB!');
            fileInput.value = '';
            return;
        }
        
        const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'application/pdf'];
        if (!allowedTypes.includes(file.type)) {
            alert('Format berkas harus JPG, PNG, atau PDF!');
            fileInput.value = '';
            return;
        }
        
        uploadedFiles[fileType] = file;
        generatePreview(file, fileType);
    }
    
    function generatePreview(file, fileType) {
        const previewContainer = document.getElementById(`preview-${fileType}`);
        const uploadContainer = document.getElementById(`upload-${fileType}`);
        
        if (previewContainer) previewContainer.classList.remove('hidden');
        if (uploadContainer) uploadContainer.classList.add('hidden');
        
        if (file.type === 'application/pdf') {
            previewContainer.innerHTML = `
                <div class="space-y-2">
                    <div class="flex items-center justify-between bg-red-50 p-3 rounded-xl border border-red-200">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-red-600 rounded-lg flex items-center justify-center text-white font-black text-xs">
                                PDF
                            </div>
                            <div class="text-left">
                                <p class="font-bold text-xs text-slate-900 truncate max-w-[200px]">${file.name}</p>
                                <p class="text-[10px] text-slate-500 font-mono">${(file.size / 1024).toFixed(1)} KB</p>
                            </div>
                        </div>
                        <button type="button" onclick="removeFile('${fileType}')" class="px-2.5 py-1 text-xs font-bold bg-rose-600 hover:bg-rose-700 text-white rounded-lg transition">
                            Hapus
                        </button>
                    </div>
                </div>
            `;
        } else {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewContainer.innerHTML = `
                    <div class="space-y-2">
                        <div class="relative bg-slate-100 rounded-xl overflow-hidden border border-slate-200">
                            <img src="${e.target.result}" alt="Preview ${fileType}" class="w-full h-36 object-contain bg-slate-900/5">
                            <button type="button" onclick="removeFile('${fileType}')" class="absolute top-2 right-2 p-1.5 bg-rose-600 hover:bg-rose-700 text-white rounded-lg shadow transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            </button>
                        </div>
                        <div class="flex items-center justify-between text-xs px-1">
                            <span class="font-bold text-slate-800 truncate max-w-[200px]">${file.name}</span>
                            <span class="text-emerald-700 font-bold text-[11px]"><i class="fa-solid fa-check mr-0.5"></i>Siap Diunggah</span>
                        </div>
                    </div>
                `;
            };
            reader.readAsDataURL(file);
        }
    }
    
    function removeFile(fileType) {
        uploadedFiles[fileType] = null;
        const fileInput = document.getElementById(`file-${fileType}`);
        const uploadContainer = document.getElementById(`upload-${fileType}`);
        const previewContainer = document.getElementById(`preview-${fileType}`);
        
        if (fileInput) fileInput.value = '';
        if (previewContainer) {
            previewContainer.innerHTML = '';
            previewContainer.classList.add('hidden');
        }
        if (uploadContainer) uploadContainer.classList.remove('hidden');
    }

    function toggleSavedDoc(fileType, isChecked) {
        const uploadArea = document.getElementById(`upload-area-${fileType}`);
        if (uploadArea) {
            if (isChecked) {
                uploadArea.classList.add('hidden');
                // Reset file upload jika beralih ke dokumen tersimpan
                removeFile(fileType);
            } else {
                uploadArea.classList.remove('hidden');
            }
        }
    }

    function handleNextStepButton() {
        if (currentModalStep === 1) {
            currentModalStep = 2;
            updateModalUI();
        } else if (currentModalStep === 2) {
            const nik = document.getElementById('form-nik').value.trim();
            const nama = document.getElementById('form-nama').value.trim();
            const wa = document.getElementById('form-wa').value.trim();
            const alamat = document.getElementById('form-alamat')?.value.trim();
            const ttl = document.getElementById('form-ttl')?.value.trim();
            const gender = document.querySelector('input[name="gender"]:checked')?.value;
            const keperluan = document.getElementById('form-keperluan').value.trim();

            if (!nik || !nama || !wa || !alamat || !ttl || !gender || !keperluan) {
                alert('Mohon lengkapi semua kolom identitas (NIK, Nama, WhatsApp, Alamat, Tempat/Tanggal Lahir, Jenis Kelamin) dan keperluan permohonan!');
                return;
            }
            if (nik.length < 16) {
                alert('NIK harus 16 digit!');
                return;
            }

            const selectedType = document.querySelector('input[name="modal_letter_type"]:checked')?.value || '';
            const isKtp = selectedType.toLowerCase().includes('ktp');
            if (isKtp) {
                const noKk = document.getElementById('form-no-kk')?.value.trim();
                if (!noKk) {
                    alert('Mohon masukkan Nomor Kartu Keluarga (KK) 16 digit untuk pengurusan formulir KTP!');
                    document.getElementById('form-no-kk')?.focus();
                    return;
                }
                if (noKk.length < 16) {
                    alert('Nomor Kartu Keluarga (KK) harus 16 digit!');
                    document.getElementById('form-no-kk')?.focus();
                    return;
                }
            }

            const isSku = selectedType.toLowerCase().includes('usaha') || selectedType.toLowerCase().includes('sku');
            if (isSku) {
                const jenisUsaha = document.getElementById('form-jenis-usaha')?.value.trim();
                const berdiriSejak = document.getElementById('form-berdiri-sejak')?.value.trim();
                const lokasiUsaha = document.getElementById('form-lokasi-usaha')?.value.trim();
                if (!jenisUsaha || !berdiriSejak || !lokasiUsaha) {
                    alert('Mohon lengkapi data usaha: Jenis Usaha, Berdiri Sejak, dan Lokasi Usaha!');
                    return;
                }
            }

            const isDomisili = selectedType.toLowerCase().includes('domisili');
            if (isDomisili) {
                const alamatKtp = document.getElementById('form-alamat-ktp')?.value.trim();
                const alamatDomisili = document.getElementById('form-alamat-domisili')?.value.trim();
                if (!alamatKtp || !alamatDomisili) {
                    alert('Mohon lengkapi Alamat Asal Sesuai KTP dan Alamat Domisili Saat Ini untuk Surat Keterangan Domisili!');
                    return;
                }
            }

            currentModalStep = 3;
            updateModalUI();
         } else if (currentModalStep === 3) {
             // Cek ketersediaan ketiga berkas (bisa dari dokumen tersimpan atau file upload)
             const hasKK = (document.getElementById('use-saved-kk') && document.getElementById('use-saved-kk').checked) || uploadedFiles.kk;
             const hasKTP = (document.getElementById('use-saved-ktp') && document.getElementById('use-saved-ktp').checked) || uploadedFiles.ktp;
             const hasPengantar = (document.getElementById('use-saved-pengantar') && document.getElementById('use-saved-pengantar').checked) || uploadedFiles.pengantar;

             if (!hasKK || !hasKTP || !hasPengantar) {
                 Swal.fire({
                     icon: 'warning',
                     title: 'Berkas Belum Lengkap',
                     text: 'Mohon lengkapi ketiga berkas persyaratan (Scan KK, KTP, dan Surat Pengantar RT/RW) baik dengan mencentang dokumen tersimpan atau mengunggah file baru!',
                     confirmButtonColor: '#065f46',
                 });
                 return;
             }
             
             // Cek foto usaha untuk jenis surat SKU
             const selectedType = document.querySelector('input[name="modal_letter_type"]:checked')?.value || '';
             const isSku = selectedType.toLowerCase().includes('usaha') || selectedType.toLowerCase().includes('sku');
             if (isSku && !uploadedFiles['foto-usaha']) {
                 Swal.fire({
                     icon: 'warning',
                     title: 'Foto Usaha Wajib Diunggah',
                     text: 'Mohon upload Foto Usaha / Toko untuk Surat Keterangan Usaha (SKU)!',
                     confirmButtonColor: '#065f46',
                 });
                 return;
             }
             
             // Clean Pop-up Konfirmasi Pengajuan (Gantikan native browser confirm)
             Swal.fire({
                 title: '<span style="font-size:1.1rem;font-weight:800;color:inherit">Kirim Permohonan Surat?</span>',
                 html: `
                     <div style="text-align:left;font-size:0.8rem;line-height:1.6;color:inherit;opacity:0.9">
                         <p style="margin:0 0 10px">Apakah Anda yakin semua data permohonan dan berkas dokumen persyaratan sudah lengkap dan benar?</p>
                         <div style="background:rgba(16,185,129,0.1);border:1px solid rgba(16,185,129,0.3);border-radius:10px;padding:10px 14px;display:flex;align-items:center;gap:8px">
                             <i class="fa-solid fa-circle-check text-emerald-500"></i>
                             <span style="font-size:0.75rem;font-weight:600">Berkas akan langsung diteruskan ke sistem desa untuk diverifikasi operator.</span>
                         </div>
                     </div>
                 `,
                 icon: 'question',
                 showCancelButton: true,
                 confirmButtonText: '<i class="fa-solid fa-paper-plane mr-1"></i> Ya, Kirim Sekarang',
                 cancelButtonText: 'Periksa Kembali',
                 confirmButtonColor: '#065f46',
                 cancelButtonColor: '#64748b',
                 reverseButtons: true,
                 customClass: {
                     popup: 'swal2-clean-popup',
                 }
             }).then((result) => {
                 if (result.isConfirmed) {
                     submitForm();
                 }
             });
        } else if (currentModalStep === 4) {
            if (submittedDetailUrl) {
                window.location.href = submittedDetailUrl;
            } else {
                window.location.reload();
            }
        }
    }

    function moveModalStep(direction) {
        if (direction === -1 && currentModalStep > 1 && currentModalStep < 4) {
            currentModalStep--;
            updateModalUI();
        }
    }

    function updateModalUI() {
        const selectedType = document.querySelector('input[name="modal_letter_type"]:checked')?.value || '';
        const isKtp = selectedType.toLowerCase().includes('ktp');

        // Toggle tampilan kolom khusus KTP (Opsi jenis permohonan & No KK)
        const ktpExtraEl = document.getElementById('ktp-extra-fields');
        if (ktpExtraEl) {
            ktpExtraEl.classList.toggle('hidden', !isKtp);
        }

        // Toggle tampilan kolom khusus SKU
         const isSku = selectedType.toLowerCase().includes('usaha') || selectedType.toLowerCase().includes('sku');
         const skuExtraEl = document.getElementById('sku-extra-fields');
         if (skuExtraEl) {
             skuExtraEl.classList.toggle('hidden', !isSku);
         }
         
         // Toggle tampilan field upload foto usaha (hanya untuk SKU)
         const uploadFotoUsahaEl = document.getElementById('upload-area-foto-usaha');
         if (uploadFotoUsahaEl) {
             uploadFotoUsahaEl.classList.toggle('hidden', !isSku);
         }

        // Toggle tampilan kolom khusus Domisili
        const isDomisili = selectedType.toLowerCase().includes('domisili');
        const domisiliExtraEl = document.getElementById('domisili-extra-fields');
        if (domisiliExtraEl) {
            domisiliExtraEl.classList.toggle('hidden', !isDomisili);
        }

        for (let i = 1; i <= 4; i++) {
            const stepEl = document.getElementById(`modal-step-${i}`);
            const badgeEl = document.getElementById(`modal-step-badge-${i}`);
            if (stepEl) {
                stepEl.classList.toggle('hidden', i !== currentModalStep);
            }
            if (badgeEl) {
                if (i === currentModalStep) {
                    badgeEl.className = "w-7 h-7 rounded-full bg-amber-400 text-slate-950 flex items-center justify-center font-extrabold text-xs mb-1";
                } else if (i < currentModalStep) {
                    badgeEl.className = "w-7 h-7 rounded-full bg-emerald-500 text-white flex items-center justify-center font-extrabold text-xs mb-1";
                } else {
                    badgeEl.className = "w-7 h-7 rounded-full bg-emerald-950 text-emerald-400 flex items-center justify-center font-bold text-xs mb-1";
                }
            }
        }

        const btnPrev = document.getElementById('modal-btn-prev');
        const btnNext = document.getElementById('modal-btn-next');
        const btnCancel = document.getElementById('modal-btn-cancel');

        if (currentModalStep === 1) {
            btnPrev.classList.add('hidden');
            btnCancel.classList.remove('hidden');
            btnNext.innerText = "Lanjutkan →";
            btnNext.disabled = false;
        } else if (currentModalStep === 2) {
            btnPrev.classList.remove('hidden');
            btnCancel.classList.remove('hidden');
            btnNext.innerText = "Lanjutkan ke Berkas Dokumen →";
            btnNext.disabled = false;
        } else if (currentModalStep === 3) {
            btnPrev.classList.remove('hidden');
            btnCancel.classList.remove('hidden');
            btnNext.innerText = "Kirim Pengajuan Sekarang";
            btnNext.disabled = false;
        } else if (currentModalStep === 4) {
            btnPrev.classList.add('hidden');
            btnCancel.classList.add('hidden');
            btnNext.innerText = "Lihat Detail Pengajuan";
            btnNext.disabled = false;
        }
    }

    function submitForm() {
        const btnNext = document.getElementById('modal-btn-next');
        const originalText = btnNext.innerText;
        btnNext.innerText = "Mengirim Berkas...";
        btnNext.disabled = true;

        const selectedType = document.querySelector('input[name="modal_letter_type"]:checked')?.value || 'Surat Keterangan Domisili';
        const isKtp = selectedType.toLowerCase().includes('ktp');

        const formData = new FormData();
        formData.append('letter_type', selectedType);
        formData.append('is_for_self', currentBiodataMode === 'profile' ? '1' : '0');
        if (isKtp) {
            const ktpTypeVal = document.querySelector('input[name="ktp_type"]:checked')?.value || 'baru';
            formData.append('ktp_type', ktpTypeVal);
            formData.append('no_kk', document.getElementById('form-no-kk')?.value.trim() || '');
        }
        formData.append('nik', document.getElementById('form-nik').value);
        formData.append('name', document.getElementById('form-nama').value);
        formData.append('gender', document.querySelector('input[name="gender"]:checked')?.value || 'laki-laki');
        formData.append('birth_place_date', document.getElementById('form-ttl')?.value.trim() || '');
        formData.append('agama', document.getElementById('form-agama')?.value || 'Islam');
        formData.append('warga_negara', document.getElementById('form-kewarganegaraan')?.value || 'WNI');
        formData.append('whatsapp', document.getElementById('form-wa').value);
        formData.append('alamat', document.getElementById('form-alamat')?.value.trim() || '');
        formData.append('purpose', document.getElementById('form-keperluan').value);

        // Domisili fields
        const isDomisili = selectedType.toLowerCase().includes('domisili');
        if (isDomisili) {
            formData.append('alamat_ktp', document.getElementById('form-alamat-ktp')?.value.trim() || '');
            formData.append('alamat_domisili', document.getElementById('form-alamat-domisili')?.value.trim() || '');
        }

        // SKU fields
        const isSku = selectedType.toLowerCase().includes('usaha') || selectedType.toLowerCase().includes('sku');
        if (isSku) {
            formData.append('jenis_usaha',  document.getElementById('form-jenis-usaha')?.value.trim()  || '');
            formData.append('berdiri_sejak', document.getElementById('form-berdiri-sejak')?.value.trim() || '');
            formData.append('lokasi_usaha',  document.getElementById('form-lokasi-usaha')?.value.trim()  || '');
        }

        // Dokumen KK
        const useSavedKK = document.getElementById('use-saved-kk');
        if (useSavedKK && useSavedKK.checked) {
            formData.append('use_saved_kk', '1');
        } else if (uploadedFiles.kk) {
            formData.append('kk_file', uploadedFiles.kk);
        }

        // Dokumen KTP
        const useSavedKTP = document.getElementById('use-saved-ktp');
        if (useSavedKTP && useSavedKTP.checked) {
            formData.append('use_saved_ktp', '1');
        } else if (uploadedFiles.ktp) {
            formData.append('ktp_file', uploadedFiles.ktp);
        }

         // Dokumen Pengantar
         const useSavedPengantar = document.getElementById('use-saved-pengantar');
         if (useSavedPengantar && useSavedPengantar.checked) {
             formData.append('use_saved_pengantar', '1');
         } else if (uploadedFiles.pengantar) {
             formData.append('pengantar_file', uploadedFiles.pengantar);
         }

         // Foto Usaha (untuk SKU)
         if (isSku && uploadedFiles['foto-usaha']) {
             formData.append('foto_usaha', uploadedFiles['foto-usaha']);
         }

         const csrfToken = '{{ csrf_token() }}';

        fetch('{{ route("citizen.submissions.store") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
            body: formData,
        })
        .then(async response => {
            const data = await response.json();
            if (!response.ok) {
                let errorMsg = data.message || 'Gagal menyimpan pengajuan.';
                if (data.errors) {
                    const detailedErrors = Object.values(data.errors).flat().join('\n');
                    errorMsg += '\n' + detailedErrors;
                }
                throw new Error(errorMsg);
            }
            return data;
        })
        .then(data => {
            if (data.success) {
                document.getElementById('receipt-id').innerText = data.registration_id;
                document.getElementById('receipt-name').innerText = document.getElementById('form-nama').value;
                document.getElementById('receipt-type').innerText = document.querySelector('input[name="modal_letter_type"]:checked')?.value || 'Surat Permohonan';
                submittedDetailUrl = data.redirect;

                currentModalStep = 4;
                updateModalUI();
            }
        })
        .catch(error => {
            alert(error.message || 'Terjadi kesalahan saat mengirim pengajuan.');
            btnNext.innerText = originalText;
            btnNext.disabled = false;
        });
    }
</script>
