<x-layout>
    <x-slot:title>
        Nouvelle carte
    </x-slot>

    <div class="form-page">
        <h1>Nouvelle carte</h1>
        <p class="muted">Paquet : <a href="/decks/{{ $deck->id }}">{{ $deck->title }}</a></p>

        <form method="POST" action="/decks/{{ $deck->id }}/cards" class="form">
            @csrf

            <label for="question">Question (recto)</label>
            <textarea name="question" id="question" rows="3" required>{{ old('question') }}</textarea>
            @error('question')
                <p class="error">{{ $message }}</p>
            @enderror

            <label for="answer">Réponse (verso)</label>
            <textarea name="answer" id="answer" rows="3" required>{{ old('answer') }}</textarea>
            @error('answer')
                <p class="error">{{ $message }}</p>
            @enderror


            <button type="submit" class="btn">Ajouter la carte</button>
            <a href="/decks/{{ $deck->id }}" class="btn btn-ghost">Annuler</a>
        </form>
    </div>
</x-layout>
