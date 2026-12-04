<x-layout>
    <x-slot:title>
        Thème {{ $tag->name }}
    </x-slot>

    <h1>Thème : {{ $tag->name }}</h1>

    <div class="deck-grid">
        @foreach ($tag->decks as $deck)
            <article class="deck-card">
                <h3><a href="/decks/{{ $deck->id }}">{{ $deck->title }}</a></h3>
                <p class="muted">par {{ $deck->user->name }} · {{ count($deck->cards) }} cartes</p>
                <p>{{ $deck->description }}</p>
            </article>
        @endforeach
    </div>

    @if (count($tag->decks) === 0)
        <p class="muted">Aucun paquet pour ce thème.</p>
    @endif
</x-layout>
