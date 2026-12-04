<x-layout>
    <x-slot:title>
        Nouveau paquet
    </x-slot>

    <div class="form-page">
        <h1>Nouveau paquet</h1>

        <form method="POST" action="/decks" class="form">
            @csrf

            <label for="title">Titre</label>
            <input type="text" name="title" id="title" value="{{ old('title') }}" maxlength="100" required>
            @error('title')
                <p class="error">{{ $message }}</p>
            @enderror

            <label for="description">Description (facultative)</label>
            <textarea name="description" id="description" rows="4">{{ old('description') }}</textarea>
            @error('description')
                <p class="error">{{ $message }}</p>
            @enderror

            <fieldset>
                <legend>Thèmes</legend>
                @foreach ($tags as $tag)
                    <label class="checkbox">
                        <input type="checkbox" name="tags[]" value="{{ $tag->id }}"
                            @if (in_array($tag->id, old('tags', []))) checked @endif>
                        {{ $tag->name }}
                    </label>
                @endforeach
            </fieldset>
            @error('tags')
                <p class="error">{{ $message }}</p>
            @enderror
            @error('tags.*')
                <p class="error">{{ $message }}</p>
            @enderror

            <button type="submit" class="btn">Créer le paquet</button>
        </form>
    </div>
</x-layout>
