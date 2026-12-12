<?php

use App\Http\Controllers\Admin\AdminProfileController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ComplaintManageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\HeroSlideController;
use App\Http\Controllers\Admin\LetterManageController;
use App\Http\Controllers\Admin\NewsManageController;
use App\Http\Controllers\Admin\ProfileManageController;
use App\Http\Controllers\Admin\TourismManageController;
use App\Http\Controllers\Public\AccountController;
use App\Http\Controllers\Public\ComplaintController;
use App\Http\Controllers\Public\ContactController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\NewsController;
use App\Http\Controllers\Public\ProfileController;
use App\Http\Controllers\Public\SeoController;
use App\Http\Controllers\Public\ServiceController;
use App\Http\Controllers\Public\TourismController;
use App\Http\Controllers\Public\WeatherController;
use App\Http\Controllers\Public\VillagePortalController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| SEO, Sitemap, LLMs & Versi Markdown Halaman Publik
|--------------------------------------------------------------------------
*/
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('seo.robots');
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('seo.sitemap');
Route::get('/llms.txt', [SeoController::class, 'llms'])->name('seo.llms');
Route::get('/llms-full.txt', [SeoController::class, 'llmsFull'])->name('seo.llms-full');

Route::get('/index.md', [SeoController::class, 'markdownHome'])->name('seo.md.home');
Route::get('/beranda.md', [SeoController::class, 'markdownHome']);
Route::get('/profil.md', [SeoController::class, 'markdownProfile'])->name('seo.md.profile');
Route::get('/berita.md', [SeoController::class, 'markdownNewsIndex'])->name('seo.md.news.index');
Route::get('/berita/{slug}.md', [SeoController::class, 'markdownNewsShow'])->name('seo.md.news.show');
Route::get('/pariwisata.md', [SeoController::class, 'markdownTourismIndex'])->name('seo.md.tourism.index');
Route::get('/pariwisata/{slug}.md', [SeoController::class, 'markdownTourismShow'])->name('seo.md.tourism.show');
Route::get('/layanan.md', [SeoController::class, 'markdownServices'])->name('seo.md.services.index');
Route::get('/layanan/lacak.md', [SeoController::class, 'markdownTrack'])->name('seo.md.services.track');
Route::get('/pengaduan.md', [SeoController::class, 'markdownComplaints'])->name('seo.md.complaints.index');

/*
|--------------------------------------------------------------------------
| Public Storage Image Fallback Route (Shared Hosting / Symlink Fallback)
|--------------------------------------------------------------------------
*/
Route::get('/storage/{path}', function (string $path) {
    $baseDir = realpath(storage_path('app/public'));
    $normalized = str_replace(['/', '\\'], DIRECTORY_SEPARATOR, ltrim($path, '/\\'));
    $targetFile = $baseDir ? realpath($baseDir . DIRECTORY_SEPARATOR . $normalized) : false;

    if (! $baseDir || ! $targetFile || ! str_starts_with($targetFile, $baseDir . DIRECTORY_SEPARATOR) || ! is_file($targetFile)) {
        abort(404);
    }

    return response()->file($targetFile, [
        'Cache-Control' => 'public, max-age=604800',
    ]);
})->where('path', '.*')->name('storage.public');

/*
|--------------------------------------------------------------------------
| Public Routes (Portal Frontend Warga & Publik)
|--------------------------------------------------------------------------
| Diberi middleware prevent.admin.public agar akun Administrator tidak
| dapat membuka website publik kecamatan dan dialihkan ke dashboard admin.
| Dilengkapi markdown.negotiate untuk dukungan header Accept: text/markdown.
*/
Route::middleware(['prevent.admin.public', 'markdown.negotiate'])->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/profil', [ProfileController::class, 'index'])->name('profile');

    // Berita & Kegiatan Kecamatan
    Route::get('/berita', [NewsController::class, 'index'])->name('news.index');
    Route::get('/berita/{slug}', [NewsController::class, 'show'])->name('news.show');

    // Destinasi Pariwisata & Pesona Wisata Mallusetasi
    Route::get('/pariwisata', [TourismController::class, 'index'])->name('tourism.index');
    Route::get('/pariwisata/{slug}', [TourismController::class, 'show'])->name('tourism.show');

    // Layanan Persuratan Online & Lacak Surat
    Route::get('/layanan', [ServiceController::class, 'index'])->name('services.index');
    Route::post('/layanan/kirim', [ServiceController::class, 'store'])->name('services.store');
    Route::get('/layanan/lacak', [ServiceController::class, 'track'])->name('services.track');
    Route::get('/layanan/{code}/edit', [ServiceController::class, 'edit'])->middleware('jwt.auth')->name('services.edit');
    Route::match(['post', 'put', 'patch'], '/layanan/{code}/edit', [ServiceController::class, 'update'])->middleware('jwt.auth')->name('services.update');
    Route::get('/layanan/unduh/{tracking_code}', [ServiceController::class, 'downloadPdf'])->middleware('jwt.auth')->name('services.download-pdf');

    // Layanan Pengaduan Masyarakat
    Route::get('/pengaduan', [ComplaintController::class, 'index'])->name('complaints.index');
    Route::post('/pengaduan/kirim', [ComplaintController::class, 'store'])->middleware('throttle:15,1')->name('complaints.store');

    // Formulir Kontak Pesan Masuk
    Route::post('/kontak/kirim', [ContactController::class, 'send'])->middleware('throttle:15,1')->name('contact.send');

    // Gerbang Portal Kelurahan & Desa se-Kecamatan Mallusetasi
    Route::get('/kelurahan-desa', [VillagePortalController::class, 'index'])->name('villages.index');

    // Halaman Kredit Pengembang KKN Tematik UNDIPA Makassar 2026
    Route::view('/kkn-undipa-2026', 'public.kkn-undipa')->name('kkn.undipa');

    // Halaman Legal Publik (Kebijakan Privasi & Syarat Ketentuan untuk Google OAuth Consent Screen)
    Route::view('/kebijakan-privasi', 'public.legal.privacy-policy')->name('legal.privacy');
    Route::view('/syarat-ketentuan', 'public.legal.terms-of-service')->name('legal.terms');
});

// Validasi Keaslian Tanda Tangan Elektronik (TTE)
Route::get('/verify-tte/{hash}', [ServiceController::class, 'verifyTte'])->name('verify-tte');
Route::get('/verifikasi-tte/{hash}', [ServiceController::class, 'verifyTte'])->name('verifikasi-tte');
Route::get('/layanan/verifikasi-tte/{hash}', [ServiceController::class, 'verifyTte']);
Route::post('/verify-tte/check-integrity', [ServiceController::class, 'checkFileIntegrity'])->middleware('throttle:20,1')->name('verify-tte.check-integrity');

// Data Prakiraan Cuaca Terbuka BMKG
Route::get('/api/cuaca-bmkg', [WeatherController::class, 'getWeather'])->name('api.cuaca-bmkg');

// Chatbot AI Customer Service (NVIDIA AI)
Route::get('/chatbot/models', [\App\Http\Controllers\Public\ChatbotController::class, 'models'])->name('chatbot.models');
Route::post('/chatbot/chat', [\App\Http\Controllers\Public\ChatbotController::class, 'chat'])->middleware('throttle:20,1')->name('chatbot.chat');

/*
|--------------------------------------------------------------------------
| Account Settings Routes (Pengaturan Akun & Riwayat Warga)
|------------------------------
--------------------------------------------
*/
Route::prefix('akun')->name('account.')->middleware(['jwt.auth', 'prevent.admin.public'])->group(function () {
    Route::get('/profil', [AccountController::class, 'profile'])->name('profile');
    Route::match(['post', 'put'], '/profil', [AccountController::class, 'updateProfile'])->name('profile.update');
    Route::get('/google-drive/connect', [AccountController::class, 'connectGoogleDrive'])->name('google-drive.connect');
    Route::get('/google-drive/callback', [AccountController::class, 'googleDriveCallback'])->name('google-drive.callback');
    Route::post('/google-drive/sync', [AccountController::class, 'syncGoogleDrive'])->name('google-drive.sync');
    Route::post('/google-drive/disconnect', [AccountController::class, 'disconnectGoogleDrive'])->name('google-drive.disconnect');
    Route::get('/kata-sandi', [AccountController::class, 'password'])->name('password');
    Route::post('/kata-sandi/kirim-otp', [AccountController::class, 'sendPasswordChangeOtp'])->middleware('throttle:10,1')->name('password.send-otp');
    Route::post('/kata-sandi/perbarui', [AccountController::class, 'updatePassword'])->middleware('throttle:10,1')->name('password.update');
    Route::post('/kata-sandi/batal', [AccountController::class, 'cancelPasswordChangeOtp'])->name('password.cancel');
    Route::get('/notifikasi', [AccountController::class, 'notifications'])->name('notifications');
    Route::post('/notifikasi', [AccountController::class, 'saveNotificationPreferences'])->name('notifications.save');
    Route::get('/notifikasi/status-check', [AccountController::class, 'checkNotificationStatuses'])->name('notifications.status-check');
    Route::get('/privasi', [AccountController::class, 'privacy'])->name('privacy');
    Route::post('/privasi/2fa/enable', [AccountController::class, 'enableTwoFactor'])->middleware('throttle:10,1')->name('privacy.2fa.enable');
    Route::post('/privasi/2fa/disable', [AccountController::class, 'disableTwoFactor'])->middleware('throttle:10,1')->name('privacy.2fa.disable');
    Route::post('/privasi/2fa/regenerate', [AccountController::class, 'regenerateTwoFactorSecret'])->middleware('throttle:10,1')->name('privacy.2fa.regenerate');
    Route::get('/aktivitas', [AccountController::class, 'activity'])->name('activity');
    Route::get('/riwayat', [AccountController::class, 'history'])->name('history');
});

/*
|--------------------------------------------------------------------------
| Authentication Frontend Routes (Alur Lengkap Login, Register, & Reset Password)
|--------------------------------------------------------------------------
*/
Route::get('/admin/login', [AuthController::class, 'showLoginForm'])->name('admin.login');
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/admin/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('admin.login.submit');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.submit');
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Integrasi Google OAuth 2.0 (Login & Registrasi Otomatis)
Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');

// Alur Pemulihan & Reset Kata Sandi (3 Langkah Sesuai Desain Mockup)
Route::get('/lupa-kata-sandi', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
Route::post('/lupa-kata-sandi', [AuthController::class, 'sendOtp'])->middleware('throttle:5,1')->name('password.email');
Route::get('/verifikasi-otp', [AuthController::class, 'showVerifyOtpForm'])->name('password.otp');
Route::post('/verifikasi-otp', [AuthController::class, 'verifyOtp'])->middleware('throttle:10,1')->name('password.otp.verify');
Route::get('/atur-kata-sandi', [AuthController::class, 'showResetPasswordForm'])->name('password.reset');
Route::post('/atur-kata-sandi', [AuthController::class, 'resetPassword'])->middleware('throttle:10,1')->name('password.update');

// Tantangan Autentikasi Dua Faktor (2FA Aplikasi Authenticator)
Route::get('/verifikasi-2fa', [AuthController::class, 'showTwoFactorChallenge'])->name('two-factor.challenge');
Route::post('/verifikasi-2fa', [AuthController::class, 'verifyTwoFactorChallenge'])->middleware('throttle:10,1')->name('two-factor.verify');

/*
|--------------------------------------------------------------------------
| Admin Panel Frontend Routes (Frontend-First / Dapat Diakses Langsung)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['jwt.auth', 'role:admin'])->group(function () {
    Route::get('/', [DashboardController::class, 'index']);
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/search', [DashboardController::class, 'globalSearch'])->name('search');
    Route::get('/notifikasi/status-check', [DashboardController::class, 'checkAdminNotifications'])->name('notifications.status-check');
    Route::post('/notifikasi/baca', [DashboardController::class, 'markNotificationRead'])->name('notifications.read');
    Route::post('/notifikasi/baca-semua', [DashboardController::class, 'markAllNotificationsRead'])->name('notifications.read-all');
    Route::get('/aktivitas', [DashboardController::class, 'activity'])->name('activity');
    Route::get('/verifikasi', [DashboardController::class, 'verification'])->name('verification');
    Route::get('/masyarakat', [DashboardController::class, 'citizens'])->name('citizens');
    Route::post('/masyarakat', [DashboardController::class, 'storeCitizen'])->name('citizens.store');
    Route::put('/masyarakat/{id}', [DashboardController::class, 'updateCitizen'])->name('citizens.update');
    Route::get('/masyarakat/export', [DashboardController::class, 'exportCitizens'])->name('citizens.export');
    Route::post('/masyarakat/{id}/toggle-verify', [DashboardController::class, 'toggleCitizenVerification'])->name('citizens.toggle-verify');
    Route::post('/masyarakat/{id}/needs-revision', [DashboardController::class, 'markCitizenNeedsRevision'])->name('citizens.needs-revision');
    Route::delete('/masyarakat/{id}', [DashboardController::class, 'destroyCitizen'])->name('citizens.destroy');
    Route::get('/galeri', [DashboardController::class, 'gallery'])->name('gallery');
    Route::get('/jadwal', [DashboardController::class, 'schedule'])->name('schedule');
    Route::post('/jadwal', [DashboardController::class, 'updateSchedule'])->name('schedule.update');

    // Manajemen Surat Masuk & Approval TTE
    Route::get('/surat', [LetterManageController::class, 'index'])->name('letters.index');
    Route::get('/surat/tambah', [LetterManageController::class, 'create'])->name('letters.create');
    Route::post('/surat/tambah', [LetterManageController::class, 'store'])->name('letters.store');
    Route::get('/surat/{id}', [LetterManageController::class, 'show'])->name('letters.show');
    Route::get('/surat/{id}/edit', [LetterManageController::class, 'edit'])->name('letters.edit');
    Route::match(['post', 'put', 'patch'], '/surat/{id}/edit', [LetterManageController::class, 'update'])->name('letters.update');
    Route::match(['post', 'patch'], '/surat/{id}/status', [LetterManageController::class, 'updateStatus'])->name('letters.update-status');
    Route::post('/surat/{id}/approve', [LetterManageController::class, 'approveAndGenerate'])->middleware('throttle:10,1')->name('letters.approve');
    Route::get('/surat/{id}/pdf', [LetterManageController::class, 'downloadPdf'])->name('letters.download-pdf');

    // Manajemen Tanda Tangan Elektronik (TTE)
    Route::get('/tte', [\App\Http\Controllers\Admin\TteManageController::class, 'index'])->name('tte.index');
    Route::post('/tte/verify-access', [\App\Http\Controllers\Admin\TteManageController::class, 'verifyAccess'])->middleware('throttle:10,1')->name('tte.verify-access');
    Route::post('/tte', [\App\Http\Controllers\Admin\TteManageController::class, 'store'])->middleware('throttle:10,1')->name('tte.store');
    Route::get('/tte/{id}/pdf', [\App\Http\Controllers\Admin\TteManageController::class, 'downloadPdf'])->name('tte.download-pdf');
    Route::post('/tte/{id}/revoke', [\App\Http\Controllers\Admin\TteManageController::class, 'revoke'])->middleware('throttle:10,1')->name('tte.revoke');

    // CRUD Berita
    Route::post('news/image-ratio', [NewsManageController::class, 'updateImageRatio'])->name('news.image-ratio');
    Route::resource('news', NewsManageController::class)->names('news');

    // Pengaduan Warga
    Route::get('/pengaduan', [ComplaintManageController::class, 'index'])->name('complaints.index');
    Route::get('/pengaduan/{id}', [ComplaintManageController::class, 'show'])->name('complaints.show');
    Route::patch('/pengaduan/{id}/status', [ComplaintManageController::class, 'updateStatus'])->name('complaints.update-status');

    // Profil & Statistik Wilayah
    Route::get('/profil', [ProfileManageController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileManageController::class, 'update'])->name('profile.update');
    Route::delete('/profil/sejarah-foto', [ProfileManageController::class, 'deleteHistoryImage'])->name('profile.delete-history-image');
    Route::patch('/profil/pesan-kontak/{id}/baca', [ProfileManageController::class, 'markContactMessageAsRead'])->name('profile.contact-messages.read');
    Route::delete('/profil/pesan-kontak/{id}', [ProfileManageController::class, 'deleteContactMessage'])->name('profile.contact-messages.delete');

    // Profil Akun Pribadi Administrator
    Route::get('/profil-admin', [AdminProfileController::class, 'index'])->name('account.profile');
    Route::put('/profil-admin', [AdminProfileController::class, 'update'])->name('account.profile.update');
    Route::put('/profil-admin/password', [AdminProfileController::class, 'updatePassword'])->name('account.profile.password');

    // Hero Slider & Banner Beranda
    Route::get('/hero', [HeroSlideController::class, 'index'])->name('hero.index');
    Route::post('/hero', [HeroSlideController::class, 'update'])->name('hero.update');
    Route::post('/hero/reset', [HeroSlideController::class, 'reset'])->name('hero.reset');

    // Manajemen Pariwisata & Objek Wisata (CRUD Lengkap)
    Route::get('/pariwisata', [TourismManageController::class, 'index'])->name('tourism.index');
    Route::get('/pariwisata/create', [TourismManageController::class, 'create'])->name('tourism.create');
    Route::post('/pariwisata', [TourismManageController::class, 'store'])->name('tourism.store');
    Route::get('/pariwisata/{slug}/edit', [TourismManageController::class, 'edit'])->name('tourism.edit');
    Route::put('/pariwisata/{slug}', [TourismManageController::class, 'update'])->name('tourism.update');
    Route::delete('/pariwisata/{slug}', [TourismManageController::class, 'destroy'])->name('tourism.destroy');
    Route::post('/pariwisata/reset', [TourismManageController::class, 'reset'])->name('tourism.reset');

    // Menu Tambahan Sesuai Screenshot Sidebar Admin
    // 1. KONTEN: FAQ & Informasi
    Route::get('/faq', [DashboardController::class, 'faq'])->name('faq');
    Route::post('/faq', [DashboardController::class, 'storeFaq'])->name('faq.store');
    Route::put('/faq/{id}', [DashboardController::class, 'updateFaq'])->name('faq.update');
    Route::delete('/faq/{id}', [DashboardController::class, 'destroyFaq'])->name('faq.destroy');
    Route::patch('/faq/{id}/toggle-active', [DashboardController::class, 'toggleActiveFaq'])->name('faq.toggle-active');

    // 2. OPERASIONAL: Jenis & Persyaratan, Petugas & Penugasan
    Route::get('/jenis-persyaratan', [DashboardController::class, 'requirements'])->name('requirements');
    Route::get('/petugas', [DashboardController::class, 'officers'])->name('officers');

    // 3. LAPORAN & SISTEM: Laporan & Statistik, Log Aktivitas, Admin & Hak Akses, Pengaturan Sistem
    Route::get('/laporan', [DashboardController::class, 'reports'])->name('reports');
    Route::get('/laporan/export', [DashboardController::class, 'exportReports'])->name('reports.export');
    Route::get('/log-aktivitas', [DashboardController::class, 'logs'])->name('logs');
    Route::get('/log-aktivitas/export', [DashboardController::class, 'exportLogs'])->name('logs.export');
    Route::get('/hak-akses', [DashboardController::class, 'roles'])->name('roles');
    Route::get('/pengaturan', [DashboardController::class, 'settings'])->name('settings');
    Route::post('/pengaturan', [DashboardController::class, 'updateSettings'])->name('settings.update');
    Route::post('/pengaturan/uji-email', [DashboardController::class, 'sendTestEmail'])->name('settings.test-email');
});
