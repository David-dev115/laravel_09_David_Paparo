<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PublicController;

Route::get('/', [PublicController::class , 'home'])->name('home');

Route::get( '/carica-articolo' , [PublicController::class , 'createArticle'] )->name('article.create');

Route::post(  '/carica-articolo' , [PublicController::class , 'addArticle'] )->name('article.create');

ROute::get('magazzino' , [PublicController::class , 'show_magazzino']    )->name('inventario');
