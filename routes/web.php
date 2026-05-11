<?php

use App\Http\Controllers\productos;
use Illuminate\Support\Facades\Route;

Route::get('/', [productos::class, "index"])->name("producto.index");
Route::get('/create', [productos::class, "create"])->name("producto.create");
Route::post('/store', [productos::class, "store"])->name("producto.store");
Route::get('/edit/{id}', [productos::class, "edit"])->name("producto.edit");
Route::put('/update/{id}', [productos::class, "update"])->name("producto.update");
Route::get('/show/{id}', [productos::class, "show"])->name("producto.show");
Route::delete('/destroy/{id}', [productos::class, "destroy"])->name("producto.destroy");