@extends('layouts.admin')

@section('title', 'Kelola Perangkat Desa - Pemdes Sukamaju')
@section('page_title', 'Struktur Organisasi & Aparatur Desa')

@section('content')

    <div class="space-y-6">

        <!-- Header Action Card -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <div class="inline-flex items-center gap-2 bg-emerald-50 text-emerald-800 text-[10px] font-extrabold px-2.5 py-0.5 rounded-full border border-emerald-200 mb-2">
                    <i class="fa-solid fa-sitemap text-emerald-600"></i>
                    <span>PERIODE 2021 – 2027</span>
                </div>
                <h3 class="font-extrabold text-base text-slate-900 flex items-center gap-2">
                    <i class="fa-solid fa-users text-emerald-700"></i>
                    Struktur Organisasi Pemerintah Desa Sukamaju
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">Kelola susunan pimpinan, sekretariat, seksi pelaksana teknis, dan kepala dusun.</p>
            </div>
            
            <button onclick="openModalTambahOfficial()" class="px-4 py-2.5 bg-emerald-800 hover:bg-emerald-900 text-white font-bold text-xs rounded-xl shadow-md transition flex items-center gap-2 active:scale-95">
                <i class="fa-solid fa-user-plus text-amber-300"></i>
                <span>Tambah Aparatur Desa</span>
            </button>
        </div>

        <!-- Filter Kategori Tabs -->
        <div class="flex flex-wrap items-center gap-2 bg-white p-2 rounded-2xl border border-slate-200 shadow-xs">
            <button onclick="filterCategory('all', this)" class="category-btn px-3.5 py-1.5 rounded-xl text-xs font-bold transition bg-emerald-800 text-white shadow-xs">
                Semua ({{ $officials->count() }})
            </button>
            <button onclick="filterCategory('Pimpinan', this)" class="category-btn px-3.5 py-1.5 rounded-xl text-xs font-bold transition text-slate-600 hover:bg-slate-100">
                Pimpinan ({{ $officials->where('category', 'Pimpinan')->count() }})
            </button>
            <button onclick="filterCategory('Sekretariat Desa', this)" class="category-btn px-3.5 py-1.5 rounded-xl text-xs font-bold transition text-slate-600 hover:bg-slate-100">
                Sekretariat ({{ $officials->where('category', 'Sekretariat Desa')->count() }})
            </button>
            <button onclick="filterCategory('Pelaksana Teknis', this)" class="category-btn px-3.5 py-1.5 rounded-xl text-xs font-bold transition text-slate-600 hover:bg-slate-100">
                Pelaksana Teknis ({{ $officials->where('category', 'Pelaksana Teknis')->count() }})
            </button>
            <button onclick="filterCategory('Pelaksana Kewilayahan', this)" class="category-btn px-3.5 py-1.5 rounded-xl text-xs font-bold transition text-slate-600 hover:bg-slate-100">
                Kewilayahan / Kadus ({{ $officials->where('category', 'Pelaksana Kewilayahan')->count() }})
            </button>
        </div>

        <!-- Grid Cards Aparatur Desa -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4" id="officials-grid">
            @forelse($officials as $official)
            <div class="official-card bg-white rounded-2xl border border-slate-200 shadow-sm p-5 flex flex-col justify-between hover:border-emerald-500 hover:shadow-md transition"
                 data-category="{{ $official->category ?? 'Pelaksana Teknis' }}">
                <div class="space-y-3 text-center">
                    
                    <!-- Avatar / Foto -->
                    <div class="relative w-20 h-20 mx-auto">
                        @if($official->image)
                            <img src="{{ asset('storage/' . $official->image) }}" alt="{{ $official->name }}" class="w-20 h-20 rounded-2xl object-cover object-top border-2 border-emerald-300 shadow-sm">
                        @else
                            <div class="w-20 h-20 rounded-2xl bg-emerald-800 text-amber-300 flex items-center justify-center font-extrabold text-xl shadow-sm border-2 border-emerald-600">
                                @if(str_contains(strtolower($official->position), 'kepala desa'))
                                    <i class="fa-solid fa-user-tie text-2xl text-amber-300"></i>
                                @else
                                    <i class="fa-solid fa-user text-2xl text-emerald-200"></i>
                                @endif
                            </div>
                        @endif
                        <span class="absolute -top-1 -right-1 w-5 h-5 rounded-full bg-slate-900 text-white font-mono font-bold text-[10px] flex items-center justify-center shadow">
                            {{ $official->order_num }}
                        </span>
                    </div>

                    <div>
                        <!-- Category Badge -->
                        @php
                            $badgeColor = $official->category === 'Pimpinan' 
                                ? 'bg-amber-100 text-amber-800 border-amber-300' 
                                : 'bg-emerald-50 text-emerald-800 border-emerald-200';
                        @endphp
                        <span class="text-[9px] font-bold uppercase tracking-wider {{ $badgeColor }} border px-2.5 py-0.5 rounded-full inline-flex items-center justify-center whitespace-nowrap mb-1">
                            {{ $official->category ?? 'Pelaksana Teknis' }}
                        </span>

                        <h4 class="font-extrabold text-slate-900 text-sm leading-snug">{{ $official->name }}</h4>
                        
                        <p class="text-xs font-bold text-emerald-700 mt-0.5">
                            {{ $official->position }}
                        </p>

                        @if($official->nip)
                            <p class="text-[10px] text-slate-400 font-mono mt-0.5">NIP: {{ $official->nip }}</p>
                        @endif
                    </div>
                </div>

                <!-- Action buttons footer -->
                <div class="pt-4 mt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                    <span class="text-[10px] font-bold {{ $official->status === 'Aktif' ? 'text-emerald-700 bg-emerald-100' : 'text-slate-500 bg-slate-100' }} px-2.5 py-0.5 rounded-full inline-flex items-center whitespace-nowrap">
                        <span class="w-1.5 h-1.5 rounded-full {{ $official->status === 'Aktif' ? 'bg-emerald-600' : 'bg-slate-400' }} mr-1.5"></span>
                        <span>{{ $official->status }}</span>
                    </span>
                    <div class="space-x-1">
                        <button onclick='openModalEditOfficial(@json($official))' class="px-2.5 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-lg transition text-[11px]">
                            <i class="fa-solid fa-pen-to-square mr-1"></i>Edit
                        </button>
                        <form action="{{ route('admin.officials.destroy', $official->id) }}" method="POST" class="inline-block">
                            @csrf
                            @method('DELETE')
                            <button type="button"
                                    data-confirm="Apakah Anda yakin ingin menghapus data aparatur desa {{ $official->name }}?"
                                    data-confirm-title="Hapus Aparatur Desa"
                                    data-confirm-icon="warning"
                                    data-confirm-btn="Ya, Hapus"
                                    data-confirm-color="#e11d48"
                                    class="px-2.5 py-1 bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold rounded-lg border border-rose-200 transition text-[11px]">
                                <i class="fa-solid fa-trash mr-1"></i>Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-full bg-white rounded-2xl border border-slate-200 p-12 text-center text-slate-400 text-xs">
                Belum ada data aparatur desa. Klik tombol "Tambah Aparatur Desa".
            </div>
            @endforelse
        </div>

    </div>

    <!-- MODAL FORM TAMBAH / EDIT APARATUR DESA -->
    <div id="modal-official" class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-lg w-full border border-slate-200 shadow-2xl overflow-hidden animate-in fade-in zoom-in-95 duration-150">
            
            <div class="px-6 py-4 bg-slate-50 border-b border-slate-200 flex justify-between items-center">
                <h4 id="modal-official-title" class="font-extrabold text-sm text-slate-900">Tambah Anggota / Perangkat Desa</h4>
                <button onclick="closeModalOfficial()" class="text-slate-400 hover:text-slate-700 font-bold text-lg">&times;</button>
            </div>

            <form id="official-form" method="POST" action="{{ route('admin.officials.store') }}" enctype="multipart/form-data" class="p-6 space-y-4 text-xs">
                @csrf
                <div id="method-official-container"></div>

                <!-- Template Preset Posisi Cepat -->
                <div class="p-3 bg-emerald-50/70 border border-emerald-200 rounded-xl space-y-1">
                    <label class="block font-bold text-emerald-900 text-[11px]">Pilih Dari Struktur Organisasi Standar:</label>
                    <select id="preset-select" onchange="applyPreset(this.value)" class="w-full px-3 py-1.5 rounded-lg border border-emerald-300 text-xs font-semibold bg-white text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-600">
                        <option value="">-- Pilih Posisi Bagan (Otomatis Isi) --</option>
                        <option value="Kepala Desa|Pimpinan|1">Kepala Desa (Pimpinan - No. 1)</option>
                        <option value="Sekretaris Desa|Sekretariat Desa|2">Sekretaris Desa (Sekretariat - No. 2)</option>
                        <option value="Kasi Pemerintahan|Pelaksana Teknis|3">Kasi Pemerintahan (Seksi - No. 3)</option>
                        <option value="Kasi Pelayanan|Pelaksana Teknis|4">Kasi Pelayanan (Seksi - No. 4)</option>
                        <option value="Kasi Kesejahteraan|Pelaksana Teknis|5">Kasi Kesejahteraan (Seksi - No. 5)</option>
                        <option value="Kaur Keuangan|Sekretariat Desa|6">Kaur Keuangan (Sekretariat - No. 6)</option>
                        <option value="Kaur Tata Usaha|Sekretariat Desa|7">Kaur Tata Usaha (Sekretariat - No. 7)</option>
                        <option value="Kaur Perencanaan|Sekretariat Desa|8">Kaur Perencanaan (Sekretariat - No. 8)</option>
                        <option value="Operator|Pelaksana Teknis|9">Operator (Staf Teknis - No. 9)</option>
                        <option value="Kadus I|Pelaksana Kewilayahan|10">Kadus I (Kewilayahan - No. 10)</option>
                        <option value="Kadus II|Pelaksana Kewilayahan|11">Kadus II (Kewilayahan - No. 11)</option>
                        <option value="Kadus III|Pelaksana Kewilayahan|12">Kadus III (Kewilayahan - No. 12)</option>
                    </select>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1 uppercase tracking-wider text-[10px]">Nama Lengkap Beserta Gelar *</label>
                    <input type="text" name="name" id="form-off-name" required placeholder="Contoh: HJ. CUCUM R.S"
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-medium text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-600 bg-slate-50/50">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1 uppercase tracking-wider text-[10px]">Jabatan *</label>
                        <input type="text" name="position" id="form-off-position" required placeholder="Contoh: Kepala Desa"
                               class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-bold text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-600 bg-slate-50/50">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1 uppercase tracking-wider text-[10px]">Kategori Bagan *</label>
                        <select name="category" id="form-off-category" required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-bold text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-600 bg-slate-50/50">
                            <option value="Pimpinan">Pimpinan</option>
                            <option value="Sekretariat Desa">Sekretariat Desa</option>
                            <option value="Pelaksana Teknis">Pelaksana Teknis</option>
                            <option value="Pelaksana Kewilayahan">Pelaksana Kewilayahan</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1 uppercase tracking-wider text-[10px]">NIP (Opsional)</label>
                        <input type="text" name="nip" id="form-off-nip" placeholder="19760817..."
                               class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-mono text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-600 bg-slate-50/50">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1 uppercase tracking-wider text-[10px]">Urutan Tampil (No)</label>
                        <input type="number" name="order_num" id="form-off-order" min="1" placeholder="1"
                               class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-medium text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-600 bg-slate-50/50">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1 uppercase tracking-wider text-[10px]">Status Keaktifan</label>
                    <select name="status" id="form-off-status" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-medium text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-600 bg-slate-50/50">
                        <option value="Aktif">Aktif</option>
                        <option value="Nonaktif">Nonaktif</option>
                    </select>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1 uppercase tracking-wider text-[10px]">Foto Formal / Profil</label>
                    <input type="file" name="image" id="form-off-image" accept="image/jpeg,image/png"
                           class="w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-emerald-100 file:text-emerald-800 hover:file:bg-emerald-200">
                    <p class="text-[10px] text-slate-400 mt-1">Format JPG, PNG (Maksimal 2MB)</p>
                </div>

                <div class="pt-4 border-t border-slate-200 flex justify-end gap-2">
                    <button type="button" onclick="closeModalOfficial()" class="px-4 py-2 rounded-xl text-slate-600 font-bold hover:bg-slate-100 transition">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-emerald-800 hover:bg-emerald-900 text-white font-bold transition shadow-sm">Simpan Data</button>
                </div>
            </form>

        </div>
    </div>

@endsection

@push('scripts')
<script>
function applyPreset(val) {
    if (!val) return;
    const parts = val.split('|');
    if (parts.length === 3) {
        document.getElementById('form-off-position').value = parts[0];
        document.getElementById('form-off-category').value = parts[1];
        document.getElementById('form-off-order').value = parts[2];
    }
}

function filterCategory(cat, btn) {
    document.querySelectorAll('.category-btn').forEach(b => {
        b.classList.remove('bg-emerald-800', 'text-white', 'shadow-xs');
        b.classList.add('text-slate-600');
    });
    btn.classList.add('bg-emerald-800', 'text-white', 'shadow-xs');
    btn.classList.remove('text-slate-600');

    const cards = document.querySelectorAll('.official-card');
    cards.forEach(card => {
        if (cat === 'all' || card.getAttribute('data-category') === cat) {
            card.style.display = 'flex';
        } else {
            card.style.display = 'none';
        }
    });
}

function openModalTambahOfficial() {
    const modal = document.getElementById('modal-official');
    const form = document.getElementById('official-form');
    const title = document.getElementById('modal-official-title');
    const methodContainer = document.getElementById('method-official-container');

    form.reset();
    form.action = "{{ route('admin.officials.store') }}";
    methodContainer.innerHTML = '';
    title.innerText = 'Tambah Anggota / Perangkat Desa';

    modal.classList.remove('hidden');
}

function openModalEditOfficial(off) {
    const modal = document.getElementById('modal-official');
    const form = document.getElementById('official-form');
    const title = document.getElementById('modal-official-title');
    const methodContainer = document.getElementById('method-official-container');

    form.action = "/admin/officials/" + off.id;
    methodContainer.innerHTML = '<input type="hidden" name="_method" value="PUT">';
    title.innerText = 'Edit Data Aparatur Desa';

    document.getElementById('form-off-name').value = off.name || '';
    document.getElementById('form-off-position').value = off.position || '';
    document.getElementById('form-off-category').value = off.category || 'Pelaksana Teknis';
    document.getElementById('form-off-nip').value = off.nip || '';
    document.getElementById('form-off-order').value = off.order_num || '1';
    document.getElementById('form-off-status').value = off.status || 'Aktif';

    modal.classList.remove('hidden');
}

function closeModalOfficial() {
    document.getElementById('modal-official').classList.add('hidden');
}
</script>
@endpush
