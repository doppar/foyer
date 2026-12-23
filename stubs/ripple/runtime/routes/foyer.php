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

use App\Http\Controllers\Auth\ConfirmEmailController;
use App\Http\Controllers\Auth\LogoutController;
use App\Ripple\Account\Dashboard;
use App\Ripple\Account\Profile;
use App\Ripple\Account\Security;
use App\Ripple\Auth\ForgotPassword;
use App\Ripple\Auth\Login;
use App\Ripple\Auth\Register;
use App\Ripple\Auth\ResetPassword;
use App\Ripple\Auth\TwoFactorChallenge;
use App\Ripple\Auth\VerifyEmail;
use Phaseolies\Support\Facades\Route;

Route::ripple('/login', Login::class)->middleware('guest')->name('login');
Route::ripple('/login/two-factor', TwoFactorChallenge::class)->middleware('guest')->name('login.two-factor');
Route::post('/logout', LogoutController::class)->name('logout');

Route::ripple('/register', Register::class)->middleware('guest')->name('register');

Route::ripple('/forgot-password', ForgotPassword::class)->middleware('guest')->name('password.request');
Route::ripple('/reset-password/{token}', ResetPassword::class)->name('password.reset');

Route::ripple('/verify-email', VerifyEmail::class)->middleware('auth')->name('verification.notice');
Route::get('/verify-email/{user}/{expires}/{signature}', ConfirmEmailController::class)->name('verification.verify');

Route::ripple('/dashboard', Dashboard::class)->middleware(['verified', 'auth'])->name('dashboard');
Route::ripple('/profile', Profile::class)->middleware(['verified', 'auth'])->name('profile');
Route::ripple('/security', Security::class)->middleware(['verified', 'auth'])->name('security');
