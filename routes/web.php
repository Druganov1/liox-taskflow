<?php

use App\Http\Controllers\Auth\ProviderController;
use App\Livewire\Auth\Login;
use Illuminate\Support\Facades\Route;
use Laravel\Socialite\Contracts\Provider;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Auth;
use App\Livewire\Auth\Dashboard as AuthDashboard;





Route::get('/login',Login::class)->name('login');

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

    // get home::class from


    Route::get('/dashboard',AuthDashboard\home::class)->name('dashboard');
});
