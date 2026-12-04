# 07 — Formulaires, données de requête, CSRF et validation

## 1. Formulaire HTML (cours)

```blade
<form method="POST" action="/users">
    @csrf
    <label for="name">Name</label>
    <input type="text" name="name" id="name" placeholder="Jean" value="{{ old('name') }}"><br/>

    <label for="email">Email</label>
    <input type="email" name="email" id="email" placeholder="jean@gmail.com" value="{{ old('email') }}"><br/>

    <label for="password">Password</label>
    <input type="password" name="password" id="password"><br/>

    <button type="button">Cancel</button>
    <button type="submit">Save</button>
</form>
```

- L'attribut `name` de chaque champ est la clé lue côté serveur.
- `old('champ')` (écart justifié) ré-affiche la saisie après une erreur ; **jamais** pour un
  mot de passe.

## 2. Récupérer les données

Cours : fonction `request('champ')` ; dans un contrôleur on préfère l'objet `Request` injecté
et le tableau retourné par `validate()` :

```php
User::create([
    'name' => request('name'),
    'email' => request('email'),
    'password' => Hash::make(request('password')),
]);

return redirect('/users');
```

Rappels :

- Les attributs utilisés dans `create()` doivent être dans le `$fillable` du modèle.
- Les mots de passe sont **toujours hachés** (`Hash::make`). Le modèle `User` de Laravel 13 a
  aussi le cast `'password' => 'hashed'`, qui ne re-hache pas une valeur déjà hachée : les deux
  approches cohabitent sans risque.

## 3. Protection CSRF (cours)

- CSRF : un site malveillant pourrait soumettre un formulaire vers une route POST de
  l'application au nom d'un utilisateur connecté.
- Laravel génère un jeton par session et le middleware CSRF le vérifie.
- **Tout formulaire POST, PUT, PATCH ou DELETE contient `@csrf`** (équivalent de
  `<input type="hidden" name="_token" value="{{ csrf_token() }}">`). Sans lui : erreur **419**.

## 4. Formulaires de modification et suppression (écart justifié `@method`)

```blade
<form method="POST" action="/posts/{{ $post->id }}">
    @csrf
    @method('PATCH')

    <label for="title">Titre</label>
    <input type="text" name="title" id="title" value="{{ old('title', $post->title) }}">
    @error('title')
        <p class="error">{{ $message }}</p>
    @enderror

    <label for="content">Contenu</label>
    <textarea name="content" id="content">{{ old('content', $post->content) }}</textarea>
    @error('content')
        <p class="error">{{ $message }}</p>
    @enderror

    <button type="submit">Enregistrer</button>
</form>
```

## 5. Validation (cours)

- **Le contrôleur valide toujours les données avant de les utiliser.**
- `$request->validate([...])` : si les règles passent, le code continue ; sinon une
  `ValidationException` est levée et Laravel **redirige automatiquement vers le formulaire**
  avec les erreurs et l'ancienne saisie.

```php
$validated = $request->validate([
    'name' => 'required|max:20',
    'email' => 'required|email|unique:users',
    'password' => 'required|min:8|confirmed',
]);
```

Règles prédéfinies les plus utiles (référence officielle : https://laravel.com/docs/13.x/validation#available-validation-rules) :

| Règle | Effet |
|-------|-------|
| `required` | Champ obligatoire |
| `nullable` | Champ facultatif (peut être vide) |
| `string`, `integer`, `numeric`, `boolean`, `date` | Type attendu |
| `min:n` / `max:n` | Longueur (chaîne) ou valeur (nombre) min/max |
| `email` | Format e-mail |
| `unique:table` / `unique:table,colonne` | Valeur absente de la table |
| `exists:table,colonne` | Valeur présente dans la table (clé étrangère d'un `<select>`) |
| `confirmed` | Exige un champ `<champ>_confirmation` identique |
| `in:a,b,c` | Valeur parmi une liste |

En modification, ignorer la ligne courante pour `unique` :
`'email' => 'required|email|unique:users,email,'.$user->id`.

Utiliser **uniquement** `$validated` (et non `$request->all()`) pour écrire en base.

## 6. Afficher les erreurs (cours)

Liste globale :

```blade
@if ($errors->any())
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif
```

Ou par champ :

```blade
@error('email')
    {{ $message }}
@enderror
```

Messages en français : passer `APP_LOCALE=fr` n'a d'effet que si les fichiers de traduction
`lang/fr` existent ; à défaut, garder les messages anglais par défaut (pas de package de
traduction à installer).
