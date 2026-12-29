<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Temporary route stubs replaced progressively in the next commits
Route::redirect('/about', '/')->name('about');
Route::redirect('/service', '/')->name('services.index');
Route::redirect('/faq', '/')->name('faq');
Route::redirect('/contact', '/')->name('contact.index');
Route::post('/newsletter/subscribe', fn () => redirect()->route('home'))->name('newsletter.subscribe');
