<x-guest-layout>
    <div class="pokemons-wrapper">
        <div class="pokemon-detail">
            <div class="pokemon-detail--inner">
                <p>Zobrazuji detail pokémona: {{ $pokemon->name }}</p>
                <img src="{{ $pokemon->obrazek }}" alt="{{ $pokemon->name }}">
                @if($pokemon->previousPokemon !== null)
                <p>Předchozí stupeň:
                    <a href="{{ route('ukaz-pokemona', [$pokemon->previousPokemon->id]) }}">
                        {{ $pokemon->previousPokemon->name }}
                    </a>
                </p>
                @endif
                @if($pokemon->nextPokemon !== null)
                <p>Následující stupeň:
                    <a href="{{ route('ukaz-pokemona', [$pokemon->nextPokemon->id]) }}">
                        {{ $pokemon->nextPokemon->name }}
                    </a>
                </p>
                @endif
            </div>
        </div>
    </div>
</x-guest-layout>