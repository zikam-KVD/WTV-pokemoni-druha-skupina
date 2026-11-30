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

    public function showPokemon(int $id): View
    {
        $pokemon = Pokemon::find($id); 
        
                                    //["pokemon" => $pokemon]
        return View("detailPokemona", compact("pokemon"));
    }
}
