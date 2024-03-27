<?php

use App\Http\Controllers\Auth\ProviderController;
use Illuminate\Support\Facades\Route;
use Laravel\Socialite\Contracts\Provider;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Auth;





Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/', function () {
    if (Auth::check()) {
        return redirect('/dashboard');
    } else {
        return redirect('/login');
    }
});



// GOOGLE OAUTH
Route::get('/authenticate/{provider}/redirect', [ProviderController::class, 'redirect']);
Route::get('/authenticate/{provider}/callback', [ProviderController::class, 'callback']);

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Logout
Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');



// AUTH ROUTES


Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', function () {
        return view('auth/users/dashboard');
    })->name('dashboard');
});
