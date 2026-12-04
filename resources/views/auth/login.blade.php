<x-layout>
    <x-slot:title>
        Connexion
    </x-slot>

    <div class="form-page">
        <h1>Connexion</h1>

        <form method="POST" action="/login" class="form">
            @csrf

            <label for="email">E-mail</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" required>
            @error('email')
                <p class="error">{{ $message }}</p>
            @enderror

            <label for="password">Mot de passe</label>
            <input type="password" name="password" id="password" required>
            @error('password')
                <p class="error">{{ $message }}</p>
            @enderror

            <button type="submit" class="btn">Se connecter</button>
        </form>

        <p class="muted">Pas encore de compte ? <a href="/register">S'inscrire</a></p>
    </div>
</x-layout>
