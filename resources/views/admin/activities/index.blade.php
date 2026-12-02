@extends('layouts.admin')

@section('title', 'Kelola Kegiatan Desa - Pemdes Sukamaju')
@section('page_title', 'Publikasi Kabar & Kegiatan Desa')

@section('content')

    <div class="space-y-6">

        <!-- Header Action Card -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h3 class="font-extrabold text-base text-slate-900 flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                    Daftar Kabar &amp; Kegiatan Desa
                </h3>
                <p class="text-xs text-slate-500">Kegiatan yang ditambahkan di sini akan langsung tampil pada halaman depan website desa</p>
            </div>
            
            <button onclick="openModalTambah()" class="px-4 py-2.5 bg-emerald-800 hover:bg-emerald-900 text-white font-bold text-xs rounded-xl shadow-md transition flex items-center gap-2 active:scale-95">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>Tambah Kegiatan Baru</span>
            </button>
        </div>

        <!-- Tabel Kegiatan -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden p-6">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 text-slate-500 font-extrabold uppercase border-y border-slate-200">
                        <tr>
                            <th class="py-3 px-4 w-16 whitespace-nowrap">Foto</th>
                            <th class="py-3 px-4">Judul Kegiatan</th>
                            <th class="py-3 px-4 whitespace-nowrap">Kategori</th>
                            <th class="py-3 px-4 whitespace-nowrap">Tanggal</th>
                            <th class="py-3 px-4">Deskripsi Singkat</th>
                            <th class="py-3 px-4 text-right whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium">
                        @forelse($activities as $act)
                        <tr class="hover:bg-slate-50/50">
                            <td class="py-3.5 px-4">
                                @if($act->image)
                                    <img src="{{ asset('storage/' . $act->image) }}" alt="{{ $act->title }}" class="w-12 h-12 object-cover rounded-lg border border-slate-200">
                                @else
                                    <div class="w-12 h-12 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-[10px]">
                                        DESA
                                    </div>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 font-bold text-slate-900 max-w-xs">
                                <p class="line-clamp-2">{{ $act->title }}</p>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-800 font-bold text-[10px] border border-emerald-200 whitespace-nowrap">
                                    {{ $act->category }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-slate-600 font-mono whitespace-nowrap">
                                {{ $act->activity_date ? $act->activity_date->translatedFormat('d M Y') : '-' }}
                            </td>
                            <td class="py-3.5 px-4 text-slate-500 max-w-sm">
                                <p class="line-clamp-2 leading-relaxed">{{ $act->description }}</p>
                            </td>
                            <td class="py-3.5 px-4 text-right space-x-1.5 whitespace-nowrap">
                                <button onclick='openModalEdit(@json($act))' class="px-3 py-1 bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold rounded-lg transition text-[11px]">
                                    Edit
                                </button>
                                <form action="{{ route('admin.activities.destroy', $act->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button"
                                            data-confirm="Apakah Anda yakin ingin menghapus kegiatan {{ $act->title }}? Tindakan ini tidak dapat dibatalkan."
                                            data-confirm-title="Hapus Kegiatan Desa"
                                            data-confirm-icon="warning"
                                            data-confirm-btn="Ya, Hapus"
                                            data-confirm-color="#e11d48"
                                            class="px-3 py-1 bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold rounded-lg border border-rose-200 transition text-[11px]">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-10 text-slate-400 text-xs">
                                Belum ada kegiatan yang diunggah. Klik tombol "Tambah Kegiatan Baru".
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($activities->hasPages())
            <div class="pt-4 border-t border-slate-100">
                {{ $activities->links() }}
            </div>
            @endif
        </div>

    </div>

    <!-- MODAL FORM TAMBAH / EDIT KEGIATAN -->
    <div id="modal-activity" class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-lg w-full border border-slate-200 shadow-2xl overflow-hidden animate-in fade-in zoom-in-95 duration-150">
            
            <div class="px-6 py-4 bg-slate-50 border-b border-slate-200 flex justify-between items-center">
                <h4 id="modal-title" class="font-extrabold text-sm text-slate-900">Tambah Kegiatan Baru</h4>
                <button onclick="closeModalActivity()" class="text-slate-400 hover:text-slate-700 font-bold text-lg"><i class="fa-solid fa-xmark"></i></button>
            </div>

            <form id="activity-form" method="POST" action="{{ route('admin.activities.store') }}" enctype="multipart/form-data" class="p-6 space-y-4 text-xs">
                @csrf
                <div id="method-container"></div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1 uppercase tracking-wider text-[10px]">Judul Kegiatan *</label>
                    <input type="text" name="title" id="form-title" required placeholder="Contoh: Kerja Bakti Massal RW 02..."
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-medium text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-600 bg-slate-50/50">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1 uppercase tracking-wider text-[10px]">Kategori *</label>
                        <select name="category" id="form-category" required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-bold text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-600 bg-slate-50/50">
                            <option value="Kegiatan Warga">Kegiatan Warga</option>
                            <option value="Pemerintahan">Pemerintahan</option>
                            <option value="Sosial & Bantuan">Sosial & Bantuan</option>
                            <option value="Kesehatan & Posyandu">Kesehatan & Posyandu</option>
                            <option value="Pembangunan">Pembangunan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1 uppercase tracking-wider text-[10px]">Tanggal Kegiatan *</label>
                        <input type="date" name="activity_date" id="form-date" required value="{{ date('Y-m-d') }}"
                               class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-medium text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-600 bg-slate-50/50">
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1 uppercase tracking-wider text-[10px]">Foto / Dokumentasi</label>
                    <input type="file" name="image" id="form-image" accept="image/jpeg,image/png,image/webp"
                           class="w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-emerald-100 file:text-emerald-800 hover:file:bg-emerald-200">
                    <p class="text-[10px] text-slate-400 mt-1">Format JPG, PNG, WEBP (Maksimal 3MB)</p>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1 uppercase tracking-wider text-[10px]">Deskripsi Lengkap *</label>
                    <textarea name="description" id="form-description" rows="4" required placeholder="Tuliskan detail rangkuman kegiatan..."
                              class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-medium text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-600 bg-slate-50/50 resize-none"></textarea>
                </div>

                <div class="pt-4 border-t border-slate-200 flex justify-end gap-2">
                    <button type="button" onclick="closeModalActivity()" class="px-4 py-2 rounded-xl text-slate-600 font-bold hover:bg-slate-100 transition">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-emerald-800 hover:bg-emerald-900 text-white font-bold transition shadow-sm">Simpan Kegiatan</button>
                </div>
            </form>

        </div>
    </div>

@endsection

@push('scripts')
<script>
function openModalTambah() {
    const modal = document.getElementById('modal-activity');
    const form = document.getElementById('activity-form');
    const title = document.getElementById('modal-title');
    const methodContainer = document.getElementById('method-container');

    form.reset();
    form.action = "{{ route('admin.activities.store') }}";
    methodContainer.innerHTML = '';
    title.innerText = 'Tambah Kegiatan Baru';

    modal.classList.remove('hidden');
}

function openModalEdit(act) {
    const modal = document.getElementById('modal-activity');
    const form = document.getElementById('activity-form');
    const title = document.getElementById('modal-title');
    const methodContainer = document.getElementById('method-container');

    form.action = "/admin/activities/" + act.id;
    methodContainer.innerHTML = '<input type="hidden" name="_method" value="PUT">';
    title.innerText = 'Edit Data Kegiatan';

    document.getElementById('form-title').value = act.title || '';
    document.getElementById('form-category').value = act.category || 'Kegiatan Warga';
    document.getElementById('form-date').value = act.activity_date ? act.activity_date.split('T')[0] : '';
    document.getElementById('form-description').value = act.description || '';

    modal.classList.remove('hidden');
}

function closeModalActivity() {
    document.getElementById('modal-activity').classList.add('hidden');
}
</script>
@endpush
