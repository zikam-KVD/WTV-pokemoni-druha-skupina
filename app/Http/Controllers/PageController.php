<?php

namespace App\Http\Controllers;

use App\Models\Pokemon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class PageController extends Controller
{
    /**
     * @return View
     */
    public function showIndex(): View
    {
        return view('welcome');
    }

    public function showPage(string $stringPage)
    {
        switch($stringPage){
            case 'video':
                $bladeName = "video";
                break;
            default:
                abort(404);    
        }

        return view($bladeName);
    }

    public function showPokemons(): View
    {
        $pokemons = Pokemon::all();
        //Pokemon::where()->get();

        return View("prehledPokemonu", ["pokemony" => $pokemons]);            
    }

    //Zobrazeni pokemonu adminovi
    public function showPokemonsToAdmin(): View
    {
        $pokemony = Pokemon::all();

        return View("admin/prehledPokemonu", compact("pokemony"));               
    }

    public function showDetailPokemonToAdmin(int $id): View
    {
        $pokemon = Pokemon::where('id', $id)->first();  
        
        if(null == $pokemon) {
            abort(404);
        }

        return View('admin.detailPokemona', compact("pokemon"));
    }

    public function showPokemon(int $id): View
    {
        $pokemon = Pokemon::find($id); 
        
                                    //["pokemon" => $pokemon]
        return View("detailPokemona", compact("pokemon"));
    }
}
