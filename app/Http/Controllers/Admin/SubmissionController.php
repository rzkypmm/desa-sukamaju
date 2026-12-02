<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Submission;
use App\Models\WebTraffic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;

class SubmissionController extends Controller
{
    /**
     * Dashboard Overview dengan Statistik Harian & Trafik Web
     */
    public function dashboard()
    {
        $totalSubmissions = Submission::count();
        $pendingCount     = Submission::where('status', 'pending')->count();
        $verifiedCount    = Submission::where('status', 'verified')->count();
        $rejectedCount    = Submission::where('status', 'rejected')->count();

        // 1. Data Statistik Pengajuan Harian (7 Hari Terakhir)
        $dailyLabels   = [];
        $dailyVerified = [];
        $dailyPending  = [];
        $dailyRejected = [];
        $dailyTotal    = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $dateStr = $date->format('Y-m-d');
            $dailyLabels[] = $date->translatedFormat('d M');

            $v = Submission::where('status', 'verified')->whereDate('updated_at', $dateStr)->count();
            $p = Submission::where('status', 'pending')->whereDate('created_at', $dateStr)->count();
            $r = Submission::where('status', 'rejected')->whereDate('updated_at', $dateStr)->count();

            $dailyVerified[] = $v;
            $dailyPending[]  = $p;
            $dailyRejected[] = $r;
            $dailyTotal[]    = $v + $p + $r;
        }

        // 2. Data Trafik Web & Pengecekan NIK (7 Hari Terakhir — Data Realtime Database)
        $trafficLabels    = [];
        $trafficVisitors  = [];
        $trafficNikChecks = [];

        $trafficsByDate = WebTraffic::whereDate('date', '>=', Carbon::today()->subDays(6))
            ->get()
            ->keyBy(fn($row) => Carbon::parse($row->date)->format('Y-m-d'));

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $dateStr = $date->format('Y-m-d');
            $row = $trafficsByDate->get($dateStr);

            $trafficLabels[]    = $date->translatedFormat('d M');
            $trafficVisitors[]  = (int) ($row->visitors_count ?? 0);
            $trafficNikChecks[] = (int) ($row->nik_checks_count ?? 0);
        }

        $totalVisitorsToday = (int) (WebTraffic::whereDate('date', today())->value('visitors_count') ?? 0);
        $totalNikChecksToday = (int) (WebTraffic::whereDate('date', today())->value('nik_checks_count') ?? 0);

        // Permohonan Terbaru
        $recentSubmissions = Submission::latest()->take(10)->get();

        return view('admin.dashboard', compact(
            'totalSubmissions',
            'pendingCount',
            'verifiedCount',
            'rejectedCount',
            'recentSubmissions',
            'dailyLabels',
            'dailyVerified',
            'dailyPending',
            'dailyRejected',
            'dailyTotal',
            'trafficLabels',
            'trafficVisitors',
            'trafficNikChecks',
            'totalVisitorsToday',
            'totalNikChecksToday'
        ));
    }

    /**
     * Daftar Permohonan Surat Aktif (Batas 10-15 line per halaman)
     */
    public function index(Request $request)
    {
        $query = Submission::query();

        // Filter aktif: mengecualikan yang sudah lebih dari 7 hari selesai (dialihkan ke arsip) kecuali difilter spesifik
        if ($request->input('view') !== 'all') {
            $sevenDaysAgo = Carbon::now()->subDays(7);
            // Default hanya tampilkan yang pending ATAU yang baru diverifikasi/ditolak dalam 7 hari
            $query->where(function($q) use ($sevenDaysAgo) {
                $q->where('status', 'pending')
                  ->orWhere('updated_at', '>=', $sevenDaysAgo);
            });
        }

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('registration_id', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%")
                  ->orWhere('letter_type', 'like', "%{$search}%");
            });
        }

        $counts = [
            'all'      => Submission::where('status', 'pending')->orWhere('updated_at', '>=', Carbon::now()->subDays(7))->count(),
            'pending'  => Submission::where('status', 'pending')->count(),
            'verified' => Submission::where('status', 'verified')->where('updated_at', '>=', Carbon::now()->subDays(7))->count(),
            'rejected' => Submission::where('status', 'rejected')->where('updated_at', '>=', Carbon::now()->subDays(7))->count(),
        ];

        // 10–15 baris per halaman (slide)
        $submissions = $query->latest()->paginate(10)->withQueryString();

        $statuses = [
            'pending'  => 'Menunggu Verifikasi',
            'verified' => 'Terverifikasi',
            'rejected' => 'Ditolak',
        ];

        return view('admin.submissions.index', compact('submissions', 'statuses', 'counts'));
    }

    /**
     * Menu Khusus Arsip Surat (Surat Selesai > 7 Hari / Rekapitulasi Lengkap)
     */
    public function archive(Request $request)
    {
        $query = Submission::query();

        // Default arsip adalah surat yang berstatus verified atau usia > 7 hari
        if (!$request->filled('status') || $request->status === 'all') {
            $query->where(function($q) {
                $q->where('status', 'verified')
                  ->orWhere('created_at', '<', Carbon::now()->subDays(7));
            });
        } else {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('registration_id', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%")
                  ->orWhere('letter_type', 'like', "%{$search}%")
                  ->orWhere('nomor_surat', 'like', "%{$search}%");
            });
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $totalArchived = Submission::where('status', 'verified')->count();

        // 15 baris per halaman untuk arsip
        $submissions = $query->latest()->paginate(15)->withQueryString();

        return view('admin.submissions.archive', compact('submissions', 'totalArchived'));
    }

    public function show(Submission $submission)
    {
        return view('admin.submissions.show', compact('submission'));
    }

    public function verify(Request $request, Submission $submission)
    {
        $status = $request->input('status', 'verified');
        if (!in_array($status, ['verified', 'rejected'])) {
            $status = 'verified';
        }

        $nomorSurat = $request->input('nomor_surat');
        if ($status === 'verified' && empty($nomorSurat)) {
            $nomorSurat = $submission->nomor_surat ?: Submission::generateNextNomorSurat($submission->letter_type);
        }

        $submission->update([
            'status'             => $status,
            'note'               => $status === 'rejected' ? ($request->note ?? $request->catatan ?? null) : null,
            'tgl_mulai_berlaku'  => $request->tgl_mulai_berlaku ?? null,
            'tgl_akhir_berlaku'  => $request->tgl_akhir_berlaku ?? null,
            'nomor_surat'        => $nomorSurat,
            'tanggal_surat'      => $request->tanggal_surat ?? now(),
            'penandatangan'      => $request->penandatangan ?? 'Sekretaris Desa',
            'catatan'            => $request->catatan ?? null,
        ]);

        // Kirim notifikasi ke admin (simpan di session flash)
        $adminNotification = [
            'type' => 'surat_selesai',
            'submission_id' => $submission->id,
            'registration_id' => $submission->registration_id,
            'nama_pemohon' => $submission->name,
            'jenis_surat' => $submission->letter_type,
            'nomor_surat' => $nomorSurat,
        ];
        Session::flash('admin_notification', $adminNotification);

        // Kirim otomatis salinan surat ke email warga jika email tersedia
        $emailPemohon = $submission->email ?? ($submission->user->email ?? null);
        if ($status === 'verified' && !empty($emailPemohon) && filter_var($emailPemohon, FILTER_VALIDATE_EMAIL)) {
            try {
                \Illuminate\Support\Facades\Mail::to($emailPemohon)->send(new \App\Mail\SuratSiapMail($submission->fresh()));
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning('Gagal kirim otomatis email surat siap ke ' . $emailPemohon . ': ' . $e->getMessage());
            }
        } elseif ($status === 'rejected' && !empty($emailPemohon) && filter_var($emailPemohon, FILTER_VALIDATE_EMAIL)) {
            try {
                \Illuminate\Support\Facades\Mail::to($emailPemohon)->send(new \App\Mail\SuratDitolakMail($submission->fresh(), $submission->note));
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning('Gagal kirim otomatis email surat ditolak ke ' . $emailPemohon . ': ' . $e->getMessage());
            }
        }

        $message = $status === 'verified' 
            ? 'Pengajuan ' . $submission->registration_id . ' berhasil diverifikasi dan disetujui.'
            : 'Pengajuan ' . $submission->registration_id . ' ditolak dan notifikasi perbaikan telah dikirim ke pemohon.';

        return back()->with('success', $message);
    }

    public function reject(Request $request, Submission $submission)
    {
        $request->validate([
            'reject_note' => 'nullable|string',
            'note'        => 'nullable|string',
        ]);

        $note = $request->reject_note ?? $request->note ?? 'Berkas ditolak oleh operator.';

        $submission->update([
            'status' => 'rejected',
            'note'   => $note,
        ]);

        // Blast email penolakan / instruksi perbaikan ke email pemohon jika tersedia
        $emailPemohon = $submission->email ?? ($submission->user->email ?? null);
        if (!empty($emailPemohon) && filter_var($emailPemohon, FILTER_VALIDATE_EMAIL)) {
            try {
                \Illuminate\Support\Facades\Mail::to($emailPemohon)->send(
                    new \App\Mail\SuratDitolakMail($submission->fresh(), $note)
                );
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning('Gagal kirim blast email penolakan ke ' . $emailPemohon . ': ' . $e->getMessage());
            }
        }

        return back()->with('success', 'Pengajuan berhasil ditolak dan pemberitahuan perbaikan berkas telah dikirim ke pemohon.');
    }

    public function print(Submission $submission)
    {
        return view('print.surat', compact('submission'));
    }

    /**
     * Kirim notifikasi email ke pemohon bahwa surat sudah siap diambil.
     */
    public function notifyEmail(Request $request, Submission $submission)
    {
        $email = $request->input('email', $submission->email ?? '');

        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return back()->with('error', 'Email pemohon tidak valid atau kosong.');
        }

        try {
            Mail::to($email)->send(new \App\Mail\SuratSiapMail($submission));
            return back()->with('success', 'Notifikasi email berhasil dikirim ke ' . $email);
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal mengirim email: ' . $e->getMessage());
        }
    }
}
