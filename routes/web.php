<?php

use App\Http\Controllers\AdminAnnouncementController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\ApplicantDashboardController;
use App\Http\Controllers\PublicPortalController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicPortalController::class, 'home'])->name('public.home');
Route::get('/struktur', [PublicPortalController::class, 'struktur'])->name('public.struktur');
Route::get('/proker', [PublicPortalController::class, 'prokerIndex'])->name('public.proker.index');
Route::get('/proker/{slug}', [PublicPortalController::class, 'prokerShow'])->name('public.proker.show');
Route::get('/daftar', [PublicPortalController::class, 'daftarForm'])->name('public.registration.create');
Route::post('/daftar', [PublicPortalController::class, 'daftarStore'])->name('public.registration.store');

Route::middleware(['auth', 'role:applicant,member'])
    ->prefix('applicant')
    ->name('applicant.')
    ->group(function (): void {
        Route::get('/dashboard', [ApplicantDashboardController::class, 'index'])->name('dashboard');
    });

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/applicants', [AdminDashboardController::class, 'applicants'])->name('applicants.index');
        Route::get('/applicants/{registration}', [AdminDashboardController::class, 'showApplicant'])->name('applicants.show');
        Route::patch('/applicants/{registration}', [AdminDashboardController::class, 'updateApplicant'])->name('applicants.update');

        Route::get('/announcements', [AdminAnnouncementController::class, 'index'])->name('announcements.index');
        Route::get('/announcements/create', [AdminAnnouncementController::class, 'create'])->name('announcements.create');
        Route::post('/announcements', [AdminAnnouncementController::class, 'store'])->name('announcements.store');
        Route::get('/announcements/{announcement}/edit', [AdminAnnouncementController::class, 'edit'])->name('announcements.edit');
        Route::put('/announcements/{announcement}', [AdminAnnouncementController::class, 'update'])->name('announcements.update');
        Route::patch('/announcements/{announcement}/publish', [AdminAnnouncementController::class, 'togglePublished'])->name('announcements.publish');
        Route::delete('/announcements/{announcement}', [AdminAnnouncementController::class, 'destroy'])->name('announcements.destroy');
    });

if (file_exists(__DIR__.'/auth.php')) {
    require __DIR__.'/auth.php';
}
