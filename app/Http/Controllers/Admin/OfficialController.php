<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VillageOfficial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;

class OfficialController extends Controller
{
    public function index()
    {
        // Operator loket tidak memiliki akses ke manajemen aparatur desa
        if (Session::get('admin_role') === 'operator') {
            return redirect()->route('admin.submissions.index')
                ->with('error', 'Akses dibatasi. Operator hanya memiliki wewenang untuk pelayanan surat.');
        }

        $officials = VillageOfficial::orderBy('order_num', 'asc')->get();
        return view('admin.officials.index', compact('officials'));
    }

    public function store(Request $request)
    {
        if (Session::get('admin_role') === 'operator') {
            abort(403, 'Akses tidak diizinkan.');
        }

        $request->validate([
            'name'              => 'required|string|max:150',
            'position'          => 'required|string|max:100',
            'category'          => 'nullable|string|max:100',
            'nip'               => 'nullable|string|max:30',
            'presence_schedule' => 'nullable|string|max:100',
            'order_num'         => 'nullable|integer',
            'image'             => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'name.required'     => 'Nama anggota wajib diisi.',
            'position.required' => 'Jabatan wajib diisi.',
            'image.max'         => 'Ukuran foto maksimal 2MB.',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('officials', 'public');
        }

        VillageOfficial::create([
            'name'              => $request->name,
            'position'          => $request->position,
            'category'          => $request->category ?? 'Pelaksana Teknis',
            'nip'               => $request->nip,
            'presence_schedule' => $request->presence_schedule ?? 'Senin – Jumat',
            'order_num'         => $request->order_num ?? (VillageOfficial::max('order_num') + 1),
            'status'            => $request->input('status', 'Aktif'),
            'image'             => $imagePath,
        ]);

        return back()->with('success', 'Anggota aparatur desa berhasil ditambahkan!');
    }

    public function update(Request $request, VillageOfficial $official)
    {
        if (Session::get('admin_role') === 'operator') {
            abort(403, 'Akses tidak diizinkan.');
        }

        $request->validate([
            'name'              => 'required|string|max:150',
            'position'          => 'required|string|max:100',
            'category'          => 'nullable|string|max:100',
            'nip'               => 'nullable|string|max:30',
            'presence_schedule' => 'nullable|string|max:100',
            'order_num'         => 'nullable|integer',
            'image'             => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = [
            'name'              => $request->name,
            'position'          => $request->position,
            'category'          => $request->category ?? $official->category ?? 'Pelaksana Teknis',
            'nip'               => $request->nip,
            'presence_schedule' => $request->presence_schedule ?? 'Senin – Jumat',
            'order_num'         => $request->order_num ?? $official->order_num,
            'status'            => $request->input('status', 'Aktif'),
        ];

        if ($request->hasFile('image')) {
            if ($official->image && Storage::disk('public')->exists($official->image)) {
                Storage::disk('public')->delete($official->image);
            }
            $data['image'] = $request->file('image')->store('officials', 'public');
        }

        $official->update($data);

        return back()->with('success', 'Data aparatur desa berhasil diperbarui!');
    }

    public function destroy(VillageOfficial $official)
    {
        if (Session::get('admin_role') === 'operator') {
            abort(403, 'Akses tidak diizinkan.');
        }

        if ($official->image && Storage::disk('public')->exists($official->image)) {
            Storage::disk('public')->delete($official->image);
        }

        $official->delete();

        return back()->with('success', 'Anggota aparatur desa berhasil dihapus.');
    }
}
