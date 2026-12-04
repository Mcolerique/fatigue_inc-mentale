<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('view_accueil');

Route::view('/contact', 'contact')->name('view_contact');
Route::view('/mentions', 'mentions')->name('view_mentions');
Route::view('/confidentialite', 'confidential')->name('view_confidential');

Route::view('/invention', 'invention.exemple');
Route::view('/defi', 'defis')->name('view_defis');

Route::view('/invention', 'invention.exemple', [
    'invention' => (object) [
        'nom' => 'hihi',
        'annee' => 2026,
        'image_ref' => null,
        'description' => "Première ligne de présentation.\nDeuxième ligne.",
    ],
]);

// Route::get('/inventions/{invention}', [InventionController::class, 'detail'])->name('invention_detail');
