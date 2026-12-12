<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Frontend\ServiceBookingController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\StatusController;

Route::get('/', function () {
    return view('dashboard',['title' =>'Beranda' ]);
})->name('home');

Route::get('/tentang', function () {
    return view('tentang', ['title' => 'Tentang Kami']);
})->name('tentang');

Route::get('/service', [ServiceBookingController::class, 'create'])->name('service');
Route::post('/service', [ServiceBookingController::class, 'store'])->name('service.store');

Route::get('/service/sukses/{booking}', [ServiceBookingController::class, 'success'])->name('service.success');

Route::get('/status', [StatusController::class, 'index'])->name('status');
Route::post('/status', [StatusController::class, 'check'])->name('status.check');

Route::get('/contact', function () {
    return view('contact', ['title' => 'Contact']);
})->name('contact');


Route::get('/login',[LoginController::class, 'create'])
    ->middleware('guest')
    ->name('login');

Route::post('/login', [LoginController::class, 'store'])
    ->middleware('guest');

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
});