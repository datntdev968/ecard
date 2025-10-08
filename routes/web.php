<?php

use App\Http\Controllers\Frontend\AuthController;
use App\Http\Controllers\Frontend\HomeController;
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

// Route::get('/', function () {
//     return view('frontend.pages.auth.login');
// });

Route:: as('frontend.')->group(function () {

    Route::middleware(['guest'])->group(function () {
        Route::controller(AuthController::class)->group(function () {
            Route::get('login', 'login')->name('login');
            Route::post('login', 'authenticate');
            Route::get('register', 'register')->name('register');
            Route::post('register', 'storeRegister')->name('register.store');
        });
    });

    Route::controller(HomeController::class)->group(function () {
        Route::get('/', 'home')->name('home');
    });

    Route::middleware(['auth'])->group(function () {

        Route::get('{user}/contact', [HomeController::class, 'downloadVcf'])->name('user.contact');
        Route::get('profile', [HomeController::class, 'profile'])->name('user.profile');

    });
});


