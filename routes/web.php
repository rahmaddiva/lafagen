<?php

use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    // Satu sumber kebenaran identitas komunitas: config/communities.php
    // (nama, singkatan, logo) + statistik langsung dari basis data.
    $communities = collect(config('communities'))
        ->map(fn (array $c, string $key) => [
            'key' => $key,
            'short' => $c['short'],
            'name' => $c['name'],
            'title' => $c['title'],
            'logo' => $c['logo'],
            'members' => \App\Models\User::where('community', $key)->count(),
            'reports' => \App\Models\Report::where('community', $key)->count(),
        ])
        ->values()
        ->all();

    return Inertia::render('Landing', [
        'title' => 'Lafagen',
        'communities' => $communities,
    ]);
})->name('landing');

// Manifest Web App (dinamis per komunitas, termasuk shortcuts). Global & publik.
Route::get('manifest.webmanifest', \App\Http\Controllers\ManifestController::class)->name('manifest');

// Reset password bersifat global: tautan email memakai /reset-password/{token}
// tanpa prefix komunitas. Komunitas tujuan login diturunkan dari akun pemilik.
Route::get('reset-password/{token}', [\App\Http\Controllers\Auth\ResetPasswordController::class, 'edit'])
    ->middleware('guest')->name('password.reset');
Route::post('reset-password', [\App\Http\Controllers\Auth\ResetPasswordController::class, 'store'])
    ->middleware('guest')->name('password.store');

Route::prefix('{community}')
    ->where(['community' => 'fad|genre'])
    ->middleware('community')
    ->name('community.')
    ->group(function () {
        Route::get('login', [LoginController::class, 'create'])->name('login');
        Route::post('login', [LoginController::class, 'store'])
            ->middleware('throttle:10,1')->name('login.store');
        Route::post('logout', [LoginController::class, 'destroy'])->name('logout');

        // Lupa password: form per komunitas; tautan reset di email menuju route
        // global `password.reset` (di bawah) karena email unik lintas komunitas.
        Route::get('forgot-password', [\App\Http\Controllers\Auth\ForgotPasswordController::class, 'create'])
            ->name('password.request');
        Route::post('forgot-password', [\App\Http\Controllers\Auth\ForgotPasswordController::class, 'store'])
            ->middleware('throttle:6,1')->name('password.email');

        Route::middleware('auth')->group(function () {
            Route::get('/', fn (\Illuminate\Http\Request $r) => redirect('/'.$r->route('community').'/dashboard'));
            Route::get('dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');

            // Pengaturan akun sendiri (semua pengguna: admin & anggota).
            Route::get('profile', [\App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
            Route::patch('profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
            Route::patch('profile/password', [\App\Http\Controllers\ProfileController::class, 'updatePassword'])->name('profile.password');
            Route::get('reports/export', [\App\Http\Controllers\ReportController::class, 'export'])
                ->name('reports.export');
            Route::resource('reports', \App\Http\Controllers\ReportController::class);

            Route::middleware('admin')->group(function () {
                Route::resource('categories', \App\Http\Controllers\CategoryController::class)
                    ->except(['create', 'show', 'edit']);
                Route::resource('users', \App\Http\Controllers\UserController::class)
                    ->except(['create', 'show', 'edit']);
            });
        });
    });
