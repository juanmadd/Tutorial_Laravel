<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HolaController;
use App\Http\Controllers\ArticuloController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [HolaController::class, 'welcome'])->name('welcome');

Route::get('/articulos', [ArticuloController::class, 'index'])->name('articulos');
Route::get('/articulos/nuevo', [ArticuloController::class, 'nuevo'])->name('insertar_articulo');
Route::post('/articulos', [ArticuloController::class, 'guardar'])->name('guardar_articulo');
Route::get('/articulos/{art}', [ArticuloController::class, 'mostrar_articulo'])->name('un_articulo');

Route::get('/hola/{nombre}', [HolaController::class, 'saludo']);
Route::get('/hola/{nombre}/{edad}', [HolaController::class, 'saludo2']);

Route::middleware(['auth:sanctum','verified'])->get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');
