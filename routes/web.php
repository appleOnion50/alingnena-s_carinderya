<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// For web landing route
Route::get('/', [AuthController::class, 'web'])->name('web');

// For Login
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'loginsubmit'])->name('login.submit');

// For Register
Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register', [AuthController::class, 'registersubmit'])->name('register.submit');

// For Forgetting Password
Route::get('/forgot-password', [AuthController::class, 'forgot'])->name('forgot.password');
Route::post('/forgot-password', [AuthController::class, 'forgotsubmit'])->name('forgot.submit');

/*
Route::group(['prefix' => 'admin'], function () {
    //Admin Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    //Admin 






    //Admin Profile
    Route::get('/profile', [AdminController::class, 'profile'])->name('admin.profile');

});

Route::group(['prefix' => 'customer'], function () {
    //Customer menu
    Route::get('/menu', [CostumerController::class, 'menu'])->name('customer.menu');







    //Costumer Profile
    Route::get('/profile', [CostumerController::class, 'profile'])->name('customer.profile');
});
*/

// For Log-out
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// For Fallback
Route::fallback(function () {
    return redirect()->route('login');
});