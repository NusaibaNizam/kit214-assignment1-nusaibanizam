<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\AccessLogController;
use App\Http\Controllers\NasaController;
use App\Http\Controllers\TwoFactorController;
use App\Http\Controllers\DiscordWebhookController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', fn() => redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'show'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::get('/two-factor/challenge', [TwoFactorController::class, 'challenge'])->name('two-factor.challenge');
    Route::post('/two-factor/challenge', [TwoFactorController::class, 'verifyChallenge'])->name('two-factor.challenge.verify');
    Route::get('/two-factor/recovery', [TwoFactorController::class, 'recovery'])->name('two-factor.recovery');
    Route::post('/two-factor/recovery', [TwoFactorController::class, 'verifyRecovery'])->name('two-factor.recovery.verify');
    Route::post('/login', [LoginController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::view('/home', 'home')->name('home');
    // NASA requires login AND completed Two-Factor Authentication — logged-in users who skipped
    // Two-Factor Authentication will hit RequiresTwoFactor middleware and receive HTTP 403.
    Route::get('/nasa', [NasaController::class, 'index'])
        ->middleware('requires.two_factor')
        ->name('nasa.index');
    Route::post('/nasa', [NasaController::class, 'search'])
        ->middleware('requires.two_factor')
        ->name('nasa.search');
    Route::get('/access-log', [AccessLogController::class, 'index'])->name('access-log');
    Route::get('/two-factor/setup', [TwoFactorController::class, 'setup'])->name('two-factor.setup');
    Route::post('/two-factor/setup/confirm', [TwoFactorController::class, 'confirmSetup'])->name('two-factor.setup.confirm');
    Route::post('/two-factor/setup/skip', [TwoFactorController::class, 'skip'])->name('two-factor.setup.skip');
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
});

Route::post('/discord/webhook', [DiscordWebhookController::class, 'handle'])
    ->name('discord.webhook');