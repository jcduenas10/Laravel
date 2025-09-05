<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\CrudController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/usuarios',[CrudController::class,'vistaIndex'])->name('usuarios.index');
Route::get('/usuarios/create',[CrudController::class,'create'])->name('usuarios.create');
Route::post('/usuarios',[CrudController::class,'storeWeb'])->name('usuarios.store');
Route::get('/usuarios/{codigo}/edit',[CrudController::class,'edit'])->name('usuarios.edit');
Route::put('/usuarios/{codigo}',[CrudController::class,'updateWeb'])->name('usuarios.update');
Route::delete('/usuarios/{codigo}',[CrudController::class,'destroyWeb'])->name('usuarios.destroy');


use App\Http\Controllers\ProductoController;
use App\Http\Controllers\VentaController;

Route::get('/menu', fn() => view('menu'))->name('menu');

// Productos
Route::get('/productos', [ProductoController::class, 'index'])->name('productos.index');
Route::get('/productos/create', [ProductoController::class, 'create'])->name('productos.create');
Route::post('/productos', [ProductoController::class, 'store'])->name('productos.store');
Route::get('/productos/{producto}/edit', [ProductoController::class, 'edit'])->name('productos.edit');
Route::put('/productos/{producto}', [ProductoController::class, 'update'])->name('productos.update');
Route::delete('/productos/{producto}', [ProductoController::class, 'destroy'])->name('productos.destroy');

// Ventas
Route::get('/ventas', [VentaController::class, 'index'])->name('ventas.index');
Route::get('/ventas/create', [VentaController::class, 'create'])->name('ventas.create');
Route::post('/ventas', [VentaController::class, 'store'])->name('ventas.store');

Route::get('/', fn() => redirect()->route('menu'));
