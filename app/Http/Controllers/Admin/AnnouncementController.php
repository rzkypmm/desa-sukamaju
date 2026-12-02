<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class AnnouncementController extends Controller
{
    /**
     * Tampilkan daftar pengumuman & event di panel admin.
     */
    public function index()
    {
        $announcements        = Announcement::orderBy('created_at', 'desc')->paginate(10);
        $totalCount           = Announcement::count();
        $activeCount          = Announcement::where('is_active', true)->count();
        $eventCount           = Announcement::whereIn('type', ['event', 'posyandu'])->count();
        $registeredEmailCount = Announcement::getRegisteredRecipients()->count();

        return view('admin.announcements.index', compact(
            'announcements',
            'totalCount',
            'activeCount',
            'eventCount',
            'registeredEmailCount'
        ));
    }

    /**
     * Tambah pengumuman baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'      => 'required|string|max:255',
            'content'    => 'required|string',
            'type'           => 'required|in:event,posyandu,pengumuman,informasi',
            'event_date'     => 'nullable|date',
            'event_end_date' => 'nullable|date',
            'location'       => 'nullable|string|max:255',
            'image'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
        ], [
            'title.required'   => 'Judul pengumuman wajib diisi.',
            'content.required' => 'Isi pengumuman wajib diisi.',
            'type.required'    => 'Pilih tipe pengumuman/event.',
        ]);

        $validated['send_email'] = $request->boolean('send_email');
        $validated['is_active']  = $request->has('is_active') ? $request->boolean('is_active') : true;

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('announcements', 'public');
        }

        Announcement::create($validated);

        $msg = 'Pengumuman baru berhasil dipublikasikan.';
        if ($validated['send_email']) {
            $count = Announcement::getRegisteredRecipients()->count();
            $msg .= " Notifikasi email berhasil dikirim ke {$count} akun warga terdaftar.";
        }

        return back()->with('success', $msg);
    }

    /**
     * Update pengumuman.
     */
    public function update(Request $request, Announcement $announcement)
    {
        $validated = $request->validate([
            'title'          => 'required|string|max:255',
            'content'        => 'required|string',
            'type'           => 'required|in:event,posyandu,pengumuman,informasi',
            'event_date'     => 'nullable|date',
            'event_end_date' => 'nullable|date',
            'location'       => 'nullable|string|max:255',
            'image'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
        ]);

        $validated['is_active']  = $request->boolean('is_active');
        $validated['send_email'] = $request->boolean('send_email');

        if ($request->hasFile('image')) {
            if ($announcement->image) {
                Storage::disk('public')->delete($announcement->image);
            }
            $validated['image'] = $request->file('image')->store('announcements', 'public');
        }

        $announcement->update($validated);

        $msg = 'Pengumuman "' . $announcement->title . '" berhasil diperbarui.';

        // Jika dicentang kirim email saat update
        if ($request->boolean('send_email')) {
            $prefix = match ($announcement->type) {
                'event'    => '[Event Desa] ',
                'posyandu' => '[Jadwal Posyandu] ',
                default    => '[Pengumuman Resmi] ',
            };
            $subject = $prefix . $announcement->title;
            $recipients = Announcement::getRegisteredRecipients();

            $sentCount = 0;
            foreach ($recipients as $email) {
                try {
                    Mail::to($email)->send(
                        new \App\Mail\AnnouncementMail($announcement, $subject)
                    );
                    $sentCount++;
                } catch (\Throwable $e) {
                    \Illuminate\Support\Facades\Log::warning("Gagal kirim email pengumuman ke {$email}: " . $e->getMessage());
                }
            }
            if ($sentCount > 0) {
                $msg .= " Notifikasi email berhasil dikirim ke {$sentCount} akun warga terdaftar.";
            }
        }

        return back()->with('success', $msg);
    }

    /**
     * Toggle status aktif/nonaktif pengumuman.
     */
    public function toggle(Announcement $announcement)
    {
        $newStatus = !$announcement->is_active;
        $announcement->update(['is_active' => $newStatus]);

        $statusText = $newStatus ? 'diaktifkan (tampil di website)' : 'dinonaktifkan (disembunyikan dari website)';
        return back()->with('success', "Pengumuman berhasil {$statusText}.");
    }

    /**
     * Push / Broadcast email manual untuk pengumuman yang sudah ada ke warga terdaftar.
     */
    public function sendEmail(Announcement $announcement)
    {
        $prefix = match ($announcement->type) {
            'event'    => '[Event Desa] ',
            'posyandu' => '[Jadwal Posyandu] ',
            default    => '[Pengumuman Resmi] ',
        };
        $subject = $prefix . $announcement->title;

        $recipients = Announcement::getRegisteredRecipients();

        if ($recipients->isEmpty()) {
            return back()->with('error', 'Belum ada warga terdaftar yang memiliki alamat email di sistem.');
        }

        $sentCount = 0;
        foreach ($recipients as $email) {
            try {
                Mail::to($email)->send(
                    new \App\Mail\AnnouncementMail($announcement, $subject)
                );
                $sentCount++;
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning("Gagal kirim email pengumuman ke {$email}: " . $e->getMessage());
            }
        }

        $announcement->update(['send_email' => true]);

        if ($sentCount > 0) {
            return back()->with('success', "Notifikasi email berhasil dikirim ke {$sentCount} email warga terdaftar.");
        } else {
            return back()->with('error', "Gagal mengirim email notifikasi. Periksa koneksi internet atau pengaturan email.");
        }
    }

    /**
     * Hapus pengumuman.
     */
    public function destroy(Announcement $announcement)
    {
        if ($announcement->image) {
            Storage::disk('public')->delete($announcement->image);
        }
        $announcement->delete();

        return back()->with('success', 'Pengumuman berhasil dihapus.');
    }
}
