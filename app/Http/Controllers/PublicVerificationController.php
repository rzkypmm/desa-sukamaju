<?php

namespace App\Http\Controllers;

use App\Models\Submission;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PublicVerificationController extends Controller
{
    /**
     * Tampilkan halaman verifikasi keabsahan dokumen publik
     * berdasarkan hasil scan QR Code pada surat resmi.
     */
    public function verify(string $registration_id)
    {
        $submission = Submission::where('registration_id', $registration_id)
            ->orWhere('id', $registration_id)
            ->first();

        if (!$submission) {
            return view('public.verify-surat', [
                'submission'     => null,
                'isValid'        => false,
                'notFound'       => true,
                'registrationId' => $registration_id,
            ]);
        }

        // Dokumen sah jika statusnya sudah 'verified'
        $isValid = ($submission->status === 'verified');

        // Format nama & jabatan penandatangan
        $penandatanganRaw = strtolower(trim($submission->penandatangan ?? ''));
        if ($penandatanganRaw === 'kepala desa') {
            $namaPenandatangan = 'Hj. Cucum Ratna Suminar, S.IP., M.H. (Kepala Desa Sukamaju)';
        } else {
            $namaPenandatangan = 'Zulfi Irfani (Sekretaris Desa Sukamaju a/n Kepala Desa)';
        }

        // Tanggal & jam penandatanganan (saat disetujui/diverifikasi)
        $signedCarbon = $submission->updated_at ?? ($submission->tanggal_surat ? Carbon::parse($submission->tanggal_surat) : now());
        $signedAt = $signedCarbon->translatedFormat('d F Y, h:i A') . ' (Lokal)';

        $lokasi = 'Desa Sukamaju Kecamatan Cibungbulang Kabupaten Bogor';

        $nomorSurat = $submission->nomor_surat ?: '-';
        $perihal = "{$submission->letter_type} [{$nomorSurat}]";

        return view('public.verify-surat', [
            'submission'        => $submission,
            'isValid'           => $isValid,
            'notFound'          => false,
            'namaPenandatangan' => $namaPenandatangan,
            'signedAt'          => $signedAt,
            'lokasi'            => $lokasi,
            'perihal'           => $perihal,
            'registrationId'    => $submission->registration_id,
        ]);
    }

    /**
     * Download / Cetak salinan resmi surat digital dari halaman verifikasi publik
     */
    public function download(string $registration_id)
    {
        $submission = Submission::where('registration_id', $registration_id)
            ->orWhere('id', $registration_id)
            ->firstOrFail();

        if ($submission->status !== 'verified') {
            abort(403, 'Dokumen ini belum diverifikasi dan disahkan oleh Pemerintah Desa Sukamaju.');
        }

        return view('print.surat', compact('submission'));
    }

    /**
     * Lacak progres pengajuan surat berdasarkan NIK secara real-time dari database.
     */
    public function checkNikStatus(Request $request)
    {
        $nik = preg_replace('/\D/', '', (string) $request->input('nik', ''));

        if (strlen($nik) !== 16) {
            return response()->json([
                'success' => false,
                'message' => 'NIK harus terdiri dari 16 digit angka.',
            ], 422);
        }

        try {
            \App\Models\WebTraffic::recordVisit('nik_check');
        } catch (\Throwable $e) {}

        // Cari pengajuan surat terbaru dari NIK tersebut
        $submission = Submission::where('nik', $nik)->latest()->first();

        if (!$submission) {
            $maskedNik = substr($nik, 0, 6) . ' **** **** ' . substr($nik, -2);
            return response()->json([
                'success' => false,
                'found'   => false,
                'message' => 'Tidak ditemukan riwayat pengajuan surat untuk NIK ' . $maskedNik . '. Pastikan Anda telah mengajukan surat melalui Portal Warga.',
            ]);
        }

        $createdAt = Carbon::parse($submission->created_at);
        $updatedAt = Carbon::parse($submission->updated_at ?? $submission->created_at);

        $step = 2;
        $statusText = 'Proses Verifikasi';
        $desc = 'Pengajuan diterima dan saat ini sedang dalam proses pemeriksaan kelengkapan berkas oleh Petugas Desa Sukamaju.';
        $dates = [
            $createdAt->translatedFormat('d M'),
            $updatedAt->translatedFormat('d M'),
            '—',
            '—',
        ];

        if ($submission->status === 'verified') {
            $step = 4;
            $statusText = 'Surat Selesai & Terbit';
            $tglSelesai = $submission->tanggal_surat ? Carbon::parse($submission->tanggal_surat)->translatedFormat('d M') : $updatedAt->translatedFormat('d M');
            $dates = [
                $createdAt->translatedFormat('d M'),
                $updatedAt->translatedFormat('d M'),
                $updatedAt->translatedFormat('d M'),
                $tglSelesai,
            ];
            $desc = 'Surat telah selesai diverifikasi dan diterbitkan secara resmi dengan TTE & QR Code Keabsahan Digital. Anda dapat langsung mengunduh atau mencetak mandiri dokumen ini tanpa harus datang ke loket kantor desa.';
        } elseif ($submission->status === 'rejected') {
            $step = 2;
            $statusText = 'Perlu Perbaikan / Ditolak';
            $catatan = $submission->note ?? $submission->catatan ?? 'Persyaratan berkas belum lengkap.';
            $desc = 'Pengajuan berkas memerlukan perbaikan atau ditolak. Catatan Petugas: "' . $catatan . '". Silakan periksa kembali berkas Anda di Portal Warga.';
        }

        return response()->json([
            'success'         => true,
            'found'           => true,
            'nik'             => $submission->nik,
            'name'            => $submission->name,
            'type'            => $submission->letter_type,
            'registration_id' => $submission->registration_id,
            'nomor_surat'     => $submission->nomor_surat ?? '-',
            'status'          => $submission->status,
            'status_text'     => $statusText,
            'step'            => $step,
            'dates'           => $dates,
            'desc'            => $desc,
            'download_url'    => $submission->status === 'verified' ? route('surat.verify.download', $submission->registration_id) : null,
            'verify_url'      => route('surat.verify', $submission->registration_id),
        ]);
    }
}
