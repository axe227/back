<?php
use App\Http\Controllers\AuthController;

use App\Http\Controllers\CreatUser;

use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClientController; 
use App\Http\Controllers\VignetteController;

Route::post('/admin/login', [AuthController::class,'login']);

Route::post('/admin/createUser', [CreatUser::class,'store']);

Route::post('/clients', [ClientController::class, 'store']);

Route::get('/clients', [ClientController::class, 'index']);


Route::middleware('auth:sanctum')->group(function(){
    Route::post('/admin/logout', [AuthController::class,'logout']);
    Route::get('/admin/profile', [AuthController::class,'profile']);
    Route::get('/admin/stats', [AdminController::class,'stats']);

    // CRUD admin pour vignettes (protégé)
Route::apiResource('admin/vignettes', VignetteController::class);

});
Route::get('/vignettes', [VignetteController::class, 'index']);
Route::get('/vignettes/{immatriculation}', [VignetteController::class, 'searchByImmatriculation']);
Route::post('/vignettes', [VignetteController::class, 'store']);
Route::put('/vignettes/{id}', [VignetteController::class, 'update']);
Route::delete('/vignettes/{id}', [VignetteController::class, 'destroy']);


