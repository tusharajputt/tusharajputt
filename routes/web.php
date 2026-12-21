<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DocumentScanController;

Route::get('/', [DocumentScanController::class, 'index'])->name('scan.index');
Route::post('/scan', [DocumentScanController::class, 'analyze'])->name('scan.analyze');
