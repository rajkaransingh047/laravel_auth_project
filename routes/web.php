<?php

use Illuminate\Support\Facades\Route;
// old

// Route::view('/', 'welcome')->name('home');

// Route::middleware(['auth', 'verified'])->group(function () {
//     Route::view('dashboard', 'dashboard')->name('dashboard');
// });

// require __DIR__.'/settings.php';


Route::view('/', 'welcome')->name('home');

Route::middleware(['auth'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

Route::view('/profile', 'profile')
    ->middleware(['auth'])
    ->name('profile.edit');
// require __DIR__.'/settings.php';