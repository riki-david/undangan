<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', function () {
    return redirect('admin');
});


Route::get('/invitations/{invitation}/print', [PrintController::class, 'show'])
    ->middleware('auth')->name('invitations.print');
