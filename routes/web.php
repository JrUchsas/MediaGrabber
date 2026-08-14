<?php

use App\Http\Controllers\DownloaderController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DownloaderController::class, 'index'])->name('downloader.index');
Route::post('/info', [DownloaderController::class, 'info'])->name('downloader.info');
Route::get('/progress/{downloadId}', [DownloaderController::class, 'progress'])->name('downloader.progress');
Route::post('/download', [DownloaderController::class, 'download'])->name('downloader.process');
