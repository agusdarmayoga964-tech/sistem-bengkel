<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard',['title' =>'Dashboard' ]);
})->name('dashboard');

Route::get('/tentang', function () {
    return view('tentang', ['title' => 'Tentang Kami']);
})->name('tentang');

Route::get('/service', function () {
    return view('service', ['title' => 'Service']);
})->name('service');

Route::get('/status', function () {
    return view('status', ['title' => 'Cek Status']);
})->name('status');

Route::get('/contact', function () {
    return view('contact', ['title' => 'Contact']);
})->name('contact');
