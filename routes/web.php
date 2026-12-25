<?php

use App\Http\Controllers\BuyerApplicationController;
use App\Http\Controllers\Frontend\AboutController;
use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\JournalController;
use App\Http\Controllers\MemberLookupController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::permanentRedirect('/index.html', '/');

Route::get('/about', AboutController::class)->name('about');
Route::permanentRedirect('/about.html', '/about');

Route::get('/contact', [ContactController::class, 'show'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:5,1')->name('contact.store');
Route::permanentRedirect('/contact.html', '/contact');

Route::get('/journal', [JournalController::class, 'index'])->name('journal.index');
Route::get('/journal/{slug}', [JournalController::class, 'show'])->name('journal.show');
Route::permanentRedirect('/journal.html', '/journal');
Route::permanentRedirect('/journal-{slug}.html', '/journal/{slug}');

Route::get('/buyer/apply', [BuyerApplicationController::class, 'create'])->name('buyer.apply');
Route::post('/buyer/apply', [BuyerApplicationController::class, 'store'])->middleware('throttle:5,1,buyer-application')->name('buyer.apply.store');

Route::get('/member', [MemberLookupController::class, 'index'])->name('member.index');
Route::post('/member', [MemberLookupController::class, 'lookup'])->middleware('throttle:8,1,member-lookup')->name('member.lookup');
