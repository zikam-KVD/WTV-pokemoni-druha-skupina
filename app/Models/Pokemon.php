<?php

namespace App\Models;

use App\Casts\ObrazekCast;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pokemon extends Model
{
    //s jakou tabulkou je propojen Model
    protected $table = "pokemons";

    //nutno vyplnit při zakládání
    protected $fillable = ['name'];

    /** VAZBY */
    public function previousPokemon(): HasOne
    {
        return $this->HasOne(Pokemon::class, "previous_id", "id");
    }

    public function nextPokemon(): HasOne
    {
        return $this->HasOne(Pokemon::class, "next_id", "id");
    }

    public function casts(): array
    {
        return [
            "obrazek" => ObrazekCast::class,
        ];
    }
}
