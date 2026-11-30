<x-guest-layout>
    <div class="pokemons-wrapper">
        <div class="grid">
            @if($pokemony->count() === 0)
                <p>Sorry, nemám pokémony.</p>
            @else
                @foreach($pokemony as $pokemon)
                    <a href="{{ route('ukaz-pokemona', [$pokemon->id]) }}">
                        <div>
                            <strong>{{ $pokemon->name }}</strong>
                            <img src="img/{{ $pokemon->id }}.jpg" alt="{{ $pokemon->name }}">    
                        </div>
                    </a>
                @endforeach
            @endif
        </div>
    </div>    
</x-guest-layout>