<?php


use App\Http\Controllers\DocumentScanController;
use App\Http\Controllers\MarketController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PriceCompareController;

// Feature 1: DocReader
Route::get('/', [DocumentScanController::class, 'index'])->name('scan.index');
Route::post('/analyze', [DocumentScanController::class, 'analyze'])->name('scan.analyze');

// Feature 2: Indian Market Top Gainers & Losers
Route::get('/market', [MarketController::class, 'index'])->name('market.index');
Route::get('/market/data', [MarketController::class, 'data'])->name('market.data');



// Feature 3: Product Price Comparison
Route::get('/compare', [PriceCompareController::class, 'index'])->name('compare.index');
Route::get('/compare/search', [PriceCompareController::class, 'search'])->name('compare.search');