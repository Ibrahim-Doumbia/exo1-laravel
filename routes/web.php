<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SalleController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/salles', [SalleController::class, 'index'])->name('salles.index');
Route::get('/salles/create', [SalleController::class, 'create'])->name('salles.create');
Route::post('/salles', [SalleController::class, 'store'])->name('salles.store');
Route::get('/salles/{id}', [SalleController::class, 'show'])->name('salles.show');
Route::get('/salles/edit/{id}', [SalleController::class, 'edit'])->name('salles.edit');