<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VignetteController;
Route::get('/', function () {
    return view('welcome');
});
Route::get('/test', function () {
    return 'Ceci est une page de test.';
});
Route::get('/vignettess', function () {
    return view('vignettes'); 
});
