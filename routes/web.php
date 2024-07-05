<?php

use App\Http\Controllers\Auth\ProviderController;
use App\Livewire\Auth\Login;
use Illuminate\Support\Facades\Route;
use Laravel\Socialite\Contracts\Provider;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Auth;
use App\Livewire\Auth\Dashboard as AuthDashboard;
use App\Livewire\Auth\Dashboard\Admin\Wordlist;
use App\Livewire\Auth\Dashboard\Tasks;
use App\Livewire\Auth\Dashboard\User\Tasks as UserTasks;
use App\Livewire\Auth\Dashboard\Admin\Usermanagement;
use Spatie\Permission\Models\Role;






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



    //  /dashboard group
    Route::group(['prefix' => 'dashboard'], function () {
        Route::get('/', AuthDashboard\home::class)->name('dashboard');
        Route::get('/tasks/{department}', Tasks::class)->middleware(['role:editor|admin'])->name('tasks');
        Route::get('/assignments', UserTasks::class)->name('user.assignments');


        Route::group(['prefix' => 'admin', 'middleware' => ['role:admin']], function () {
            Route::get('/wordlist', Wordlist::class)->name('admin.wordlist');
            Route::get('/users', Usermanagement::class)->name('admin.users');

        });

    });

});
