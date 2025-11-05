<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmpleadosController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('empleados')->group(function () {
    Route::get('/', [EmpleadosController::class, 'index']);
    Route::post('/', [EmpleadosController::class, 'store']);
});
