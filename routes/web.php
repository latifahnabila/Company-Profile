<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

// Halaman Home
Route::get('/', function () {
    return view('home');
})->name('home');

// Halaman About
Route::get('/about', function () {
    return view('about');
})->name('about');

// Halaman Services
Route::get('/layanan', function () {
    return view('layanan');
})->name('layanan');

// Halaman Portfolio
Route::get('/portfolio', function () {
    return view('portofolio');
})->name('portfolio');

// Halaman Contact
Route::get('/contact', function () {
    return view('contact');
})->name('contact');

// Contact Form Submit
Route::post('/contact', function () {
    // Simple contact form handler
    return redirect()->route('contact')->with('success', 'Pesan Anda telah berhasil dikirim. Kami akan segera menghubungi Anda.');
})->name('contact.send');
