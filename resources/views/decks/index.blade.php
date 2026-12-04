<x-layout>
    <x-slot:title>
        Paquets
    </x-slot>

    <div class="page-head">
        <h1>Tous les paquets</h1>
        @if (Auth::check())
            <a href="/decks/create" class="btn">Nouveau paquet</a>
        @endif
    </div>

    <div class="deck-grid">
        @foreach ($decks as $deck)
            <article class="deck-card">
                <h3><a href="/decks/{{ $deck->id }}">{{ $deck->title }}</a></h3>
                <p class="muted">par {{ $deck->user->name }} · {{ count($deck->cards) }} cartes</p>
                <p>
                    @foreach ($deck->tags as $tag)
                        <a href="/tags/{{ $tag->id }}" class="tag">{{ $tag->name }}</a>
                    @endforeach
                </p>
            </article>
        @endforeach
    </div>

    @if (count($decks) === 0)
        <p class="muted">Aucun paquet pour le moment.</p>
    @endif
</x-layout>
