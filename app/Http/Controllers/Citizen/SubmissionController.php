<?php

namespace App\Http\Controllers\Citizen;

use App\Http\Controllers\Controller;
use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use App\Mail\SuratDiajukanMail;

class SubmissionController extends Controller
{
    public function store(Request $request)
    {
        $citizenId = Session::get('citizen_id');
        $citizen   = $citizenId ? \App\Models\Citizen::find($citizenId) : null;

        $kkPath = null;
        $ktpPath = null;
        $pengantarPath = null;
        $fotoUsahaPath = null;

        $rules = [
            'letter_type'     => 'required|string',
            'nik'             => 'required|string|max:16',
            'name'            => 'required|string',
            'gender'          => 'required|string|in:laki-laki,perempuan',
            'birth_place_date'=> 'required|string|max:100',
            'warga_negara'    => 'nullable|string|max:50',
            'agama'           => 'nullable|string|max:50',
            'whatsapp'        => 'required|string',
            'alamat'          => 'required|string|max:500',
            'purpose'         => 'required|string',
            'no_kk'           => 'nullable|string|max:16',
            'ktp_type'        => 'nullable|string|in:baru,perpanjangan,pergantian',
            'alamat_ktp'      => 'nullable|string|max:500',
            'alamat_domisili' => 'nullable|string|max:500',
        ];

        // Validasi khusus Surat Keterangan Domisili
        $isDomisili = str_contains(strtolower($request->letter_type ?? ''), 'domisili');
        if ($isDomisili) {
            $rules['alamat_ktp'] = 'required|string|max:500';
            $rules['alamat_domisili'] = 'required|string|max:500';
        }

        // Validasi khusus permohonan KTP
        $isKtp = str_contains(strtolower($request->letter_type ?? ''), 'ktp');
        if ($isKtp) {
            $rules['no_kk'] = 'required|string|size:16';
        }

        // Validasi khusus SKU
         $isSku = str_contains(strtolower($request->letter_type ?? ''), 'usaha') ||
                  str_contains(strtolower($request->letter_type ?? ''), 'sku');
         if ($isSku) {
             $rules['jenis_usaha']  = 'required|string|max:100';
             $rules['berdiri_sejak'] = 'required|string|max:20';
             $rules['lokasi_usaha'] = 'required|string|max:255';
             $rules['foto_usaha'] = 'required|file|mimes:jpg,jpeg,png|max:5120';
         }

        // Validasi KK (pakai dokumen tersimpan atau file upload)
        if ($request->boolean('use_saved_kk') && $citizen && $citizen->doc_kk) {
            $kkPath = $citizen->doc_kk;
        } else {
            $rules['kk_file'] = 'required|file|mimes:jpg,jpeg,png,pdf|max:5120';
        }

        // Validasi KTP
        if ($request->boolean('use_saved_ktp') && $citizen && $citizen->doc_ktp) {
            $ktpPath = $citizen->doc_ktp;
        } else {
            $rules['ktp_file'] = 'required|file|mimes:jpg,jpeg,png,pdf|max:5120';
        }

        // Validasi Pengantar
        if ($request->boolean('use_saved_pengantar') && $citizen && $citizen->doc_pengantar) {
            $pengantarPath = $citizen->doc_pengantar;
        } else {
            $rules['pengantar_file'] = 'required|file|mimes:jpg,jpeg,png,pdf|max:5120';
        }

        $request->validate($rules, [
            'letter_type.required' => 'Jenis surat wajib dipilih.',
            'nik.required' => 'NIK wajib diisi.',
            'no_kk.required' => 'Nomor Kartu Keluarga (KK) 16 digit wajib diisi untuk permohonan KTP.',
            'no_kk.size' => 'Nomor Kartu Keluarga (KK) harus tepat 16 digit.',
            'name.required' => 'Nama lengkap wajib diisi.',
            'whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
            'alamat.required'   => 'Alamat wajib diisi.',
            'gender.required'   => 'Jenis kelamin wajib dipilih.',
            'birth_place_date.required' => 'Tempat / Tanggal Lahir wajib diisi.',
            'purpose.required' => 'Keperluan permohonan wajib diisi.',
            'kk_file.required' => 'Berkas Scan KK wajib diunggah atau gunakan dokumen tersimpan.',
            'ktp_file.required' => 'Berkas Scan KTP wajib diunggah atau gunakan dokumen tersimpan.',
            'pengantar_file.required' => 'Berkas Surat Pengantar RT/RW wajib diunggah atau gunakan dokumen tersimpan.',
        ]);

        $registrationId = 'REG-' . now()->format('Ymd') . '-' . rand(100, 999);

         // Upload file jika ada file baru diunggah
         if ($request->hasFile('kk_file')) {
             $kkPath = $request->file('kk_file')->store('submissions', 'public');
         }
         if ($request->hasFile('ktp_file')) {
             $ktpPath = $request->file('ktp_file')->store('submissions', 'public');
         }
         if ($request->hasFile('pengantar_file')) {
             $pengantarPath = $request->file('pengantar_file')->store('submissions', 'public');
         }
         if ($request->hasFile('foto_usaha')) {
             $fotoUsahaPath = $request->file('foto_usaha')->store('submissions', 'public');
         }

         $submission = Submission::create([
             'user_id'          => Auth::id() ?: null,
             'letter_type'      => $request->letter_type,
             'ktp_type'         => $isKtp ? ($request->ktp_type ?: 'baru') : null,
             'nik'              => $request->nik,
             'no_kk'            => $request->no_kk,
             'name'             => $request->name,
             'gender'           => $request->gender,
             'birth_place_date' => $request->birth_place_date,
             'warga_negara'     => $request->warga_negara ?: 'WNI',
             'agama'            => $request->agama ?: 'Islam',
             'whatsapp'         => $request->whatsapp,
             'email'            => $citizen->email ?? null,
             'rt_rw'            => $request->rt_rw,
             'alamat'           => $request->alamat,
             'alamat_ktp'       => $request->alamat_ktp,
             'alamat_domisili'  => $request->alamat_domisili,
             'purpose'          => $request->purpose,
             'kk_file'          => $kkPath ?? null,
             'ktp_file'         => $ktpPath ?? null,
             'pengantar_file'   => $pengantarPath ?? null,
             'registration_id'  => $registrationId,
             'status'           => 'pending',
             // SKU fields
             'jenis_usaha'      => $isSku ? $request->jenis_usaha : null,
             'berdiri_sejak'    => $isSku ? $request->berdiri_sejak : null,
             'lokasi_usaha'     => $isSku ? $request->lokasi_usaha : null,
             'foto_usaha'       => $isSku ? ($fotoUsahaPath ?? null) : null,
         ]);

        // Simpan data kependudukan ke profil warga HANYA jika permohonan ini untuk diri sendiri
        $isForSelf = $request->boolean('is_for_self', true);
        if ($citizen && $isForSelf) {
            $citizenUpdates = [];
            if ($request->filled('no_kk') && empty($citizen->no_kk)) {
                $citizenUpdates['no_kk'] = $request->no_kk;
                Session::put('citizen_no_kk', $request->no_kk);
            }
            if ($request->filled('gender') && empty($citizen->gender)) {
                $citizenUpdates['gender'] = $request->gender;
                Session::put('citizen_gender', $request->gender);
            }
            if ($request->filled('agama') && empty($citizen->religion)) {
                $citizenUpdates['religion'] = $request->agama;
            }
            if (!empty($citizenUpdates)) {
                $citizen->update($citizenUpdates);
            }
            if ($request->filled('birth_place_date')) {
                Session::put('citizen_birth_place_date', $request->birth_place_date);
            }
        }

        // Kirim email tanda terima permohonan ke warga jika email tersedia
        $targetEmail = $submission->email ?: ($citizen->email ?? null);
        if ($targetEmail) {
            try {
                Mail::to($targetEmail)->send(new SuratDiajukanMail($submission));
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning('Gagal kirim email bukti pendaftaran permohonan: ' . $e->getMessage());
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Pengajuan berhasil dikirim',
            'registration_id' => $registrationId,
            'redirect' => route('citizen.submissions.show', $submission->id),
        ]);
    }

    public function index(Request $request)
    {
        $nik = Session::get('citizen_nik');
        $name = Session::get('citizen_name');
        $wa = Session::get('citizen_wa');

        $query = Submission::where(function($q) use ($nik, $name, $wa) {
            if ($nik) {
                $q->where('nik', $nik);
            }
            if ($name) {
                $q->orWhere('name', $name);
            }
            if ($wa) {
                $q->orWhere('whatsapp', $wa);
            }
            if (Auth::check()) {
                $q->orWhere('user_id', Auth::id());
            }
        });

        if ($request->filled('status') && $request->status !== 'semua') {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('registration_id', 'like', '%' . $request->search . '%')
                  ->orWhere('letter_type', 'like', '%' . $request->search . '%')
                  ->orWhere('purpose', 'like', '%' . $request->search . '%');
            });
        }

        $submissions = $query->latest()->paginate(10)->withQueryString();

        return view('citizen.submissions', [
            'submissions' => $submissions,
            'citizen_name' => Session::get('citizen_name', 'Warga Desa'),
            'citizen_nik'  => Session::get('citizen_nik', '-'),
        ]);
    }

    public function show($submission)
    {
        $item = Submission::where('id', $submission)
            ->orWhere('registration_id', $submission)
            ->first();

        if (!$item) {
            abort(404, 'Pengajuan surat tidak ditemukan.');
        }

        $citizenNik = Session::get('citizen_nik');
        $citizenWa  = Session::get('citizen_wa');
        $isAdmin    = Session::has('admin_logged_in');

        // Diizinkan jika: (1) admin, (2) NIK sama, atau (3) No. WhatsApp sama (diajukan oleh akun warga yang sama)
        $isOwner = $isAdmin || ($citizenNik && $item->nik === $citizenNik) || ($citizenWa && $item->whatsapp === $citizenWa);

        if (!$isOwner) {
            abort(403, 'Anda tidak memiliki hak akses untuk melihat pengajuan ini.');
        }

        return view('citizen.submission-detail', ['submission' => $item]);
    }

    public function print($submission)
    {
        $item = Submission::where('id', $submission)
            ->orWhere('registration_id', $submission)
            ->first();

        if (!$item) {
            abort(404, 'Pengajuan surat tidak ditemukan.');
        }

        $citizenNik = Session::get('citizen_nik');
        $citizenWa  = Session::get('citizen_wa');
        $isAdmin    = Session::has('admin_logged_in');

        // Diizinkan jika: (1) admin, (2) NIK sama, atau (3) No. WhatsApp sama (diajukan oleh akun warga yang sama)
        $isOwner = $isAdmin || ($citizenNik && $item->nik === $citizenNik) || ($citizenWa && $item->whatsapp === $citizenWa);

        if (!$isOwner) {
            abort(403, 'Anda tidak memiliki hak akses untuk mencetak surat ini.');
        }

        return view('print.surat', ['submission' => $item]);
    }
}


