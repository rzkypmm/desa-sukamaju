<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ActivityController extends Controller
{
    public function index()
    {
        // Operator loket tidak memiliki akses ke manajemen berita/kegiatan
        if (Session::get('admin_role') === 'operator') {
            return redirect()->route('admin.submissions.index')
                ->with('error', 'Akses dibatasi. Operator hanya memiliki wewenang untuk pelayanan surat.');
        }

        $activities = Activity::latest()->paginate(10);
        return view('admin.activities.index', compact('activities'));
    }

    public function store(Request $request)
    {
        if (Session::get('admin_role') === 'operator') {
            abort(403, 'Akses tidak diizinkan.');
        }

        $request->validate([
            'title'         => 'required|string|max:255',
            'category'      => 'required|string|max:50',
            'activity_date' => 'required|date',
            'image'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'description'   => 'required|string',
        ], [
            'title.required'         => 'Judul kegiatan wajib diisi.',
            'category.required'      => 'Kategori kegiatan wajib dipilih.',
            'activity_date.required' => 'Tanggal kegiatan wajib diisi.',
            'description.required'   => 'Deskripsi kegiatan wajib diisi.',
            'image.max'              => 'Ukuran foto maksimal 3MB.',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('activities', 'public');
        }

        Activity::create([
            'title'         => $request->title,
            'slug'          => Str::slug($request->title) . '-' . rand(100, 999),
            'category'      => $request->category,
            'activity_date' => $request->activity_date,
            'image'         => $imagePath,
            'description'   => $request->description,
            'is_featured'   => $request->boolean('is_featured'),
        ]);

        return back()->with('success', 'Kegiatan baru berhasil dipublikasikan!');
    }

    public function update(Request $request, Activity $activity)
    {
        if (Session::get('admin_role') === 'operator') {
            abort(403, 'Akses tidak diizinkan.');
        }

        $request->validate([
            'title'         => 'required|string|max:255',
            'category'      => 'required|string|max:50',
            'activity_date' => 'required|date',
            'image'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'description'   => 'required|string',
        ]);

        $data = [
            'title'         => $request->title,
            'category'      => $request->category,
            'activity_date' => $request->activity_date,
            'description'   => $request->description,
            'is_featured'   => $request->boolean('is_featured'),
        ];

        if ($request->hasFile('image')) {
            if ($activity->image && Storage::disk('public')->exists($activity->image)) {
                Storage::disk('public')->delete($activity->image);
            }
            $data['image'] = $request->file('image')->store('activities', 'public');
        }

        $activity->update($data);

        return back()->with('success', 'Data kegiatan berhasil diperbarui!');
    }

    public function destroy(Activity $activity)
    {
        if (Session::get('admin_role') === 'operator') {
            abort(403, 'Akses tidak diizinkan.');
        }

        if ($activity->image && Storage::disk('public')->exists($activity->image)) {
            Storage::disk('public')->delete($activity->image);
        }

        $activity->delete();

        return back()->with('success', 'Kegiatan berhasil dihapus.');
    }
}
