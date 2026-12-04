<x-layout>
    <x-slot:title>
        Révision — {{ $deck->title }}
    </x-slot>

    <div class="review">
        <div class="review-head">
            <a href="/decks/{{ $deck->id }}" class="muted">← {{ $deck->title }}</a>
            <div class="review-counts">
                <span class="count">Nouvelles : {{ $counts['nouvelles'] }}</span>
                <span class="count difficulty-difficile">Difficiles : {{ $counts['difficile'] }}</span>
                <span class="count difficulty-moyen">Moyennes : {{ $counts['moyen'] }}</span>
                <span class="count difficulty-facile">Faciles : {{ $counts['facile'] }}</span>
            </div>
        </div>

        {{-- la case est avant le label pour piloter la carte ET les boutons via « ~ » --}}
        <input type="checkbox" id="flip" class="flashcard-toggle">

        <label for="flip" class="flashcard flashcard-large">
            <div class="flashcard-inner">
                <div class="flashcard-front">{{ $card->question }}</div>
                <div class="flashcard-back">{{ $card->answer }}</div>
            </div>
        </label>

        <p class="review-status">
            @if ($review)
                Dernière note :
                <span class="difficulty difficulty-{{ $review->rating }}">{{ $review->rating }}</span>
            @else
                Nouvelle carte
            @endif
        </p>

        <p class="rating-hint">Cliquez sur la carte pour voir la réponse, puis notez-la.</p>

        <form method="POST" action="/cards/{{ $card->id }}/reviews" class="rating">
            @csrf
            <button type="submit" name="rating" value="difficile" class="rate rate-difficile">
                Difficile
                <small>revient dans ~{{ $gaps['difficile'] }} cartes</small>
            </button>
            <button type="submit" name="rating" value="moyen" class="rate rate-moyen">
                Moyen
                <small>revient dans ~{{ $gaps['moyen'] }} cartes</small>
            </button>
            <button type="submit" name="rating" value="facile" class="rate rate-facile">
                Facile
                <small>revient dans ~{{ $gaps['facile'] }} cartes</small>
            </button>
        </form>

        @error('rating')
            <p class="error">{{ $message }}</p>
        @enderror
    </div>
</x-layout>
