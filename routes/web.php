<?php

use Illuminate\Support\Facades\Route;

// Halaman utama
Route::get('/', fn() => view('home'))->name('home');

// Halaman About
Route::get('/about', fn() => view('about'))->name('about');

// Halaman Portfolio
Route::get('/portfolio', fn() => view('portfolio'))->name('portfolio');

// Halaman Contact
Route::get('/contact', fn() => view('contact'))->name('contact');

// Halaman Sertifikat (baru)
Route::get('/certificates', fn() => view('certificates.index'))->name('certificates');
