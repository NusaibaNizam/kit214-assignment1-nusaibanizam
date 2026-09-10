<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\AccessLogController;
use App\Http\Controllers\NasaController;
use App\Http\Controllers\TwoFactorController;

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
    Route::post('/login', [LoginController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::view('/home', 'home')->name('home');
    Route::get('/nasa', [NasaController::class, 'index'])->name('nasa.index');
    Route::post('/nasa', [NasaController::class, 'search'])->name('nasa.search');
    Route::get('/access-log', [AccessLogController::class, 'index'])->name('access-log');
    Route::get('/two-factor/setup', [TwoFactorController::class, 'setup'])->name('two-factor.setup');
    Route::post('/two-factor/setup/confirm', [TwoFactorController::class, 'confirmSetup'])->name('two-factor.setup.confirm');
    Route::post('/two-factor/setup/skip', [TwoFactorController::class, 'skip'])->name('two-factor.setup.skip');
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
});
