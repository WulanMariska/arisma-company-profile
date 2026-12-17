<?php

use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\Web\AboutController;
use App\Http\Controllers\Web\ContactController;
use App\Http\Controllers\Web\GalleryController;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\ServiceController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::get('/tentang-kami', [AboutController::class, 'index'])
    ->name('about');

Route::get('/kontak', [ContactController::class, 'index'])
    ->name('contact');

Route::post('/contact/messages', [ContactMessageController::class, 'store'])
    ->name('contact.messages.store');

Route::get('/galeri', [GalleryController::class, 'index'])
    ->name('gallery');

Route::get('/layanan', [ServiceController::class, 'index'])
    ->name('services');

Route::get('/layanan/{slug}', [ServiceController::class, 'show'])
    ->name('services.detail');

require __DIR__.'/auth.php';
require __DIR__.'/admin.php';
