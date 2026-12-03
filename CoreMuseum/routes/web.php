<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::view('/contact', 'contact')->name('view_contact');
Route::view('/mentions', 'mentions')->name('view_mentions');
Route::view('/confidentialite', '')->name('view_confidential');

Route::view('/invention', 'invention.exemple');
Route::view('/defi', 'defis')->name('view_defis');
