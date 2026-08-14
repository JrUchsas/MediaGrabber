<?php

use App\Http\Controllers\DownloaderController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DownloaderController::class, 'index'])->name('downloader.index');
Route::post('/download', [DownloaderController::class, 'download'])->name('downloader.process');
