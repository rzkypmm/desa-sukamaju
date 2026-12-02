@extends('layouts.admin')

@section('title', 'Live Chat & Antrean Loket - Pemdes Sukamaju')
@section('page_title', 'Konsol Live Chat & Antrean Pelayanan')

@section('content')
<div class="h-[calc(100vh-125px)] flex flex-col space-y-3 sm:space-y-4">

    <!-- Top Alert / Header Strip -->
    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-xs px-4 sm:px-5 py-3 sm:py-3.5 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2 sm:gap-3 shrink-0 transition-colors">
        <div class="flex items-center gap-2 sm:gap-3 min-w-0">
            <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-emerald-800 text-amber-300 flex items-center justify-center font-bold text-base sm:text-lg shadow-xs shrink-0">
                <i class="fa-solid fa-headset"></i>
            </div>
            <div class="min-w-0">
                <h3 class="font-extrabold text-xs sm:text-sm text-slate-900 dark:text-white leading-tight flex flex-wrap items-center gap-1.5 sm:gap-2">
                    <span class="truncate">Meja Pelayanan Chat</span>
                    <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-emerald-100 dark:bg-emerald-950/80 text-emerald-800 dark:text-emerald-300 text-[9px] sm:text-[10px] font-bold border border-emerald-200 dark:border-emerald-800/70 shrink-0">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600 dark:bg-emerald-400 animate-ping"></span>
                        <span class="hidden sm:inline">Operator Online:</span> {{ $operatorName }}
                    </span>
                </h3>
                <p class="text-[10px] sm:text-xs text-slate-400 dark:text-slate-400 mt-0.5 hidden sm:block">Sistem data tiket chat per hari masuk secara real-time dari warga.</p>
            </div>
        </div>

        <div class="flex items-center gap-2 sm:gap-2.5 shrink-0 flex-wrap">
            <!-- Shift Status Indicator & Action Toggle -->
            <div id="shift-controls-wrapper" class="flex items-center gap-2">
                <div id="shift-badge-online" class="{{ $setting->is_livechat_active ? '' : 'hidden' }} inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-50 dark:bg-emerald-950/80 text-emerald-800 dark:text-emerald-300 text-xs font-extrabold border border-emerald-300 dark:border-emerald-700/80 shadow-2xs">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span>On Shift (Loket Buka)</span>
                </div>
                <div id="shift-badge-offline" class="{{ !$setting->is_livechat_active ? '' : 'hidden' }} inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-rose-50 dark:bg-rose-950/80 text-rose-800 dark:text-rose-300 text-xs font-extrabold border border-rose-300 dark:border-rose-700/80 shadow-2xs">
                    <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                    <span>Off Shift (Loket Tutup)</span>
                </div>

                <button type="button" id="btn-toggle-shift" onclick="confirmToggleShift()"
                        class="px-3 py-1.5 rounded-xl font-extrabold text-xs transition flex items-center gap-1.5 shadow-2xs border {{ $setting->is_livechat_active ? 'bg-rose-50 hover:bg-rose-100 text-rose-700 border-rose-200 dark:bg-rose-950/40 dark:text-rose-300 dark:border-rose-800' : 'bg-emerald-600 hover:bg-emerald-700 text-white border-emerald-600' }}">
                    <i id="btn-toggle-shift-icon" class="fa-solid {{ $setting->is_livechat_active ? 'fa-power-off text-rose-500' : 'fa-play' }}"></i>
                    <span id="btn-toggle-shift-text">{{ $setting->is_livechat_active ? 'Matikan Shift' : 'Mulai Shift' }}</span>
                </button>

                <button type="button" onclick="openShiftSettingsModal()"
                        class="p-2 bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 font-bold rounded-xl transition border border-slate-200 dark:border-slate-700 text-xs" title="Pengaturan Pesan Tutup & Jam Shift">
                    <i class="fa-solid fa-gear"></i>
                </button>
            </div>

            <button onclick="refreshData()" class="px-2.5 sm:px-3 py-1.5 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 font-bold text-[10px] sm:text-xs rounded-xl transition flex items-center gap-1.5 border border-slate-200 dark:border-slate-700">
                <i class="fa-solid fa-arrows-rotate text-[11px]" id="refresh-icon"></i>
                <span class="hidden sm:inline">Segarkan</span>
            </button>
        </div>
    </div>

    <!-- Main Workspace (Split 2 Columns) -->
    <div class="flex-1 grid grid-cols-1 lg:grid-cols-12 gap-3 sm:gap-4 min-h-0">

        <!-- Left Column: Antrean & Daftar Percakapan (4 cols) -->
        <div id="livechat-list-panel" class="lg:col-span-5 xl:col-span-4 bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm flex flex-col min-h-0 overflow-hidden transition-colors">
            
            <!-- Navigation Tabs -->
            <div class="p-3 bg-slate-50 dark:bg-slate-950/80 border-b border-slate-200 dark:border-slate-800 grid grid-cols-3 gap-1 text-xs font-bold">
                <button onclick="switchTab('queued')" id="tab-btn-queued" class="py-2 px-1 rounded-xl text-center transition bg-white dark:bg-slate-800 text-emerald-800 dark:text-emerald-300 shadow-xs border border-slate-200 dark:border-slate-700 flex items-center justify-center gap-1.5 font-bold">
                    <span>Antrean</span>
                    <span id="badge-queued-count" class="px-1.5 py-0.2 bg-amber-500 text-white rounded-full text-[10px] font-extrabold">{{ count($initialQueued) }}</span>
                </button>
                <button onclick="switchTab('active')" id="tab-btn-active" class="py-2 px-1 rounded-xl text-center transition text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center justify-center gap-1.5 font-semibold">
                    <span>Aktif</span>
                    <span id="badge-active-count" class="px-1.5 py-0.2 bg-emerald-700 text-white rounded-full text-[10px] font-extrabold">{{ count($initialActive) }}</span>
                </button>
                <button onclick="switchTab('closed')" id="tab-btn-closed" class="py-2 px-1 rounded-xl text-center transition text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center justify-center gap-1.5 font-semibold">
                    <span>Riwayat</span>
                </button>
            </div>

            <!-- History Filter & Sort Toolbar (Only visible on Riwayat tab) -->
            <div id="history-filter-toolbar" class="hidden p-2.5 bg-slate-50 dark:bg-slate-950/70 border-b border-slate-200 dark:border-slate-800 space-y-2">
                <div class="flex items-center gap-2">
                    <div class="relative flex-1">
                        <i class="fa-solid fa-magnifying-glass absolute left-2.5 top-1/2 -translate-y-1/2 text-slate-400 text-[10px]"></i>
                        <input type="text" id="history-search-input" oninput="renderList()" placeholder="Cari nama / tiket..."
                               class="w-full pl-7 pr-2.5 py-1.5 rounded-lg border border-slate-200 dark:border-slate-700 text-xs bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100 placeholder:text-slate-400 focus:ring-1 focus:ring-emerald-600 focus:outline-none">
                    </div>
                    <button type="button" onclick="resetHistoryFilters()" title="Reset Filter"
                            class="p-1.5 text-slate-500 hover:text-rose-600 dark:text-slate-400 dark:hover:text-rose-400 bg-white dark:bg-slate-900 rounded-lg border border-slate-200 dark:border-slate-700 text-xs hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                        <i class="fa-solid fa-rotate-left"></i>
                    </button>
                </div>
                <div class="grid grid-cols-2 gap-2 text-xs">
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">Filter Tanggal</label>
                        <input type="date" id="history-date-filter" onchange="renderList()"
                               class="w-full px-2 py-1 rounded-lg border border-slate-200 dark:border-slate-700 text-xs bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-200 focus:ring-1 focus:ring-emerald-600 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">Urutan Waktu</label>
                        <select id="history-sort-order" onchange="renderList()"
                                class="w-full px-2 py-1 rounded-lg border border-slate-200 dark:border-slate-700 text-xs bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-200 focus:ring-1 focus:ring-emerald-600 focus:outline-none">
                            <option value="desc">Terbaru &darr;</option>
                            <option value="asc">Terlama &uarr;</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- List Container (Scrollable) -->
            <div class="flex-1 overflow-y-auto p-3 space-y-2.5" id="sessions-list-container">
                <!-- Dynamically populated via JavaScript -->
                <div class="text-center py-12 text-slate-400 text-xs">Memuat data tiket...</div>
            </div>

        </div>

        <!-- Right Column: Chat Panel (8 cols) -->
        <div id="livechat-chat-panel" class="hidden lg:flex lg:col-span-7 xl:col-span-8 bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm flex-col min-h-0 overflow-hidden transition-colors">
            
            <!-- Empty State (When no chat is selected) -->
            <div id="chat-empty-state" class="flex-1 flex flex-col items-center justify-center p-8 text-center">
                <div class="w-16 h-16 rounded-3xl bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-400 flex items-center justify-center text-2xl mb-3 border border-emerald-200 dark:border-emerald-800/60 shadow-xs">
                    <i class="fa-solid fa-headset"></i>
                </div>
                <h4 class="font-extrabold text-slate-800 dark:text-white text-sm">Belum Ada Obrolan Dipilih</h4>
                <p class="text-xs text-slate-400 dark:text-slate-400 max-w-sm mt-1 leading-relaxed">
                    Pilih salah satu tiket di sebelah kiri untuk melayani antrean aktif atau melihat riwayat obrolan yang sudah selesai.
                </p>
            </div>

            <!-- Active / History Chat Workspace (Hidden initially) -->
            <div id="chat-active-workspace" class="hidden flex-1 flex flex-col min-h-0">
                
                <!-- Chat Room Header -->
                <div class="px-3 sm:px-5 py-3 sm:py-3.5 bg-slate-50 dark:bg-slate-900/90 border-b border-slate-200 dark:border-slate-800 flex justify-between items-center shrink-0">
                    <div class="flex items-center gap-2 sm:gap-3 min-w-0">
                        <button onclick="mobileBackToList()" class="lg:hidden w-8 h-8 rounded-xl bg-slate-200 dark:bg-slate-800 text-slate-600 dark:text-slate-300 flex items-center justify-center shrink-0" title="Kembali ke daftar">
                            <i class="fa-solid fa-arrow-left text-xs"></i>
                        </button>
                        <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-2xl bg-emerald-800 text-white font-black text-xs sm:text-sm flex items-center justify-center shrink-0 shadow-xs" id="chat-citizen-avatar">
                            WG
                        </div>
                        <div class="min-w-0">
                            <div class="flex items-center gap-1.5 sm:gap-2 flex-wrap">
                                <h4 class="font-extrabold text-xs sm:text-sm text-slate-900 dark:text-white truncate max-w-[120px] sm:max-w-none" id="chat-citizen-name">Nama Warga</h4>
                                <span class="bg-amber-100 dark:bg-amber-950/80 text-amber-800 dark:text-amber-300 text-[8px] sm:text-[10px] font-extrabold px-1.5 sm:px-2.5 py-0.5 rounded-full border border-amber-200 dark:border-amber-800/70 font-mono tracking-tight hidden sm:inline" id="chat-queue-code">SEP-16092026-01</span>
                            </div>
                            <div class="flex items-center gap-2 sm:gap-3 text-[10px] sm:text-[11px] text-slate-400 dark:text-slate-400 mt-0.5">
                                <span id="chat-citizen-wa" class="hidden sm:inline"><i class="fa-brands fa-whatsapp text-emerald-600 mr-1"></i>0812...</span>
                                <span id="chat-citizen-nik" class="hidden sm:inline"><i class="fa-solid fa-id-card text-slate-400 mr-1"></i>3201...</span>
                                <span class="text-emerald-700 dark:text-emerald-400 font-semibold truncate" id="chat-purpose-label">Keperluan...</span>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 shrink-0" id="chat-header-actions">
                        <button onclick="resolveCurrentChat()" class="px-2.5 sm:px-3.5 py-1.5 sm:py-2 bg-rose-50 hover:bg-rose-100 text-rose-700 dark:bg-rose-950/50 dark:hover:bg-rose-900/70 dark:text-rose-300 font-bold text-[10px] sm:text-xs rounded-xl border border-rose-200 dark:border-rose-800/70 transition flex items-center gap-1 sm:gap-1.5 active:scale-95 shadow-xs" title="Selesaikan dan tutup sesi obrolan">
                            <i class="fa-solid fa-circle-check text-rose-600 dark:text-rose-400"></i>
                            <span class="hidden sm:inline">Selesaikan Pelayanan</span>
                        </button>
                    </div>
                </div>

                <!-- Messages Container -->
                <div class="flex-1 overflow-y-auto p-4 space-y-3 bg-slate-100/60 dark:bg-[#070b14] transition-colors" id="chat-messages-container">
                    <!-- Populated via JS -->
                </div>

                <!-- Quick Replies Helper Bar (Visible only when chat is ACTIVE) -->
                <div id="chat-quick-replies-bar" class="px-3 sm:px-4 py-1.5 sm:py-2 bg-white dark:bg-slate-900 border-t border-slate-100 dark:border-slate-800 flex items-center gap-1.5 sm:gap-2 overflow-x-auto text-[10px] sm:text-[11px]">
                    <span class="text-slate-400 dark:text-slate-500 font-bold shrink-0 text-[9px] sm:text-[10px] uppercase tracking-wider hidden sm:inline">Template:</span>
                    <button onclick="fillQuickText('Halo, selamat datang. Ada yang bisa kami bantu?')" class="px-2.5 py-1 bg-slate-100 dark:bg-slate-800 hover:bg-emerald-50 dark:hover:bg-emerald-950/60 text-slate-600 dark:text-slate-300 hover:text-emerald-800 dark:hover:text-emerald-300 border border-slate-200 dark:border-slate-700 rounded-lg whitespace-nowrap transition">
                        <i class="fa-solid fa-hand-wave mr-0.5"></i> Salam Awal
                    </button>
                    <button onclick="fillQuickText('Silakan bawa dokumen asli (KTP & KK) ke loket kantor desa pada jam 08.00–15.00 WIB.')" class="px-2.5 py-1 bg-slate-100 dark:bg-slate-800 hover:bg-emerald-50 dark:hover:bg-emerald-950/60 text-slate-600 dark:text-slate-300 hover:text-emerald-800 dark:hover:text-emerald-300 border border-slate-200 dark:border-slate-700 rounded-lg whitespace-nowrap transition">
                        <i class="fa-solid fa-building mr-0.5"></i> Bawa Berkas ke Loket
                    </button>
                    <button onclick="fillQuickText('Berkas permohonan Anda telah kami periksa dan siap kami proses.')" class="px-2.5 py-1 bg-slate-100 dark:bg-slate-800 hover:bg-emerald-50 dark:hover:bg-emerald-950/60 text-slate-600 dark:text-slate-300 hover:text-emerald-800 dark:hover:text-emerald-300 border border-slate-200 dark:border-slate-700 rounded-lg whitespace-nowrap transition">
                        <i class="fa-solid fa-circle-check text-emerald-500 mr-1"></i>Berkas Lengkap
                    </button>
                    <button onclick="fillQuickText('Sama-sama, senang dapat melayani Anda. Sehat selalu!')" class="px-2.5 py-1 bg-slate-100 dark:bg-slate-800 hover:bg-emerald-50 dark:hover:bg-emerald-950/60 text-slate-600 dark:text-slate-300 hover:text-emerald-800 dark:hover:text-emerald-300 border border-slate-200 dark:border-slate-700 rounded-lg whitespace-nowrap transition">
                        <i class="fa-solid fa-hands-praying mr-0.5"></i> Salam Penutup
                    </button>
                </div>

                <!-- Input Box (Visible only when chat is ACTIVE) -->
                <div id="chat-active-input-bar" class="p-3 bg-white dark:bg-slate-900 border-t border-slate-200 dark:border-slate-800 flex items-center gap-2 shrink-0">
                    <input type="text" id="chat-operator-input" placeholder="Ketik pesan balasan untuk warga... (Enter untuk kirim)"
                           class="flex-1 px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-xs font-medium focus:ring-2 focus:ring-emerald-600 focus:outline-none bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-100 placeholder:text-slate-400 dark:placeholder:text-slate-500"
                           onkeydown="if(event.key === 'Enter') sendOperatorMessage()">
                    <button onclick="sendOperatorMessage()" class="px-4 py-2.5 bg-emerald-800 hover:bg-emerald-900 dark:bg-emerald-600 dark:hover:bg-emerald-700 active:scale-95 text-white font-bold text-xs rounded-xl shadow transition flex items-center gap-1.5 shrink-0">
                        <i class="fa-solid fa-paper-plane text-amber-300"></i>
                        <span>Kirim</span>
                    </button>
                </div>

                <!-- Closed Notice Bar (Visible when viewing ARCHIVED/CLOSED session) -->
                <div id="chat-closed-notice-bar" class="hidden p-3.5 bg-slate-100 dark:bg-slate-950 border-t border-slate-200 dark:border-slate-800 flex items-center justify-center gap-2 text-xs font-semibold text-slate-600 dark:text-slate-400 shrink-0">
                    <i class="fa-solid fa-lock text-amber-500"></i>
                    <span>Sesi pelayanan ini telah selesai dan diarsipkan pada <strong id="chat-closed-time-label" class="text-slate-800 dark:text-slate-200 font-bold">-</strong>.</span>
                </div>

            </div>

        </div>

    </div>

</div>

<!-- Modal Pengaturan Shift & Pesan Tutup Live Chat -->
<div id="shift-settings-modal" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white dark:bg-slate-900 rounded-2xl w-full max-w-lg border border-slate-200 dark:border-slate-800 shadow-2xl flex flex-col overflow-hidden text-xs">
        <div class="px-5 py-4 bg-slate-50 dark:bg-slate-800/80 border-b border-slate-200 dark:border-slate-800 flex justify-between items-center shrink-0">
            <h4 class="font-extrabold text-sm text-slate-900 dark:text-white flex items-center gap-2">
                <i class="fa-solid fa-headset text-emerald-600"></i>
                <span>Pengaturan Shift &amp; Pesan Tutup Loket</span>
            </h4>
            <button onclick="closeShiftSettingsModal()" class="text-slate-400 hover:text-slate-700 dark:hover:text-white font-bold text-lg">&times;</button>
        </div>

        <form onsubmit="saveShiftSettings(event)" class="p-5 space-y-4">
            <div>
                <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1 uppercase tracking-wider text-[10px]">
                    Status Shift Saat Ini
                </label>
                <div class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/50">
                    <input type="checkbox" id="modal-shift-status" class="w-4 h-4 accent-emerald-600 rounded cursor-pointer" {{ $setting->is_livechat_active ? 'checked' : '' }}>
                    <label for="modal-shift-status" class="cursor-pointer select-none">
                        <span class="font-extrabold text-slate-900 dark:text-white text-xs block">Aktifkan Shift Pelayanan Live Chat (On Shift)</span>
                        <span class="text-[10.5px] text-slate-500 dark:text-slate-400 block">Hilangkan centang jika operator off shift atau loket tutup agar warga diberi pemberitahuan di chatbot.</span>
                    </label>
                </div>
            </div>

            <div>
                <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1 uppercase tracking-wider text-[10px]">
                    Jam Kerja Operasional Loket
                </label>
                <input type="text" id="modal-operating-hours" value="{{ $setting->livechat_operating_hours ?? 'Senin - Jumat, 08.00 - 15.00 WIB' }}" placeholder="Contoh: Senin - Jumat, 08.00 - 15.00 WIB"
                       class="w-full px-3.5 py-2 rounded-xl border border-slate-200 dark:border-slate-700 font-semibold text-slate-900 dark:text-white bg-slate-50 dark:bg-slate-800 focus:outline-none focus:ring-1 focus:ring-emerald-600">
                <p class="text-[10px] text-slate-400 mt-1">Ditampilkan pada notifikasi chatbot saat loket sedang tidak melayani.</p>
            </div>

            <div>
                <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1 uppercase tracking-wider text-[10px]">
                    Pesan Pemberitahuan Saat Off Shift / Tutup (Muncul di Chatbot Warga)
                </label>
                <textarea id="modal-offline-message" rows="4" placeholder="Tuliskan pesan notifikasi yang akan dibaca warga di chatbot..."
                          class="w-full px-3.5 py-2 rounded-xl border border-slate-200 dark:border-slate-700 font-medium text-slate-900 dark:text-white bg-slate-50 dark:bg-slate-800 focus:outline-none focus:ring-1 focus:ring-emerald-600 leading-relaxed">{{ $setting->livechat_offline_message }}</textarea>
                <p class="text-[10px] text-slate-400 mt-1">Pesan ini otomatis dikirimkan chatbot jika warga mencoba meminta antrean chat di luar jam shift.</p>
            </div>

            <div class="pt-2 flex justify-end gap-2 border-t border-slate-100 dark:border-slate-800">
                <button type="button" onclick="closeShiftSettingsModal()" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 font-bold rounded-xl transition">
                    Batal
                </button>
                <button type="submit" id="modal-btn-save-shift" class="px-5 py-2 bg-emerald-800 hover:bg-emerald-900 text-white font-bold rounded-xl shadow transition">
                    Simpan Pengaturan Shift
                </button>
            </div>
        </form>
    </div>
</div>

<script>
let isShiftActive = {{ $setting->is_livechat_active ? 'true' : 'false' }};
let livechatOfflineMessage = @json($setting->livechat_offline_message);

function updateShiftUI(active) {
    isShiftActive = !!active;
    const badgeOnline = document.getElementById('shift-badge-online');
    const badgeOffline = document.getElementById('shift-badge-offline');
    const btn = document.getElementById('btn-toggle-shift');
    const btnText = document.getElementById('btn-toggle-shift-text');
    const btnIcon = document.getElementById('btn-toggle-shift-icon');
    const modalCheck = document.getElementById('modal-shift-status');

    if (modalCheck) modalCheck.checked = isShiftActive;

    if (isShiftActive) {
        if (badgeOnline) badgeOnline.classList.remove('hidden');
        if (badgeOffline) badgeOffline.classList.add('hidden');
        if (btn) {
            btn.className = 'px-3 py-1.5 rounded-xl font-extrabold text-xs transition flex items-center gap-1.5 shadow-2xs border bg-rose-50 hover:bg-rose-100 text-rose-700 border-rose-200 dark:bg-rose-950/40 dark:text-rose-300 dark:border-rose-800';
        }
        if (btnText) btnText.innerText = 'Matikan Shift';
        if (btnIcon) btnIcon.className = 'fa-solid fa-power-off text-rose-500';
    } else {
        if (badgeOnline) badgeOnline.classList.add('hidden');
        if (badgeOffline) badgeOffline.classList.remove('hidden');
        if (btn) {
            btn.className = 'px-3 py-1.5 rounded-xl font-extrabold text-xs transition flex items-center gap-1.5 shadow-xs border bg-emerald-600 hover:bg-emerald-700 text-white border-emerald-600';
        }
        if (btnText) btnText.innerText = 'Mulai Shift';
        if (btnIcon) btnIcon.className = 'fa-solid fa-play';
    }
}

function confirmToggleShift() {
    const targetStatus = !isShiftActive;
    const title = targetStatus ? 'Mulai Shift Pelayanan?' : 'Matikan Shift Pelayanan (Off Shift)?';
    const text = targetStatus 
        ? 'Layanan Live Chat akan dibuka kembali. Warga dapat meminta nomor antrean dan berkonsultasi langsung dengan petugas.'
        : 'Layanan Live Chat akan dimatikan. Warga yang membuka chatbot akan diberi notifikasi bahwa loket sedang tutup / off shift dan hadir kembali besok.';
    const confirmBtnText = targetStatus ? 'Ya, Buka Shift' : 'Ya, Matikan Shift';
    const confirmBtnColor = targetStatus ? '#059669' : '#e11d48';

    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: title,
            text: text,
            icon: targetStatus ? 'question' : 'warning',
            showCancelButton: true,
            confirmButtonColor: confirmBtnColor,
            cancelButtonColor: '#64748b',
            confirmButtonText: confirmBtnText,
            cancelButtonText: 'Batal',
            customClass: { popup: 'rounded-2xl dark:bg-slate-900 dark:text-white dark:border dark:border-slate-800' }
        }).then((result) => {
            if (result.isConfirmed) {
                applyShiftToggle(targetStatus);
            }
        });
    } else {
        if (confirm(title + '\n\n' + text)) {
            applyShiftToggle(targetStatus);
        }
    }
}

function applyShiftToggle(targetStatus, offlineMsg = null) {
    const payload = {
        _token: '{{ csrf_token() }}',
        is_active: targetStatus ? 1 : 0
    };
    if (offlineMsg) payload.offline_message = offlineMsg;

    fetch("{{ route('admin.livechat.toggleShift') }}", {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify(payload)
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            updateShiftUI(data.is_active);
            if (data.offline_message) livechatOfflineMessage = data.offline_message;
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: data.is_active ? 'success' : 'info',
                    title: data.is_active ? 'Shift Aktif' : 'Shift Dimatikan',
                    text: data.message,
                    timer: 2000,
                    showConfirmButton: false,
                    customClass: { popup: 'rounded-2xl dark:bg-slate-900 dark:text-white dark:border dark:border-slate-800' }
                });
            }
        }
    })
    .catch(err => {
        console.error('Error toggling shift:', err);
    });
}

function openShiftSettingsModal() {
    document.getElementById('shift-settings-modal').classList.remove('hidden');
}

function closeShiftSettingsModal() {
    document.getElementById('shift-settings-modal').classList.add('hidden');
}

function saveShiftSettings(e) {
    e.preventDefault();
    const isActive = document.getElementById('modal-shift-status').checked;
    const offlineMsg = document.getElementById('modal-offline-message').value.trim();
    const operatingHours = document.getElementById('modal-operating-hours').value.trim();
    const btn = document.getElementById('modal-btn-save-shift');

    btn.disabled = true;
    btn.innerText = 'Menyimpan...';

    applyShiftToggle(isActive, offlineMsg);
    setTimeout(() => {
        btn.disabled = false;
        btn.innerText = 'Simpan Pengaturan Shift';
        closeShiftSettingsModal();
    }, 500);
}
let currentTab = 'queued';
let activeSessionId = null;
let pollTimer = null;
let messagePollTimer = null;
let cachedData = { queued: [], active: [], closed: [] };

document.addEventListener('DOMContentLoaded', function () {
    refreshData();
    // Auto-poll queue every 3.5s
    pollTimer = setInterval(refreshData, 3500);
});

function switchTab(tab) {
    currentTab = tab;
    ['queued', 'active', 'closed'].forEach(t => {
        const btn = document.getElementById('tab-btn-' + t);
        if (t === tab) {
            btn.className = 'py-2 px-1 rounded-xl text-center transition bg-white dark:bg-slate-800 text-emerald-800 dark:text-emerald-300 shadow-xs border border-slate-200 dark:border-slate-700 flex items-center justify-center gap-1.5 font-bold';
        } else {
            btn.className = 'py-2 px-1 rounded-xl text-center transition text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center justify-center gap-1.5 font-semibold';
        }
    });

    const historyToolbar = document.getElementById('history-filter-toolbar');
    if (historyToolbar) {
        if (tab === 'closed') {
            historyToolbar.classList.remove('hidden');
        } else {
            historyToolbar.classList.add('hidden');
        }
    }

    renderList();
}

function resetHistoryFilters() {
    const dateInput = document.getElementById('history-date-filter');
    const searchInput = document.getElementById('history-search-input');
    const sortSelect = document.getElementById('history-sort-order');
    if (dateInput) dateInput.value = '';
    if (searchInput) searchInput.value = '';
    if (sortSelect) sortSelect.value = 'desc';
    renderList();
}

function refreshData() {
    const icon = document.getElementById('refresh-icon');
    if (icon) icon.classList.add('fa-spin');

    fetch("{{ route('admin.livechat.data') }}")
        .then(res => res.json())
        .then(data => {
            cachedData = data;
            if (data.is_livechat_active !== undefined && data.is_livechat_active !== isShiftActive) {
                updateShiftUI(data.is_livechat_active);
            }
            document.getElementById('badge-queued-count').innerText = data.queued_count || '0';
            document.getElementById('badge-active-count').innerText = data.active_count || '0';
            renderList();
            if (activeSessionId) {
                fetchMessages(activeSessionId, false);
            }
        })
        .catch(err => console.error(err))
        .finally(() => {
            if (icon) icon.classList.remove('fa-spin');
        });
}

function renderList() {
    const container = document.getElementById('sessions-list-container');
    let items = [...(cachedData[currentTab] || [])];

    if (currentTab === 'closed') {
        const dateFilter = document.getElementById('history-date-filter')?.value;
        const searchFilter = document.getElementById('history-search-input')?.value.toLowerCase().trim();
        const sortOrder = document.getElementById('history-sort-order')?.value || 'desc';

        if (dateFilter) {
            items = items.filter(item => item.closed_date_raw === dateFilter);
        }

        if (searchFilter) {
            items = items.filter(item => 
                (item.citizen_name && item.citizen_name.toLowerCase().includes(searchFilter)) ||
                (item.queue_code && item.queue_code.toLowerCase().includes(searchFilter)) ||
                (item.citizen_whatsapp && item.citizen_whatsapp.toLowerCase().includes(searchFilter))
            );
        }

        items.sort((a, b) => {
            const timeA = a.closed_timestamp || 0;
            const timeB = b.closed_timestamp || 0;
            return sortOrder === 'asc' ? (timeA - timeB) : (timeB - timeA);
        });
    }

    if (items.length === 0) {
        let emptyMsg = 'Tidak ada antrean menunggu.';
        if (currentTab === 'active') emptyMsg = 'Belum ada sesi obrolan aktif.';
        if (currentTab === 'closed') emptyMsg = 'Tidak ada riwayat pelayanan yang sesuai filter.';
        
        container.innerHTML = `
            <div class="text-center py-12 text-slate-400 dark:text-slate-500 text-xs">
                <i class="fa-solid fa-inbox text-3xl text-slate-300 dark:text-slate-700 mb-2 block"></i>
                <p>${emptyMsg}</p>
            </div>
        `;
        return;
    }

    let html = '';
    items.forEach(item => {
        const isSelected = (activeSessionId === item.id);
        const cardBg = isSelected 
            ? 'border-emerald-600 dark:border-emerald-500 bg-emerald-50/50 dark:bg-emerald-950/40 ring-2 ring-emerald-500/20 shadow-xs' 
            : 'border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-850 hover:border-emerald-400 dark:hover:border-emerald-600 hover:shadow-xs';

        if (currentTab === 'queued') {
            html += `
                <div class="p-3.5 rounded-2xl border transition ${cardBg} space-y-2">
                    <div class="flex items-start justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <span class="px-2 py-0.5 rounded-md bg-amber-100 dark:bg-amber-950/80 text-amber-900 dark:text-amber-300 font-extrabold text-[10px] border border-amber-300 dark:border-amber-700/60 font-mono tracking-tight">${item.queue_code}</span>
                            <h5 class="font-extrabold text-xs text-slate-900 dark:text-white">${item.citizen_name}</h5>
                        </div>
                        <span class="text-[10px] text-slate-400 font-medium">${item.wait_time}</span>
                    </div>
                    <p class="text-xs text-slate-600 dark:text-slate-300 font-medium line-clamp-2 bg-slate-50 dark:bg-slate-900 p-2 rounded-xl border border-slate-100 dark:border-slate-800">
                        <i class="fa-solid fa-quote-left text-slate-300 dark:text-slate-600 text-[10px] mr-1"></i>${item.purpose}
                    </p>
                    <div class="flex items-center justify-between pt-1 text-[11px]">
                        <span class="text-slate-400 text-[10px]"><i class="fa-brands fa-whatsapp text-emerald-600 mr-1"></i>${item.citizen_whatsapp}</span>
                        <button onclick="acceptSession(${item.id})" class="px-3 py-1 bg-emerald-800 hover:bg-emerald-900 dark:bg-emerald-600 dark:hover:bg-emerald-700 active:scale-95 text-white font-bold text-xs rounded-xl shadow-xs transition flex items-center gap-1">
                            <i class="fa-solid fa-hand-holding-hand text-amber-300"></i>
                            <span>Layani Sekarang</span>
                        </button>
                    </div>
                </div>
            `;
        } else if (currentTab === 'active') {
            html += `
                <div onclick="selectChat(${item.id})" class="p-3.5 rounded-2xl border transition cursor-pointer ${cardBg} space-y-1.5">
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            <h5 class="font-extrabold text-xs text-slate-900 dark:text-white">${item.citizen_name}</h5>
                            <span class="text-[10px] font-mono text-slate-400 font-bold">${item.queue_code}</span>
                        </div>
                        <span class="text-[10px] font-mono text-slate-400">${item.last_time || ''}</span>
                    </div>
                    <p class="text-xs text-slate-600 dark:text-slate-300 line-clamp-1">${item.last_message || item.purpose}</p>
                    <div class="text-[10px] text-slate-400 flex items-center justify-between pt-0.5">
                        <span>Petugas: <strong class="text-slate-700 dark:text-slate-200">${item.operator_name || '-'}</strong></span>
                        <span class="text-emerald-700 dark:text-emerald-400 font-bold">Buka Obrolan &rarr;</span>
                    </div>
                </div>
            `;
        } else {
            // RIWAYAT SELESAI (NOW FULLY CLICKABLE & ACCESSIBLE)
            html += `
                <div onclick="selectChat(${item.id})" class="p-3.5 rounded-2xl border transition cursor-pointer ${cardBg} space-y-2">
                    <div class="flex items-start justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <span class="px-2 py-0.5 rounded-md bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 font-extrabold text-[10px] border border-slate-300 dark:border-slate-700 font-mono tracking-tight">${item.queue_code}</span>
                            <h5 class="font-extrabold text-xs text-slate-900 dark:text-white">${item.citizen_name}</h5>
                        </div>
                        <span class="text-[10px] text-slate-400 font-medium">${item.closed_time}</span>
                    </div>
                    <p class="text-xs text-slate-600 dark:text-slate-300 font-medium line-clamp-1 bg-slate-50 dark:bg-slate-900 p-2 rounded-xl border border-slate-100 dark:border-slate-800">
                        <i class="fa-solid fa-comment-dots text-slate-300 dark:text-slate-600 text-[10px] mr-1"></i>${item.last_message || item.purpose}
                    </p>
                    <div class="flex items-center justify-between pt-0.5 text-[10px] text-slate-400">
                        <span>Petugas: <strong class="text-slate-700 dark:text-slate-200">${item.operator_name || '-'}</strong></span>
                        <span class="text-emerald-700 dark:text-emerald-400 font-bold flex items-center gap-1">
                            <span>Buka Riwayat</span>
                            <i class="fa-solid fa-arrow-right text-[10px]"></i>
                        </span>
                    </div>
                </div>
            `;
        }
    });

    container.innerHTML = html;
}

function acceptSession(sessionId) {
    fetch(`/admin/live-chat/${sessionId}/accept`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        }
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            refreshData();
            switchTab('active');
            selectChat(sessionId);
        } else {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'warning',
                    title: 'Perhatian',
                    text: data.message || 'Gagal melayani sesi.',
                    customClass: { popup: 'rounded-2xl dark:bg-slate-900 dark:text-white' }
                });
            } else {
                alert(data.message || 'Gagal melayani sesi.');
            }
        }
    })
    .catch(err => console.error(err));
}

function selectChat(sessionId) {
    activeSessionId = sessionId;
    document.getElementById('chat-empty-state').classList.add('hidden');
    document.getElementById('chat-active-workspace').classList.remove('hidden');
    // Mobile: show chat panel, hide list
    mobileShowChat();
    renderList();
    fetchMessages(sessionId, true);
}

function fetchMessages(sessionId, shouldScrollToBottom) {
    fetch(`/admin/live-chat/${sessionId}/messages`)
        .then(res => res.json())
        .then(data => {
            const sess = data.session;
            document.getElementById('chat-citizen-name').innerText = sess.citizen_name;
            document.getElementById('chat-citizen-avatar').innerText = (sess.citizen_name.substring(0, 2)).toUpperCase();
            document.getElementById('chat-queue-code').innerText = sess.queue_code;
            document.getElementById('chat-citizen-wa').innerHTML = `<i class="fa-brands fa-whatsapp text-emerald-600 mr-1"></i>${sess.citizen_whatsapp || '-'}`;
            document.getElementById('chat-citizen-nik').innerHTML = `<i class="fa-solid fa-id-card text-slate-400 mr-1"></i>${sess.citizen_nik || '-'}`;
            document.getElementById('chat-purpose-label').innerText = sess.purpose || 'Pelayanan Desa';

            // Toggle active vs closed interface controls!
            const actionsContainer = document.getElementById('chat-header-actions');
            const quickBar = document.getElementById('chat-quick-replies-bar');
            const inputBar = document.getElementById('chat-active-input-bar');
            const closedNoticeBar = document.getElementById('chat-closed-notice-bar');

            if (sess.status === 'closed') {
                if (actionsContainer) {
                    actionsContainer.innerHTML = `
                        <span class="px-3.5 py-1.5 rounded-xl bg-slate-200 dark:bg-slate-800 text-slate-700 dark:text-slate-300 font-bold text-xs border border-slate-300 dark:border-slate-700 flex items-center gap-1.5 shadow-xs">
                            <i class="fa-solid fa-box-archive text-amber-500"></i>
                            <span>Selesai / Diarsipkan</span>
                        </span>
                    `;
                }
                if (quickBar) quickBar.classList.add('hidden');
                if (inputBar) inputBar.classList.add('hidden');
                if (closedNoticeBar) {
                    closedNoticeBar.classList.remove('hidden');
                    const closedTimeEl = document.getElementById('chat-closed-time-label');
                    if (closedTimeEl) closedTimeEl.innerText = sess.closed_time || 'Sebelumnya';
                }
            } else if (sess.status === 'queued') {
                if (actionsContainer) {
                    actionsContainer.innerHTML = `
                        <button onclick="acceptSession(${sess.id})" class="px-3.5 py-2 bg-emerald-800 hover:bg-emerald-900 dark:bg-emerald-600 dark:hover:bg-emerald-700 text-white font-bold text-xs rounded-xl transition flex items-center gap-1.5 shadow-xs">
                            <i class="fa-solid fa-hand-holding-hand text-amber-300"></i>
                            <span>Layani Sekarang</span>
                        </button>
                    `;
                }
                if (quickBar) quickBar.classList.add('hidden');
                if (inputBar) inputBar.classList.add('hidden');
                if (closedNoticeBar) closedNoticeBar.classList.add('hidden');
            } else {
                // ACTIVE SESSION
                if (actionsContainer) {
                    actionsContainer.innerHTML = `
                        <button onclick="resolveCurrentChat()" class="px-3.5 py-2 bg-rose-50 hover:bg-rose-100 text-rose-700 dark:bg-rose-950/50 dark:hover:bg-rose-900/70 dark:text-rose-300 font-bold text-xs rounded-xl border border-rose-200 dark:border-rose-800/70 transition flex items-center gap-1.5 active:scale-95 shadow-xs" title="Selesaikan dan tutup sesi obrolan">
                            <i class="fa-solid fa-circle-check text-rose-600 dark:text-rose-400"></i>
                            <span>Selesaikan Pelayanan</span>
                        </button>
                    `;
                }
                if (quickBar) quickBar.classList.remove('hidden');
                if (inputBar) inputBar.classList.remove('hidden');
                if (closedNoticeBar) closedNoticeBar.classList.add('hidden');
            }

            renderMessages(data.messages, shouldScrollToBottom);
        })
        .catch(err => console.error(err));
}

function renderMessages(messages, shouldScroll) {
    const container = document.getElementById('chat-messages-container');
    let html = '';

    messages.forEach(msg => {
        if (msg.sender_type === 'system') {
            html += `
                <div class="flex justify-center my-2">
                    <div class="px-3.5 py-1.5 rounded-full bg-slate-200/80 dark:bg-slate-800 text-slate-600 dark:text-slate-200 text-[10px] font-bold border border-slate-300 dark:border-slate-700 shadow-xs max-w-[85%] text-center">
                        ${msg.message}
                    </div>
                </div>
            `;
        } else if (msg.sender_type === 'operator') {
            html += `
                <div class="flex justify-end gap-2 my-2">
                    <div class="max-w-md bg-emerald-800 dark:bg-emerald-600 text-white rounded-2xl rounded-tr-xs px-4 py-2.5 text-xs shadow-md border border-emerald-700/50 dark:border-emerald-500/30 space-y-0.5">
                        <p class="leading-relaxed font-normal">${msg.message}</p>
                        <span class="block text-[9px] text-emerald-200 dark:text-emerald-100/80 text-right font-mono">${msg.time} · Anda</span>
                    </div>
                </div>
            `;
        } else {
            html += `
                <div class="flex justify-start gap-2.5 my-2">
                    <div class="w-8 h-8 rounded-xl bg-slate-200 dark:bg-emerald-950 text-slate-700 dark:text-emerald-300 font-black text-xs flex items-center justify-center shrink-0 mt-0.5 border border-slate-300 dark:border-emerald-800/80 shadow-xs">
                        WG
                    </div>
                    <div class="max-w-md bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 rounded-2xl rounded-tl-xs px-4 py-2.5 text-xs shadow-xs border border-slate-200 dark:border-slate-700 space-y-0.5">
                        <p class="leading-relaxed font-normal">${msg.message}</p>
                        <span class="block text-[9px] text-slate-400 dark:text-slate-400 text-right font-mono">${msg.time}</span>
                    </div>
                </div>
            `;
        }
    });

    container.innerHTML = html;
    if (shouldScroll) {
        container.scrollTop = container.scrollHeight;
    }
}

function fillQuickText(text) {
    const input = document.getElementById('chat-operator-input');
    if (input) {
        input.value = text;
        input.focus();
    }
}

function sendOperatorMessage() {
    if (!activeSessionId) return;
    const input = document.getElementById('chat-operator-input');
    const text = input.value.trim();
    if (!text) return;

    input.value = '';
    fetch(`/admin/live-chat/${activeSessionId}/send`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify({ message: text })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            fetchMessages(activeSessionId, true);
        } else {
            alert(data.message || 'Gagal mengirim pesan.');
        }
    })
    .catch(err => console.error(err));
}

function resolveCurrentChat() {
    if (!activeSessionId) return;
    const citizenName = document.getElementById('chat-citizen-name')?.innerText || 'Warga';
    const queueCode = document.getElementById('chat-queue-code')?.innerText || '';

    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'Selesaikan Pelayanan?',
            html: `Apakah Anda yakin ingin menyelesaikan sesi pelayanan untuk <strong>${citizenName}</strong> (${queueCode})?<br><span class="text-xs text-slate-400 mt-2 block">Obrolan akan ditutup dan diarsipkan ke tab Riwayat.</span>`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: '<i class="fa-solid fa-circle-check mr-1.5"></i> Ya, Selesaikan',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#059669',
            cancelButtonColor: '#64748b',
            reverseButtons: true,
            customClass: {
                popup: 'rounded-2xl dark:bg-slate-900 dark:text-white dark:border dark:border-slate-800 shadow-2xl',
                title: 'text-base font-extrabold dark:text-white',
                confirmButton: 'rounded-xl font-bold text-xs px-4 py-2.5 shadow',
                cancelButton: 'rounded-xl font-bold text-xs px-4 py-2.5'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                executeResolveChat();
            }
        });
    } else {
        if (confirm(`Apakah Anda yakin ingin menyelesaikan sesi obrolan pelayanan untuk ${citizenName}?`)) {
            executeResolveChat();
        }
    }
}

function executeResolveChat() {
    fetch(`/admin/live-chat/${activeSessionId}/resolve`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        }
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'success',
                    title: 'Pelayanan Selesai',
                    text: 'Sesi obrolan berhasil diselesaikan dan diarsipkan.',
                    timer: 1800,
                    showConfirmButton: false,
                    customClass: { popup: 'rounded-2xl dark:bg-slate-900 dark:text-white dark:border dark:border-slate-800' }
                });
            }
            activeSessionId = null;
            document.getElementById('chat-active-workspace').classList.add('hidden');
            document.getElementById('chat-empty-state').classList.remove('hidden');
            refreshData();
            switchTab('closed');
        } else {
            if (typeof Swal !== 'undefined') {
                Swal.fire('Gagal', data.message || 'Gagal menyelesaikan sesi.', 'error');
            } else {
                alert(data.message || 'Gagal menyelesaikan sesi.');
            }
        }
    })
    .catch(err => {
        console.error(err);
        if (typeof Swal !== 'undefined') {
            Swal.fire('Error', 'Terjadi kesalahan sistem.', 'error');
        }
    });
}

// ========== Mobile panel switching ==========
function isMobileView() {
    return window.innerWidth < 1024; // lg breakpoint
}

function mobileShowChat() {
    if (!isMobileView()) return;
    const listPanel = document.getElementById('livechat-list-panel');
    const chatPanel = document.getElementById('livechat-chat-panel');
    listPanel.classList.add('hidden');
    chatPanel.classList.remove('hidden');
    chatPanel.classList.add('flex');
}

function mobileBackToList() {
    const listPanel = document.getElementById('livechat-list-panel');
    const chatPanel = document.getElementById('livechat-chat-panel');
    listPanel.classList.remove('hidden');
    chatPanel.classList.add('hidden');
    chatPanel.classList.remove('flex');
}

// On resize, reset panels visibility
window.addEventListener('resize', function() {
    const listPanel = document.getElementById('livechat-list-panel');
    const chatPanel = document.getElementById('livechat-chat-panel');
    if (!isMobileView()) {
        listPanel.classList.remove('hidden');
        chatPanel.classList.remove('hidden');
        chatPanel.classList.add('flex');
    }
});
</script>
@endsection
