<?php

use App\Http\Controllers\Settings\ProfileController;
use App\Http\Controllers\Settings\SecurityController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', '/settings/profile');

    Route::get('settings/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('settings/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('settings/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::view('settings/appearance', 'settings.appearance')->name('appearance.edit');

    // Yalnızca APP_ENV=local ve MAIL_MAILER=log iken çalışır; gerçek posta kutusu olmadan doğrulama sağlar.
    Route::post('email/verify-local', [ProfileController::class, 'verifyLocally'])->name('verification.local');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('settings/security', [SecurityController::class, 'edit'])
        ->name('security.edit');

    // Şifre onayı aldıktan sonra kurtarma kodlarını göstermek için güvenlik sayfasına döner.
    Route::redirect('settings/security/codes', '/settings/security#iki-asamali')
        ->middleware('password.confirm')
        ->name('security.codes');

    Route::put('settings/password', [SecurityController::class, 'update'])
        ->middleware('throttle:6,1,user-password.update')
        ->name('user-password.update');
});

Route::get('.well-known/passkey-endpoints', function () {
    return response()->json([
        'enroll' => route('security.edit'),
        'manage' => route('security.edit'),
    ]);
})->name('well-known.passkeys');
