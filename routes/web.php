<?php

use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard');
});

Route::get('/contact_create', function () {
    return view('contact_create');
});
// Route::get('/contact_view', function () {
//     return view('contact_view');
// });
Route::get('/contact_view', [ContactController::class, 'show']);

Route::post('/contact_create', [ContactController::class, 'store']);
