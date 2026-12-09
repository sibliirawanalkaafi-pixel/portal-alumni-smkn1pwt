<?php

use App\Http\Controllers\Admin\AdminAnnouncementController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminGraduationController;
use App\Http\Controllers\Admin\AdminMajorController;
use App\Http\Controllers\Admin\AdminPasswordResetController;
use App\Http\Controllers\Admin\AdminPortfolioModerationController;
use App\Http\Controllers\Admin\AdminReportController;
use App\Http\Controllers\Admin\AdminSettingController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Portal\BindPersonalEmailController;
use App\Http\Controllers\Portal\CertificateController;
use App\Http\Controllers\Portal\PortalDashboardController;
use App\Http\Controllers\Portal\PortfolioLogbookController;
use App\Http\Controllers\Portal\ProfileSettingsController;
use App\Http\Controllers\Public\GraduationGateController;
use App\Http\Controllers\Public\HrdVerifyController;
use App\Http\Controllers\Public\PublicAnnouncementController;
use App\Http\Controllers\Public\PublicDirectoryController;
use App\Http\Controllers\Public\SitemapController;
use App\Http\Controllers\Teacher\TeacherReviewController;
use Illuminate\Support\Facades\Route;

// Zone 1: Public SEO (Blade SSR)
Route::get('/', [PublicDirectoryController::class, 'home'])->name('public.home');
Route::get('/alumni', [PublicDirectoryController::class, 'alumniIndex'])->name('public.alumni.index');
Route::get('/alumni/{slug}', [PublicDirectoryController::class, 'alumniShow'])->name('public.alumni.show');
Route::get('/karya', [PublicDirectoryController::class, 'karyaIndex'])->name('public.karya.index');
Route::get('/karya/{slug}', [PublicDirectoryController::class, 'portfolioShow'])->name('public.karya.show');
Route::post('/karya/{slug}/like', [PublicDirectoryController::class, 'togglePortfolioLike'])->middleware('throttle:30,1')->name('public.karya.like');
Route::post('/karya/{slug}/komentar', [PublicDirectoryController::class, 'storePortfolioComment'])->middleware('throttle:15,1')->name('public.karya.comment');
Route::get('/pengumuman', [PublicAnnouncementController::class, 'index'])->name('public.pengumuman.index');
Route::get('/pengumuman/{slug}', [PublicAnnouncementController::class, 'show'])->name('public.pengumuman.show');
Route::get('/angkatan/{tahun}', [PublicDirectoryController::class, 'cohortHub'])
    ->whereNumber('tahun')
    ->name('public.angkatan.show');
Route::get('/jurusan/{slug}', [PublicDirectoryController::class, 'majorHub'])->name('public.jurusan.show');
Route::get('/keahlian/{slug}', [PublicDirectoryController::class, 'skillHub'])->name('public.keahlian.show');
Route::view('/privasi-ketentuan', 'public.tos')->name('public.tos');

// Crawler Endpoints
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap.index');
Route::get('/sitemap-{page}.xml', [SitemapController::class, 'chunk'])
    ->whereNumber('page')
    ->name('sitemap.chunk');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots.txt');

// Zone 2 & 3: HRD Verify + Private Gate/Portal/Admin
Route::middleware('private.zone')->group(function (): void {
    // HRD Verification Zone (noindex, nofollow, no-store, throttle 30/min)
    Route::get('/verifikasi', [HrdVerifyController::class, 'lookupForm'])->name('verify.lookup');
    Route::post('/verifikasi', [HrdVerifyController::class, 'lookupSubmit'])
        ->middleware('throttle:30,1')
        ->name('verify.lookup.submit');
    Route::get('/verify/{verification_code}', [HrdVerifyController::class, 'show'])
        ->middleware('throttle:30,1')
        ->name('verify.show');

    // Student Graduation Gate & SKL Download
    Route::get('/cek-kelulusan', [GraduationGateController::class, 'show'])->name('cek-kelulusan.show');
    Route::post('/cek-kelulusan', [GraduationGateController::class, 'check'])->name('cek-kelulusan.check');
    Route::get('/skl/download', [GraduationGateController::class, 'downloadSkl'])->name('skl.download');

    Route::middleware('guest')->group(function (): void {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.store');
        Route::get('/lupa-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
        Route::post('/lupa-password', [AuthController::class, 'storePasswordResetRequest'])
            ->middleware('throttle:10,1')
            ->name('password.request.store');
    });

    Route::post('/logout', [AuthController::class, 'logout'])
        ->middleware('auth')
        ->name('logout');

    Route::middleware(['auth', 'role:student', 'personal.email.bound'])
        ->prefix('portal')
        ->name('portal.')
        ->group(function (): void {
            Route::get('/', PortalDashboardController::class)->name('dashboard');
            Route::get('/bind-email', [BindPersonalEmailController::class, 'show'])->name('bind-email.show');
            Route::post('/bind-email', [BindPersonalEmailController::class, 'store'])->name('bind-email.store');

            Route::get('/profil', [ProfileSettingsController::class, 'edit'])->name('profile.edit');
            Route::put('/profil', [ProfileSettingsController::class, 'update'])->name('profile.update');

            Route::get('/karya', [PortfolioLogbookController::class, 'index'])->name('portfolios.index');
            Route::get('/karya/tambah', [PortfolioLogbookController::class, 'create'])->name('portfolios.create');
            Route::post('/karya', [PortfolioLogbookController::class, 'store'])->name('portfolios.store');
            Route::get('/karya/{portfolio}/edit', [PortfolioLogbookController::class, 'edit'])->name('portfolios.edit');
            Route::put('/karya/{portfolio}', [PortfolioLogbookController::class, 'update'])->name('portfolios.update');
            Route::post('/karya/{portfolio}/submit', [PortfolioLogbookController::class, 'submit'])->name('portfolios.submit');
            Route::post('/karya/{portfolio}/toggle-hidden', [PortfolioLogbookController::class, 'toggleHidden'])->name('portfolios.toggle-hidden');
            Route::delete('/karya/{portfolio}', [PortfolioLogbookController::class, 'destroy'])->name('portfolios.destroy');

            Route::get('/sertifikat', [CertificateController::class, 'index'])->name('certificates.index');
            Route::post('/sertifikat', [CertificateController::class, 'store'])->name('certificates.store');
            Route::get('/sertifikat/{certificate}/download', [CertificateController::class, 'download'])->name('certificates.download');
            Route::post('/sertifikat/{certificate}/toggle-show', [CertificateController::class, 'toggleDisplay'])->name('certificates.toggle-show');
            Route::delete('/sertifikat/{certificate}', [CertificateController::class, 'destroy'])->name('certificates.destroy');
        });

    Route::middleware(['auth', 'role:teacher'])
        ->prefix('teacher')
        ->name('teacher.')
        ->group(function (): void {
            Route::get('/', [TeacherReviewController::class, 'index'])->name('dashboard');
            Route::get('/karya/{portfolio}', [TeacherReviewController::class, 'showPortfolio'])->name('portfolios.show');
            Route::post('/karya/{portfolio}/decide', [TeacherReviewController::class, 'decidePortfolio'])->name('portfolios.decide');
            Route::post('/sertifikat/{certificate}/verify', [TeacherReviewController::class, 'verifyCertificate'])->name('certificates.verify');
            Route::get('/sertifikat/{certificate}/download', [TeacherReviewController::class, 'downloadCertificate'])->name('certificates.download');
        });

    Route::middleware(['auth', 'role:admin'])
        ->prefix('admin')
        ->name('admin.')
        ->group(function (): void {
            Route::get('/', AdminDashboardController::class)->name('dashboard');
            Route::get('/kelulusan', [AdminGraduationController::class, 'index'])->name('graduations.index');
            Route::post('/kelulusan', [AdminGraduationController::class, 'store'])->name('graduations.store');
            Route::post('/kelulusan/import-csv', [AdminGraduationController::class, 'importCsv'])->name('graduations.import-csv');
            Route::post('/kelulusan/lock-batch', [AdminGraduationController::class, 'lockBatch'])->name('graduations.lock-batch');
            Route::post('/kelulusan/assets', [AdminGraduationController::class, 'uploadSchoolAssets'])->name('graduations.assets');

            Route::resource('pengumuman', AdminAnnouncementController::class)
                ->names('announcements')
                ->parameters(['pengumuman' => 'announcement'])
                ->except(['show']);

            Route::get('/jurusan', [AdminMajorController::class, 'index'])->name('majors.index');
            Route::post('/jurusan', [AdminMajorController::class, 'store'])->name('majors.store');
            Route::put('/jurusan/{major}', [AdminMajorController::class, 'update'])->name('majors.update');

            Route::get('/pengguna', [AdminUserController::class, 'index'])->name('users.index');
            Route::post('/pengguna', [AdminUserController::class, 'store'])->name('users.store');
            Route::post('/pengguna/{user}/toggle-active', [AdminUserController::class, 'toggleActive'])->name('users.toggle-active');

            Route::get('/karya', [AdminPortfolioModerationController::class, 'index'])->name('portfolios.index');
            Route::post('/karya/{portfolio}/take-down', [AdminPortfolioModerationController::class, 'takeDown'])->name('portfolios.take-down');
            Route::post('/karya/{portfolio}/restore', [AdminPortfolioModerationController::class, 'restore'])->name('portfolios.restore');
            Route::delete('/komentar/{comment}', [AdminPortfolioModerationController::class, 'destroyComment'])->name('comments.destroy');

            Route::get('/reset-password', [AdminPasswordResetController::class, 'index'])->name('password-resets.index');
            Route::post('/reset-password/{resetRequest}/resolve', [AdminPasswordResetController::class, 'resolve'])->name('password-resets.resolve');
            Route::post('/reset-password/{resetRequest}/reject', [AdminPasswordResetController::class, 'reject'])->name('password-resets.reject');

            Route::get('/pengaturan-web', [AdminSettingController::class, 'edit'])->name('settings.edit');
            Route::put('/pengaturan-web', [AdminSettingController::class, 'update'])->name('settings.update');

            Route::get('/laporan', [AdminReportController::class, 'index'])->name('reports.index');
            Route::get('/laporan/export', [AdminReportController::class, 'exportCsv'])->name('reports.export');
        });
});

if (app()->isLocal()) {
    Route::get('/_error-preview/{code}', function (int $code) {
        abort_unless(in_array($code, [403, 404, 419, 429, 500, 503], true), 404);

        return response()->view("errors.{$code}", [], $code);
    })->name('dev.error-preview');
}
