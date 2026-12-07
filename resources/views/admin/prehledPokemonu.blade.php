<x-app-layout>
    <div class="pokemons-wrapper">
        @if($pokemony->count() === 0)
            <p>Sorry, nemám pokémony.</p>
        @else
            @foreach($pokemony as $pokemon)
                <div class="flex justify-between">
                    <div>{{ $pokemon->name }}</div>
                    <div>
                        <a href="{{ route('detail-pokemona', [$pokemon->id]) }}">
                            UPRAV
                        </a>
                    </div>
                </div>
            @endforeach
        @endif
    </div>
</x-app-layout>