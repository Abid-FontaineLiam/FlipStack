<x-layout>
    <x-slot:title>
        Modifier « {{ $deck->title }} »
    </x-slot>

    <div class="form-page">
        <h1>Modifier le paquet</h1>

        <form method="POST" action="/decks/{{ $deck->id }}" class="form">
            @csrf
            @method('PATCH')

            <label for="title">Titre</label>
            <input type="text" name="title" id="title" value="{{ old('title', $deck->title) }}" maxlength="100" required>
            @error('title')
                <p class="error">{{ $message }}</p>
            @enderror

            <label for="description">Description (facultative)</label>
            <textarea name="description" id="description" rows="4">{{ old('description', $deck->description) }}</textarea>
            @error('description')
                <p class="error">{{ $message }}</p>
            @enderror

            <fieldset>
                <legend>Thèmes</legend>
                @foreach ($tags as $tag)
                    <label class="checkbox">
                        <input type="checkbox" name="tags[]" value="{{ $tag->id }}"
                            @if ($deck->tags->contains($tag)) checked @endif>
                        {{ $tag->name }}
                    </label>
                @endforeach
            </fieldset>
            @error('tags.*')
                <p class="error">{{ $message }}</p>
            @enderror

            <button type="submit" class="btn">Enregistrer</button>
            <a href="/decks/{{ $deck->id }}" class="btn btn-ghost">Annuler</a>
        </form>
    </div>
</x-layout>
