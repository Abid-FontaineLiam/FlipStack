<x-layout>
    <x-slot:title>
        Accueil
    </x-slot>

    <section class="hero">
        <h1>Révisez à coups de cartes.</h1>
        <p>
            FlipStack permet de créer ses propres paquets de flash cards, de les classer par thème
            et de réviser ceux partagés par les autres. Une question au recto, la réponse au verso :
            un clic suffit pour retourner la carte.
        </p>
        <p>
            <a href="/decks" class="btn">Parcourir les paquets</a>
            @if (Auth::check())
                <a href="/decks/create" class="btn btn-ghost">Créer un paquet</a>
            @else
                <a href="/register" class="btn btn-ghost">Créer un compte</a>
            @endif
        </p>
    </section>

    <h2>Quelques paquets</h2>

    <div class="deck-grid">
        @foreach ($decks as $deck)
            <article class="deck-card">
                <h3><a href="/decks/{{ $deck->id }}">{{ $deck->title }}</a></h3>
                <p class="muted">par {{ $deck->user->name }} · {{ count($deck->cards) }} cartes</p>
                <p>{{ $deck->description }}</p>
            </article>
        @endforeach
    </div>

    @if (count($decks) === 0)
        <p class="muted">Aucun paquet pour le moment.</p>
    @endif
</x-layout>
