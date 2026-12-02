@extends('layouts.admin')

@section('title', 'Kelola Dana Desa (APBDes) - Pemdes Sukamaju')
@section('page_title', 'Transparansi Dana Desa & APBDes')

@section('content')

<div class="space-y-6">

    {{-- Top Header Card --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <div class="inline-flex items-center gap-2 bg-emerald-50 text-emerald-800 text-[10px] font-extrabold px-3 py-1 rounded-full border border-emerald-200 mb-2">
                <i class="fa-solid fa-coins text-emerald-600"></i>
                <span>ANGGARAN APBDes TAHUN {{ $budget->year }}</span>
            </div>
            <h3 class="font-extrabold text-lg text-slate-900 flex items-center gap-2">
                <i class="fa-solid fa-landmark text-emerald-700"></i>
                {{ $budget->title }}
            </h3>
            <p class="text-xs text-slate-500 mt-1">Kelola pos alokasi dana desa secara praktis. Persentase dan diagram visualisasi dihitung otomatis.</p>
        </div>
        <div class="flex items-center gap-2.5">
            <button type="button" onclick="openModalSettings()"
                    class="inline-flex items-center gap-2 px-3.5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition border border-slate-200">
                <i class="fa-solid fa-gear text-slate-500"></i>
                <span>Ubah Tahun / Judul</span>
            </button>
            <a href="{{ route('home') }}#apbdes" target="_blank"
               class="inline-flex items-center gap-2 px-4 py-2.5 bg-emerald-800 hover:bg-emerald-900 text-white font-bold text-xs rounded-xl transition shadow-sm active:scale-95">
                <i class="fa-solid fa-arrow-up-right-from-square text-amber-300"></i>
                <span>Lihat di Halaman Depan</span>
            </a>
        </div>
    </div>

    {{-- Stats Summary Row --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 flex items-center justify-center shrink-0 border border-emerald-100">
                <i class="fa-solid fa-money-bill-wave text-emerald-700 text-xl"></i>
            </div>
            <div>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Total Anggaran Desa</p>
                <p class="text-xl font-black text-slate-900 mt-0.5">Rp {{ number_format($totalAmount, 0, ',', '.') }}</p>
                <p class="text-[10px] text-emerald-700 font-bold mt-0.5">
                    <i class="fa-solid fa-calculator mr-1"></i>Akumulasi otomatis
                </p>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-amber-50 flex items-center justify-center shrink-0 border border-amber-100">
                <i class="fa-solid fa-layer-group text-amber-600 text-xl"></i>
            </div>
            <div>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Jumlah Pos Alokasi</p>
                <p class="text-xl font-black text-slate-900 mt-0.5">{{ $items->count() }} Pos Dana</p>
                <p class="text-[10px] text-amber-600 font-bold mt-0.5">
                    <i class="fa-solid fa-check mr-1"></i>Aktif ditayangkan
                </p>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-teal-50 flex items-center justify-center shrink-0 border border-teal-100">
                <i class="fa-solid fa-chart-pie text-teal-600 text-xl"></i>
            </div>
            <div>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Persentase Terbagi</p>
                <p class="text-xl font-black text-slate-900 mt-0.5">{{ $items->count() > 0 ? '100%' : '0%' }}</p>
                <p class="text-[10px] text-teal-600 font-bold mt-0.5">
                    <i class="fa-solid fa-wand-magic-sparkles mr-1"></i>Dihitung otomatis
                </p>
            </div>
        </div>
    </div>

    {{-- Main 2-Column Grid: Form & List vs Chart --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        {{-- LEFT COLUMN: Input Form & Item List (7 cols) --}}
        <div class="lg:col-span-7 space-y-6">

            {{-- Form Tambah Pos Dana --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-xl bg-emerald-100/70 text-emerald-800 flex items-center justify-center font-bold text-sm">
                            <i class="fa-solid fa-plus text-xs"></i>
                        </div>
                        <div>
                            <h4 class="font-extrabold text-sm text-slate-900">Tambah Pos Alokasi Dana</h4>
                            <p class="text-[11px] text-slate-400">Inputkan nama dana, jumlah, dan keterangan.</p>
                        </div>
                    </div>
                </div>

                <form action="{{ route('admin.budgets.items.store') }}" method="POST" class="p-6 space-y-4" id="form-tambah-dana">
                    @csrf

                    {{-- Nama Dana --}}
                    <div>
                        <label class="block text-[11px] font-extrabold text-slate-600 uppercase tracking-wider mb-1.5">
                            Nama Dana / Pos Alokasi <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <i class="fa-solid fa-tag absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                            <input type="text" name="name" required maxlength="200"
                                   value="{{ old('name') }}"
                                   placeholder="misal: Bidang Pembangunan Desa, BLT & UMKM, dsb"
                                   class="w-full pl-9 pr-4 py-2.5 rounded-xl border border-slate-300 text-sm font-semibold text-slate-900 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 transition">
                        </div>
                    </div>

                    {{-- Jumlah (Rupiah) & Preview Persentase --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[11px] font-extrabold text-slate-600 uppercase tracking-wider mb-1.5">
                                Jumlah Anggaran (Rp) <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-xs font-black text-slate-500">Rp</span>
                                <input type="text" name="amount" id="input-tambah-amount" required
                                       value="{{ old('amount') }}"
                                       placeholder="misal: 1.144.000.000"
                                       oninput="formatRupiahInput(this); updateLivePercentagePreview();"
                                       class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-300 text-sm font-black text-slate-900 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 transition">
                            </div>
                            <p class="text-[10px] text-slate-400 mt-1" id="preview-rupiah-text">Ketik nominal tanpa titik atau dengan titik.</p>
                        </div>

                        <div>
                            <label class="block text-[11px] font-extrabold text-slate-600 uppercase tracking-wider mb-1.5">
                                Persentase Hasil
                            </label>
                            <div class="h-[42px] px-3.5 bg-emerald-50/70 border border-emerald-200 rounded-xl flex items-center justify-between">
                                <span class="text-xs font-extrabold text-emerald-800" id="live-percentage-badge">
                                    <i class="fa-solid fa-wand-magic-sparkles mr-1 text-emerald-600"></i> Otomatis
                                </span>
                                <span class="text-[10px] text-emerald-600 font-semibold">(dihitung sistem)</span>
                            </div>
                            <p class="text-[10px] text-slate-400 mt-1">Dihitung otomatis terhadap total keseluruhan dana.</p>
                        </div>
                    </div>

                    {{-- Keterangan --}}
                    <div>
                        <label class="block text-[11px] font-extrabold text-slate-600 uppercase tracking-wider mb-1.5">
                            Keterangan Rinci (Opsional)
                        </label>
                        <div class="relative">
                            <i class="fa-solid fa-align-left absolute left-3.5 top-3 text-slate-400 text-xs"></i>
                            <textarea name="description" rows="2" maxlength="500"
                                      placeholder="misal: Pembangunan Jalan Rabat Beton RT 01-04, Drainase Dusun, Posyandu"
                                      class="w-full pl-9 pr-4 py-2.5 rounded-xl border border-slate-300 text-sm text-slate-900 bg-slate-50/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 transition resize-none">{{ old('description') }}</textarea>
                        </div>
                    </div>

                    <div class="pt-2 flex justify-end">
                        <button type="submit"
                                class="px-5 py-2.5 bg-emerald-800 hover:bg-emerald-900 text-white font-bold text-xs rounded-xl shadow-md transition flex items-center gap-2 active:scale-95">
                            <i class="fa-solid fa-plus text-amber-300"></i>
                            <span>Simpan Pos Dana</span>
                        </button>
                    </div>
                </form>
            </div>

            {{-- Tabel Daftar Pos Dana Desa --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h4 class="font-bold text-sm text-slate-900">Daftar Alokasi Pos Dana Desa</h4>
                        <p class="text-[11px] text-slate-400">Pos dana yang aktif ditampilkan di website desa.</p>
                    </div>
                    <span class="text-xs font-extrabold bg-slate-100 text-slate-700 px-2.5 py-1 rounded-lg">
                        {{ $items->count() }} Data
                    </span>
                </div>

                @if($items->isEmpty())
                    <div class="text-center py-12 px-4 text-slate-400">
                        <div class="w-12 h-12 mx-auto rounded-2xl bg-slate-100 flex items-center justify-center mb-3">
                            <i class="fa-solid fa-coins text-2xl text-slate-300"></i>
                        </div>
                        <p class="text-sm font-bold text-slate-700">Belum ada pos dana desa</p>
                        <p class="text-xs text-slate-400 mt-1">Gunakan formulir di atas untuk menambahkan pos alokasi dana pertama.</p>
                    </div>
                @else
                    <div class="divide-y divide-slate-100">
                        @foreach($items as $idx => $item)
                        @php
                            $color = $chartColors[$idx] ?? '#047857';
                        @endphp
                        <div class="p-5 hover:bg-slate-50/70 transition flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="space-y-1.5 flex-1">
                                <div class="flex items-center gap-2">
                                    <span class="w-3 h-3 rounded-full shrink-0" style="background-color: {{ $color }};"></span>
                                    <h5 class="font-extrabold text-sm text-slate-900">{{ $item->name }}</h5>
                                </div>
                                @if($item->description)
                                    <p class="text-xs text-slate-500 pl-5 leading-relaxed">{{ $item->description }}</p>
                                @endif
                                <div class="flex items-center gap-4 pl-5 pt-1">
                                    <span class="text-xs font-black text-slate-800">
                                        {{ $item->formatted_amount }}
                                    </span>
                                    <div class="flex items-center gap-2">
                                        <div class="w-16 h-1.5 bg-slate-200 rounded-full overflow-hidden">
                                            <div class="h-full rounded-full" style="width: {{ $item->percentage }}%; background-color: {{ $color }};"></div>
                                        </div>
                                        <span class="text-[11px] font-black px-2 py-0.5 rounded-full text-emerald-800 bg-emerald-100 border border-emerald-200">
                                            {{ $item->percentage }}%
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center gap-2 self-end sm:self-center pl-5 sm:pl-0">
                                <button type="button"
                                        onclick="openEditItem({{ $item->id }}, '{{ addslashes($item->name) }}', {{ $item->amount }}, '{{ addslashes($item->description ?? '') }}')"
                                        class="px-3 py-1.5 text-xs font-bold rounded-lg bg-slate-100 hover:bg-emerald-100 text-slate-600 hover:text-emerald-800 flex items-center gap-1.5 transition">
                                    <i class="fa-solid fa-pen-to-square text-[11px]"></i>
                                    <span>Edit</span>
                                </button>
                                <form action="{{ route('admin.budgets.items.destroy', $item->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button"
                                            data-confirm="Yakin ingin menghapus pos dana '{{ addslashes($item->name) }}'? Persentase pos lain akan otomatis dihitung ulang."
                                            data-confirm-title="Hapus Pos Anggaran"
                                            data-confirm-icon="warning"
                                            data-confirm-btn="Ya, Hapus"
                                            data-confirm-color="#e11d48"
                                            class="px-3 py-1.5 text-xs font-bold rounded-lg bg-slate-100 hover:bg-rose-100 text-slate-600 hover:text-rose-700 flex items-center gap-1.5 transition">
                                        <i class="fa-solid fa-trash-can text-[11px]"></i>
                                        <span>Hapus</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>

        {{-- RIGHT COLUMN: Visualisasi Chart Otomatis (5 cols) --}}
        <div class="lg:col-span-5 space-y-6">

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                <div class="flex items-center justify-between pb-4 mb-4 border-b border-slate-100">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center">
                            <i class="fa-solid fa-chart-pie text-sm"></i>
                        </div>
                        <div>
                            <h4 class="font-extrabold text-sm text-slate-900">Chart Visualisasi Otomatis</h4>
                            <p class="text-[11px] text-slate-400">Dihasilkan otomatis dari inputan dana.</p>
                        </div>
                    </div>
                    <span class="text-[10px] font-bold px-2 py-0.5 bg-emerald-100 text-emerald-800 rounded-md">Live Preview</span>
                </div>

                {{-- Chart Container --}}
                <div class="relative py-2 flex flex-col items-center">
                    <div class="relative w-56 h-56">
                        <canvas id="budgetDonutChart" width="224" height="224"></canvas>
                        {{-- Center Text in Donut --}}
                        <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none text-center">
                            <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider">Total</span>
                            <span class="text-sm font-black text-slate-900 px-2" id="chart-center-amount">
                                @if($totalAmount >= 1000000000)
                                    Rp {{ number_format($totalAmount / 1000000000, 2, ',', '.') }} M
                                @elseif($totalAmount >= 1000000)
                                    Rp {{ number_format($totalAmount / 1000000, 1, ',', '.') }} Jt
                                @else
                                    Rp {{ number_format($totalAmount, 0, ',', '.') }}
                                @endif
                            </span>
                            <span class="text-[9px] font-bold text-emerald-600">100% Terpetakan</span>
                        </div>
                    </div>
                </div>

                {{-- Legend & Breakdown List --}}
                <div class="mt-5 pt-4 border-t border-slate-100 space-y-2.5">
                    <p class="text-[11px] font-extrabold text-slate-500 uppercase tracking-wider mb-2">Rincian Persentase Otomatis</p>
                    @forelse($items as $idx => $item)
                        @php $c = $chartColors[$idx] ?? '#047857'; @endphp
                        <div class="flex items-center justify-between p-2.5 rounded-xl bg-slate-50/70 border border-slate-100 text-xs">
                            <div class="flex items-center gap-2.5 min-w-0 pr-2">
                                <span class="w-3 h-3 rounded-md shrink-0" style="background-color: {{ $c }};"></span>
                                <span class="font-bold text-slate-800 truncate">{{ $item->name }}</span>
                            </div>
                            <div class="text-right shrink-0">
                                <span class="font-black text-slate-900 block">{{ $item->percentage }}%</span>
                                <span class="text-[10px] text-slate-400">{{ $item->formatted_amount }}</span>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 italic text-center py-2">Belum ada data untuk ditampilkan pada chart.</p>
                    @endforelse
                </div>

                <div class="mt-4 p-3 bg-slate-50 border border-slate-200/80 rounded-xl flex items-start gap-2.5 text-[11px] text-slate-500">
                    <i class="fa-solid fa-circle-info text-emerald-600 mt-0.5 shrink-0"></i>
                    <span>Setiap kali Anda menambah, mengubah nominal, atau menghapus pos dana, seluruh persentase dan diagram lingkaran di atas akan otomatis terkalkulasi ulang secara akurat.</span>
                </div>
            </div>

        </div>

    </div>

</div>

{{-- ============================================================
     MODAL EDIT POS DANA
============================================================ --}}
<div id="modal-edit-item" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg border border-slate-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/60">
            <h5 class="font-bold text-slate-900 text-sm flex items-center gap-2">
                <i class="fa-solid fa-pen-to-square text-emerald-700"></i>
                Edit Pos Alokasi Dana
            </h5>
            <button onclick="closeEditItem()" class="w-8 h-8 rounded-xl bg-white hover:bg-slate-200 border border-slate-200 flex items-center justify-center text-slate-500 transition">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        <form id="form-edit-item" method="POST" class="p-6 space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-[11px] font-extrabold text-slate-600 uppercase tracking-wider mb-1.5">
                    Nama Dana / Pos Alokasi <span class="text-red-500">*</span>
                </label>
                <input type="text" name="name" id="edit-name" required maxlength="200"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm font-semibold text-slate-900 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 transition">
            </div>

            <div>
                <label class="block text-[11px] font-extrabold text-slate-600 uppercase tracking-wider mb-1.5">
                    Jumlah Anggaran (Rp) <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-xs font-black text-slate-500">Rp</span>
                    <input type="text" name="amount" id="edit-amount" required
                           oninput="formatRupiahInput(this)"
                           class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-300 text-sm font-black text-slate-900 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 transition">
                </div>
                <p class="text-[10px] text-slate-400 mt-1">Persentase akan otomatis dihitung ulang setelah disimpan.</p>
            </div>

            <div>
                <label class="block text-[11px] font-extrabold text-slate-600 uppercase tracking-wider mb-1.5">
                    Keterangan Rinci (Opsional)
                </label>
                <textarea name="description" id="edit-description" rows="2" maxlength="500"
                          class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm text-slate-900 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 transition resize-none"></textarea>
            </div>

            <div class="flex justify-end gap-2.5 pt-3 border-t border-slate-100">
                <button type="button" onclick="closeEditItem()"
                        class="px-4 py-2.5 text-xs font-bold text-slate-600 bg-white border border-slate-300 rounded-xl hover:bg-slate-100 transition">
                    Batal
                </button>
                <button type="submit"
                        class="px-5 py-2.5 text-xs font-bold text-white bg-emerald-800 hover:bg-emerald-900 rounded-xl shadow transition active:scale-95 flex items-center gap-1.5">
                    <i class="fa-solid fa-floppy-disk text-amber-300"></i>
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ============================================================
     MODAL PENGATURAN TAHUN & JUDUL
============================================================ --}}
<div id="modal-settings" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg border border-slate-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/60">
            <h5 class="font-bold text-slate-900 text-sm flex items-center gap-2">
                <i class="fa-solid fa-gear text-emerald-700"></i>
                Pengaturan Laporan APBDes
            </h5>
            <button onclick="closeModalSettings()" class="w-8 h-8 rounded-xl bg-white hover:bg-slate-200 border border-slate-200 flex items-center justify-center text-slate-500 transition">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        <form action="{{ route('admin.budgets.settings.update') }}" method="POST" class="p-6 space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-[11px] font-extrabold text-slate-600 uppercase tracking-wider mb-1.5">Tahun <span class="text-red-500">*</span></label>
                    <input type="number" name="year" value="{{ old('year', $budget->year) }}" required min="2020" max="2035"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm font-bold text-slate-900 bg-slate-50 focus:outline-none focus:ring-2 focus:ring-emerald-500 transition">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-[11px] font-extrabold text-slate-600 uppercase tracking-wider mb-1.5">Judul Laporan <span class="text-red-500">*</span></label>
                    <input type="text" name="title" value="{{ old('title', $budget->title) }}" required maxlength="150"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm font-bold text-slate-900 bg-slate-50 focus:outline-none focus:ring-2 focus:ring-emerald-500 transition">
                </div>
            </div>

            <div>
                <label class="block text-[11px] font-extrabold text-slate-600 uppercase tracking-wider mb-1.5">Deskripsi Ringkas</label>
                <textarea name="description" rows="2"
                          class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm text-slate-900 bg-slate-50 focus:outline-none focus:ring-2 focus:ring-emerald-500 transition resize-none"
                          placeholder="Keterangan pengantar laporan...">{{ old('description', $budget->description) }}</textarea>
            </div>

            <div class="flex justify-end gap-2.5 pt-3 border-t border-slate-100">
                <button type="button" onclick="closeModalSettings()"
                        class="px-4 py-2.5 text-xs font-bold text-slate-600 bg-white border border-slate-300 rounded-xl hover:bg-slate-100 transition">
                    Batal
                </button>
                <button type="submit"
                        class="px-5 py-2.5 text-xs font-bold text-white bg-emerald-800 hover:bg-emerald-900 rounded-xl shadow transition active:scale-95 flex items-center gap-1.5">
                    <i class="fa-solid fa-floppy-disk text-amber-300"></i>
                    <span>Simpan Pengaturan</span>
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Format Rupiah Input with thousand separator dots
    function formatRupiahInput(input) {
        let val = input.value.replace(/\D/g, '');
        if (val) {
            input.value = new Intl.NumberFormat('id-ID').format(val);
        } else {
            input.value = '';
        }
    }

    // Current total in memory
    const currentTotalAmount = {{ (float) $totalAmount }};

    function updateLivePercentagePreview() {
        const inputVal = document.getElementById('input-tambah-amount').value.replace(/\D/g, '');
        const badge = document.getElementById('live-percentage-badge');
        const previewText = document.getElementById('preview-rupiah-text');

        if (!inputVal || parseInt(inputVal) <= 0) {
            badge.innerHTML = '<i class="fa-solid fa-wand-magic-sparkles mr-1 text-emerald-600"></i> Otomatis';
            previewText.textContent = 'Ketik nominal tanpa titik atau dengan titik.';
            return;
        }

        const newAmount = parseFloat(inputVal);
        const projectedTotal = currentTotalAmount + newAmount;
        const projectedPct = ((newAmount / projectedTotal) * 100).toFixed(1);

        badge.innerHTML = `<i class="fa-solid fa-calculator mr-1"></i> Estimasi: ~${projectedPct}%`;
        previewText.textContent = `Nominal: Rp ${new Intl.NumberFormat('id-ID').format(newAmount)}`;
    }

    // Modal Edit Item
    const baseItemUpdateUrl = "{{ url('admin/budgets/items') }}/";

    function openEditItem(id, name, rawAmount, description) {
        document.getElementById('form-edit-item').action = baseItemUpdateUrl + id;
        document.getElementById('edit-name').value = name;
        document.getElementById('edit-amount').value = new Intl.NumberFormat('id-ID').format(rawAmount);
        document.getElementById('edit-description').value = description;
        document.getElementById('modal-edit-item').classList.remove('hidden');
    }

    function closeEditItem() {
        document.getElementById('modal-edit-item').classList.add('hidden');
    }

    document.getElementById('modal-edit-item').addEventListener('click', function(e) {
        if (e.target === this) closeEditItem();
    });

    // Modal Settings
    function openModalSettings() {
        document.getElementById('modal-settings').classList.remove('hidden');
    }

    function closeModalSettings() {
        document.getElementById('modal-settings').classList.add('hidden');
    }

    document.getElementById('modal-settings').addEventListener('click', function(e) {
        if (e.target === this) closeModalSettings();
    });

    // ==========================================
    // INITIALIZE CHART.JS DOUGHNUT CHART
    // ==========================================
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('budgetDonutChart').getContext('2d');

        const labels = @json($chartLabels);
        const data = @json($chartData);
        const percentages = @json($chartPercentages);
        const colors = @json($chartColors);

        // Fallback placeholder if empty
        const chartLabels = labels.length > 0 ? labels : ['Belum ada pos dana'];
        const chartData = data.length > 0 ? data : [1];
        const chartColors = colors.length > 0 ? colors : ['#cbd5e1'];

        // Use card background color for segment borders (dark mode aware)
        const cardEl = document.querySelector('.rounded-2xl.bg-white') || document.body;
        const isDark = document.documentElement.classList.contains('dark');
        const borderCol = isDark ? '#131f35' : '#ffffff';

        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: chartLabels,
                datasets: [{
                    data: chartData,
                    backgroundColor: chartColors,
                    borderWidth: 3,
                    borderColor: borderCol,
                    hoverOffset: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                cutout: '72%',
                plugins: {
                    legend: {
                        display: false // We use our custom legend below the chart
                    },
                    tooltip: {
                        backgroundColor: '#0f172a',
                        titleColor: '#ffffff',
                        bodyColor: '#e2e8f0',
                        padding: 12,
                        cornerRadius: 10,
                        callbacks: {
                            label: function(context) {
                                if (data.length === 0) return ' Belum ada data';
                                const idx = context.dataIndex;
                                const val = context.raw;
                                const formatted = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(val);
                                const pct = percentages[idx] !== undefined ? ` (${percentages[idx]}%)` : '';
                                return ` ${formatted}${pct}`;
                            }
                        }
                    }
                },
                animation: {
                    animateScale: true,
                    animateRotate: true
                }
            }
        });
    });
</script>
@endpush

@endsection
