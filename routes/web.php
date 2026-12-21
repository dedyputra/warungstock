<?php

use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware('auth')->group(function () {
  Route::view('/dashboard', 'pages.dashboard')->name('dashboard');
});
