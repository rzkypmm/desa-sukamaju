<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use App\Http\Controllers\CitizenController;
use App\Http\Controllers\Auth\CitizenRegisterController;


use App\Models\Activity;
use App\Models\VillageOfficial;
use App\Models\VillageBudget;
use App\Models\WebTraffic;
use App\Models\Announcement;

/*
|--------------------------------------------------------------------------
| 1. ROUTE PUBLIK — Halaman Utama Desa
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    try {
        WebTraffic::recordVisit('visit');
    } catch (\Throwable $e) {}

    $officials    = VillageOfficial::where('status', 'Aktif')->orderBy('order_num', 'asc')->get();
    $activities   = Activity::latest()->take(6)->get();
    $budget       = VillageBudget::getActiveBudget();
    $announcements = Announcement::where('is_active', true)
        ->orderBy('event_date', 'desc')
        ->orderBy('created_at', 'desc')
        ->take(6)
        ->get();

    return view('welcome', compact('officials', 'activities', 'budget', 'announcements'));
})->name('home');

/*
|--------------------------------------------------------------------------
| 2. REDIRECT /login → citizen login
|--------------------------------------------------------------------------
*/
Route::get('/login', function () {
    return redirect()->route('citizen.login');
})->name('login');

use App\Http\Controllers\PublicVerificationController;

/*
|--------------------------------------------------------------------------
| 2.1 VERIFIKASI KEABSAHAN SURAT DIGITAL (SCAN QR CODE)
|--------------------------------------------------------------------------
*/
Route::get('/validasi-surat/{registration_id}', [PublicVerificationController::class, 'verify'])->name('surat.verify');
Route::get('/validasi-surat/{registration_id}/download', [PublicVerificationController::class, 'download'])->name('surat.verify.download');
Route::post('/cek-status-nik', [PublicVerificationController::class, 'checkNikStatus'])->name('public.check-nik-status');

Route::match(['get', 'post'], '/logout', [CitizenController::class, 'logout'])->name('global.logout');

use App\Http\Controllers\LiveChatController;

/*
|--------------------------------------------------------------------------
| 2.5 LIVE CHAT & ANTREAN LOKET PUBLIK
|--------------------------------------------------------------------------
*/
Route::prefix('live-chat')->name('livechat.')->group(function () {
    Route::post('/initiate',              [LiveChatController::class, 'initiate'])->middleware('throttle:livechat')->name('initiate');

    Route::middleware('throttle:livechat-poll')->group(function () {
        Route::get('/status-service',         [LiveChatController::class, 'getServiceStatus'])->name('statusService');
        Route::get('/status/{sessionCode}',   [LiveChatController::class, 'checkStatus'])->name('status');
        Route::post('/send/{sessionCode}',    [LiveChatController::class, 'sendMessage'])->name('send');
        Route::post('/close/{sessionCode}',   [LiveChatController::class, 'closeSession'])->name('close');
    });
});

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\SubmissionController as AdminSubmissionController;
use App\Http\Controllers\Citizen\SubmissionController as CitizenSubmissionController;

/*
|--------------------------------------------------------------------------
| 3. ADMIN — Login Rahasia Staf Desa (Hidden dari UI Publik)
|--------------------------------------------------------------------------
*/
Route::get('/kelola-pemdes-sukamaju/login', [AdminController::class, 'showLogin'])->name('admin.login');
Route::post('/kelola-pemdes-sukamaju/login', [AdminController::class, 'processLogin'])->name('admin.login.post');
Route::match(['get', 'post'], '/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');

/*
|--------------------------------------------------------------------------
| 4. CITIZEN — Autentikasi & Layanan Warga
|--------------------------------------------------------------------------
*/
Route::prefix('citizen')->name('citizen.')->group(function () {

    // --- Guest-only routes (redirect ke dashboard jika sudah login) ---
    Route::middleware('citizen.guest')->group(function () {
        Route::get('/login',    [CitizenController::class, 'showLogin'])->name('login');
        Route::post('/login',   [CitizenController::class, 'processLogin'])->name('login.post')->middleware('throttle:10,1');
        Route::get('/register', [CitizenRegisterController::class, 'showForm'])->name('register');
        Route::post('/register', [CitizenRegisterController::class, 'sendOtp'])->name('register.post')->middleware('throttle:otp');
        Route::get('/verify-register-otp', fn() => Session::has('reg_pending') ? view('citizen.verify-otp', [
            'whatsapp' => Session::get('reg_pending.whatsapp'),
            'otp_dev'  => config('app.debug') ? Session::get('reg_pending.otp') : null,
        ]) : redirect()->route('citizen.register'))->name('verify.register.otp');
        Route::post('/verify-register-otp',        [CitizenRegisterController::class, 'verifyOtp'])->name('verify.register.otp.post')->middleware('throttle:otp');
        Route::post('/verify-register-otp/resend', [CitizenRegisterController::class, 'resendOtp'])->name('verify.register.otp.resend')->middleware('throttle:otp');

        // Lupa Password
        Route::get('/forgot-password',              [CitizenController::class, 'showForgotPassword'])->name('forgot-password');
        Route::post('/forgot-password',             [CitizenController::class, 'sendForgotOtp'])->name('forgot-password.post')->middleware('throttle:otp');
        Route::get('/forgot-password/verify',       [CitizenController::class, 'showForgotVerify'])->name('forgot-password.verify');
        Route::post('/forgot-password/verify',      [CitizenController::class, 'verifyForgotOtp'])->name('forgot-password.verify.post')->middleware('throttle:otp');
        Route::post('/forgot-password/resend',      [CitizenController::class, 'resendForgotOtp'])->name('forgot-password.resend')->middleware('throttle:otp');
        Route::get('/reset-password',               [CitizenController::class, 'showResetPassword'])->name('reset-password');
        Route::post('/reset-password',              [CitizenController::class, 'processResetPassword'])->name('reset-password.post');
    });

    // --- Logout (dapat diakses via GET dan POST) ---
    Route::match(['get', 'post'], '/logout', [CitizenController::class, 'logout'])->name('logout');

    /*
    |--------------------------------------------------------------------------
    | Protected routes — wajib login (citizen.auth middleware)
    |--------------------------------------------------------------------------
    */
    Route::middleware('citizen.auth')->group(function () {
        // Dashboard → redirect ke submissions
        Route::get('/dashboard', fn() => redirect()->route('citizen.submissions'))->name('dashboard');

        // Profil & Dokumen Bawaan
        Route::get('/profile',                  [CitizenController::class, 'profile'])->name('profile');
        Route::post('/profile',                 [CitizenController::class, 'updateProfile'])->name('profile.update');
        Route::post('/profile/documents',       [CitizenController::class, 'updateDocuments'])->name('profile.documents.update');
        Route::post('/profile/password',        [CitizenController::class, 'updatePassword'])->name('profile.password.update');

        // Pusat Bantuan
        Route::get('/help',                     [CitizenController::class, 'help'])->name('help');

        // Submissions
        Route::get('/submissions',               [CitizenSubmissionController::class, 'index'])->name('submissions');
        Route::get('/submissions-list',          [CitizenSubmissionController::class, 'index'])->name('submissions.index');
        Route::post('/submissions',              [CitizenSubmissionController::class, 'store'])->name('submissions.store')->middleware('throttle:submission');
        Route::get('/submissions/{submission}',  [CitizenSubmissionController::class, 'show'])->name('submissions.show');
        Route::get('/submissions/{submission}/cetak', [CitizenSubmissionController::class, 'print'])->name('submissions.print');
    });
});

use App\Http\Controllers\Admin\ActivityController as AdminActivityController;
use App\Http\Controllers\Admin\OfficialController as AdminOfficialController;
use App\Http\Controllers\Admin\BudgetController as AdminBudgetController;
use App\Http\Controllers\Admin\ChatbotController as AdminChatbotController;
use App\Http\Controllers\Admin\LiveChatConsoleController as AdminLiveChatConsoleController;
use App\Http\Controllers\Admin\AnnouncementController as AdminAnnouncementController;

/*
|--------------------------------------------------------------------------
| 5. ADMIN Dashboard & Management
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware('admin.auth')->group(function () {
    Route::get('/dashboard', [AdminSubmissionController::class, 'dashboard'])->name('dashboard');
    Route::get('/surat',     fn() => redirect()->route('admin.submissions.index'))->name('surat.index');
    Route::post('/profile/update', [AdminController::class, 'updateProfile'])->name('profile.update');

    // Super Admin: Kelola Operator
    Route::get('/operators',              [AdminController::class, 'operators'])->name('operators.index');
    Route::post('/operators',             [AdminController::class, 'storeOperator'])->name('operators.store');
    Route::put('/operators/{id}',          [AdminController::class, 'updateOperator'])->name('operators.update');
    Route::post('/operators/{id}/toggle', [AdminController::class, 'toggleOperatorStatus'])->name('operators.toggle');
    Route::delete('/operators/{id}',      [AdminController::class, 'destroyOperator'])->name('operators.destroy');

    // Super Admin: Kelola Kegiatan & Berita Desa
    Route::get('/activities',                     [AdminActivityController::class, 'index'])->name('activities.index');
    Route::post('/activities',                    [AdminActivityController::class, 'store'])->name('activities.store');
    Route::put('/activities/{activity}',          [AdminActivityController::class, 'update'])->name('activities.update');
    Route::delete('/activities/{activity}',       [AdminActivityController::class, 'destroy'])->name('activities.destroy');

    // Super Admin: Kelola Aparatur & Anggota Desa
    Route::get('/officials',                      [AdminOfficialController::class, 'index'])->name('officials.index');
    Route::post('/officials',                     [AdminOfficialController::class, 'store'])->name('officials.store');
    Route::put('/officials/{official}',           [AdminOfficialController::class, 'update'])->name('officials.update');
    Route::delete('/officials/{official}',        [AdminOfficialController::class, 'destroy'])->name('officials.destroy');

    // Super Admin: Kelola Dana Desa & APBDes
    Route::get('/budgets',                               [AdminBudgetController::class, 'index'])->name('budgets.index');
    Route::put('/budgets/settings',                      [AdminBudgetController::class, 'updateSettings'])->name('budgets.settings.update');
    Route::post('/budgets/items',                        [AdminBudgetController::class, 'storeItem'])->name('budgets.items.store');
    Route::put('/budgets/items/{item}',                  [AdminBudgetController::class, 'updateItem'])->name('budgets.items.update');
    Route::delete('/budgets/items/{item}',               [AdminBudgetController::class, 'destroyItem'])->name('budgets.items.destroy');

    // Super Admin: Kelola Chatbot AI Pelayanan
    Route::get('/chatbot',                               [AdminChatbotController::class, 'index'])->name('chatbot.index');
    Route::post('/chatbot/faqs',                         [AdminChatbotController::class, 'storeFaq'])->name('chatbot.faqs.store');
    Route::put('/chatbot/faqs/{faq}',                    [AdminChatbotController::class, 'updateFaq'])->name('chatbot.faqs.update');
    Route::post('/chatbot/faqs/{faq}/toggle',            [AdminChatbotController::class, 'toggleFaq'])->name('chatbot.faqs.toggle');
    Route::delete('/chatbot/faqs/{faq}',                 [AdminChatbotController::class, 'destroyFaq'])->name('chatbot.faqs.destroy');
    Route::put('/chatbot/settings',                      [AdminChatbotController::class, 'updateSettings'])->name('chatbot.settings.update');

    // Super Admin: Kelola Pengumuman & Event
    Route::get('/announcements',                         [AdminAnnouncementController::class, 'index'])->name('announcements.index');
    Route::post('/announcements',                        [AdminAnnouncementController::class, 'store'])->name('announcements.store');
    Route::put('/announcements/{announcement}',          [AdminAnnouncementController::class, 'update'])->name('announcements.update');
    Route::post('/announcements/{announcement}/toggle',   [AdminAnnouncementController::class, 'toggle'])->name('announcements.toggle');
    Route::post('/announcements/{announcement}/send-email', [AdminAnnouncementController::class, 'sendEmail'])->name('announcements.sendEmail');
    Route::delete('/announcements/{announcement}',       [AdminAnnouncementController::class, 'destroy'])->name('announcements.destroy');

    // Operator & Super Admin: Live Chat & Antrean Pelayanan Loket
    Route::get('/live-chat',                             [AdminLiveChatConsoleController::class, 'index'])->name('livechat.index');
    Route::get('/live-chat/data',                        [AdminLiveChatConsoleController::class, 'fetchData'])->name('livechat.data');
    Route::post('/live-chat/toggle-shift',               [AdminLiveChatConsoleController::class, 'toggleShift'])->name('livechat.toggleShift');
    Route::post('/live-chat/{session}/accept',           [AdminLiveChatConsoleController::class, 'acceptSession'])->name('livechat.accept');
    Route::get('/live-chat/{session}/messages',          [AdminLiveChatConsoleController::class, 'fetchMessages'])->name('livechat.messages');
    Route::post('/live-chat/{session}/send',             [AdminLiveChatConsoleController::class, 'sendOperatorMessage'])->name('livechat.send');
    Route::post('/live-chat/{session}/resolve',          [AdminLiveChatConsoleController::class, 'resolveSession'])->name('livechat.resolve');

    // Admin & Operator: Kelola Pengajuan Surat & Arsip
    Route::get('/submissions',                       [AdminSubmissionController::class, 'index'])->name('submissions.index');
    Route::get('/submissions/archive',               [AdminSubmissionController::class, 'archive'])->name('submissions.archive');
    Route::get('/submissions/{submission}',          [AdminSubmissionController::class, 'show'])->name('submissions.show');
    Route::get('/submissions/{submission}/cetak',    [AdminSubmissionController::class, 'print'])->name('submissions.print');
    Route::post('/submissions/{submission}/verify',  [AdminSubmissionController::class, 'verify'])->name('submissions.verify');
    Route::post('/submissions/{submission}/reject',  [AdminSubmissionController::class, 'reject'])->name('submissions.reject');
    Route::post('/submissions/{submission}/notify-email', [AdminSubmissionController::class, 'notifyEmail'])->name('submissions.notify-email');

    // Preview Template Email (Admin Only)
    Route::get('/preview-email/announcement/{announcement?}', function (\App\Models\Announcement $announcement = null) {
        $announcement = $announcement ?? \App\Models\Announcement::first() ?? new \App\Models\Announcement([
            'title'          => 'Pelayanan Posyandu Melati: Pemeriksaan Balita & Lansia Rutin',
            'type'           => 'posyandu',
            'content'        => "Diberitahukan kepada seluruh warga Desa Sukamaju, khususnya Dusun II (RW 03 & RW 04), bahwa kegiatan Posyandu rutin bulanan akan diselenggarakan pekan ini.\n\nLayanan meliputi penimbangan balita, imunisasi dasar lengkap, pemberian vitamin A, serta cek tensi dan konsultasi kesehatan gratis bagi lansia.",
            'event_date'     => now()->addDays(3)->setTime(8, 30),
            'event_end_date' => now()->addDays(3)->setTime(12, 0),
            'location'       => 'Balai Posyandu Melati, RW 03 Dusun II',
        ]);
        return view('emails.announcement', [
            'announcement' => $announcement,
            'subject'      => '[Jadwal Posyandu] ' . $announcement->title,
        ]);
    })->name('preview.email.announcement');

    Route::get('/preview-email/surat-siap', function () {
        $submission = \App\Models\Submission::latest()->first();
        if (!$submission) abort(404, 'Belum ada data pengajuan untuk preview.');
        return view('emails.surat-siap', compact('submission'));
    })->name('preview.email.surat-siap');
});

