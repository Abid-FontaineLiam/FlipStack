<x-layout>
    <x-slot:title>
        {{ $deck->title }}
    </x-slot>

    <div class="page-head">
        <div>
            <h1>{{ $deck->title }}</h1>
            <p class="muted">par {{ $deck->user->name }} · {{ count($deck->cards) }} cartes</p>
        </div>

        <div class="actions">
            @if (Auth::check() && count($deck->cards) > 0)
                <a href="/decks/{{ $deck->id }}/review" class="btn">Réviser</a>
            @endif
            @can('update-deck', $deck)
                <a href="/decks/{{ $deck->id }}/cards/create" class="btn btn-ghost">Ajouter une carte</a>
                <a href="/decks/{{ $deck->id }}/edit" class="btn btn-ghost">Modifier</a>
            @endcan
            @can('delete-deck', $deck)
                <form method="POST" action="/decks/{{ $deck->id }}" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Supprimer</button>
                </form>
            @endcan
        </div>
    </div>

    @if ($deck->description)
        <p>{{ $deck->description }}</p>
    @endif

    <p>
        @foreach ($deck->tags as $tag)
            <a href="/tags/{{ $tag->id }}" class="tag">{{ $tag->name }}</a>
        @endforeach
    </p>

    <p class="hint">
        Cliquez sur une carte pour la retourner.
        @if (Auth::check())
            Pour noter vos cartes et faire revenir les plus difficiles, lancez le mode révision.
        @else
            <a href="/login">Connectez-vous</a> pour réviser ce paquet et noter vos cartes.
        @endif
    </p>

    <div class="flashcard-grid">
        @foreach ($deck->cards as $card)
            <div class="flashcard-wrapper">
                <label class="flashcard">
                    <input type="checkbox" class="flashcard-toggle">
                    <div class="flashcard-inner">
                        <div class="flashcard-front">{{ $card->question }}</div>
                        <div class="flashcard-back">{{ $card->answer }}</div>
                    </div>
                </label>
                @if (isset($ratings[$card->id]))
                    <p class="difficulty difficulty-{{ $ratings[$card->id] }}">
                        Ma note : {{ $ratings[$card->id] }}
                    </p>
                @elseif (Auth::check())
                    <p class="difficulty muted">Pas encore notée</p>
                @endif

                @can('manage-card', $card)
                    <div class="actions">
                        <a href="/cards/{{ $card->id }}/edit" class="btn btn-small btn-ghost">Modifier</a>
                        <form method="POST" action="/cards/{{ $card->id }}" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-small btn-danger">Supprimer</button>
                        </form>
                    </div>
                @endcan
            </div>
        @endforeach
    </div>

    @if (count($deck->cards) === 0)
        <p class="muted">Ce paquet ne contient encore aucune carte.</p>
    @endif
</x-layout>
