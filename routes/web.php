<?php

use App\Http\Controllers\Frontend\AboutController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\JournalController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::permanentRedirect('/index.html', '/');

Route::get('/about', AboutController::class)->name('about');
Route::permanentRedirect('/about.html', '/about');

Route::get('/journal', [JournalController::class, 'index'])->name('journal.index');
Route::get('/journal/{slug}', [JournalController::class, 'show'])->name('journal.show');
Route::permanentRedirect('/journal.html', '/journal');
Route::permanentRedirect('/journal-{slug}.html', '/journal/{slug}');
