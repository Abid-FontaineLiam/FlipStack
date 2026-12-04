# 05 — Vues et Blade

## Principes (cours)

- Les vues séparent la logique applicative de la présentation ; elles sont dans
  `resources/views` et portent l'extension **`.blade.php`**.
- Création : `php artisan make:view posts.index` → `resources/views/posts/index.blade.php`.
- Passage de données : `view('posts.show', ['post' => $post])` ; dans la vue, `$post` est
  disponible.
- Une vue peut contenir HTML, texte, CSS, JS, PHP et des instructions Blade. Blade est compilé
  en PHP.

## Syntaxe Blade autorisée

| Besoin | Syntaxe |
|--------|---------|
| Afficher une valeur (échappée) | `{{ $user->name }}` |
| Condition | `@if (...) … @elseif (...) … @else … @endif` |
| Boucle for | `@for ($i = 0; $i < 10; $i++) … @endfor` |
| Boucle foreach | `@foreach ($posts as $post) … @endforeach` |
| Jeton CSRF | `@csrf` |
| Verbe HTTP simulé (écart justifié) | `@method('PATCH')`, `@method('DELETE')` |
| Erreurs de validation | `$errors->any()`, `$errors->all()`, `@error('champ') {{ $message }} @enderror` |
| Autorisation (Gate) | `@can('update-post', $post) … @endcan`, `@cannot(...) … @endcannot` |
| Utilisateur connecté | `@if (Auth::check()) … @endif`, `{{ Auth::user()->name }}` |

N'utiliser **que** `{{ }}` pour afficher des données (échappement automatique = protection XSS).

## Layout commun (composant, cours)

Le layout est **un composant Blade unique** réutilisé partout. Le contenu injecté arrive dans
`$slot` ; un contenu peut aussi être injecté dans une variable nommée (`$title`).

`resources/views/components/layout.blade.php` :

```blade
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'FlipStack' }}</title>
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
    <nav>
        <a href="/">Accueil</a>
        <a href="/posts">Posts</a>

        @if (Auth::check())
            <a href="/posts/create">Nouveau post</a>
            <span>Connecté : {{ Auth::user()->name }}</span>
            <form method="POST" action="/logout">
                @csrf
                <button type="submit">Déconnexion</button>
            </form>
        @else
            <a href="/login">Connexion</a>
            <a href="/register">Inscription</a>
        @endif
    </nav>

    <main>
        {{ $slot }}
    </main>
</body>
</html>
```

Utilisation, ex. `resources/views/posts/index.blade.php` :

```blade
<x-layout>
    <x-slot:title>
        Liste des posts
    </x-slot>

    <h1>Posts</h1>

    @foreach ($posts as $post)
        <article>
            <h2><a href="/posts/{{ $post->id }}">{{ $post->title }}</a></h2>
            <p>par {{ $post->user->name }}</p>

            @can('update-post', $post)
                <a href="/posts/{{ $post->id }}/edit">Modifier</a>
            @endcan
        </article>
    @endforeach

    @if (count($posts) === 0)
        <p>Aucun post pour le moment.</p>
    @endif
</x-layout>
```

Interdits côté vues : `@extends` / `@section` / `@yield`, composants à classe, `{!! !!}`,
`@vite`, frameworks JS. Voir [02-perimetre-autorise.md](02-perimetre-autorise.md).

## Liens et URLs

Les routes ne sont pas nommées (hors cours) : écrire les URLs **en dur**, comme dans le cours :

```blade
<a href="/posts/{{ $post->id }}/edit">Edit Post</a>
```

## Bouton de suppression

Un lien `<a>` ne peut pas envoyer de `DELETE` : utiliser un petit formulaire.

```blade
@can('delete-post', $post)
    <form method="POST" action="/posts/{{ $post->id }}">
        @csrf
        @method('DELETE')
        <button type="submit">Supprimer</button>
    </form>
@endcan
```

## Style

- Fichier statique `public/css/app.css`, inclus par `<link rel="stylesheet" href="/css/app.css">`
  dans le layout (aucune compilation requise, compatible avec l'image Docker sans Node).
- La page `welcome.blade.php` du squelette utilise `@vite` / Tailwind : la remplacer par une
  vue d'accueil propre au projet qui utilise `<x-layout>`.
