<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/service', [ServiceController::class, 'index'])->name('services.index');
Route::redirect('/services', '/service', 301);
Route::get('/faq', [FaqController::class, 'index'])->name('faq');

// Temporary route stubs replaced progressively in the next commits
Route::redirect('/contact', '/')->name('contact.index');
Route::post('/newsletter/subscribe', fn () => redirect()->route('home'))->name('newsletter.subscribe');
