<?php

use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ProducteController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmpleatController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hola', function () {
    return 'Hola, MarioTousVelarde_PixelStock!';
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/empleats', [EmpleatController::class, 'index'])->name('empleats.index');

Route::get('/empleats/departament/{departament}', [EmpleatController::class, 'perDepartament'])
    ->name('empleats.departament');


//--------------------AUTH:middleware----------------------

Route::middleware('auth')->group(function () {

//Productes

Route::get('/productes', [ProducteController::class, 'index'])->name('productes.index');

Route::get('/productes/plataforma/{plataforma}', [ProducteController::class, 'perPlataforma'])
    ->name('productes.plataforma');

//Categories S02 - catàleg nivell 2 prova git

Route::get('/categories', [CategoriaController::class, 'index'])->name('categories.index');

    Route::get('/productes/categoria/{categoria}', [ProducteController::class, 'perCategoria'])
        ->name('productes.categoria');

});
//------------------FI-------ATHUN-------------------------------------
