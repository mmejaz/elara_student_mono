<?php

use App\Http\Controllers\CurrentUserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TwoFactorController;
use Illuminate\Support\Facades\Route;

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

Route::get('/', function () {
    return view('welcome');
});

// React renders these pages. The names are required by the auth middleware
// and by the password reset email.
Route::view('/login', 'welcome')->name('login');
Route::view('/reset-password/{token}', 'welcome')->name('password.reset');

// These use the Fortify session, so they need the "web" middleware group.
Route::middleware(['auth', 'throttle:api'])->prefix('api')->group(function () {
    Route::get('user', CurrentUserController::class);

    Route::controller(ProfileController::class)->prefix('profile')->group(function () {
        Route::get('/', 'show');
        Route::get('picture', 'picture');
        Route::post('picture', 'storePicture');
        Route::delete('picture', 'destroyPicture');
    });

    Route::get('two-factor', [TwoFactorController::class, 'show']);
});

// React shows every other page. An unknown /api address is a 404 instead.
Route::view('/{any}', 'welcome')->where('any', '(?!api(/|$)).*');
