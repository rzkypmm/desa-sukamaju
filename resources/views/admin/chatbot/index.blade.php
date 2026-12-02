@extends('layouts.admin')

@section('title', 'Kelola Respon Chatbot AI - Pemdes Sukamaju')
@section('page_title', 'Respon & Pengetahuan Chatbot AI')

@push('head')
{{-- Quill.js WYSIWYG Editor --}}
<link href="https://cdn.jsdelivr.net/npm/quill@2/dist/quill.snow.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/quill@2/dist/quill.js"></script>
<style>
    /* ── Quill: agar tidak overflow dari modal ─────────────────────────── */
    .ql-wrapper {
        width: 100%;
        min-width: 0;
        overflow: hidden;
    }
    .ql-toolbar,
    .ql-container {
        width: 100% !important;
        box-sizing: border-box;
    }
    .ql-container {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 12px;
        border-bottom-left-radius: 0.75rem;
        border-bottom-right-radius: 0.75rem;
        border-color: #cbd5e1;
        background: #f8fafc;
    }
    .ql-toolbar {
        border-top-left-radius: 0.75rem;
        border-top-right-radius: 0.75rem;
        border-color: #cbd5e1;
        background: #f1f5f9;
        flex-wrap: wrap;
    }
    .ql-editor {
        min-height: 90px;
        max-height: 220px;
        overflow-y: auto;
        color: #0f172a;
        font-weight: 500;
        line-height: 1.6;
        word-break: break-word;
        overflow-wrap: break-word;
    }
    .ql-editor.ql-blank::before {
        font-style: normal;
        color: #94a3b8;
    }
    /* Batas modal agar tidak melar */
    #modal-settings .bg-white,
    #modal-faq .bg-white {
        min-width: 0;
        overflow: hidden;
    }
</style>
@endpush

@section('content')
<div class="space-y-6">

    <!-- Header Action Card -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <div class="inline-flex items-center gap-2 bg-emerald-50 text-emerald-800 text-[10px] font-extrabold px-2.5 py-0.5 rounded-full border border-emerald-200 mb-2">
                <i class="fa-solid fa-robot text-emerald-600"></i>
                <span>ASISTEN VIRTUAL 24 JAM</span>
            </div>
            <h3 class="font-extrabold text-base text-slate-900 flex items-center gap-2">
                <i class="fa-solid fa-brain text-emerald-700"></i>
                Kelola Jawaban &amp; Pengetahuan Chatbot
            </h3>
            <p class="text-xs text-slate-500 mt-0.5">
                Kustomisasi teks salam pembuka, kata kunci pencarian, tombol saran cepat (*quick chips*), dan jawaban bot warga.
            </p>
        </div>

        <div class="flex items-center gap-2">
            <button onclick="openModalSettings()" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition flex items-center gap-2 active:scale-95 border border-slate-200">
                <i class="fa-solid fa-sliders text-slate-500"></i>
                <span>Pesan Utama</span>
            </button>
            <button onclick="openModalFaq()" class="px-4 py-2.5 bg-emerald-800 hover:bg-emerald-900 text-white font-bold text-xs rounded-xl shadow-md transition flex items-center gap-2 active:scale-95">
                <i class="fa-solid fa-plus text-amber-300"></i>
                <span>Tambah Topik FAQ</span>
            </button>
        </div>
    </div>

    <!-- Summary Statistics Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs flex items-center gap-4">
            <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200 flex items-center justify-center font-black text-base shrink-0">
                <i class="fa-solid fa-comments"></i>
            </div>
            <div>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Total Respon FAQ</p>
                <p class="text-xl font-extrabold text-slate-900 leading-tight">{{ $faqs->count() }} <span class="text-xs font-semibold text-slate-400">Topik</span></p>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs flex items-center gap-4">
            <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-700 border border-amber-200 flex items-center justify-center font-black text-base shrink-0">
                <i class="fa-solid fa-tags"></i>
            </div>
            <div>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Tombol Cepat (Chips)</p>
                <p class="text-xl font-extrabold text-slate-900 leading-tight">{{ $faqs->where('is_quick_chip', true)->where('is_active', true)->count() }} <span class="text-xs font-semibold text-slate-400">Tampil</span></p>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs flex items-center gap-4">
            <div class="w-11 h-11 rounded-xl {{ $setting->is_active ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-rose-50 text-rose-700 border-rose-200' }} border flex items-center justify-center font-black text-base shrink-0">
                <i class="fa-solid {{ $setting->is_active ? 'fa-circle-check' : 'fa-circle-pause' }}"></i>
            </div>
            <div>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Status Widget Chat</p>
                <p class="text-xl font-extrabold {{ $setting->is_active ? 'text-emerald-700' : 'text-rose-600' }} leading-tight">
                    {{ $setting->is_active ? 'Aktif (Online)' : 'Dinonaktifkan' }}
                </p>
            </div>
        </div>
    </div>

    <!-- Quick Preview of Current Greetings -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 space-y-3">
        <div class="flex items-center justify-between">
            <h4 class="font-extrabold text-xs text-slate-900 uppercase tracking-wider flex items-center gap-2">
                <i class="fa-solid fa-bullhorn text-amber-500"></i>
                Pesan Utama yang Sedang Aktif
            </h4>
            <button onclick="openModalSettings()" class="text-xs font-bold text-emerald-700 hover:text-emerald-800 transition">
                Ubah Pengaturan &rarr;
            </button>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 space-y-1">
                <span class="text-[10px] font-extrabold uppercase text-slate-400">Salam Pembuka (Greeting)</span>
                <div class="text-slate-700 leading-relaxed max-h-24 overflow-y-auto text-[11px] prose prose-xs">
                    {!! $setting->greeting_message !!}
                </div>
            </div>
            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 space-y-1">
                <span class="text-[10px] font-extrabold uppercase text-slate-400">Pesan Jika Pertanyaan Belum Dikenali (Fallback)</span>
                <div class="text-slate-700 leading-relaxed max-h-24 overflow-y-auto text-[11px]">
                    {!! $setting->default_reply !!}
                </div>
            </div>
        </div>
    </div>

    <!-- FAQ Table Card -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden p-6 space-y-4">
        
        <!-- Table Header & Search Filter -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
            <div>
                <h4 class="font-extrabold text-sm text-slate-900">Daftar Tanya Jawab &amp; Pengetahuan Bot</h4>
                <p class="text-xs text-slate-400 mt-0.5">Semua kata kunci akan dicocokkan otomatis saat warga mengirim pertanyaan.</p>
            </div>
            <div class="w-full sm:w-64">
                <div class="relative">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                    <input type="text" id="faq-search" oninput="filterFaqs(this.value)" placeholder="Cari topik atau kata kunci..."
                           class="w-full pl-9 pr-3 py-1.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-emerald-600 focus:outline-none bg-slate-50">
                </div>
            </div>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs" id="table-faqs">
                <thead class="bg-slate-50 text-slate-500 font-extrabold uppercase border-y border-slate-200">
                    <tr>
                        <th class="py-3 px-4 w-12 text-center whitespace-nowrap">No</th>
                        <th class="py-3 px-4 whitespace-nowrap">Label Topik</th>
                        <th class="py-3 px-4">Kata Kunci Pemicu (*Keywords*)</th>
                        <th class="py-3 px-4">Isi Jawaban Bot</th>
                        <th class="py-3 px-4 text-center whitespace-nowrap">Tombol Cepat</th>
                        <th class="py-3 px-4 text-center whitespace-nowrap">Status</th>
                        <th class="py-3 px-4 text-right whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($faqs as $index => $faq)
                    <tr class="hover:bg-slate-50/50 faq-row" data-search="{{ strtolower($faq->question_label . ' ' . $faq->keywords . ' ' . strip_tags($faq->reply)) }}">
                        <td class="py-3.5 px-4 text-center font-mono text-slate-400 whitespace-nowrap font-bold">
                            {{ $faq->order_num ?? ($index + 1) }}
                        </td>
                        <td class="py-3.5 px-4 font-extrabold text-slate-900 whitespace-nowrap">
                            {{ $faq->question_label }}
                        </td>
                        <td class="py-3.5 px-4 max-w-xs">
                            <div class="flex flex-wrap gap-1">
                                @foreach($faq->keywords_array as $key)
                                    <span class="inline-flex items-center px-2 py-0.5 bg-slate-100 text-slate-700 rounded-md text-[10px] font-semibold border border-slate-200">
                                        {{ $key }}
                                    </span>
                                @endforeach
                            </div>
                        </td>
                        <td class="py-3.5 px-4 max-w-sm text-slate-600">
                            <div class="line-clamp-2 leading-relaxed text-[11px]">
                                {{ strip_tags($faq->reply) }}
                            </div>
                        </td>
                        <td class="py-3.5 px-4 text-center whitespace-nowrap">
                            @if($faq->is_quick_chip)
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-amber-100 text-amber-800 font-bold text-[10px] border border-amber-200 whitespace-nowrap">
                                    <i class="fa-solid fa-tag text-[9px]"></i>
                                    <span>Quick Chip</span>
                                </span>
                            @else
                                <span class="text-slate-300 font-mono text-xs">-</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-center whitespace-nowrap">
                            <form action="{{ route('admin.chatbot.faqs.toggle', $faq->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" title="Klik untuk ubah status aktif" class="cursor-pointer">
                                    @if($faq->is_active)
                                        <span class="inline-flex items-center gap-1.5 bg-emerald-100 text-emerald-800 text-[10px] font-bold px-2.5 py-1 rounded-full border border-emerald-200 whitespace-nowrap">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                            <span>Aktif</span>
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 bg-slate-200 text-slate-600 text-[10px] font-bold px-2.5 py-1 rounded-full border border-slate-300 whitespace-nowrap">
                                            <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                            <span>Nonaktif</span>
                                        </span>
                                    @endif
                                </button>
                            </form>
                        </td>
                        <td class="py-3.5 px-4 text-right whitespace-nowrap space-x-1">
                            <button onclick='openModalEditFaq(@json($faq))' class="px-2.5 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-lg transition text-[11px]">
                                <i class="fa-solid fa-pen-to-square mr-1"></i>Edit
                            </button>
                            <form action="{{ route('admin.chatbot.faqs.destroy', $faq->id) }}" method="POST" class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="button"
                                        data-confirm="Apakah Anda yakin ingin menghapus topik respon chatbot ini?"
                                        data-confirm-title="Hapus Topik Chatbot"
                                        data-confirm-icon="warning"
                                        data-confirm-btn="Ya, Hapus"
                                        data-confirm-color="#e11d48"
                                        class="px-2.5 py-1 bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold rounded-lg border border-rose-200 transition text-[11px]">
                                    <i class="fa-solid fa-trash mr-1"></i>Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-10 text-slate-400 text-xs">
                            Belum ada topik FAQ bot yang ditambahkan. Klik tombol "Tambah Topik FAQ".
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</div>

<!-- MODAL FORM TAMBAH / EDIT FAQ -->
<div id="modal-faq" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl w-full max-w-lg border border-slate-200 shadow-2xl flex flex-col" style="max-height:90vh;">

        {{-- Header: tidak ikut scroll --}}
        <div class="px-6 py-4 bg-slate-50 border-b border-slate-200 flex justify-between items-center shrink-0 rounded-t-2xl">
            <h4 id="modal-faq-title" class="font-extrabold text-sm text-slate-900 flex items-center gap-2">
                <i class="fa-solid fa-robot text-emerald-700"></i>
                <span>Tambah Topik Tanya Jawab Chatbot</span>
            </h4>
            <button onclick="closeModalFaq()" class="text-slate-400 hover:text-slate-700 font-bold text-lg">&times;</button>
        </div>

        {{-- Body: scrollable --}}
        <form id="faq-form" method="POST" action="{{ route('admin.chatbot.faqs.store') }}" class="flex flex-col flex-1 overflow-hidden text-xs">
            @csrf
            <div id="method-faq-container"></div>

            <div class="flex-1 overflow-y-auto p-6 space-y-4">

                <div>
                    <label class="block font-bold text-slate-700 mb-1 uppercase tracking-wider text-[10px]">
                        Label Topik Pertanyaan *
                    </label>
                    <input type="text" name="question_label" id="form-faq-label" required placeholder="Contoh: Syarat Surat Domisili"
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-bold text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-600 bg-slate-50/50">
                    <p class="text-[10px] text-slate-400 mt-1">Teks ini juga akan digunakan sebagai teks tombol jika dijadikan Quick Chip.</p>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1 uppercase tracking-wider text-[10px]">
                        Kata Kunci Pemicu (*Keywords*, pisahkan dengan koma) *
                    </label>
                    <input type="text" name="keywords" id="form-faq-keywords" required placeholder="Contoh: domisili, surat domisili, pindah rumah, tinggal"
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-medium text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-600 bg-slate-50/50">
                    <p class="text-[10px] text-slate-400 mt-1">Jika warga mengetik salah satu kata kunci di atas, bot akan memberikan jawaban di bawah.</p>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1 uppercase tracking-wider text-[10px]">
                        Isi Jawaban Bot *
                    </label>
                    <input type="hidden" name="reply" id="form-faq-reply">
                    <div class="ql-wrapper">
                        <div id="editor-faq-reply" style="min-height:140px;"></div>
                    </div>
                    <p class="text-[10px] text-slate-400 mt-1">Gunakan toolbar editor di atas untuk menambah teks tebal, miring, daftar, atau baris baru — tanpa perlu menulis HTML manual.</p>
                </div>

                <div class="grid grid-cols-2 gap-3 pt-1">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1 uppercase tracking-wider text-[10px]">Urutan Tampil</label>
                        <input type="number" name="order_num" id="form-faq-order" min="1" placeholder="1"
                               class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-medium text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-600 bg-slate-50/50">
                    </div>
                    <div class="flex flex-col justify-end space-y-2 pb-1">
                        <label class="inline-flex items-center gap-2 cursor-pointer font-bold text-slate-700 text-xs">
                            <input type="checkbox" name="is_quick_chip" id="form-faq-chip" value="1" class="rounded text-emerald-600 focus:ring-emerald-500 w-4 h-4">
                            <span>Tampilkan di Tombol Cepat (Chip)</span>
                        </label>
                        <label class="inline-flex items-center gap-2 cursor-pointer font-bold text-slate-700 text-xs">
                            <input type="checkbox" name="is_active" id="form-faq-active" value="1" checked class="rounded text-emerald-600 focus:ring-emerald-500 w-4 h-4">
                            <span>Status Aktif</span>
                        </label>
                    </div>
                </div>

            </div>{{-- end scrollable body --}}

            {{-- Footer: tidak ikut scroll --}}
            <div class="px-6 py-4 border-t border-slate-100 flex justify-end gap-2 shrink-0 bg-white rounded-b-2xl">
                <button type="button" onclick="closeModalFaq()" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl transition">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 bg-emerald-800 hover:bg-emerald-900 text-white font-bold rounded-xl shadow transition">
                    Simpan FAQ
                </button>
            </div>
        </form>

    </div>
</div>

<!-- MODAL PENGATURAN PESAN UTAMA CHATBOT -->
<div id="modal-settings" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl w-full max-w-lg border border-slate-200 shadow-2xl flex flex-col" style="max-height:90vh;">

        {{-- Header: tidak ikut scroll --}}
        <div class="px-6 py-4 bg-slate-50 border-b border-slate-200 flex justify-between items-center shrink-0 rounded-t-2xl">
            <h4 class="font-extrabold text-sm text-slate-900 flex items-center gap-2">
                <i class="fa-solid fa-sliders text-emerald-700"></i>
                <span>Pengaturan Pesan Utama Chatbot</span>
            </h4>
            <button onclick="closeModalSettings()" class="text-slate-400 hover:text-slate-700 font-bold text-lg">&times;</button>
        </div>

        <form method="POST" action="{{ route('admin.chatbot.settings.update') }}" class="flex flex-col flex-1 overflow-hidden text-xs">
            @csrf
            @method('PUT')

            {{-- Body: scrollable --}}
            <div class="flex-1 overflow-y-auto p-6 space-y-4">

                <div>
                    <label class="block font-bold text-slate-700 mb-1 uppercase tracking-wider text-[10px]">
                        Salam Pembuka (*Greeting Message*) *
                    </label>
                    <input type="hidden" name="greeting_message" id="input-greeting">
                    <div class="ql-wrapper">
                        <div id="editor-greeting" style="min-height:120px;"></div>
                    </div>
                    <p class="text-[10px] text-slate-400 mt-1">Tulis pesan salam pembuka menggunakan editor di atas. Tebal, miring, daftar, dll tersedia di toolbar.</p>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1 uppercase tracking-wider text-[10px]">
                        Pesan Default saat Tidak Paham (*Fallback Reply*) *
                    </label>
                    <input type="hidden" name="default_reply" id="input-fallback">
                    <div class="ql-wrapper">
                        <div id="editor-fallback" style="min-height:100px;"></div>
                    </div>
                    <p class="text-[10px] text-slate-400 mt-1">Respon yang ditampilkan jika pertanyaan warga belum cocok dengan kata kunci FAQ manapun.</p>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1 uppercase tracking-wider text-[10px]">
                        Teks Bubble Mengambang (*Floating Prompt*)
                    </label>
                    <input type="text" name="floating_prompt" value="{{ $setting->floating_prompt }}" placeholder="Contoh: Ada yang bisa dibantu seputar surat desa?"
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-medium text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-600 bg-slate-50/50">
                    <p class="text-[10px] text-slate-400 mt-1">Muncul sebagai balon teks kecil di atas tombol chat melayang di pojok kanan bawah.</p>
                </div>

                <div class="p-3 bg-emerald-50/70 border border-emerald-200 rounded-xl flex items-center justify-between">
                    <div>
                        <p class="font-bold text-emerald-900 text-xs">Aktifkan Widget Chatbot di Portal Warga</p>
                        <p class="text-[10px] text-emerald-700">Jika dinonaktifkan, ikon dan jendela chatbot akan disembunyikan dari publik.</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ $setting->is_active ? 'checked' : '' }} class="sr-only peer">
                        <div class="w-9 h-5 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-emerald-600"></div>
                    </label>
                </div>

                <!-- Pengaturan Shift Live Chat -->
                <div class="border-t border-slate-200 pt-3 space-y-3">
                    <div class="p-3 bg-blue-50/70 border border-blue-200 rounded-xl flex items-center justify-between">
                        <div>
                            <p class="font-bold text-blue-950 text-xs">Aktifkan Shift Live Chat Petugas Loket (On Shift)</p>
                            <p class="text-[10px] text-blue-700">Jika dimatikan, chatbot akan memberikan notifikasi bahwa loket sedang tutup / hadir kembali besok.</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="is_livechat_active" value="1" {{ $setting->is_livechat_active ? 'checked' : '' }} class="sr-only peer">
                            <div class="w-9 h-5 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-blue-600"></div>
                        </label>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-700 mb-1 uppercase tracking-wider text-[10px]">
                            Jam Operasional Pelayanan Loket
                        </label>
                        <input type="text" name="livechat_operating_hours" value="{{ $setting->livechat_operating_hours ?? 'Senin - Jumat, 08.00 - 15.00 WIB' }}" placeholder="Contoh: Senin - Jumat, 08.00 - 15.00 WIB"
                               class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-medium text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-600 bg-slate-50/50">
                    </div>

                    <div>
                        <label class="block font-bold text-slate-700 mb-1 uppercase tracking-wider text-[10px]">
                            Pesan Notifikasi saat Loket Tutup / Off Shift (Muncul di Chatbot Warga)
                        </label>
                        <textarea name="livechat_offline_message" rows="3" placeholder="Tuliskan pesan notifikasi yang akan dibaca warga di chatbot saat loket tutup..."
                                  class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-medium text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-600 bg-slate-50/50 leading-relaxed">{{ $setting->livechat_offline_message }}</textarea>
                    </div>
                </div>

            </div>{{-- end scrollable body --}}

            {{-- Footer: tidak ikut scroll --}}
            <div class="px-6 py-4 border-t border-slate-100 flex justify-end gap-2 shrink-0 bg-white rounded-b-2xl">
                <button type="button" onclick="closeModalSettings()" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl transition">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 bg-emerald-800 hover:bg-emerald-900 text-white font-bold rounded-xl shadow transition">
                    Simpan Pengaturan
                </button>
            </div>
        </form>

    </div>
</div>

<script>
// ── Konfigurasi toolbar Quill yang dipakai ──────────────────────────────────
const QUILL_TOOLBAR = [
    [{ 'header': [1, 2, 3, false] }],
    ['bold', 'italic', 'underline'],
    [{ 'list': 'ordered' }, { 'list': 'bullet' }],
    ['clean']
];

// ── Inisialisasi editor untuk modal Pengaturan Pesan Utama ──────────────────
let quillGreeting = null;
let quillFallback = null;

function initSettingsEditors() {
    if (!quillGreeting) {
        quillGreeting = new Quill('#editor-greeting', {
            theme: 'snow',
            placeholder: 'Tulis salam pembuka chatbot di sini...',
            modules: { toolbar: QUILL_TOOLBAR }
        });
    }
    if (!quillFallback) {
        quillFallback = new Quill('#editor-fallback', {
            theme: 'snow',
            placeholder: 'Tulis pesan fallback di sini...',
            modules: { toolbar: QUILL_TOOLBAR }
        });
    }

    // Isi editor dengan konten saat ini dari server
    quillGreeting.root.innerHTML = {!! json_encode($setting->greeting_message) !!};
    quillFallback.root.innerHTML = {!! json_encode($setting->default_reply) !!};
}

// Sync konten Quill ke hidden input sebelum form submit
document.querySelector('#modal-settings form').addEventListener('submit', function() {
    document.getElementById('input-greeting').value = quillGreeting ? quillGreeting.root.innerHTML : '';
    document.getElementById('input-fallback').value = quillFallback ? quillFallback.root.innerHTML : '';
});

// ── Inisialisasi editor untuk modal FAQ ─────────────────────────────────────
let quillFaqReply = null;

function initFaqEditor() {
    if (!quillFaqReply) {
        quillFaqReply = new Quill('#editor-faq-reply', {
            theme: 'snow',
            placeholder: 'Tuliskan jawaban bot di sini...',
            modules: { toolbar: QUILL_TOOLBAR }
        });
    }
}

// Sync konten Quill ke hidden input sebelum form submit
document.getElementById('faq-form').addEventListener('submit', function() {
    document.getElementById('form-faq-reply').value = quillFaqReply ? quillFaqReply.root.innerHTML : '';
});

// ── Filter tabel FAQ ────────────────────────────────────────────────────────
function filterFaqs(query) {
    var q = query.toLowerCase().trim();
    var rows = document.querySelectorAll('.faq-row');
    rows.forEach(function(row) {
        var text = row.getAttribute('data-search') || '';
        row.style.display = (q === '' || text.indexOf(q) !== -1) ? '' : 'none';
    });
}

// ── Modal FAQ: Tambah ───────────────────────────────────────────────────────
function openModalFaq() {
    initFaqEditor();
    document.getElementById('modal-faq-title').innerHTML = '<i class="fa-solid fa-robot text-emerald-700"></i><span>Tambah Topik Tanya Jawab Chatbot</span>';
    document.getElementById('faq-form').action = "{{ route('admin.chatbot.faqs.store') }}";
    document.getElementById('method-faq-container').innerHTML = '';

    document.getElementById('form-faq-label').value = '';
    document.getElementById('form-faq-keywords').value = '';
    document.getElementById('form-faq-reply').value = '';
    document.getElementById('form-faq-order').value = '';
    document.getElementById('form-faq-chip').checked = false;
    document.getElementById('form-faq-active').checked = true;
    if (quillFaqReply) quillFaqReply.root.innerHTML = '';

    document.getElementById('modal-faq').classList.remove('hidden');
}

// ── Modal FAQ: Edit ─────────────────────────────────────────────────────────
function openModalEditFaq(faq) {
    initFaqEditor();
    document.getElementById('modal-faq-title').innerHTML = '<i class="fa-solid fa-pen-to-square text-emerald-700"></i><span>Edit Topik Tanya Jawab Chatbot</span>';
    document.getElementById('faq-form').action = "/admin/chatbot/faqs/" + faq.id;
    document.getElementById('method-faq-container').innerHTML = '<input type="hidden" name="_method" value="PUT">';

    document.getElementById('form-faq-label').value = faq.question_label || '';
    document.getElementById('form-faq-keywords').value = faq.keywords || '';
    document.getElementById('form-faq-reply').value = faq.reply || '';
    document.getElementById('form-faq-order').value = faq.order_num || '';
    document.getElementById('form-faq-chip').checked = !!faq.is_quick_chip;
    document.getElementById('form-faq-active').checked = !!faq.is_active;
    if (quillFaqReply) quillFaqReply.root.innerHTML = faq.reply || '';

    document.getElementById('modal-faq').classList.remove('hidden');
}

function closeModalFaq() {
    document.getElementById('modal-faq').classList.add('hidden');
}

function openModalSettings() {
    initSettingsEditors();
    document.getElementById('modal-settings').classList.remove('hidden');
}

function closeModalSettings() {
    document.getElementById('modal-settings').classList.add('hidden');
}
</script>
@endsection
