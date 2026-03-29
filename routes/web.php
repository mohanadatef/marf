<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\YouTubeScraperController;

Route::get('/', [YouTubeScraperController::class, 'index'])->name('scraper.index');
Route::post('/fetch', [YouTubeScraperController::class, 'fetch'])->name('scraper.fetch');
