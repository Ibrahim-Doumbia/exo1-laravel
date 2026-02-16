<?php
use App\Http\Controllers\DepartementController;

Route::get('/departements', [DepartementController::class, 'index']);
Route::post('/departements', [DepartementController::class, 'store']);
Route::get('/departements/{id}', [DepartementController::class, 'show']);
Route::put('/departements/{id}', [DepartementController::class, 'update']);
Route::delete('/departements/{id}', [DepartementController::class, 'destroy']);
