<?php

use App\Http\Controllers\ToolController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ToolController::class, 'home'])->name('home');
Route::get('/tools/{slug}', [ToolController::class, 'show'])->name('tools.show');

Route::get('/about', [ToolController::class, 'about'])->name('about');
Route::get('/privacy-policy', [ToolController::class, 'privacy'])->name('privacy');
Route::get('/contact', [ToolController::class, 'contact'])->name('contact');

Route::get('/sitemap.xml', [ToolController::class, 'sitemap'])->name('sitemap');
