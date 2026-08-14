<?php

use App\Http\Controllers\DownloaderController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DownloaderController::class, 'index'])->name('downloader.index');
Route::post('/info', [DownloaderController::class, 'info'])->name('downloader.info');
Route::get('/progress/{downloadId}', [DownloaderController::class, 'progress'])->name('downloader.progress');
Route::post('/download', [DownloaderController::class, 'download'])->name('downloader.process');
Route::get('/download/file/{downloadId}', [DownloaderController::class, 'file'])->name('downloader.file');
Route::post('/download/thumbnail', [DownloaderController::class, 'downloadThumbnail'])->name('downloader.thumbnail');
Route::post('/download/subtitles', [DownloaderController::class, 'downloadSubtitles'])->name('downloader.subtitles');
