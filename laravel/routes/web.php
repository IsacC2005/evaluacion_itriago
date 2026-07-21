<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\VehicleController;
use Illuminate\Support\Facades\Route;

Route::get('login', [AuthController::class, 'showLogin'])->name('login');
Route::post('login', [AuthController::class, 'login']);
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/', fn () => redirect()->route('vehicles.index'));

    Route::get('vehiculos/exportar', [VehicleController::class, 'exportPdf'])->name('vehicles.pdf');
    Route::resource('vehiculos', VehicleController::class)
        ->parameters(['vehiculos' => 'vehicle'])
        ->names('vehicles')
        ->except(['show']);

    Route::resource('categorias', CategoryController::class)
        ->parameters(['categorias' => 'category'])
        ->names('categories')
        ->except(['show']);
});
