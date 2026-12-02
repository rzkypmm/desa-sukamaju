{{--
    KOMPONEN CHATBOT PELAYANAN DESA SUKAMAJU (FLOATING BOTTOM-RIGHT ONLY)
    Keyword-Based + Animated FAB Floating + Notification Prompt + Quick Reply Chips
--}}

@php
    $chatbotSetting = \App\Models\ChatbotSetting::getSettings();

    if (!$chatbotSetting || !$chatbotSetting->is_active) {
        return;
    }

    $chatbotFaqs = \App\Models\ChatbotFaq::where('is_active', true)->orderBy('order_num', 'asc')->get();

    $quickChips = $chatbotFaqs->where('is_quick_chip', true);

    $kbJson = $chatbotFaqs->map(function($f) {
        return [
            'label' => $f->question_label,
            'keys'  => $f->keywords_array,
            'reply' => $f->reply,
        ];
    })->values();
@endphp

<style>
    /* === FAB Button: selalu fixed di pojok kanan bawah === */
    #chatbot-fab {
        position: fixed !important;
        bottom: 24px !important;
        right: 24px !important;
        z-index: 99999 !important;
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #065f46, #047857);
        border: 2.5px solid #064e3b;
        border-radius: 20px;
        color: #fbbf24;
        cursor: pointer;
        display: flex !important;
        align-items: center;
        justify-content: center;
        box-shadow: 0 10px 30px rgba(6,95,70,0.5), 0 4px 12px rgba(0,0,0,0.25);
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        font-family: 'Plus Jakarta Sans', sans-serif;
        /* Awalnya tersembunyi — akan muncul via JS setelah 3.5 detik */
        opacity: 0;
        transform: scale(0);
        pointer-events: none;
    }
    /* Animasi bounce saat FAB pertama kali muncul */
    @keyframes cbFabEntrance {
        0%   { opacity: 0; transform: scale(0) rotate(-15deg); }
        60%  { opacity: 1; transform: scale(1.18) rotate(6deg); }
        80%  { transform: scale(0.92) rotate(-3deg); }
        100% { opacity: 1; transform: scale(1) rotate(0deg); }
    }
    #chatbot-fab.cb-fab-visible {
        opacity: 1;
        transform: scale(1);
        pointer-events: auto;
        animation: cbFabEntrance 0.65s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
    }
    #chatbot-fab:hover { 
        background: linear-gradient(135deg, #064e3b, #065f46); 
        transform: translateY(-4px) scale(1.05); 
        box-shadow: 0 14px 36px rgba(6,95,70,0.65); 
    }
    #chatbot-fab:active { transform: scale(0.94); }

    /* Pulse animation glow behind FAB */
    .cb-fab-pulse {
        position: absolute;
        inset: -4px;
        border-radius: 22px;
        background: rgba(16, 185, 129, 0.4);
        animation: cbPulseGlow 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        z-index: -1;
    }
    @keyframes cbPulseGlow {
        0%, 100% { transform: scale(1); opacity: 0.7; }
        50% { transform: scale(1.18); opacity: 0; }
    }

    /* Notif dot di FAB */
    #cb-notif-dot {
        position: absolute;
        top: -5px;
        right: -5px;
        width: 20px;
        height: 20px;
        background: #f59e0b;
        border-radius: 50%;
        border: 2px solid #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 10px;
        font-weight: 900;
        color: #1c1917;
        box-shadow: 0 2px 6px rgba(0,0,0,0.2);
    }

    /* Floating Toast Bubble */
    #cb-floating-prompt {
        position: fixed !important;
        bottom: 28px !important;
        right: 94px !important;
        z-index: 100000 !important;
        background: #022c22;
        color: #ffffff;
        border: 1px solid #059669;
        border-radius: 16px;
        padding: 10px 14px;
        font-size: 12px;
        font-weight: 600;
        box-shadow: 0 12px 36px rgba(0,0,0,0.35);
        display: none;
        align-items: center;
        gap: 8px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        animation: cbFloatPrompt 3s ease-in-out infinite alternate;
        max-width: calc(100vw - 110px);
    }
    @media (max-width: 480px) {
        #cb-floating-prompt {
            bottom: 24px !important;
            right: 84px !important;
            padding: 8px 10px;
            font-size: 11px;
            gap: 6px;
        }
        #cb-floating-prompt span:first-child { display: none; }
        #chatbot-fab {
            bottom: 16px !important;
            right: 16px !important;
            width: 52px;
            height: 52px;
            border-radius: 16px;
        }
        #chatbot-window {
            top: 0 !important;
            left: 0 !important;
            right: 0 !important;
            bottom: 0 !important;
            width: 100% !important;
            max-width: 100% !important;
            height: 100% !important;
            max-height: 100% !important;
            border-radius: 0 !important;
            border: none !important;
        }
        #chatbot-window #cb-header {
            padding: 14px 16px;
            border-radius: 0;
        }
        #cb-messages {
            min-height: 0 !important;
            max-height: none !important;
            flex: 1 !important;
        }
        #cb-chips {
            max-height: 70px;
            padding: 8px 10px;
        }
        .cb-chip {
            font-size: 10px;
            padding: 5px 10px;
        }
        #cb-input-area {
            padding: 10px 12px;
        }
        #cb-input {
            font-size: 14px;
            padding: 10px 12px;
        }
        #cb-cs-overlay {
            border-radius: 0 !important;
        }
    }
    @media (max-width: 640px) and (min-width: 481px) {
        #chatbot-window {
            right: 8px !important;
            left: 8px !important;
            bottom: 80px !important;
            width: auto !important;
            max-width: none !important;
            max-height: calc(100vh - 100px);
        }
        #cb-messages {
            max-height: none !important;
            flex: 1 !important;
        }
        #chatbot-fab {
            bottom: 16px !important;
            right: 16px !important;
        }
    }
    @keyframes cbFloatPrompt {
        0% { transform: translateY(0); }
        100% { transform: translateY(-5px); }
    }

    /* === Chat Window: fixed, tepat di atas FAB === */
    #chatbot-window {
        position: fixed !important;
        bottom: 96px !important;
        right: 24px !important;
        z-index: 99998 !important;
        width: 380px;
        max-width: calc(100vw - 32px);
        border-radius: 24px;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        box-shadow: 0 24px 70px -10px rgba(0,0,0,0.25), 0 8px 24px rgba(0,0,0,0.1);
        display: flex;
        flex-direction: column;
        overflow: hidden;
        max-height: 550px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        transform-origin: bottom right;
    }

    /* HIDDEN state */
    #chatbot-window.cb-hidden {
        display: none !important;
        opacity: 0;
        transform: scale(0.9) translateY(20px);
        pointer-events: none;
    }

    /* Header */
    #cb-header {
        background: linear-gradient(135deg, #064e3b, #065f46);
        padding: 16px 18px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-shrink: 0;
        border-bottom: 1px solid #047857;
    }

    /* Messages area */
    #cb-messages {
        flex: 1;
        overflow-y: auto;
        padding: 16px;
        background: #f8fafc;
        display: flex;
        flex-direction: column;
        gap: 12px;
        min-height: 230px;
        max-height: 280px;
        scroll-behavior: smooth;
    }
    #cb-messages::-webkit-scrollbar { width: 4px; }
    #cb-messages::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }

    /* Quick chips */
    #cb-chips {
        padding: 10px 12px;
        background: #ffffff;
        border-top: 1px solid #f1f5f9;
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        flex-shrink: 0;
        max-height: 90px;
        overflow-y: auto;
    }
    .cb-chip {
        padding: 6px 12px;
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        color: #166534;
        cursor: pointer;
        transition: all 0.15s;
        white-space: nowrap;
        font-family: inherit;
    }
    .cb-chip:hover { background: #dcfce7; border-color: #6ee7b7; color: #065f46; transform: translateY(-1px); }

    /* Input area */
    #cb-input-area {
        display: flex;
        gap: 8px;
        padding: 12px 14px;
        background: #ffffff;
        border-top: 1px solid #e2e8f0;
        flex-shrink: 0;
    }
    #cb-input {
        flex: 1;
        padding: 10px 14px;
        background: #f8fafc;
        border: 1.5px solid #cbd5e1;
        border-radius: 14px;
        font-size: 12px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        color: #0f172a;
        outline: none;
        transition: border-color 0.15s, background-color 0.15s;
    }
    #cb-input::placeholder { color: #94a3b8; }
    #cb-input:focus { border-color: #10b981; background: #ffffff; }
    #cb-send-btn {
        width: 42px;
        height: 42px;
        background: #065f46;
        border: none;
        border-radius: 14px;
        color: #ffffff;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background 0.15s, transform 0.1s;
        flex-shrink: 0;
    }
    #cb-send-btn:hover { background: #064e3b; }
    #cb-send-btn:active { transform: scale(0.93); }

    /* Bubbles */
    .cb-bubble-bot { display: flex; align-items: flex-end; gap: 8px; max-width: 92%; }
    .cb-bubble-bot .cb-avatar {
        width: 30px; height: 30px; border-radius: 10px;
        background: #d1fae5; color: #065f46;
        display: flex; align-items: center; justify-content: center;
        font-size: 10px; font-weight: 900; flex-shrink: 0;
        border: 1px solid #a7f3d0;
    }
    .cb-bubble-bot .cb-text {
        background: #ffffff; border: 1px solid #e2e8f0;
        border-radius: 18px 18px 18px 4px;
        padding: 11px 14px; font-size: 12px; color: #1e293b;
        line-height: 1.65; box-shadow: 0 2px 6px rgba(0,0,0,0.04);
    }
    .cb-bubble-user { display: flex; justify-content: flex-end; max-width: 100%; }
    .cb-bubble-user .cb-text {
        background: #065f46; color: #ffffff;
        border-radius: 18px 18px 4px 18px;
        padding: 11px 14px; font-size: 12px; font-weight: 600;
        line-height: 1.5; max-width: 85%;
    }

    /* Typing indicator */
    .cb-typing span {
        display: inline-block; width: 6px; height: 6px;
        background: #94a3b8; border-radius: 50%;
        animation: cbBounce 1.2s infinite;
    }
    .cb-typing span:nth-child(2) { animation-delay: 0.2s; }
    .cb-typing span:nth-child(3) { animation-delay: 0.4s; }
    @keyframes cbBounce {
        0%, 80%, 100% { transform: translateY(0); opacity: 0.4; }
        40% { transform: translateY(-5px); opacity: 1; }
    }
    @keyframes cbDot {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.3; }
    }

    /* === DARK MODE STYLES FOR CITIZEN CHATBOT === */
    html.dark #chatbot-window {
        background: #0f172a !important;
        border: 1px solid #1e293b !important;
        box-shadow: 0 25px 65px -12px rgba(0, 0, 0, 0.7), 0 0 0 1px rgba(16, 185, 129, 0.25) !important;
    }
    html.dark #cb-header {
        background: linear-gradient(135deg, #022c22, #064e3b) !important;
        border-bottom: 1px solid #065f46 !important;
    }
    html.dark #cb-messages {
        background: #070b14 !important;
    }
    html.dark #cb-messages::-webkit-scrollbar-thumb {
        background: #334155 !important;
    }
    html.dark .cb-bubble-bot .cb-text {
        background: #1e293b !important;
        border: 1px solid #334155 !important;
        color: #f1f5f9 !important;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.35) !important;
    }
    html.dark .cb-bubble-bot .cb-avatar {
        background: #064e3b !important;
        color: #34d399 !important;
        border: 1px solid #059669 !important;
    }
    html.dark .cb-bubble-user .cb-text {
        background: #059669 !important;
        color: #ffffff !important;
        box-shadow: 0 2px 8px rgba(5, 150, 105, 0.3) !important;
    }
    html.dark #cb-chips {
        background: #0f172a !important;
        border-top: 1px solid #1e293b !important;
    }
    html.dark .cb-chip {
        background: #132420 !important;
        border: 1px solid #1a4d3a !important;
        color: #6ee7b7 !important;
    }
    html.dark .cb-chip:hover {
        background: #065f46 !important;
        border-color: #10b981 !important;
        color: #ffffff !important;
    }
    html.dark #cb-input-area {
        background: #0f172a !important;
        border-top: 1px solid #1e293b !important;
    }
    html.dark #cb-input {
        background: #1e293b !important;
        border: 1.5px solid #334155 !important;
        color: #f8fafc !important;
    }
    html.dark #cb-input::placeholder {
        color: #64748b !important;
    }
    html.dark #cb-input:focus {
        border-color: #10b981 !important;
        background: #0f172a !important;
    }
    html.dark #cb-cs-overlay {
        background: #0f172a !important;
        color: #f8fafc !important;
    }
    html.dark #cb-cs-overlay h4 {
        color: #ffffff !important;
    }
    html.dark #cb-cs-overlay p {
        color: #94a3b8 !important;
    }
    html.dark #cb-cs-overlay input {
        background: #1e293b !important;
        border: 1px solid #334155 !important;
        color: #ffffff !important;
    }
    html.dark #cb-cs-overlay label {
        color: #cbd5e1 !important;
    }
    html.dark #cb-queue-status-card {
        background: #1e293b !important;
        border: 1.5px solid #047857 !important;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.4) !important;
    }
    html.dark #cb-queue-status-card h4 {
        color: #ffffff !important;
    }
    html.dark #cb-queue-status-card p {
        color: #94a3b8 !important;
    }
    html.dark #cb-queue-status-card #cb-queue-pos-label {
        color: #6ee7b7 !important;
    }
    html.dark #cb-queue-status-card button {
        background: #0f172a !important;
        border-color: #334155 !important;
        color: #94a3b8 !important;
    }
    html.dark #cb-floating-prompt {
        background: #0f172a !important;
        border: 1px solid #1e293b !important;
        box-shadow: 0 16px 40px rgba(0, 0, 0, 0.6) !important;
    }
    html.dark .cb-system-pill {
        background: #1e293b !important;
        color: #94a3b8 !important;
        border-color: #334155 !important;
    }
    html.dark .cb-operator-title {
        color: #34d399 !important;
    }
    html.dark .cb-resolved-banner {
        background: #1e293b !important;
        border-color: #334155 !important;
        color: #f8fafc !important;
    }
    html.dark .cb-resolved-banner h5 {
        color: #ffffff !important;
    }
    html.dark .cb-resolved-banner p {
        color: #94a3b8 !important;
    }
</style>

<!-- FLOATING PROMPT BUBBLE -->
<div id="cb-floating-prompt">
    <span style="width:7px;height:7px;border-radius:50%;background:#f59e0b;display:inline-block;"></span>
    <span>{{ $chatbotSetting->floating_prompt ?: 'Halo warga, apakah Anda butuh bantuan?' }}</span>
    <button onclick="cbOpenFromPrompt()" style="background:#f59e0b;color:#1c1917;border:none;padding:3px 8px;border-radius:8px;font-weight:800;cursor:pointer;font-size:11px;">Tanya Chatbot</button>
    <button onclick="document.getElementById('cb-floating-prompt').remove();" style="background:transparent;color:#94a3b8;border:none;cursor:pointer;font-weight:bold;font-size:13px;padding:0 2px;"><i class="fa-solid fa-xmark"></i></button>
</div>

<!-- CHAT WINDOW -->
<div id="chatbot-window" class="cb-hidden">

    <!-- Header -->
    <div id="cb-header">
        <div style="display:flex;align-items:center;gap:12px;">
            <div style="width:36px;height:36px;border-radius:14px;background:#fbbf24;display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow: 0 2px 8px rgba(0,0,0,0.2);" id="cb-header-avatar">
                <svg width="18" height="18" fill="none" stroke="#1c1917" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                </svg>
            </div>
            <div>
                <p id="cb-header-title" style="font-size:13px;font-weight:800;color:#fff;line-height:1.2;">Asisten Pelayanan Sukamaju</p>
                <p id="cb-header-subtitle" style="font-size:10px;color:#6ee7b7;margin-top:2px;display:flex;align-items:center;gap:5px;">
                    <span style="width:7px;height:7px;border-radius:50%;background:#34d399;display:inline-block;animation:cbDot 1.5s infinite;"></span>
                    <span id="cb-header-status-text">Online 24 Jam · Respon Otomatis</span>
                </p>
            </div>
        </div>
        <div style="display:flex;align-items:center;gap:4px;">
            <button id="cb-btn-back-bot" onclick="cbSwitchToBot()" style="display:none;background:rgba(255,255,255,0.18);border:none;cursor:pointer;padding:4px 8px;border-radius:8px;color:#fff;font-size:10px;font-weight:800;transition:background 0.15s;" title="Kembali ke AI Bot"><i class="fa-solid fa-robot"></i> Mode Bot</button>
            <button onclick="cbToggle()" style="background:transparent;border:none;cursor:pointer;padding:6px;color:#6ee7b7;transition:color 0.15s;" onmouseenter="this.style.color='#fff'" onmouseleave="this.style.color='#6ee7b7'" title="Tutup Chat">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>
    </div>

    <!-- Live Chat Queue Request Overlay Form -->
    <div id="cb-cs-overlay" style="position:absolute;top:58px;left:0;right:0;bottom:0;background:#ffffff;z-index:30;padding:16px;overflow-y:auto;display:none;flex-direction:column;justify-content:space-between;font-family:'Plus Jakarta Sans',sans-serif;">
        <div>
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;">
                <div style="display:flex;align-items:center;gap:8px;">
                    <div style="width:32px;height:32px;border-radius:10px;background:#d1fae5;color:#065f46;display:flex;align-items:center;justify-content:center;font-weight:bold;">
                        <i class="fa-solid fa-headset text-sm"></i>
                    </div>
                    <div>
                        <h4 style="font-weight:800;font-size:13px;color:#0f172a;margin:0;">Antrean Petugas Loket</h4>
                        <p style="font-size:10px;color:#64748b;margin:0;">Terhubung langsung dengan staf pelayanan</p>
                    </div>
                </div>
                <button type="button" onclick="cbCloseCsOverlay()" style="background:transparent;border:none;color:#94a3b8;font-size:16px;cursor:pointer;font-weight:bold;"><i class="fa-solid fa-xmark"></i></button>
            </div>

            <!-- Offline Notice Box (tampil jika shift nonaktif) -->
            <div id="cb-cs-offline-box" style="{{ $chatbotSetting->is_livechat_active ? 'display:none;' : 'display:block;' }}margin-bottom:12px;">
                <div style="background:#fff1f2;border:1.5px solid #fecdd3;border-left:4px solid #e11d48;border-radius:12px;padding:14px;color:#9f1239;font-size:11.5px;line-height:1.55;">
                    <div style="font-weight:800;font-size:12.5px;display:flex;align-items:center;gap:6px;margin-bottom:6px;color:#9f1239;">
                        <i class="fa-solid fa-clock-rotate-left text-rose-600"></i>
                        <span>Layanan Loket Sedang Tutup / Off Shift</span>
                    </div>
                    <p id="cb-cs-offline-text" style="margin:0 0 10px 0;color:#881337;">
                        {{ $chatbotSetting->livechat_offline_message }}
                    </p>
                    <div style="background:#ffffff;padding:8px 10px;border-radius:8px;border:1px solid #fde68a;font-size:10.5px;color:#92400e;">
                        <i class="fa-solid fa-business-time mr-1 text-amber-600"></i> Jam Operasional Loket: <strong id="cb-cs-hours-text">{{ $chatbotSetting->livechat_operating_hours ?? 'Senin - Jumat, 08.00 - 15.00 WIB' }}</strong>
                    </div>
                </div>
            </div>

            <!-- Online Info Notice Box (tampil jika shift aktif) -->
            <div id="cb-cs-online-info" style="{{ $chatbotSetting->is_livechat_active ? 'display:block;' : 'display:none;' }}background:#ecfdf5;border:1px solid #a7f3d0;border-radius:12px;padding:10px;font-size:11px;color:#065f46;line-height:1.4;margin-bottom:12px;">
                <i class="fa-solid fa-circle-info mr-1 text-emerald-600"></i>
                Petugas loket sedang bertugas. Sistem akan memberikan <strong>nomor antrean</strong> dan Anda akan dilayani sesuai urutan chat.
            </div>

            <form id="cb-queue-form" onsubmit="cbSubmitCsQueue(event)" style="{{ $chatbotSetting->is_livechat_active ? 'display:flex;' : 'display:none;' }}flex-direction:column;gap:10px;font-size:11px;">
                <div>
                    <label style="display:block;font-weight:700;color:#334155;margin-bottom:3px;text-transform:uppercase;font-size:9px;letter-spacing:0.5px;">Nama Lengkap *</label>
                    <input type="text" id="cb-q-name" required value="{{ session('citizen_name', '') }}" placeholder="Masukkan nama Anda"
                           style="width:100%;box-sizing:border-box;padding:8px 12px;border-radius:10px;border:1px solid #cbd5e1;font-size:11px;font-family:inherit;outline:none;background:#f8fafc;">
                </div>

                <div>
                    <label style="display:block;font-weight:700;color:#334155;margin-bottom:3px;text-transform:uppercase;font-size:9px;letter-spacing:0.5px;">Nomor WhatsApp *</label>
                    <input type="tel" id="cb-q-wa" required value="{{ session('citizen_whatsapp', '') }}" placeholder="Contoh: 08123456789"
                           style="width:100%;box-sizing:border-box;padding:8px 12px;border-radius:10px;border:1px solid #cbd5e1;font-size:11px;font-family:inherit;outline:none;background:#f8fafc;">
                </div>

                <div>
                    <label style="display:block;font-weight:700;color:#334155;margin-bottom:3px;text-transform:uppercase;font-size:9px;letter-spacing:0.5px;">Keperluan / Pertanyaan Singkat</label>
                    <input type="text" id="cb-q-purpose" placeholder="Contoh: Mau tanya syarat hibah tanah waris"
                           style="width:100%;box-sizing:border-box;padding:8px 12px;border-radius:10px;border:1px solid #cbd5e1;font-size:11px;font-family:inherit;outline:none;background:#f8fafc;">
                </div>

                <div style="display:flex;gap:8px;margin-top:10px;">
                    <button type="button" onclick="cbCloseCsOverlay()" style="flex:1;padding:9px;border-radius:10px;border:1px solid #e2e8f0;background:#f1f5f9;color:#475569;font-weight:700;font-size:11px;cursor:pointer;">
                        Batal
                    </button>
                    <button type="submit" id="cb-q-submit-btn" style="flex:2;padding:9px;border-radius:10px;border:none;background:#065f46;color:#ffffff;font-weight:800;font-size:11px;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:6px;">
                        <i class="fa-solid fa-paper-plane text-amber-300"></i>
                        <span>Minta Nomor Antrean</span>
                    </button>
                </div>
            </form>

            <div id="cb-cs-offline-back-btn" style="{{ $chatbotSetting->is_livechat_active ? 'display:none;' : 'display:flex;' }}margin-top:14px;">
                <button type="button" onclick="cbCloseCsOverlay()" style="width:100%;padding:10px;border-radius:10px;border:none;background:#065f46;color:#ffffff;font-weight:800;font-size:11px;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:6px;">
                    <i class="fa-solid fa-robot text-amber-300"></i>
                    <span>Tanyakan Kepada Chatbot AI Saja</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Messages -->
    <div id="cb-messages"></div>

    <!-- Quick Chips (Dynamic from Admin) -->
    <div id="cb-chips">
        <!-- Live CS Prominent Chip -->
        @if($chatbotSetting->is_livechat_active)
        <button id="cb-chip-live-cs" class="cb-chip" style="background:#065f46;color:#fde68a;border-color:#047857;font-weight:800;" onclick="cbOpenCsQueueModal()">
            <i class="fa-solid fa-headset mr-1"></i> Hubungi Petugas Loket (Live CS)
        </button>
        @else
        <button id="cb-chip-live-cs" class="cb-chip" style="background:#334155;color:#f1f5f9;border-color:#475569;font-weight:700;" onclick="cbShowOfflineNotice()">
            <i class="fa-solid fa-clock mr-1 text-amber-300"></i> Petugas Loket (Tutup / Off Shift)
        </button>
        @endif

        @forelse($quickChips as $chip)
            <button class="cb-chip" onclick="cbSendQuick(@js($chip->question_label))">{{ $chip->question_label }}</button>
        @empty
            <button class="cb-chip" onclick="cbSendQuick('Syarat surat domisili')">Surat Domisili</button>
            <button class="cb-chip" onclick="cbSendQuick('Jam berapa kantor desa buka?')">Jam Kerja Kantor Desa</button>
        @endforelse
    </div>

    <!-- Input Area -->
    <div id="cb-input-area">
        <input id="cb-input" type="text" placeholder="Ketik pertanyaan Anda di sini..." maxlength="200"
               onkeydown="if(event.key==='Enter') cbSend()">
        <button id="cb-send-btn" onclick="cbSend()" title="Kirim Pesan">
            <i class="fa-solid fa-paper-plane text-sm"></i>
        </button>
    </div>
</div>

<!-- FAB Floating Button (Selalu Tampak di Kanan Bawah) -->
<button id="chatbot-fab" onclick="cbToggle()" title="Chatbot Pelayanan Desa Sukamaju (24 Jam)">
    <div class="cb-fab-pulse"></div>
    <span id="cb-notif-dot">1</span>
    <i class="fa-solid fa-comments text-xl"></i>
</button>

<script>
window.cbOpen = false;
window.cbGreeted = false;
window.currentCsSession = null;
window.csPollTimer = null;
window.csPollInFlight = false;
window.csSendingCount = 0;
window.lastCsMessageIds = new Set();

window.isLiveChatActive = @json((bool) $chatbotSetting->is_livechat_active);
window.liveChatOperatingHours = @json($chatbotSetting->livechat_operating_hours ?? 'Senin - Jumat, 08.00 - 15.00 WIB');
window.liveChatOfflineMessage = @json($chatbotSetting->livechat_offline_message ?? 'Mohon maaf, layanan Live Chat Petugas Loket saat ini sedang tutup / off shift dan akan hadir kembali besok pada jam kerja operasional (Senin–Jumat, 08.00–15.00 WIB). Anda tetap dapat menanyakan berbagai informasi seputar pelayanan desa kepada Chatbot AI Sukamaju.');

var KB = @json($kbJson);
var DEFAULT_REPLY = @json($chatbotSetting->default_reply);
var GREETING_MSG = @json($chatbotSetting->greeting_message);
var CSRF_TOKEN = '{{ csrf_token() }}';

// Auto-show FAB setelah 3.5 detik, lalu floating prompt 0.5 detik kemudian
window.addEventListener('DOMContentLoaded', function() {

    // ── Persiapan audio: preload dulu, unlock saat interaksi pertama ─────────
    // Browser modern blokir autoplay jika belum ada interaksi user.
    // Solusi: "dummy play-pause" saat scroll/klik pertama untuk unlock.
    var notifAudio = null;
    var cbAudioReady = false;

    try {
        notifAudio = new Audio('{{ asset("sounds/notif-chat.wav") }}');
        notifAudio.preload = 'auto';
        notifAudio.volume = 0.7;
    } catch(e) {}

    function cbUnlockAudio() {
        if (cbAudioReady || !notifAudio) return;
        var p = notifAudio.play();
        if (p !== undefined) {
            p.then(function() {
                notifAudio.pause();
                notifAudio.currentTime = 0;
                cbAudioReady = true;
            }).catch(function() {});
        } else {
            notifAudio.pause();
            notifAudio.currentTime = 0;
            cbAudioReady = true;
        }
    }

    ['scroll','click','touchstart','mousemove','keydown'].forEach(function(ev) {
        document.addEventListener(ev, cbUnlockAudio, { once: true, passive: true });
    });

    // ── 1. Munculkan FAB + bunyi notifikasi setelah 3.5 detik ───────────────
    setTimeout(function() {
        var fab = document.getElementById('chatbot-fab');
        if (fab) fab.classList.add('cb-fab-visible');

        if (notifAudio) {
            notifAudio.currentTime = 0;
            notifAudio.play().catch(function() {});
        }
    }, 3500);

    // ── 2. Munculkan floating prompt 0.5 detik setelah FAB ──────────────────
    var prompt = document.getElementById('cb-floating-prompt');
    if (prompt) {
        setTimeout(function() {
            prompt.style.display = 'flex';
        }, 4000);
    }

    // ── 3. Cek sesi live chat yang tersimpan ────────────────────────────────
    cbCheckSavedSession();

    // ── 4. Segera sinkronisasi ulang saat pengguna kembali ke tab browser ───
    document.addEventListener('visibilitychange', function() {
        if (document.visibilityState === 'visible' && window.currentCsSession && window.currentCsSession.session_code) {
            cbPollCsStatus();
        }
    });
});

// Check saved session on load
function cbCheckSavedSession() {
    cbSyncLiveChatStatus();
    try {
        var raw = localStorage.getItem('desa_sukamaju_cs_session');
        if (!raw) return;
        var saved = JSON.parse(raw);
        if (!saved || !saved.session_code) return;

        fetch('/live-chat/status/' + encodeURIComponent(saved.session_code) + '?_t=' + Date.now(), {
            headers: { 'Accept': 'application/json' },
            cache: 'no-store'
        })
            .then(function(res) {
                if (res.status === 404 || res.status === 403) {
                    localStorage.removeItem('desa_sukamaju_cs_session');
                    return null;
                }
                if (!res.ok) return null;
                return res.json();
            })
            .then(function(data) {
                if (!data) return;
                if (data.success && (data.status === 'queued' || data.status === 'active')) {
                    window.currentCsSession = data;
                    cbStartCsMode(data, false);
                } else {
                    localStorage.removeItem('desa_sukamaju_cs_session');
                }
            })
            .catch(function(err) {
                console.error('Check saved session err:', err);
            });
    } catch(e) {
        console.error(e);
    }
}

function cbSyncLiveChatStatus() {
    fetch('/live-chat/status-service?_t=' + Date.now(), {
        headers: { 'Accept': 'application/json' },
        cache: 'no-store'
    })
        .then(function(res) {
            if (!res.ok) return null;
            return res.json();
        })
        .then(function(data) {
            if (!data) return;
            window.isLiveChatActive = !!data.is_active;
            if (data.offline_message) window.liveChatOfflineMessage = data.offline_message;
            if (data.operating_hours) window.liveChatOperatingHours = data.operating_hours;
            cbUpdateLiveChatUI();
        })
        .catch(function() {});
}

function cbUpdateLiveChatUI() {
    var chip = document.getElementById('cb-chip-live-cs');
    var offlineBox = document.getElementById('cb-cs-offline-box');
    var onlineInfo = document.getElementById('cb-cs-online-info');
    var queueForm = document.getElementById('cb-queue-form');
    var offlineBackBtn = document.getElementById('cb-cs-offline-back-btn');
    var offlineText = document.getElementById('cb-cs-offline-text');
    var hoursText = document.getElementById('cb-cs-hours-text');

    if (offlineText && window.liveChatOfflineMessage) offlineText.innerText = window.liveChatOfflineMessage;
    if (hoursText && window.liveChatOperatingHours) hoursText.innerText = window.liveChatOperatingHours;

    if (window.isLiveChatActive) {
        if (chip) {
            chip.style.background = '#065f46';
            chip.style.color = '#fde68a';
            chip.style.borderColor = '#047857';
            chip.innerHTML = '<i class="fa-solid fa-headset mr-1"></i> Hubungi Petugas Loket (Live CS)';
            chip.onclick = cbOpenCsQueueModal;
        }
        if (offlineBox) offlineBox.style.display = 'none';
        if (onlineInfo) onlineInfo.style.display = 'block';
        if (queueForm) queueForm.style.display = 'flex';
        if (offlineBackBtn) offlineBackBtn.style.display = 'none';
    } else {
        if (chip) {
            chip.style.background = '#334155';
            chip.style.color = '#f1f5f9';
            chip.style.borderColor = '#475569';
            chip.innerHTML = '<i class="fa-solid fa-clock mr-1 text-amber-300"></i> Petugas Loket (Tutup / Off Shift)';
            chip.onclick = cbShowOfflineNotice;
        }
        if (offlineBox) offlineBox.style.display = 'block';
        if (onlineInfo) onlineInfo.style.display = 'none';
        if (queueForm) queueForm.style.display = 'none';
        if (offlineBackBtn) offlineBackBtn.style.display = 'flex';
    }
}

function cbShowOfflineNotice() {
    var offlineMsg = window.liveChatOfflineMessage || 'Mohon maaf, layanan Live Chat Petugas Loket saat ini sedang tutup / off shift dan akan hadir kembali besok pada jam kerja operasional (08.00 - 15.00 WIB).<br><br>Untuk saat ini, silakan tanyakan kebutuhan Anda kepada <strong>Chatbot AI Desa Sukamaju</strong>!';
    var hours = window.liveChatOperatingHours || 'Senin - Jumat, 08.00 - 15.00 WIB';

    cbAddMessage(
        '<div style="background:#fff1f2;border:1.5px solid #fecdd3;border-left:4px solid #e11d48;border-radius:12px;padding:12px 14px;margin:2px 0;color:#9f1239;font-size:11.5px;line-height:1.55;">' +
        '<div style="font-weight:800;font-size:12px;display:flex;align-items:center;gap:6px;margin-bottom:6px;color:#9f1239;">' +
        '<i class="fa-solid fa-clock-rotate-left text-rose-600"></i>' +
        '<span>Layanan Live Chat Sedang Tutup / Off Shift</span>' +
        '</div>' +
        '<p style="margin:0 0 8px 0;color:#881337;">' + offlineMsg + '</p>' +
        '<div style="font-size:10.5px;color:#9a3412;background:#ffffff;padding:6px 10px;border-radius:8px;border:1px solid #fde68a;">' +
        '<i class="fa-solid fa-business-time mr-1 text-amber-600"></i> Jam Layanan Loket: <strong>' + hours + '</strong>' +
        '</div>' +
        '</div>',
        false
    );
}

function cbGetReply(query) {
    var q = query.toLowerCase();

    // Deteksi pertanyaan seputar Live Chat / Petugas Loket / CS langsung
    var csKeywords = ['live chat', 'livechat', 'hubungi admin', 'hubungi petugas', 'bicara orang', 'bicara manusia', 'petugas loket', 'kontak cs', 'antrean loket', 'operator loket'];
    var asksForCs = csKeywords.some(function(k) { return q.indexOf(k) !== -1; });

    if (asksForCs) {
        if (window.isLiveChatActive) {
            return 'Layanan <strong>Live Chat Petugas Loket</strong> saat ini sedang <strong>ONLINE (Buka)</strong>.<br><br>Silakan klik tombol <button type="button" class="cb-chip" style="display:inline-block;margin-top:6px;background:#065f46;color:#fde68a;font-weight:800;padding:4px 10px;font-size:11px;" onclick="cbOpenCsQueueModal()"><i class="fa-solid fa-headset mr-1"></i> Minta Antrean Petugas Loket</button> untuk terhubung langsung.';
        } else {
            return '<div style="background:#fff1f2;border:1px solid #fecdd3;border-left:4px solid #e11d48;border-radius:8px;padding:10px 12px;margin:2px 0;color:#9f1239;font-size:11px;line-height:1.5;">' +
                   '<strong style="display:block;margin-bottom:4px;font-size:11.5px;"><i class="fa-solid fa-clock-rotate-left mr-1"></i> Layanan Live Chat Sedang Tutup / Off Shift</strong>' +
                   (window.liveChatOfflineMessage || 'Mohon maaf, layanan konsultasi langsung bersama petugas loket saat ini sedang tutup/off shift dan akan hadir kembali besok pada jam operasional kerja (08.00 - 15.00 WIB).') +
                   '<div style="margin-top:8px;color:#475569;font-size:10.5px;">💡 <em>Anda tetap dapat menanyakan berbagai informasi seputar pelayanan desa langsung kepada saya!</em></div>' +
                   '</div>';
        }
    }

    for (var i = 0; i < KB.length; i++) {
        var keys = KB[i].keys || [];
        for (var j = 0; j < keys.length; j++) {
            if (keys[j] && q.indexOf(keys[j].toLowerCase()) !== -1) return KB[i].reply;
        }
    }
    return DEFAULT_REPLY;
}

function cbAddMessage(html, isUser, animate) {
    var container = document.getElementById('cb-messages');
    if (!container) return;
    var wrapper = document.createElement('div');
    if (isUser) {
        wrapper.className = 'cb-bubble-user';
        wrapper.innerHTML = '<div class="cb-text">' + html + '</div>';
    } else {
        wrapper.className = 'cb-bubble-bot';
        wrapper.innerHTML = '<div class="cb-avatar">AI</div><div class="cb-text">' + html + '</div>';
    }
    if (animate !== false) {
        wrapper.style.opacity = '0';
        wrapper.style.transform = 'translateY(8px)';
        wrapper.style.transition = 'all 0.25s ease';
        container.appendChild(wrapper);
        setTimeout(function() {
            wrapper.style.opacity = '1';
            wrapper.style.transform = 'translateY(0)';
        }, 10);
    } else {
        container.appendChild(wrapper);
    }
    container.scrollTop = container.scrollHeight;
}

function cbShowTyping() {
    var container = document.getElementById('cb-messages');
    if (!container) return;
    var el = document.createElement('div');
    el.className = 'cb-bubble-bot';
    el.id = 'cb-typing-indicator';
    el.innerHTML = '<div class="cb-avatar">AI</div><div class="cb-text cb-typing" style="padding:12px 14px;"><span></span><span></span><span></span></div>';
    container.appendChild(el);
    container.scrollTop = container.scrollHeight;
}

function cbRemoveTyping() {
    var el = document.getElementById('cb-typing-indicator');
    if (el) el.remove();
}

function cbSend() {
    var input = document.getElementById('cb-input');
    if (!input) return;
    var text = input.value.trim();
    if (!text) return;

    // IF in Live CS Mode
    if (window.currentCsSession) {
        if (window.currentCsSession.status === 'queued') {
            alert('Antrean Anda sedang menunggu operator loket. Harap menunggu hingga terhubung sebelum mengirim pertanyaan.');
            return;
        }

        if (window.currentCsSession.status === 'active') {
            input.value = '';
            // Display immediately
            cbAddMessage(escapeHtml(text), true);
            window.csSendingCount = (window.csSendingCount || 0) + 1;

            fetch('/live-chat/send/' + encodeURIComponent(window.currentCsSession.session_code), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': CSRF_TOKEN,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ message: text })
            })
            .then(function(res) {
                if (!res.ok) throw new Error('HTTP ' + res.status);
                return res.json();
            })
            .then(function(data) {
                if (data.success && data.message) {
                    window.lastCsMessageIds.add(data.message.id);
                }
            })
            .catch(function(err) { console.error('Send message error:', err); })
            .finally(function() {
                window.csSendingCount = Math.max(0, (window.csSendingCount || 1) - 1);
            });
            return;
        }
    }

    // Default AI Bot Mode
    cbAddMessage(escapeHtml(text), true);
    input.value = '';
    cbShowTyping();
    var delay = 500 + Math.random() * 350;
    setTimeout(function() {
        cbRemoveTyping();
        cbAddMessage(cbGetReply(text), false);
    }, delay);
}

function escapeHtml(string) {
    var pre = document.createElement('pre');
    var text = document.createTextNode(string);
    pre.appendChild(text);
    return pre.innerHTML;
}

function cbSendQuick(text) {
    var input = document.getElementById('cb-input');
    if (input) input.value = text;
    cbSend();
}

function cbOpenFromPrompt() {
    var promptEl = document.getElementById('cb-floating-prompt');
    if (promptEl) promptEl.remove();
    if (!window.cbOpen) window.cbToggle();
}

window.cbToggle = function() {
    var win = document.getElementById('chatbot-window');
    var dot = document.getElementById('cb-notif-dot');
    var promptEl = document.getElementById('cb-floating-prompt');
    if (promptEl) promptEl.remove();
    if (!win) return;
    
    window.cbOpen = !window.cbOpen;
    if (window.cbOpen) {
        win.classList.remove('cb-hidden');
        if (dot) dot.style.display = 'none';

        // Sinkronisasi status shift terbaru dari server
        cbSyncLiveChatStatus();

        if (window.currentCsSession) {
            // Already in CS session, refresh
            cbPollCsStatus();
        } else if (!window.cbGreeted) {
            window.cbGreeted = true;
            setTimeout(function() {
                cbAddMessage(GREETING_MSG, false, true);
            }, 200);
        }

        setTimeout(function() {
            var inp = document.getElementById('cb-input');
            if (inp) inp.focus();
        }, 300);
    } else {
        win.classList.add('cb-hidden');
    }
};

/* =========================================================================
   LIVE CHAT CS & QUEUE CLIENT CONTROLLER
   ========================================================================= */

function cbOpenCsQueueModal() {
    if (window.currentCsSession && (window.currentCsSession.status === 'queued' || window.currentCsSession.status === 'active')) {
        cbStartCsMode(window.currentCsSession, true);
        return;
    }
    if (!window.isLiveChatActive) {
        cbShowOfflineNotice();
        return;
    }
    var overlay = document.getElementById('cb-cs-overlay');
    if (overlay) overlay.style.display = 'flex';
}

function cbCloseCsOverlay() {
    var overlay = document.getElementById('cb-cs-overlay');
    if (overlay) overlay.style.display = 'none';
}

function cbSubmitCsQueue(e) {
    e.preventDefault();
    if (!window.isLiveChatActive) {
        cbCloseCsOverlay();
        cbShowOfflineNotice();
        return;
    }

    var name = document.getElementById('cb-q-name').value.trim();
    var wa = document.getElementById('cb-q-wa').value.trim();
    var purpose = document.getElementById('cb-q-purpose').value.trim();
    var btn = document.getElementById('cb-q-submit-btn');

    if (!name) {
        alert('Harap masukkan nama lengkap Anda.');
        return;
    }

    if (btn) {
        btn.disabled = true;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin text-amber-300"></i> Memproses Antrean...';
    }

    fetch('/live-chat/initiate', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': CSRF_TOKEN,
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            citizen_name: name,
            citizen_whatsapp: wa,
            purpose: purpose
        })
    })
    .then(function(res) { return res.json(); })
    .then(function(data) {
        if (btn) {
            btn.disabled = false;
            btn.innerHTML = '<i class="fa-solid fa-paper-plane text-amber-300"></i> <span>Minta Nomor Antrean</span>';
        }

        if (data.success) {
            window.currentCsSession = data;
            localStorage.setItem('desa_sukamaju_cs_session', JSON.stringify(data));
            cbCloseCsOverlay();
            cbStartCsMode(data, true);
        } else if (data.is_offline) {
            window.isLiveChatActive = false;
            if (data.message) window.liveChatOfflineMessage = data.message;
            cbCloseCsOverlay();
            cbShowOfflineNotice();
            cbUpdateLiveChatUI();
        } else {
            alert(data.message || 'Gagal membuat nomor antrean.');
        }
    })
    .catch(function(err) {
        console.error('Queue initiate err:', err);
        if (btn) {
            btn.disabled = false;
            btn.innerHTML = '<i class="fa-solid fa-paper-plane text-amber-300"></i> <span>Minta Nomor Antrean</span>';
        }
        alert('Terjadi kesalahan jaringan saat meminta nomor antrean.');
    });
}

function cbStartCsMode(sessionData, openWindow) {
    if (openWindow && !window.cbOpen) {
        window.cbToggle();
    }

    // Hide quick chips
    var chips = document.getElementById('cb-chips');
    if (chips) chips.style.display = 'none';

    // Show back to bot button
    var backBtn = document.getElementById('cb-btn-back-bot');
    if (backBtn) {
        backBtn.style.display = 'inline-block';
        backBtn.innerHTML = '<i class="fa-solid fa-xmark"></i> Akhiri CS';
        backBtn.title = 'Akhiri sesi live CS dan kembali ke AI Bot';
    }

    // Reset messages for CS
    var container = document.getElementById('cb-messages');
    if (container) container.innerHTML = '';
    window.lastCsMessageIds = new Set();

    cbUpdateCsHeader(sessionData);
    cbRenderQueueCard(sessionData);

    // Start Poller
    if (window.csPollTimer) clearInterval(window.csPollTimer);
    window.csPollInFlight = false;
    cbPollCsStatus();
    window.csPollTimer = setInterval(cbPollCsStatus, 2000);
}

function cbUpdateCsHeader(session) {
    var titleEl = document.getElementById('cb-header-title');
    var statusEl = document.getElementById('cb-header-status-text');
    var avatarEl = document.getElementById('cb-header-avatar');

    if (session.status === 'queued') {
        if (titleEl) titleEl.innerText = 'Pelayanan Petugas Loket';
        if (statusEl) statusEl.innerHTML = '<span style="color:#fde047;font-weight:700;">No. Tiket: ' + session.queue_code + ' · Menunggu</span>';
        if (avatarEl) {
            avatarEl.style.background = '#f59e0b';
            avatarEl.innerHTML = '<i class="fa-solid fa-ticket text-slate-950 text-sm"></i>';
        }
    } else if (session.status === 'active') {
        if (titleEl) titleEl.innerText = session.operator_name ? 'Operator: ' + session.operator_name : 'Operator Loket Desa';
        if (statusEl) statusEl.innerHTML = '<span style="color:#a7f3d0;font-weight:700;">🟢 Terhubung Langsung</span>';
        if (avatarEl) {
            avatarEl.style.background = '#10b981';
            avatarEl.innerHTML = '<i class="fa-solid fa-headset text-white text-sm"></i>';
        }
    }
}

function cbRenderQueueCard(session) {
    var container = document.getElementById('cb-messages');
    if (!container) return;

    var existingCard = document.getElementById('cb-queue-status-card');
    if (existingCard) existingCard.remove();

    if (session.status === 'queued') {
        var card = document.createElement('div');
        card.id = 'cb-queue-status-card';
        card.style.cssText = 'background:#ffffff;border:1.5px solid #bbf7d0;border-radius:16px;padding:16px;box-shadow:0 4px 12px rgba(6,78,59,0.06);text-align:center;margin-bottom:8px;';
        
        var posText = session.queue_position ? 'Ada ' + (session.queue_position - 1) + ' data tiket di depan Anda' : 'Anda adalah pemohon tiket berikutnya';
        if (session.queue_position === 1) posText = 'Tiket Anda adalah urutan nomor 1! Petugas segera menyapa.';

        card.innerHTML = `
            <div style="display:inline-flex;align-items:center;gap:6px;background:#fef3c7;border:1px solid #fde68a;padding:4px 12px;border-radius:20px;margin-bottom:10px;">
                <span style="width:7px;height:7px;border-radius:50%;background:#f59e0b;display:inline-block;animation:cbBounce 1s infinite;"></span>
                <span style="font-weight:800;font-size:11px;color:#92400e;font-family:monospace;letter-spacing:0.5px;">No. Tiket: ${session.queue_code}</span>
            </div>
            <h4 style="font-weight:800;font-size:13px;color:#0f172a;margin:0 0 4px 0;">Tiket Pelayanan Masuk</h4>
            <p id="cb-queue-pos-label" style="font-size:11px;color:#065f46;font-weight:700;margin:0 0 10px 0;">${posText}</p>
            <p style="font-size:10px;color:#64748b;line-height:1.4;margin:0 0 12px 0;">
                Mohon tetap buka jendela chat ini. Begitu staf pelayanan loket desa mengklik <em>"Layani Sekarang"</em>, obrolan dua arah akan langsung aktif.
            </p>
            <button onclick="cbCancelQueue('${session.session_code}')" style="background:#f1f5f9;border:1px solid #cbd5e1;padding:6px 14px;border-radius:10px;color:#475569;font-weight:700;font-size:10px;cursor:pointer;">
                Batalkan Permohonan
            </button>
        `;
        container.appendChild(card);
    }
}

function cbPollCsStatus() {
    if (!window.currentCsSession || !window.currentCsSession.session_code) {
        if (window.csPollTimer) clearInterval(window.csPollTimer);
        return;
    }

    if (window.csPollInFlight || window.csSendingCount > 0) {
        return;
    }

    window.csPollInFlight = true;

    fetch('/live-chat/status/' + encodeURIComponent(window.currentCsSession.session_code) + '?_t=' + Date.now(), {
        headers: { 'Accept': 'application/json' },
        cache: 'no-store'
    })
        .then(function(res) {
            if (res.status === 404 || res.status === 403) {
                cbExitCsMode();
                return null;
            }
            if (!res.ok) {
                // Jangan keluar dari sesi jika terjadi error sementara (misal 429/500)
                return null;
            }
            return res.json();
        })
        .then(function(data) {
            if (!data) return;
            if (!data.success) {
                cbExitCsMode();
                return;
            }

            var prevStatus = window.currentCsSession.status;
            window.currentCsSession = data;
            localStorage.setItem('desa_sukamaju_cs_session', JSON.stringify(data));

            cbUpdateCsHeader(data);

            if (data.status === 'queued') {
                var posLabel = document.getElementById('cb-queue-pos-label');
                if (posLabel) {
                    var posText = data.queue_position ? 'Ada ' + (data.queue_position - 1) + ' antrean di depan Anda' : 'Anda adalah antrean berikutnya';
                    if (data.queue_position === 1) posText = 'Anda adalah antrean nomor 1! Petugas segera masuk.';
                    posLabel.innerText = posText;
                }
            } else if (data.status === 'active') {
                // If just changed from queued to active, remove queue waiting card
                var queueCard = document.getElementById('cb-queue-status-card');
                if (queueCard) {
                    queueCard.remove();
                }

                // Render live chat messages
                cbRenderCsMessages(data.messages || []);
            } else if (data.status === 'closed' || data.status === 'cancelled') {
                if (window.csPollTimer) clearInterval(window.csPollTimer);
                localStorage.removeItem('desa_sukamaju_cs_session');

                var queueCard = document.getElementById('cb-queue-status-card');
                if (queueCard) queueCard.remove();

                // Render sisa pesan sebelum banner penutup
                if (data.messages && data.messages.length) {
                    cbRenderCsMessages(data.messages);
                }

                // Show finished system banner
                var container = document.getElementById('cb-messages');
                if (container && !container.querySelector('.cb-resolved-banner')) {
                    var banner = document.createElement('div');
                    banner.className = 'cb-resolved-banner';
                    banner.style.cssText = 'background:#f8fafc;border:1px solid #e2e8f0;border-radius:14px;padding:14px;text-align:center;margin:12px 0;';
                    banner.innerHTML = `
                        <div style="width:36px;height:36px;border-radius:12px;background:#ecfdf5;color:#065f46;display:inline-flex;align-items:center;justify-content:center;margin-bottom:6px;">
                            <i class="fa-solid fa-check"></i>
                        </div>
                        <h5 style="font-weight:800;font-size:12px;color:#0f172a;margin:0 0 4px 0;">Sesi Pelayanan Telah Selesai</h5>
                        <p style="font-size:10px;color:#64748b;margin:0 0 10px 0;">Terima kasih telah menghubungi layanan Petugas Loket Desa Sukamaju.</p>
                        <button onclick="cbExitCsMode()" style="background:#065f46;color:#ffffff;border:none;padding:6px 14px;border-radius:10px;font-weight:700;font-size:11px;cursor:pointer;">
                            <i class="fa-solid fa-robot mr-1"></i>Kembali ke Chatbot AI
                        </button>
                    `;
                    container.appendChild(banner);
                    container.scrollTop = container.scrollHeight;
                }

                var titleEl = document.getElementById('cb-header-title');
                var statusEl = document.getElementById('cb-header-status-text');
                if (titleEl) titleEl.innerText = 'Sesi Telah Selesai';
                if (statusEl) statusEl.innerHTML = '<span style="color:#94a3b8;">Sesi ditutup</span>';
            }
        })
        .catch(function(err) {
            console.error('Polling error:', err);
        })
        .finally(function() {
            window.csPollInFlight = false;
        });
}

function cbRenderCsMessages(messages) {
    var container = document.getElementById('cb-messages');
    if (!container) return;

    var hasNew = false;
    messages.forEach(function(msg) {
        if (!window.lastCsMessageIds.has(msg.id)) {
            window.lastCsMessageIds.add(msg.id);
            hasNew = true;

            var wrapper = document.createElement('div');
            if (msg.sender_type === 'system') {
                wrapper.style.cssText = 'display:flex;justify-content:center;margin:4px 0;';
                wrapper.innerHTML = '<div class="cb-system-pill" style="background:#f1f5f9;color:#475569;font-size:10px;font-weight:700;padding:4px 10px;border-radius:16px;border:1px solid #cbd5e1;text-align:center;max-width:90%;">' + escapeHtml(msg.message) + '</div>';
            } else if (msg.sender_type === 'citizen') {
                wrapper.className = 'cb-bubble-user';
                wrapper.innerHTML = '<div class="cb-text">' + escapeHtml(msg.message) + '<span style="display:block;font-size:9px;color:rgba(255,255,255,0.7);text-align:right;margin-top:2px;">' + (msg.time || '') + '</span></div>';
            } else {
                wrapper.className = 'cb-bubble-bot';
                wrapper.innerHTML = '<div class="cb-avatar" style="background:#10b981;color:#fff;">OP</div><div class="cb-text" style="background:#ffffff;border:1px solid #cbd5e1;"><strong class="cb-operator-title" style="display:block;font-size:10px;color:#065f46;margin-bottom:2px;">' + escapeHtml(msg.sender_name || 'Operator Loket') + '</strong>' + escapeHtml(msg.message) + '<span style="display:block;font-size:9px;color:#94a3b8;text-align:right;margin-top:2px;">' + (msg.time || '') + '</span></div>';
            }
            container.appendChild(wrapper);
        }
    });

    if (hasNew) {
        container.scrollTop = container.scrollHeight;
    }
}

function cbCancelQueue(sessionCode) {
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'Batalkan Antrean?',
            text: 'Nomor antrean Anda akan dibatalkan dan Anda akan keluar dari antrean pelayanan.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: '<i class="fa-solid fa-xmark mr-1"></i> Ya, Batalkan',
            cancelButtonText: 'Tetap Menunggu',
            confirmButtonColor: '#e11d48',
            cancelButtonColor: '#059669',
            reverseButtons: true,
            customClass: {
                popup: 'rounded-2xl dark:bg-slate-900 dark:text-white dark:border dark:border-slate-800 shadow-2xl',
                title: 'text-base font-extrabold dark:text-white',
                confirmButton: 'rounded-xl font-bold text-xs px-4 py-2.5 shadow',
                cancelButton: 'rounded-xl font-bold text-xs px-4 py-2.5'
            }
        }).then(function(result) {
            if (result.isConfirmed) {
                doCancelQueue(sessionCode);
            }
        });
    } else {
        if (confirm('Apakah Anda ingin membatalkan antrean ini?')) {
            doCancelQueue(sessionCode);
        }
    }
}

function doCancelQueue(sessionCode) {
    fetch('/live-chat/close/' + encodeURIComponent(sessionCode), {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': CSRF_TOKEN,
            'Accept': 'application/json'
        }
    })
    .finally(function() {
        cbExitCsMode();
    });
}

function cbSwitchToBot() {
    if (window.currentCsSession && (window.currentCsSession.status === 'queued' || window.currentCsSession.status === 'active')) {
        var isQueued = window.currentCsSession.status === 'queued';
        var title = isQueued ? 'Batalkan Antrean?' : 'Akhiri Sesi Pelayanan?';
        var desc = isQueued 
            ? 'Nomor antrean Anda akan dibatalkan dan Anda akan kembali ke Chatbot AI.' 
            : 'Sesi konsultasi langsung dengan Petugas Loket akan ditutup dan Anda akan kembali ke Chatbot AI.';

        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: title,
                text: desc,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: isQueued ? '<i class="fa-solid fa-xmark mr-1"></i> Ya, Batalkan' : '<i class="fa-solid fa-arrow-right-from-bracket mr-1"></i> Ya, Akhiri Sesi',
                cancelButtonText: 'Lanjutkan Chat',
                confirmButtonColor: '#e11d48',
                cancelButtonColor: '#059669',
                reverseButtons: true,
                customClass: {
                    popup: 'rounded-2xl dark:bg-slate-900 dark:text-white dark:border dark:border-slate-800 shadow-2xl',
                    title: 'text-base font-extrabold dark:text-white',
                    confirmButton: 'rounded-xl font-bold text-xs px-4 py-2.5 shadow',
                    cancelButton: 'rounded-xl font-bold text-xs px-4 py-2.5'
                }
            }).then(function(result) {
                if (result.isConfirmed) {
                    fetch('/live-chat/close/' + encodeURIComponent(window.currentCsSession.session_code), {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': CSRF_TOKEN,
                            'Accept': 'application/json'
                        }
                    }).finally(function() {
                        cbExitCsMode();
                    });
                }
            });
        } else {
            if (confirm(desc)) {
                fetch('/live-chat/close/' + encodeURIComponent(window.currentCsSession.session_code), {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                        'Accept': 'application/json'
                    }
                }).finally(function() {
                    cbExitCsMode();
                });
            }
        }
    } else {
        cbExitCsMode();
    }
}

function cbExitCsMode() {
    if (window.csPollTimer) {
        clearInterval(window.csPollTimer);
        window.csPollTimer = null;
    }
    window.currentCsSession = null;
    localStorage.removeItem('desa_sukamaju_cs_session');
    window.lastCsMessageIds = new Set();

    // Reset Header to Bot
    var titleEl = document.getElementById('cb-header-title');
    var statusEl = document.getElementById('cb-header-status-text');
    var avatarEl = document.getElementById('cb-header-avatar');
    var backBtn = document.getElementById('cb-btn-back-bot');
    var chips = document.getElementById('cb-chips');

    if (titleEl) titleEl.innerText = 'Asisten Pelayanan Sukamaju';
    if (statusEl) statusEl.innerHTML = '<span style="width:7px;height:7px;border-radius:50%;background:#34d399;display:inline-block;animation:cbDot 1.5s infinite;"></span> Online 24 Jam · Respon Otomatis';
    if (avatarEl) {
        avatarEl.style.background = '#fbbf24';
        avatarEl.innerHTML = '<svg width="18" height="18" fill="none" stroke="#1c1917" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>';
    }
    if (backBtn) backBtn.style.display = 'none';
    if (chips) chips.style.display = 'flex';

    // Clear messages and show greeting
    var container = document.getElementById('cb-messages');
    if (container) {
        container.innerHTML = '';
        cbAddMessage(GREETING_MSG, false, true);
    }
}
</script>
