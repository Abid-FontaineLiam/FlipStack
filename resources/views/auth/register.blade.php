<x-layout>
    <x-slot:title>
        Inscription
    </x-slot>

    <div class="form-page">
        <h1>Inscription</h1>

        <form method="POST" action="/register" class="form">
            @csrf

            <label for="name">Nom</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" required>
            @error('name')
                <p class="error">{{ $message }}</p>
            @enderror

            <label for="email">E-mail</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" required>
            @error('email')
                <p class="error">{{ $message }}</p>
            @enderror

            <label for="password">Mot de passe (8 caractères minimum)</label>
            <input type="password" name="password" id="password" required>
            @error('password')
                <p class="error">{{ $message }}</p>
            @enderror

            <label for="password_confirmation">Confirmer le mot de passe</label>
            <input type="password" name="password_confirmation" id="password_confirmation" required>

            <button type="submit" class="btn">Créer mon compte</button>
        </form>

        <p class="muted">Déjà inscrit ? <a href="/login">Se connecter</a></p>
    </div>
</x-layout>
