@extends('layouts.admin')

@section('title', 'Kelola Operator & Staf - Pemdes Sukamaju')
@section('page_title', 'Kelola Akun Operator & Staf Desa')

@section('content')

    <div class="space-y-6">

        <!-- Header Card -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 pb-4 border-b border-slate-100">
                <div>
                    <div class="flex items-center gap-2">
                        <h3 class="font-extrabold text-base text-slate-900">Daftar Akun Operator Loket & Staf</h3>
                        <span class="inline-flex items-center gap-1 bg-purple-100 text-purple-800 text-[10px] font-extrabold px-2.5 py-0.5 rounded-full border border-purple-200 whitespace-nowrap">
                            <span><i class="fa-solid fa-crown text-amber-500"></i></span>
                            <span>Fitur Super Admin</span>
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5">Kelola kredensial akses, hak peran, dan status akun operator loket pelayanan surat.</p>
                </div>

                @if($isSuperAdmin)
                    <button onclick="openOperatorModal()"
                            class="px-4 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white font-extrabold rounded-xl text-xs transition shadow-sm active:scale-95 flex items-center gap-1.5 shrink-0">
                        <svg class="w-4 h-4 text-emerald-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                        <span>Tambah Operator Baru</span>
                    </button>
                @endif
            </div>

            <!-- Operators Table -->
            <div class="overflow-x-auto mt-4">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 text-slate-500 font-extrabold uppercase border-y border-slate-200">
                        <tr>
                            <th class="py-3 px-4">Nama Petugas</th>
                            <th class="py-3 px-4 whitespace-nowrap">NIK</th>
                            <th class="py-3 px-4 whitespace-nowrap">Email Login</th>
                            <th class="py-3 px-4 whitespace-nowrap">Penugasan / Loket</th>
                            <th class="py-3 px-4 whitespace-nowrap">Role Akses</th>
                            <th class="py-3 px-4 whitespace-nowrap">Status</th>
                            <th class="py-3 px-4 text-right whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium">
                        @foreach($operators as $op)
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="py-3.5 px-4">
                                    <div class="flex items-center gap-2.5">
                                        <div class="w-8 h-8 rounded-full {{ $op['role'] === 'superadmin' ? 'bg-purple-700 text-white' : 'bg-emerald-700 text-white' }} font-bold text-xs flex items-center justify-center shrink-0">
                                            {{ strtoupper(substr($op['name'], 0, 2)) }}
                                        </div>
                                        <div>
                                            <p class="font-bold text-slate-900 leading-tight">{{ $op['name'] }}</p>
                                            <p class="text-[10px] text-slate-400">Dibuat {{ $op['created'] ?? '-' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3.5 px-4 font-mono text-slate-600 font-bold whitespace-nowrap">{{ !empty($op['nik']) ? $op['nik'] : (!empty($op['nip']) ? $op['nip'] : '-') }}</td>
                                <td class="py-3.5 px-4 font-mono text-slate-600 whitespace-nowrap">{{ $op['email'] }}</td>
                                <td class="py-3.5 px-4 text-slate-700 font-semibold whitespace-nowrap">{{ $op['section'] ?? '-' }}</td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    @if($op['role'] === 'superadmin')
                                        <span class="inline-flex items-center gap-1.5 bg-purple-100 text-purple-800 text-[10px] font-extrabold px-2.5 py-1 rounded-full border border-purple-200 whitespace-nowrap">
                                            <span><i class="fa-solid fa-crown text-amber-500"></i></span>
                                            <span>Super Admin</span>
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 bg-blue-100 text-blue-800 text-[10px] font-bold px-2.5 py-1 rounded-full border border-blue-200 whitespace-nowrap">
                                            <span><i class="fa-solid fa-user text-blue-500"></i></span>
                                            <span>Operator Loket</span>
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    @if(($op['status'] ?? 'Aktif') === 'Aktif')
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
                                </td>
                                <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                    @if($isSuperAdmin)
                                        <div class="inline-flex items-center gap-1.5">
                                            {{-- Tombol Edit Operator --}}
                                            <button type="button"
                                                    onclick='openEditOperatorModal(@json($op))'
                                                    class="px-2.5 py-1 text-[11px] font-bold rounded-lg border border-amber-300 text-amber-700 hover:bg-amber-50 transition flex items-center gap-1 shadow-xs">
                                                <i class="fa-solid fa-pen-to-square text-[10px]"></i>
                                                <span>Edit</span>
                                            </button>

                                            @if($op['id'] != 1)
                                                {{-- Toggle Status --}}
                                                <form action="{{ route('admin.operators.toggle', $op['id']) }}" method="POST" class="inline">
                                                    @csrf
                                                    <button type="button"
                                                            data-confirm="Apakah Anda yakin ingin mengubah status akun {{ $op['name'] }} menjadi {{ ($op['status'] ?? 'Aktif') === 'Aktif' ? 'Nonaktif' : 'Aktif' }}?"
                                                            data-confirm-title="Konfirmasi Status Akun"
                                                            data-confirm-icon="question"
                                                            data-confirm-btn="Ya, Ubah Status"
                                                            data-confirm-color="#0284c7"
                                                            class="px-2.5 py-1 text-[11px] font-bold rounded-lg border {{ ($op['status'] ?? 'Aktif') === 'Aktif' ? 'border-slate-300 text-slate-700 hover:bg-slate-100' : 'border-emerald-300 text-emerald-700 hover:bg-emerald-50' }} transition">
                                                        {{ ($op['status'] ?? 'Aktif') === 'Aktif' ? 'Nonaktifkan' : 'Aktifkan' }}
                                                    </button>
                                                </form>

                                                {{-- Hapus Operator --}}
                                                <form action="{{ route('admin.operators.destroy', $op['id']) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button"
                                                            data-confirm="Apakah Anda yakin ingin menghapus akun operator {{ $op['name'] }}? Tindakan ini tidak dapat dibatalkan."
                                                            data-confirm-title="Hapus Akun Operator"
                                                            data-confirm-icon="warning"
                                                            data-confirm-btn="Ya, Hapus Akun"
                                                            data-confirm-color="#e11d48"
                                                            class="px-2.5 py-1 text-[11px] font-bold rounded-lg border border-red-300 text-red-600 hover:bg-red-50 transition flex items-center gap-1 shadow-xs">
                                                        <i class="fa-solid fa-trash-can text-[10px]"></i>
                                                        <span>Hapus</span>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    @else
                                        <span class="text-[11px] text-slate-400 font-semibold">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- MODAL TAMBAH OPERATOR (SUPER ADMIN) -->
    <div id="operator-modal" class="hidden fixed inset-0 z-50 bg-slate-950/60 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="w-full max-w-lg bg-white rounded-2xl shadow-2xl overflow-hidden flex flex-col">
            
            <div class="p-5 border-b border-slate-200 flex justify-between items-center bg-slate-50">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold text-xs">
                        <i class="fa-solid fa-user-plus"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-extrabold text-slate-900">Tambah Akun Operator Baru</h3>
                        <p class="text-[11px] text-slate-500">Berikan akses staf desa untuk verifikasi surat</p>
                    </div>
                </div>
                <button type="button" onclick="closeOperatorModal()" class="text-slate-400 hover:text-slate-700 font-bold text-xl p-1"><i class="fa-solid fa-xmark"></i></button>
            </div>

            <form action="{{ route('admin.operators.store') }}" method="POST" class="p-6 space-y-3.5 text-xs">
                @csrf
                <div class="space-y-1">
                    <label class="font-bold text-slate-700">Nama Lengkap Petugas *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Budi Gunawan, S.Kom" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-600">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div class="space-y-1">
                        <label class="font-bold text-slate-700">NIK Petugas (16 Digit) *</label>
                        <input type="text" name="nik" value="{{ old('nik') }}" required inputmode="numeric" maxlength="16" minlength="16" pattern="[0-9]{16}" oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,16)" placeholder="3201xxxxxxxxxxxx" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-mono font-bold text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-600">
                    </div>
                    <div class="space-y-1">
                        <label class="font-bold text-slate-700">Role Hak Akses *</label>
                        <select name="role" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-bold text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-600">
                            <option value="operator" {{ old('role') === 'operator' ? 'selected' : '' }}>Operator Loket</option>
                            <option value="superadmin" {{ old('role') === 'superadmin' ? 'selected' : '' }}>Super Admin</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div class="space-y-1">
                        <label class="font-bold text-slate-700">Alamat Email Login *</label>
                        <input type="email" name="email" value="{{ old('email') }}" required placeholder="staf@desasukamaju.id" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-600">
                    </div>
                    <div class="space-y-1">
                        <label class="font-bold text-slate-700">Kata Sandi Awal *</label>
                        <input type="password" name="password" required minlength="6" placeholder="Minimal 6 karakter" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-600">
                    </div>
                </div>

                <div class="space-y-1">
                    <label class="font-bold text-slate-700">Penugasan / Loket Pelayanan *</label>
                    <input type="text" name="section" value="{{ old('section') }}" required placeholder="Contoh: Loket Pelayanan 1 (Surat Domisili & SKU)" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-medium text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-600">
                </div>

                <div class="pt-3 border-t border-slate-100 flex justify-end gap-2">
                    <button type="button" onclick="closeOperatorModal()" class="px-4 py-2 border border-slate-300 text-slate-700 font-bold rounded-xl hover:bg-slate-50 transition">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2 bg-emerald-700 hover:bg-emerald-800 text-white font-bold rounded-xl transition shadow">
                        Simpan Operator
                    </button>
                </div>
            </form>

        </div>
    </div>

    <!-- MODAL EDIT OPERATOR (SUPER ADMIN) -->
    <div id="modal-edit-operator" class="hidden fixed inset-0 z-50 bg-slate-950/60 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="w-full max-w-lg bg-white rounded-2xl shadow-2xl overflow-hidden flex flex-col">
            
            <div class="p-5 border-b border-slate-200 flex justify-between items-center bg-slate-50">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-amber-100 text-amber-800 flex items-center justify-center font-bold text-xs">
                        <i class="fa-solid fa-user-pen"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-extrabold text-slate-900">Edit Data Akun Operator</h3>
                        <p class="text-[11px] text-slate-500" id="edit-operator-subtitle">Perbarui data login dan penugasan</p>
                    </div>
                </div>
                <button type="button" onclick="closeEditOperatorModal()" class="text-slate-400 hover:text-slate-700 font-bold text-xl p-1"><i class="fa-solid fa-xmark"></i></button>
            </div>

            <form id="form-edit-operator" action="" method="POST" class="p-6 space-y-3.5 text-xs">
                @csrf
                @method('PUT')

                <div class="space-y-1">
                    <label class="font-bold text-slate-700">Nama Lengkap Petugas *</label>
                    <input type="text" id="edit-name" name="name" required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-600">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div class="space-y-1">
                        <label class="font-bold text-slate-700">NIK Petugas (16 Digit)</label>
                        <input type="text" id="edit-nik" name="nik" inputmode="numeric" maxlength="16" pattern="[0-9]{16}" oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,16)" placeholder="3201xxxxxxxxxxxx" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-mono font-bold text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-600">
                    </div>
                    <div class="space-y-1">
                        <label class="font-bold text-slate-700">Role Hak Akses *</label>
                        <select id="edit-role" name="role" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-bold text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-600">
                            <option value="operator">Operator Loket</option>
                            <option value="superadmin">Super Admin</option>
                        </select>
                        <p id="edit-role-note" class="text-[10px] text-purple-600 font-semibold hidden">Peran Super Admin utama tidak dapat diubah.</p>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div class="space-y-1">
                        <label class="font-bold text-slate-700">Alamat Email Login *</label>
                        <input type="email" id="edit-email" name="email" required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-600">
                    </div>
                    <div class="space-y-1">
                        <label class="font-bold text-slate-700">Ganti Password (Opsional)</label>
                        <input type="password" name="password" placeholder="Kosongkan jika tidak diubah" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-600 text-xs">
                    </div>
                </div>

                <div class="space-y-1">
                    <label class="font-bold text-slate-700">Penugasan / Loket Pelayanan *</label>
                    <input type="text" id="edit-section" name="section" required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-medium text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-600">
                </div>

                <div class="pt-3 border-t border-slate-100 flex justify-end gap-2">
                    <button type="button" onclick="closeEditOperatorModal()" class="px-4 py-2 border border-slate-300 text-slate-700 font-bold rounded-xl hover:bg-slate-50 transition">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2 bg-emerald-700 hover:bg-emerald-800 text-white font-bold rounded-xl transition shadow">
                        Simpan Perubahan
                    </button>
                </div>
            </form>

        </div>
    </div>

    @push('scripts')
    <script>
        function openOperatorModal() {
            document.getElementById('operator-modal').classList.remove('hidden');
        }
        function closeOperatorModal() {
            document.getElementById('operator-modal').classList.add('hidden');
        }

        function openEditOperatorModal(op) {
            const form = document.getElementById('form-edit-operator');
            form.action = "{{ url('/admin/operators') }}/" + op.id;

            document.getElementById('edit-name').value = op.name || '';
            document.getElementById('edit-nik').value = op.nik || op.nip || '';
            document.getElementById('edit-email').value = op.email || '';
            document.getElementById('edit-section').value = op.section || '';

            const roleSelect = document.getElementById('edit-role');
            const roleNote = document.getElementById('edit-role-note');
            roleSelect.value = op.role || 'operator';

            if (op.id == 1) {
                roleSelect.disabled = true;
                roleNote.classList.remove('hidden');
            } else {
                roleSelect.disabled = false;
                roleNote.classList.add('hidden');
            }

            document.getElementById('edit-operator-subtitle').innerText = 'Mengedit: ' + op.name;
            document.getElementById('modal-edit-operator').classList.remove('hidden');
        }

        function closeEditOperatorModal() {
            document.getElementById('modal-edit-operator').classList.add('hidden');
        }
    </script>
    @endpush

@endsection
