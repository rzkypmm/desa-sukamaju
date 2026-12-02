<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    // ==========================================================
    // DATA AKUN ADMIN & OPERATOR (Default Mock Data — passwords hashed)
    // ==========================================================
    private function getDefaultAdmins(): array
    {
        // Fallback default jika file admin_operators.json belum ada.
        // Hanya 1 Super Admin. Tambahkan operator melalui panel admin.
        return [
            [
                'id'         => 1,
                'name'       => 'Super Admin Desa Sukamaju',
                'email'      => 'admin@desasukamaju.id',
                'password'   => Hash::make('superadmin123'),
                'role'       => 'superadmin',
                'role_label' => 'Super Admin',
                'nip'        => '',
                'section'    => 'Administrasi Sistem',
                'status'     => 'Aktif',
                'created'    => '01 Jan 2026',
                'avatar'     => null,
            ],
        ];
    }

    private function getOperatorsList(): array
    {
        $filePath = storage_path('app/admin_operators.json');
        if (file_exists($filePath)) {
            $content = file_get_contents($filePath);
            $data = json_decode($content, true);
            if (is_array($data) && !empty($data)) {
                // Migrasi: hash password plaintext lama
                $migrated = false;
                foreach ($data as &$op) {
                    if (!empty($op['password']) && !str_starts_with($op['password'], '$2y$') && !str_starts_with($op['password'], '$2a$')) {
                        $op['password'] = Hash::make($op['password']);
                        $migrated = true;
                    }
                }
                unset($op);
                if ($migrated) {
                    @file_put_contents($filePath, json_encode($data, JSON_PRETTY_PRINT));
                }
                return $data;
            }
        }

        if (Session::has('mock_operators')) {
            $data = Session::get('mock_operators');
            @file_put_contents($filePath, json_encode($data, JSON_PRETTY_PRINT));
            return $data;
        }

        $defaults = $this->getDefaultAdmins();
        @file_put_contents($filePath, json_encode($defaults, JSON_PRETTY_PRINT));
        return $defaults;
    }

    private function saveOperatorsList(array $operators): void
    {
        $filePath = storage_path('app/admin_operators.json');
        $dir = dirname($filePath);
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
        file_put_contents($filePath, json_encode(array_values($operators), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
        Session::put('mock_operators', array_values($operators));
    }

    // ==========================================================
    // 1. SHOW LOGIN FORM (URL RAHASIA)
    // ==========================================================
    public function showLogin()
    {
        if (Session::has('admin_logged_in')) {
            return redirect()->route('admin.dashboard');
        }
        return view('auth.login');
    }

    // ==========================================================
    // 2. PROCESS LOGIN (POST)
    // ==========================================================
    public function processLogin(Request $request)
    {
        $request->validate([
            'email'    => 'required|string',
            'password' => 'required|string',
        ], [
            'email.required'    => 'Email / NIK wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $email    = trim($request->input('email'));
        $password = $request->input('password');

        $operators = $this->getOperatorsList();
        $authenticatedUser = null;

        foreach ($operators as $user) {
            $userNik = $user['nik'] ?? ($user['nip'] ?? '');
            $isEmailMatch = strtolower($user['email'] ?? '') === strtolower($email);
            $isNikMatch   = $userNik !== '' && $userNik === $email;

            if (($isEmailMatch || $isNikMatch) && Hash::check($password, $user['password'])) {
                if ($user['status'] !== 'Aktif') {
                    return back()->withErrors(['email' => 'Akun operator ini telah dinonaktifkan oleh Super Admin.']);
                }
                $authenticatedUser = $user;
                break;
            }
        }

        if (!$authenticatedUser) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Email/NIK atau kata sandi tidak cocok.']);
        }

        // Simpan sesi admin
        Session::put('admin_logged_in', true);
        Session::put('admin_id', $authenticatedUser['id']);
        Session::put('admin_name', $authenticatedUser['name']);
        Session::put('admin_email', $authenticatedUser['email']);
        Session::put('admin_nip', $authenticatedUser['nip'] ?? '');
        Session::put('admin_role', $authenticatedUser['role']);
        Session::put('admin_role_label', $authenticatedUser['role_label']);
        Session::put('admin_avatar', $authenticatedUser['avatar'] ?? null);

        $request->session()->regenerate();

        return redirect()->route('admin.dashboard')
            ->with('success', 'Selamat datang kembali, ' . $authenticatedUser['name'] . '!');
    }

    // ==========================================================
    // 3. LOGOUT ADMIN
    // ==========================================================
    public function logout(Request $request)
    {
        Session::forget([
            'admin_logged_in',
            'admin_id',
            'admin_name',
            'admin_email',
            'admin_nip',
            'admin_role',
            'admin_role_label',
            'admin_avatar',
        ]);

        return redirect()->route('admin.login')
            ->with('info', 'Sesi login staf desa telah berakhir.');
    }

    // ==========================================================
    // 4. UPDATE PROFIL, PASSWORD, & FOTO ADMIN
    // ==========================================================
    public function updateProfile(Request $request)
    {
        $adminId = Session::get('admin_id');
        if (!$adminId) {
            return redirect()->route('admin.login');
        }

        $request->validate([
            'name'             => 'required|string|max:100',
            'email'            => 'required|email|max:100',
            'nip'              => 'nullable|string|max:30',
            'avatar'           => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'current_password' => 'nullable|string',
            'new_password'     => 'nullable|string|min:6',
        ], [
            'name.required'    => 'Nama lengkap wajib diisi.',
            'email.required'   => 'Alamat email wajib diisi.',
            'avatar.image'     => 'Berkas avatar harus berupa gambar.',
            'avatar.max'       => 'Ukuran foto avatar maksimal 2MB.',
            'new_password.min' => 'Kata sandi baru minimal 6 karakter.',
        ]);

        $operators = $this->getOperatorsList();
        $targetIndex = null;

        foreach ($operators as $idx => $op) {
            if ($op['id'] == $adminId) {
                $targetIndex = $idx;
                break;
            }
        }

        if ($targetIndex === null) {
            return back()->with('error', 'Akun admin tidak ditemukan.');
        }

        $admin = $operators[$targetIndex];

        // Validasi dan update password jika diisi
        if ($request->filled('new_password')) {
            if (!$request->filled('current_password')) {
                return back()->with('error', 'Masukkan kata sandi saat ini untuk mengubah kata sandi baru.');
            }
            if (!Hash::check($request->current_password, $admin['password'])) {
                return back()->with('error', 'Kata sandi saat ini tidak cocok.');
            }
            $admin['password'] = Hash::make($request->new_password);
        }

        // Handle upload avatar baru
        if ($request->hasFile('avatar')) {
            // Hapus avatar lama jika ada
            if (!empty($admin['avatar']) && Storage::disk('public')->exists($admin['avatar'])) {
                Storage::disk('public')->delete($admin['avatar']);
            }
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
            $admin['avatar'] = $avatarPath;
            Session::put('admin_avatar', $avatarPath);
        } elseif ($request->input('remove_avatar') == '1') {
            if (!empty($admin['avatar']) && Storage::disk('public')->exists($admin['avatar'])) {
                Storage::disk('public')->delete($admin['avatar']);
            }
            $admin['avatar'] = null;
            Session::forget('admin_avatar');
        }

        // Update data profil
        $admin['name'] = trim($request->name);
        $admin['email'] = trim($request->email);
        if ($request->filled('nip')) {
            $admin['nik'] = trim($request->nip);
            $admin['nip'] = trim($request->nip);
        }

        $operators[$targetIndex] = $admin;
        $this->saveOperatorsList($operators);

        // Update session
        Session::put('admin_name', $admin['name']);
        Session::put('admin_email', $admin['email']);
        Session::put('admin_nip', $admin['nip'] ?? '');

        return back()->with('success', 'Profil dan pengaturan admin berhasil diperbarui!');
    }

    // ==========================================================
    // 5. KELOLA OPERATOR (SUPER ADMIN ONLY)
    // ==========================================================
    public function operators()
    {
        $operators = $this->getOperatorsList();
        $isSuperAdmin = Session::get('admin_role', 'operator') === 'superadmin';

        return view('admin.operators.index', [
            'operators'    => $operators,
            'isSuperAdmin' => $isSuperAdmin,
        ]);
    }

    // ==========================================================
    // 6. TAMBAH OPERATOR BARU (SUPER ADMIN ONLY)
    // ==========================================================
    public function storeOperator(Request $request)
    {
        if (Session::get('admin_role') !== 'superadmin') {
            return back()->with('error', 'Hanya Super Admin yang berhak menambahkan akun operator!');
        }

        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|max:100',
            'nik'      => 'required|digits:16',
            'password' => 'required|string|min:6',
            'section'  => 'required|string|max:150',
            'role'     => 'required|in:operator,superadmin',
        ], [
            'name.required'     => 'Nama lengkap petugas wajib diisi.',
            'email.required'    => 'Alamat email login wajib diisi.',
            'email.email'       => 'Format alamat email tidak valid.',
            'nik.required'      => 'NIK petugas wajib diisi.',
            'nik.digits'        => 'NIK petugas harus terdiri dari tepat 16 digit angka.',
            'password.required' => 'Kata sandi awal wajib diisi.',
            'password.min'      => 'Kata sandi minimal 6 karakter.',
            'section.required'  => 'Penugasan / loket pelayanan wajib diisi.',
            'role.required'     => 'Role hak akses wajib dipilih.',
        ]);

        $operators = $this->getOperatorsList();
        $emailInput = strtolower(trim($request->input('email')));
        $nikInput   = trim($request->input('nik'));

        foreach ($operators as $existing) {
            if (strtolower($existing['email'] ?? '') === $emailInput) {
                return back()->withInput()->with('error', 'Email login "' . $request->input('email') . '" sudah digunakan oleh akun lain.');
            }
            $existingNik = $existing['nik'] ?? ($existing['nip'] ?? '');
            if ($existingNik !== '' && $existingNik === $nikInput) {
                return back()->withInput()->with('error', 'NIK "' . $nikInput . '" sudah terdaftar pada akun operator lain.');
            }
        }

        $maxId = 0;
        foreach ($operators as $op) {
            if (($op['id'] ?? 0) > $maxId) {
                $maxId = (int) $op['id'];
            }
        }
        $newId = $maxId + 1;

        $newOperator = [
            'id'         => $newId,
            'name'       => trim($request->input('name')),
            'email'      => trim($request->input('email')),
            'password'   => Hash::make($request->input('password')),
            'role'       => $request->input('role'),
            'role_label' => $request->input('role') === 'superadmin' ? 'Super Admin' : 'Operator Loket',
            'nik'        => $nikInput,
            'nip'        => $nikInput,
            'section'    => trim($request->input('section')),
            'status'     => 'Aktif',
            'created'    => now()->translatedFormat('d M Y'),
            'avatar'     => null,
        ];

        $operators[] = $newOperator;
        $this->saveOperatorsList($operators);

        return redirect()->route('admin.operators.index')
            ->with('success', 'Akun operator "' . $newOperator['name'] . '" berhasil dibuat dan ditambahkan ke daftar!');
    }

    // ==========================================================
    // 7. TOGGLE STATUS / HAPUS OPERATOR
    // ==========================================================
    public function toggleOperatorStatus($id)
    {
        if (Session::get('admin_role') !== 'superadmin') {
            return back()->with('error', 'Akses ditolak.');
        }

        $operators = $this->getOperatorsList();
        foreach ($operators as &$op) {
            if ($op['id'] == $id) {
                if ($op['role'] === 'superadmin' && $op['id'] == 1) {
                    return back()->with('error', 'Akun Super Admin utama tidak dapat dinonaktifkan.');
                }
                $op['status'] = ($op['status'] === 'Aktif') ? 'Nonaktif' : 'Aktif';
                break;
            }
        }

        $this->saveOperatorsList($operators);
        return back()->with('success', 'Status akun operator berhasil diperbarui.');
    }

    public function updateOperator(Request $request, $id)
    {
        if (Session::get('admin_role') !== 'superadmin') {
            return back()->with('error', 'Hanya Super Admin yang berhak mengubah data operator!');
        }

        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|max:100',
            'nik'      => 'nullable|digits:16',
            'password' => 'nullable|string|min:6',
            'section'  => 'required|string|max:150',
            'role'     => 'nullable|in:operator,superadmin',
        ], [
            'name.required'    => 'Nama lengkap petugas wajib diisi.',
            'email.required'   => 'Alamat email login wajib diisi.',
            'email.email'      => 'Format alamat email tidak valid.',
            'nik.digits'       => 'NIK petugas harus terdiri dari tepat 16 digit angka.',
            'password.min'     => 'Kata sandi baru minimal 6 karakter.',
            'section.required' => 'Penugasan / loket pelayanan wajib diisi.',
        ]);

        $operators = $this->getOperatorsList();
        $emailInput = strtolower(trim($request->input('email')));
        $nikInput   = trim((string) $request->input('nik', ''));

        foreach ($operators as $existing) {
            if ($existing['id'] == $id) continue;
            if (strtolower($existing['email'] ?? '') === $emailInput) {
                return back()->with('error', 'Email login "' . $request->input('email') . '" sudah digunakan oleh akun lain.');
            }
            $existingNik = $existing['nik'] ?? ($existing['nip'] ?? '');
            if ($nikInput !== '' && $existingNik === $nikInput) {
                return back()->with('error', 'NIK "' . $nikInput . '" sudah terdaftar pada akun operator lain.');
            }
        }

        $found = false;

        foreach ($operators as &$op) {
            if ($op['id'] == $id) {
                $op['name']    = trim($request->input('name'));
                $op['email']   = trim($request->input('email'));
                $op['nik']     = $nikInput;
                $op['nip']     = $nikInput;
                $op['section'] = trim($request->input('section'));
                
                // Id 1 (Super Admin utama) cannot have role changed
                if ($op['id'] != 1 && $request->filled('role')) {
                    $op['role']       = $request->input('role');
                    $op['role_label'] = $request->input('role') === 'superadmin' ? 'Super Admin' : 'Operator Loket';
                }

                if ($request->filled('password')) {
                    $op['password'] = Hash::make($request->input('password'));
                }

                $found = true;
                break;
            }
        }

        if (!$found) {
            return back()->with('error', 'Data operator tidak ditemukan.');
        }

        $this->saveOperatorsList($operators);
        return back()->with('success', 'Data akun operator berhasil diperbarui!');
    }

    public function destroyOperator($id)
    {
        if (Session::get('admin_role') !== 'superadmin') {
            return back()->with('error', 'Akses ditolak.');
        }

        if ($id == 1) {
            return back()->with('error', 'Akun Super Admin utama tidak dapat dihapus.');
        }

        $operators = $this->getOperatorsList();
        $operators = array_values(array_filter($operators, fn($op) => $op['id'] != $id));

        $this->saveOperatorsList($operators);
        return back()->with('success', 'Akun operator berhasil dihapus.');
    }
}
