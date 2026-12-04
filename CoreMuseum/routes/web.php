<?php

use App\Http\Controllers\InventionController;
use Illuminate\Support\Facades\Route;

Route::get('/', [InventionController::class, 'all'])->name('invention_accueil');

Route::view('/contact', 'contact')->name('view_contact');
Route::view('/mentions', 'mentions')->name('view_mentions');
Route::view('/confidentialite', 'confidential')->name('view_confidential');

Route::view('/invention', 'invention.exemple');
Route::view('/defi', 'defis')->name('view_defis');

Route::get('/inventions/{invention}', [InventionController::class, 'detail'])->name('invention_detail');

Route::get('/roulette', [InventionController::class, 'roulette'])->name('roulette');