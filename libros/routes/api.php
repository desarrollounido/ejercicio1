<?php 

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LibroController;
use App\Http\Controllers\AutorController;
use App\Http\Requests\AutorRequest;


Route::apiResource('libros', LibroController::class);
Route::apiResource('autores', AutorController::class);