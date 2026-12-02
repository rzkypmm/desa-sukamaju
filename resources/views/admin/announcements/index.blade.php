@extends('layouts.admin')

@section('title', 'Kelola Pengumuman & Event - Pemdes Sukamaju')
@section('page_title', 'Publikasi Pengumuman & Event Desa')

@section('content')

    <div class="space-y-6">

        <!-- Stat Counter Strip -->
        <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
            <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 p-5 shadow-sm flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Total Publikasi</p>
                    <p class="text-2xl font-black text-slate-900 dark:text-white mt-1">{{ $totalCount ?? 0 }}</p>
                    <p class="text-[11px] text-slate-400 dark:text-slate-500 mt-0.5">Semua pengumuman &amp; event</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-400 flex items-center justify-center text-xl">
                    <i class="fa-solid fa-bullhorn"></i>
                </div>
            </div>

            <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 p-5 shadow-sm flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Status Aktif</p>
                    <p class="text-2xl font-black text-emerald-700 dark:text-emerald-400 mt-1">{{ $activeCount ?? 0 }}</p>
                    <p class="text-[11px] text-emerald-600 dark:text-emerald-500 mt-0.5 font-medium">Tampil di portal warga</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-emerald-100/70 dark:bg-emerald-900/60 text-emerald-800 dark:text-emerald-300 flex items-center justify-center text-xl">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
            </div>

            <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 p-5 shadow-sm flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Agenda Desa</p>
                    <p class="text-2xl font-black text-amber-600 dark:text-amber-400 mt-1">{{ $eventCount ?? 0 }}</p>
                    <p class="text-[11px] text-slate-400 dark:text-slate-500 mt-0.5">Memiliki jadwal pelaksanaan</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-amber-50 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 flex items-center justify-center text-xl">
                    <i class="fa-solid fa-calendar-days"></i>
                </div>
            </div>

            <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 p-5 shadow-sm flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Warga Terdaftar</p>
                    <p class="text-2xl font-black text-blue-600 dark:text-blue-400 mt-1">{{ $registeredEmailCount ?? 0 }}</p>
                    <p class="text-[11px] text-blue-500 dark:text-blue-400 mt-0.5 font-medium">Email siap terima notifikasi</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 flex items-center justify-center text-xl">
                    <i class="fa-solid fa-envelope-circle-check"></i>
                </div>
            </div>
        </div>

        <!-- Header Action Card -->
        <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm p-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h3 class="font-extrabold text-base text-slate-900 dark:text-white flex items-center gap-2">
                    <i class="fa-solid fa-bullhorn text-emerald-700 dark:text-emerald-400"></i>
                    Daftar Pengumuman &amp; Agenda Kegiatan Desa
                </h3>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Publikasi informasi resmi akan langsung tampil di portal web desa dan dapat disiarkan melalui email warga</p>
            </div>
            
            <button onclick="openModalTambah()" class="px-4 py-2.5 bg-emerald-800 hover:bg-emerald-900 text-white font-bold text-xs rounded-xl shadow-md transition flex items-center gap-2 active:scale-95">
                <i class="fa-solid fa-plus text-xs"></i>
                <span>Buat Pengumuman Baru</span>
            </button>
        </div>

        <!-- Tabel Pengumuman -->
        <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden p-6">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 dark:bg-slate-900/50 text-slate-500 dark:text-slate-400 font-extrabold uppercase border-y border-slate-200 dark:border-slate-700">
                        <tr>
                            <th class="py-3 px-4 w-16 whitespace-nowrap">Banner</th>
                            <th class="py-3 px-4">Judul Pengumuman</th>
                            <th class="py-3 px-4 whitespace-nowrap">Kategori</th>
                            <th class="py-3 px-4 whitespace-nowrap">Jadwal &amp; Lokasi</th>
                            <th class="py-3 px-4 text-center whitespace-nowrap">Status Web</th>
                            <th class="py-3 px-4 text-center whitespace-nowrap">Broadcast Email</th>
                            <th class="py-3 px-4 text-right whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60 font-medium">
                        @forelse($announcements as $item)
                        <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-700/30 transition">
                            <td class="py-3.5 px-4">
                                @if($item->image)
                                    <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}" class="w-12 h-12 object-cover rounded-lg border border-slate-200 dark:border-slate-700">
                                @else
                                    <div class="w-12 h-12 rounded-lg bg-emerald-100 dark:bg-emerald-950/70 text-emerald-800 dark:text-emerald-300 flex items-center justify-center font-bold text-sm">
                                        <i class="fa-solid fa-bullhorn"></i>
                                    </div>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 font-bold text-slate-900 dark:text-white max-w-xs">
                                <p class="line-clamp-2 text-sm">{{ $item->title }}</p>
                                <p class="text-[11px] text-slate-500 dark:text-slate-400 font-normal line-clamp-1 mt-0.5">{{ Str::limit(strip_tags($item->content), 80) }}</p>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                @if($item->type === 'event')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 dark:bg-emerald-950/50 text-emerald-800 dark:text-emerald-300 font-bold text-[10px] border border-emerald-200 dark:border-emerald-800">
                                        <i class="fa-solid fa-calendar-days text-[9px]"></i> Event Desa
                                    </span>
                                @elseif($item->type === 'posyandu')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-teal-50 dark:bg-teal-950/50 text-teal-800 dark:text-teal-300 font-bold text-[10px] border border-teal-200 dark:border-teal-800">
                                        <i class="fa-solid fa-heart-pulse text-[9px]"></i> Layanan Posyandu
                                    </span>
                                @elseif($item->type === 'informasi')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-blue-50 dark:bg-blue-950/50 text-blue-800 dark:text-blue-300 font-bold text-[10px] border border-blue-200 dark:border-blue-800">
                                        <i class="fa-solid fa-circle-info text-[9px]"></i> Informasi Pelayanan
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-50 dark:bg-amber-950/50 text-amber-800 dark:text-amber-300 font-bold text-[10px] border border-amber-200 dark:border-amber-800">
                                        <i class="fa-solid fa-bullhorn text-[9px]"></i> Pengumuman Resmi
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                @if($item->event_date)
                                    <p class="text-slate-800 dark:text-slate-200 font-bold font-mono text-[11px]">
                                        <i class="fa-regular fa-calendar text-emerald-600 dark:text-emerald-400 mr-1"></i>
                                        {{ $item->event_date->translatedFormat('d M Y, H:i') }}
                                        @if($item->event_end_date)
                                            &ndash; {{ $item->event_end_date->isSameDay($item->event_date) ? $item->event_end_date->format('H:i') : $item->event_end_date->translatedFormat('d M Y, H:i') }}
                                        @endif
                                        WIB
                                    </p>
                                @else
                                    <p class="text-slate-400 dark:text-slate-500 text-[11px]">-</p>
                                @endif
                                @if($item->location)
                                    <p class="text-[10px] text-slate-500 dark:text-slate-400 mt-0.5">
                                        <i class="fa-solid fa-location-dot text-rose-500 mr-1"></i>
                                        {{ $item->location }}
                                    </p>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                <form action="{{ route('admin.announcements.toggle', $item->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    <button type="submit"
                                            title="Klik untuk mengubah status tayang di web"
                                            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full font-bold text-[10px] transition {{ $item->is_active ? 'bg-emerald-100 dark:bg-emerald-950/80 text-emerald-800 dark:text-emerald-300 hover:bg-emerald-200' : 'bg-slate-100 dark:bg-slate-700 text-slate-500 dark:text-slate-400 hover:bg-slate-200' }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $item->is_active ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                                        {{ $item->is_active ? 'Aktif (Tampil)' : 'Nonaktif' }}
                                    </button>
                                </form>
                            </td>
                            <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                <form action="{{ route('admin.announcements.sendEmail', $item->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    @if($item->send_email)
                                        <button type="submit"
                                                data-confirm="Kirim ulang notifikasi email pengumuman ini ke {{ $registeredEmailCount ?? 0 }} warga terdaftar?"
                                                data-confirm-title="Kirim Ulang Email Warga"
                                                data-confirm-icon="question"
                                                data-confirm-btn="Ya, Kirim Ulang"
                                                data-confirm-color="#047857"
                                                title="Sudah pernah dikirim. Klik jika ingin broadcast ulang"
                                                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 hover:bg-emerald-100 dark:hover:bg-emerald-900 font-bold text-[10px] border border-emerald-200 dark:border-emerald-800 transition">
                                            <i class="fa-solid fa-check-double text-[9px]"></i>
                                            <span>Terkirim (Kirim Ulang)</span>
                                        </button>
                                    @else
                                        <button type="submit"
                                                data-confirm="Push email pengumuman ini sekarang ke {{ $registeredEmailCount ?? 0 }} warga terdaftar?"
                                                data-confirm-title="Broadcast Email Warga"
                                                data-confirm-icon="question"
                                                data-confirm-btn="Kirim Sekarang"
                                                data-confirm-color="#047857"
                                                title="Klik untuk mengirimkan email ke semua warga terdaftar"
                                                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-blue-50 dark:bg-blue-950/60 text-blue-700 dark:text-blue-300 hover:bg-blue-100 dark:hover:bg-blue-900 font-bold text-[10px] border border-blue-200 dark:border-blue-800 transition active:scale-95">
                                            <i class="fa-solid fa-paper-plane text-[9px]"></i>
                                            <span>Push ke Email</span>
                                        </button>
                                    @endif
                                </form>
                            </td>
                            <td class="py-3.5 px-4 text-right space-x-1.5 whitespace-nowrap">
                                <button onclick='openModalEdit(@json($item))' class="px-3 py-1 bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 text-slate-800 dark:text-slate-200 font-bold rounded-lg transition text-[11px]">
                                    <i class="fa-solid fa-pen-to-square mr-1"></i> Edit
                                </button>
                                <form action="{{ route('admin.announcements.destroy', $item->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button"
                                            data-confirm="Apakah Anda yakin ingin menghapus pengumuman '{{ $item->title }}'? Tindakan ini tidak dapat dibatalkan."
                                            data-confirm-title="Hapus Pengumuman Desa"
                                            data-confirm-icon="warning"
                                            data-confirm-btn="Ya, Hapus"
                                            data-confirm-color="#e11d48"
                                            class="px-3 py-1 bg-rose-50 dark:bg-rose-950/50 hover:bg-rose-100 text-rose-700 dark:text-rose-300 font-bold rounded-lg border border-rose-200 dark:border-rose-800 transition text-[11px]">
                                        <i class="fa-solid fa-trash mr-1"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-12 text-slate-400 dark:text-slate-500 text-xs">
                                <div class="w-12 h-12 rounded-2xl bg-slate-100 dark:bg-slate-700/60 text-slate-400 flex items-center justify-center mx-auto mb-3 text-lg">
                                    <i class="fa-solid fa-bullhorn"></i>
                                </div>
                                <p class="font-bold text-slate-600 dark:text-slate-300">Belum ada pengumuman atau agenda yang dibuat</p>
                                <p class="text-[11px] text-slate-400 dark:text-slate-500 mt-1">Klik tombol "Buat Pengumuman Baru" di atas untuk menambahkan informasi perdana.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($announcements->hasPages())
            <div class="pt-4 border-t border-slate-100 dark:border-slate-700/60">
                {{ $announcements->links() }}
            </div>
            @endif
        </div>

    </div>

    <!-- MODAL TAMBAH PENGUMUMAN -->
    <div id="modalTambah" class="fixed inset-0 bg-slate-950/70 backdrop-blur-sm z-50 flex items-center justify-center p-3 sm:p-4 hidden">
        <div class="bg-white dark:bg-slate-900 rounded-3xl max-w-2xl w-full shadow-2xl border border-slate-200 dark:border-slate-700 max-h-[92vh] flex flex-col overflow-hidden animate-in fade-in zoom-in-95 duration-200">
            <!-- Modal Header -->
            <div class="shrink-0 px-6 py-4.5 border-b border-slate-100 dark:border-slate-800 flex justify-between items-center bg-slate-50/80 dark:bg-slate-800/80">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-emerald-100 dark:bg-emerald-950 text-emerald-800 dark:text-emerald-300 flex items-center justify-center text-sm font-bold">
                        <i class="fa-solid fa-bullhorn"></i>
                    </div>
                    <div>
                        <h4 class="font-extrabold text-sm text-slate-900 dark:text-white">Buat Pengumuman &amp; Event Baru</h4>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400">Publikasikan informasi kegiatan dan broadcast email ke warga</p>
                    </div>
                </div>
                <button type="button" onclick="closeModalTambah()" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 text-lg transition p-1">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <!-- Modal Form Wrapper -->
            <form action="{{ route('admin.announcements.store') }}" method="POST" enctype="multipart/form-data" class="flex-1 flex flex-col min-h-0">
                @csrf

                <!-- Modal Body (Scrollable) -->
                <div class="flex-1 overflow-y-auto p-6 space-y-4 text-xs">
                    <div>
                        <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1.5">
                            Judul Pengumuman / Event <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="title" required
                               placeholder="Contoh: Jadwal Posyandu Balita &amp; Lansia Dusun II"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 placeholder-slate-400 dark:placeholder-slate-500 focus:ring-2 focus:ring-emerald-600 focus:outline-none text-xs font-medium">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div class="sm:col-span-1">
                            <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1.5">
                                Kategori / Tipe <span class="text-rose-500">*</span>
                            </label>
                            <select name="type" required
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 focus:ring-2 focus:ring-emerald-600 focus:outline-none text-xs font-medium">
                                <option value="pengumuman">Pengumuman Resmi</option>
                                <option value="event">Event / Kegiatan Desa</option>
                                <option value="posyandu">Layanan Posyandu</option>
                                <option value="informasi">Informasi Pelayanan</option>
                            </select>
                        </div>

                        <div>
                            <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1.5">
                                Waktu Mulai
                            </label>
                            <input type="datetime-local" name="event_date" id="tambah_event_date"
                                   class="w-full px-3 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 focus:ring-2 focus:ring-emerald-600 focus:outline-none text-xs font-medium">
                        </div>

                        <div>
                            <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1.5">
                                Waktu Selesai
                            </label>
                            <input type="datetime-local" name="event_end_date" id="tambah_event_end_date"
                                   class="w-full px-3 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 focus:ring-2 focus:ring-emerald-600 focus:outline-none text-xs font-medium">
                        </div>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1.5">
                            Lokasi Pelaksanaan
                        </label>
                        <input type="text" name="location"
                               placeholder="Contoh: Balai RW 03 / Posyandu Melati Dusun II"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 placeholder-slate-400 dark:placeholder-slate-500 focus:ring-2 focus:ring-emerald-600 focus:outline-none text-xs font-medium">
                    </div>

                    <div>
                        <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1.5">
                            Isi Pengumuman &amp; Rincian <span class="text-rose-500">*</span>
                        </label>
                        <textarea name="content" rows="4" required
                                  placeholder="Tuliskan rincian pengumuman, persyaratan berkas yang perlu dibawa warga, ketentuan acara, dll..."
                                  class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 placeholder-slate-400 dark:placeholder-slate-500 focus:ring-2 focus:ring-emerald-600 focus:outline-none text-xs leading-relaxed font-medium"></textarea>
                    </div>

                    <!-- Upload Banner with Live Image Preview -->
                    <div>
                        <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1.5">
                            Foto Banner / Poster Pengumuman
                        </label>
                        <input type="file" name="image" id="input_image_tambah" accept="image/png,image/jpeg,image/webp"
                               onchange="previewBannerImage(this, 'preview_tambah_box', 'preview_tambah_img', 'preview_tambah_name', 'preview_tambah_size')"
                               class="w-full text-xs text-slate-500 dark:text-slate-400 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-50 dark:file:bg-emerald-950/70 file:text-emerald-800 dark:file:text-emerald-300 hover:file:bg-emerald-100 cursor-pointer border border-slate-200 dark:border-slate-700 rounded-xl p-1 bg-slate-50/50 dark:bg-slate-800/50">

                        <!-- Preview Card Container -->
                        <div id="preview_tambah_box" class="hidden mt-3 p-3 bg-slate-50 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700 rounded-2xl flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <img id="preview_tambah_img" src="" alt="Preview Banner" class="w-16 h-12 object-cover rounded-xl border border-slate-200 dark:border-slate-700 shrink-0">
                                <div class="min-w-0">
                                    <p id="preview_tambah_name" class="font-bold text-slate-800 dark:text-slate-100 text-xs truncate max-w-xs"></p>
                                    <p id="preview_tambah_size" class="text-[10px] text-slate-500 dark:text-slate-400 font-mono mt-0.5"></p>
                                </div>
                            </div>
                            <button type="button" onclick="clearBannerPreview('input_image_tambah', 'preview_tambah_box')"
                                    class="px-2.5 py-1 text-[11px] font-bold text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/50 rounded-lg transition">
                                <i class="fa-solid fa-xmark mr-1"></i> Batal
                            </button>
                        </div>
                        <span class="text-[10px] text-slate-400 dark:text-slate-500 mt-1 block">Format gambar: JPG, PNG, WEBP (Maksimal 3 MB)</span>
                    </div>

                    <div class="pt-2 border-t border-slate-100 dark:border-slate-800 flex flex-col sm:flex-row gap-3">
                        <label class="flex items-center gap-2 cursor-pointer select-none text-slate-700 dark:text-slate-200 font-bold">
                            <input type="checkbox" name="is_active" value="1" checked class="w-4 h-4 rounded text-emerald-700 focus:ring-emerald-600 dark:bg-slate-800 dark:border-slate-700">
                            <span>Tampilkan di portal website desa</span>
                        </label>

                        <label class="flex items-center gap-2 cursor-pointer select-none text-blue-700 dark:text-blue-400 font-bold sm:ml-auto">
                            <input type="checkbox" name="send_email" value="1" class="w-4 h-4 rounded text-blue-600 focus:ring-blue-500 dark:bg-slate-800 dark:border-slate-700">
                            <span><i class="fa-solid fa-paper-plane mr-1 text-blue-600 dark:text-blue-400"></i> Kirim Email ke Warga ({{ $registeredEmailCount ?? 0 }} email terdaftar)</span>
                        </label>
                    </div>
                </div>

                <!-- Modal Sticky Footer (Always Visible) -->
                <div class="shrink-0 px-6 py-4 border-t border-slate-100 dark:border-slate-800 bg-slate-50/90 dark:bg-slate-800/90 flex justify-end gap-3">
                    <button type="button" onclick="closeModalTambah()" class="px-4 py-2.5 border border-slate-300 dark:border-slate-700 text-slate-700 dark:text-slate-300 font-bold rounded-xl hover:bg-slate-100 dark:hover:bg-slate-700 transition">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2.5 bg-emerald-800 hover:bg-emerald-900 text-white font-extrabold rounded-xl shadow-md transition flex items-center gap-2">
                        <i class="fa-solid fa-check"></i>
                        <span>Publikasikan Sekarang</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL EDIT PENGUMUMAN -->
    <div id="modalEdit" class="fixed inset-0 bg-slate-950/70 backdrop-blur-sm z-50 flex items-center justify-center p-3 sm:p-4 hidden">
        <div class="bg-white dark:bg-slate-900 rounded-3xl max-w-2xl w-full shadow-2xl border border-slate-200 dark:border-slate-700 max-h-[92vh] flex flex-col overflow-hidden animate-in fade-in zoom-in-95 duration-200">
            <!-- Modal Header -->
            <div class="shrink-0 px-6 py-4.5 border-b border-slate-100 dark:border-slate-800 flex justify-between items-center bg-slate-50/80 dark:bg-slate-800/80">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-amber-100 dark:bg-amber-950 text-amber-800 dark:text-amber-300 flex items-center justify-center text-sm font-bold">
                        <i class="fa-solid fa-pen-to-square"></i>
                    </div>
                    <div>
                        <h4 class="font-extrabold text-sm text-slate-900 dark:text-white">Edit Pengumuman / Event</h4>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400">Perbarui rincian, jadwal, atau foto banner pengumuman</p>
                    </div>
                </div>
                <button type="button" onclick="closeModalEdit()" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 text-lg transition p-1">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <!-- Modal Form Wrapper -->
            <form id="formEditAnnouncement" method="POST" enctype="multipart/form-data" class="flex-1 flex flex-col min-h-0">
                @csrf
                @method('PUT')

                <!-- Modal Body (Scrollable) -->
                <div class="flex-1 overflow-y-auto p-6 space-y-4 text-xs">
                    <div>
                        <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1.5">
                            Judul Pengumuman / Event <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="title" id="edit_title" required
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 placeholder-slate-400 dark:placeholder-slate-500 focus:ring-2 focus:ring-emerald-600 focus:outline-none text-xs font-medium">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div class="sm:col-span-1">
                            <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1.5">
                                Kategori / Tipe <span class="text-rose-500">*</span>
                            </label>
                            <select name="type" id="edit_type" required
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 focus:ring-2 focus:ring-emerald-600 focus:outline-none text-xs font-medium">
                                <option value="pengumuman">Pengumuman Resmi</option>
                                <option value="event">Event / Kegiatan Desa</option>
                                <option value="posyandu">Layanan Posyandu</option>
                                <option value="informasi">Informasi Pelayanan</option>
                            </select>
                        </div>

                        <div>
                            <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1.5">
                                Waktu Mulai
                            </label>
                            <input type="datetime-local" name="event_date" id="edit_event_date"
                                   class="w-full px-3 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 focus:ring-2 focus:ring-emerald-600 focus:outline-none text-xs font-medium">
                        </div>

                        <div>
                            <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1.5">
                                Waktu Selesai
                            </label>
                            <input type="datetime-local" name="event_end_date" id="edit_event_end_date"
                                   class="w-full px-3 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 focus:ring-2 focus:ring-emerald-600 focus:outline-none text-xs font-medium">
                        </div>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1.5">
                            Lokasi Pelaksanaan
                        </label>
                        <input type="text" name="location" id="edit_location"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 placeholder-slate-400 dark:placeholder-slate-500 focus:ring-2 focus:ring-emerald-600 focus:outline-none text-xs font-medium">
                    </div>

                    <div>
                        <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1.5">
                            Isi Pengumuman &amp; Rincian <span class="text-rose-500">*</span>
                        </label>
                        <textarea name="content" id="edit_content" rows="4" required
                                  class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 placeholder-slate-400 dark:placeholder-slate-500 focus:ring-2 focus:ring-emerald-600 focus:outline-none text-xs leading-relaxed font-medium"></textarea>
                    </div>

                    <!-- Current & New Image Preview -->
                    <div>
                        <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1.5">
                            Foto Banner / Poster Pengumuman
                        </label>
                        
                        <!-- Existing Image Box -->
                        <div id="edit_current_image_box" class="hidden mb-3 p-3 bg-slate-50 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700 rounded-2xl flex items-center gap-3">
                            <img id="edit_current_image_src" src="" alt="Banner Saat Ini" class="w-16 h-12 object-cover rounded-xl border border-slate-200 dark:border-slate-700 shrink-0">
                            <div>
                                <p class="text-xs font-bold text-slate-700 dark:text-slate-200">Banner Saat Ini</p>
                                <p class="text-[10px] text-slate-400 dark:text-slate-500">Pilih file baru di bawah jika ingin mengganti banner</p>
                            </div>
                        </div>

                        <input type="file" name="image" id="input_image_edit" accept="image/png,image/jpeg,image/webp"
                               onchange="previewBannerImage(this, 'preview_edit_box', 'preview_edit_img', 'preview_edit_name', 'preview_edit_size')"
                               class="w-full text-xs text-slate-500 dark:text-slate-400 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-50 dark:file:bg-emerald-950/70 file:text-emerald-800 dark:file:text-emerald-300 hover:file:bg-emerald-100 cursor-pointer border border-slate-200 dark:border-slate-700 rounded-xl p-1 bg-slate-50/50 dark:bg-slate-800/50">

                        <!-- New Selected Preview Card -->
                        <div id="preview_edit_box" class="hidden mt-3 p-3 bg-emerald-50/70 dark:bg-emerald-950/50 border border-emerald-200 dark:border-emerald-800 rounded-2xl flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <img id="preview_edit_img" src="" alt="Preview Baru" class="w-16 h-12 object-cover rounded-xl border border-emerald-300 dark:border-emerald-700 shrink-0">
                                <div class="min-w-0">
                                    <p class="text-[10px] font-bold text-emerald-800 dark:text-emerald-300 uppercase tracking-wide">Banner Baru Terpilih:</p>
                                    <p id="preview_edit_name" class="font-bold text-slate-800 dark:text-slate-100 text-xs truncate max-w-xs"></p>
                                    <p id="preview_edit_size" class="text-[10px] text-slate-500 dark:text-slate-400 font-mono"></p>
                                </div>
                            </div>
                            <button type="button" onclick="clearBannerPreview('input_image_edit', 'preview_edit_box')"
                                    class="px-2.5 py-1 text-[11px] font-bold text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/50 rounded-lg transition">
                                <i class="fa-solid fa-xmark mr-1"></i> Batal Ganti
                            </button>
                        </div>
                    </div>

                    <div class="pt-2 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between gap-2 flex-wrap">
                        <label class="flex items-center gap-2 cursor-pointer select-none text-slate-700 dark:text-slate-200 font-bold">
                            <input type="checkbox" name="is_active" id="edit_is_active" value="1" class="w-4 h-4 rounded text-emerald-700 focus:ring-emerald-600 dark:bg-slate-800 dark:border-slate-700">
                            <span>Status tayang aktif di website</span>
                        </label>

                        <label class="flex items-center gap-2 cursor-pointer select-none text-blue-700 dark:text-blue-400 font-bold sm:ml-auto">
                            <input type="checkbox" name="send_email" id="edit_send_email" value="1" class="w-4 h-4 rounded text-blue-600 focus:ring-blue-500 dark:bg-slate-800 dark:border-slate-700">
                            <span><i class="fa-solid fa-paper-plane mr-1 text-blue-600 dark:text-blue-400"></i> Kirim Notifikasi Email ke Warga ({{ $registeredEmailCount ?? 0 }} email)</span>
                        </label>
                    </div>
                </div>

                <!-- Modal Sticky Footer (Always Visible) -->
                <div class="shrink-0 px-6 py-4 border-t border-slate-100 dark:border-slate-800 bg-slate-50/90 dark:bg-slate-800/90 flex justify-end gap-3">
                    <button type="button" onclick="closeModalEdit()" class="px-4 py-2.5 border border-slate-300 dark:border-slate-700 text-slate-700 dark:text-slate-300 font-bold rounded-xl hover:bg-slate-100 dark:hover:bg-slate-700 transition">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2.5 bg-emerald-800 hover:bg-emerald-900 text-white font-extrabold rounded-xl shadow-md transition flex items-center gap-2">
                        <i class="fa-solid fa-save"></i>
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

@endsection

@push('scripts')
<script>
    function openModalTambah() {
        document.getElementById('modalTambah').classList.remove('hidden');
    }

    function closeModalTambah() {
        document.getElementById('modalTambah').classList.add('hidden');
        clearBannerPreview('input_image_tambah', 'preview_tambah_box');
    }

    function openModalEdit(item) {
        const form = document.getElementById('formEditAnnouncement');
        form.action = `/admin/announcements/${item.id}`;

        document.getElementById('edit_title').value = item.title || '';
        document.getElementById('edit_type').value = item.type || 'pengumuman';
        document.getElementById('edit_content').value = item.content || '';
        document.getElementById('edit_location').value = item.location || '';
        document.getElementById('edit_is_active').checked = !!item.is_active;
        if (document.getElementById('edit_send_email')) {
            document.getElementById('edit_send_email').checked = false;
        }

        // Reset and show existing image if present
        const currentImgBox = document.getElementById('edit_current_image_box');
        const currentImgSrc = document.getElementById('edit_current_image_src');
        clearBannerPreview('input_image_edit', 'preview_edit_box');

        if (item.image) {
            currentImgSrc.src = `/storage/${item.image}`;
            currentImgBox.classList.remove('hidden');
        } else {
            currentImgBox.classList.add('hidden');
        }

        const formatIsoDate = (val) => {
            if (!val) return '';
            const d = new Date(val);
            if (isNaN(d.getTime())) return '';
            const pad = (n) => String(n).padStart(2, '0');
            return `${d.getFullYear()}-${pad(d.getMonth()+1)}-${pad(d.getDate())}T${pad(d.getHours())}:${pad(d.getMinutes())}`;
        };

        document.getElementById('edit_event_date').value = formatIsoDate(item.event_date);
        document.getElementById('edit_event_end_date').value = formatIsoDate(item.event_end_date);

        document.getElementById('modalEdit').classList.remove('hidden');
    }

    function closeModalEdit() {
        document.getElementById('modalEdit').classList.add('hidden');
        clearBannerPreview('input_image_edit', 'preview_edit_box');
    }

    // Dynamic Live Preview for Banner Image
    function previewBannerImage(input, boxId, imgId, nameId, sizeId) {
        const box = document.getElementById(boxId);
        const img = document.getElementById(imgId);
        const nameEl = document.getElementById(nameId);
        const sizeEl = document.getElementById(sizeId);

        if (input.files && input.files[0]) {
            const file = input.files[0];
            const reader = new FileReader();

            reader.onload = function(e) {
                img.src = e.target.result;
                if (nameEl) nameEl.innerText = file.name;
                if (sizeEl) sizeEl.innerText = (file.size / 1024).toFixed(1) + ' KB';
                box.classList.remove('hidden');
            };

            reader.readAsDataURL(file);
        } else {
            box.classList.add('hidden');
        }
    }

    function clearBannerPreview(inputId, boxId) {
        const input = document.getElementById(inputId);
        const box = document.getElementById(boxId);
        if (input) input.value = '';
        if (box) box.classList.add('hidden');
    }

    // Close modal on click outside
    window.addEventListener('click', function(e) {
        const modalTambah = document.getElementById('modalTambah');
        const modalEdit   = document.getElementById('modalEdit');
        if (e.target === modalTambah) closeModalTambah();
        if (e.target === modalEdit) closeModalEdit();
    });
</script>
@endpush
