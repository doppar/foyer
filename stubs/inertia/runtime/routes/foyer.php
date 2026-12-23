<?php

/*
|--------------------------------------------------------------------------
| Login And Account Routes
|--------------------------------------------------------------------------
|
| The routes Foyer added, loaded by web.php. In a list of middleware the
| last one runs first.
|
*/

use App\Http\Controllers\Account\DashboardController;
use App\Http\Controllers\Account\ProfileController;
use App\Http\Controllers\Account\SecurityController;
use App\Http\Controllers\Auth\ConfirmEmailController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\TwoFactorChallengeController;
use App\Http\Controllers\Auth\VerifyEmailController;
use Phaseolies\Support\Facades\Route;

$guest = ['guest', 'foyer'];
$user = ['auth', 'foyer'];
$member = ['verified', 'auth', 'foyer'];

Route::get('/login', [LoginController::class, 'create'])->middleware($guest)->name('login');
Route::post('/login', [LoginController::class, 'store'])->middleware($guest)->name('login.store');
Route::get('/login/two-factor', [TwoFactorChallengeController::class, 'create'])->middleware($guest)->name('login.two-factor');
Route::post('/login/two-factor', [TwoFactorChallengeController::class, 'store'])->middleware($guest)->name('login.two-factor.store');
Route::post('/logout', LogoutController::class)->middleware('foyer')->name('logout');

Route::get('/register', [RegisterController::class, 'create'])->middleware($guest)->name('register');
Route::post('/register', [RegisterController::class, 'store'])->middleware($guest)->name('register.store');

Route::get('/forgot-password', [PasswordResetController::class, 'create'])->middleware($guest)->name('password.request');
Route::post('/forgot-password', [PasswordResetController::class, 'store'])->middleware($guest)->name('password.email');
Route::get('/reset-password/{token}', [PasswordResetController::class, 'edit'])->middleware('foyer')->name('password.reset');
Route::post('/reset-password', [PasswordResetController::class, 'update'])->middleware('foyer')->name('password.update');

Route::get('/verify-email', [VerifyEmailController::class, 'show'])->middleware($user)->name('verification.notice');
Route::post('/verify-email', [VerifyEmailController::class, 'store'])->middleware($user)->name('verification.send');
Route::get('/verify-email/{user}/{expires}/{signature}', ConfirmEmailController::class)->name('verification.verify');

Route::get('/dashboard', DashboardController::class)->middleware($member)->name('dashboard');

Route::get('/profile', [ProfileController::class, 'edit'])->middleware($member)->name('profile');
Route::put('/profile', [ProfileController::class, 'update'])->middleware($member)->name('profile.update');

Route::get('/security', [SecurityController::class, 'edit'])->middleware($member)->name('security');
Route::put('/security/password', [SecurityController::class, 'updatePassword'])->middleware($member)->name('security.password');
Route::delete('/security/sessions', [SecurityController::class, 'destroyOtherSessions'])->middleware($member)->name('security.sessions');
Route::post('/security/two-factor', [SecurityController::class, 'startTwoFactor'])->middleware($member)->name('security.two-factor');
Route::delete('/security/two-factor', [SecurityController::class, 'disableTwoFactor'])->middleware($member)->name('security.two-factor.destroy');
Route::post('/security/two-factor/confirm', [SecurityController::class, 'confirmTwoFactor'])->middleware($member)->name('security.two-factor.confirm');
Route::delete('/security/two-factor/setup', [SecurityController::class, 'cancelTwoFactor'])->middleware($member)->name('security.two-factor.cancel');
Route::post('/security/recovery-codes', [SecurityController::class, 'replaceRecoveryCodes'])->middleware($member)->name('security.recovery-codes');
Route::delete('/security/recovery-codes', [SecurityController::class, 'hideRecoveryCodes'])->middleware($member)->name('security.recovery-codes.hide');
