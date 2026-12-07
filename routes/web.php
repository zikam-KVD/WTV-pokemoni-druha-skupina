<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, "showIndex"])->name('index');

Route::get('/page/{stringPage}', [PageController::class, "showPage"])->name('zobraz-video');

Route::get(
    "/pokemons", 
    [PageController::class, "showPokemons"]
)->name("ukaz-pokemony");

Route::get(
    "/pokemon/{id}", 
    [PageController::class, "showPokemon"]
)->name("ukaz-pokemona");
 

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    //prehled pokemonu v "tabulce"
    Route::get('/admin/pokemons', [PageController::class, 'showPokemonsToAdmin'])->name('admin.pokemoni');
    //detail pokemona pro editaci
    Route::get('/admin/pokemon/{id}', [PageController::class, 'showDetailPokemonToAdmin'])->name('detail-pokemona');

});
