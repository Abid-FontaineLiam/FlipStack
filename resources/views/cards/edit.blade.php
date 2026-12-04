<x-layout>
    <x-slot:title>
        Modifier une carte
    </x-slot>

    <div class="form-page">
        <h1>Modifier la carte</h1>
        <p class="muted">Paquet : <a href="/decks/{{ $card->deck_id }}">{{ $card->deck->title }}</a></p>

        <form method="POST" action="/cards/{{ $card->id }}" class="form">
            @csrf
            @method('PATCH')

            <label for="question">Question (recto)</label>
            <textarea name="question" id="question" rows="3" required>{{ old('question', $card->question) }}</textarea>
            @error('question')
                <p class="error">{{ $message }}</p>
            @enderror

            <label for="answer">Réponse (verso)</label>
            <textarea name="answer" id="answer" rows="3" required>{{ old('answer', $card->answer) }}</textarea>
            @error('answer')
                <p class="error">{{ $message }}</p>
            @enderror


            <button type="submit" class="btn">Enregistrer</button>
            <a href="/decks/{{ $card->deck_id }}" class="btn btn-ghost">Annuler</a>
        </form>
    </div>
</x-layout>
