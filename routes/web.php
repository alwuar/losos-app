<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\WhatsappLeadController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/quienes-somos', AboutController::class)->name('about');

Route::get('/productos/{category?}', [ProductController::class, 'index'])->name('products.index');
Route::get('/productos/{category}/{product}', [ProductController::class, 'show'])->name('products.show');

Route::get('/servicios', ServiceController::class)->name('services');

Route::get('/contacto', [ContactController::class, 'show'])->name('contact');
Route::post('/contacto', [ContactController::class, 'store'])->name('contact.store');

// Formulario emergente de «Hablar por WhatsApp»: guarda el prospecto y regresa el enlace de WhatsApp
Route::post('/whatsapp', [WhatsappLeadController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('whatsapp.store');

Route::view('/aviso-de-privacidad', 'pages.privacy')->name('privacy');

Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');

require __DIR__.'/admin.php';
