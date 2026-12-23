<?php
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
Route::get('/', fn()=>redirect()->route('dashboard'));
Route::middleware('guest')->group(function () {
 Route::get('/register',[RegisteredUserController::class,'create'])->name('register');
 Route::post('/register',[RegisteredUserController::class,'store'])->middleware('throttle:5,1');
 Route::get('/login',[AuthenticatedSessionController::class,'create'])->name('login');
 Route::post('/login',[AuthenticatedSessionController::class,'store'])->middleware('throttle:10,1')->name('login.store');
 Route::get('/forgot-password',[PasswordResetLinkController::class,'create'])->name('password.request');
 Route::post('/forgot-password',[PasswordResetLinkController::class,'store'])->middleware('throttle:5,1')->name('password.email');
 Route::get('/reset-password/{token}',[NewPasswordController::class,'create'])->name('password.reset');
 Route::post('/reset-password',[NewPasswordController::class,'store'])->name('password.store');
});
Route::middleware(['auth','active'])->group(function () {
 Route::get('/dashboard',[DashboardController::class,'index'])->name('dashboard');
 Route::post('/logout',[AuthenticatedSessionController::class,'destroy'])->name('logout');
 Route::get('/employees/{employee}',[DashboardController::class,'showEmployee'])->name('employees.show');
 Route::patch('/employees/{employee}/toggle-status',[DashboardController::class,'updateStatus'])->middleware('can:update,employee')->name('employees.toggle-status');
});
