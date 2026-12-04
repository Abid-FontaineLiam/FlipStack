# 04 — MVC, routes et contrôleurs

## Flux MVC (cours)

```
Navigateur (URL) --requête HTTP--> Routing (routes/web.php) --> Contrôleur
                                                              |      ^
                                                              v      |
                                                            Modèle (Eloquent / MySQL)
                                                              |
                                               Contrôleur --> Vue Blade --réponse HTML--> Navigateur
```

- **Modèle** : `app/Models` — accès aux données.
- **Vue** : `resources/views` — présentation uniquement.
- **Contrôleur** : `app/Http/Controllers` — reçoit la requête, valide, appelle le modèle,
  renvoie une vue ou une redirection.

Règle : pas de logique de base de données dans les vues, pas de HTML dans les contrôleurs.

## Routes

Toutes les routes sont dans `routes/web.php` :

```php
Route::<methode>(<URI>, <action>);
```

Méthodes HTTP : `get`, `post`, `put`, `patch`, `delete`. Formes vues en cours :

```php
Route::get('/', function () { return view('home'); });
Route::view('/', 'home');

// paramètre brut
Route::get('/users/{id}', function ($id) {
    $user = User::find($id);
    return view('users.show', ['user' => $user]);
});

// liaison de modèle : {user} + paramètre typé User $user (404 automatique si absent)
Route::get('/users/{user}', function (User $user) {
    return view('users.show', ['user' => $user]);
});
```

**Dans le projet, les routes appellent des contrôleurs** (les closures sont réservées aux
pages statiques triviales).

## Convention CRUD obligatoire (cours)

Pour une ressource `posts` gérée par `PostController` :

| Verbe | URI | Méthode | Rôle |
|-------|-----|---------|------|
| GET | `/posts` | `index` | Liste |
| GET | `/posts/create` | `create` | Formulaire de création |
| POST | `/posts` | `store` | Enregistrer la création |
| GET | `/posts/{post}` | `show` | Détail |
| GET | `/posts/{post}/edit` | `edit` | Formulaire de modification |
| PATCH | `/posts/{post}` | `update` | Enregistrer la modification |
| DELETE | `/posts/{post}` | `destroy` | Supprimer |

> **Correction d'une coquille du cours** : la diapo « Handling requests in controllers » écrit
> `Route::post('/users/{user}', … 'store')`. La diapo « Routes naming convention » donne la
> bonne forme : `Route::post('/users', …)` (on ne connaît pas encore l'id lors d'une création).
> Utiliser **`POST /posts`**.

Déclaration (une ligne par route, **pas de `Route::resource`**) :

```php
<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/posts', [PostController::class, 'index']);
Route::get('/posts/create', [PostController::class, 'create']);
Route::post('/posts', [PostController::class, 'store']);
Route::get('/posts/{post}', [PostController::class, 'show']);
Route::get('/posts/{post}/edit', [PostController::class, 'edit']);
Route::patch('/posts/{post}', [PostController::class, 'update']);
Route::delete('/posts/{post}', [PostController::class, 'destroy']);
```

> **Ordre important** : `/posts/create` doit être déclarée **avant** `/posts/{post}`, sinon
> « create » est capturé comme identifiant et la liaison de modèle renvoie une 404.

Le nom du paramètre (`{post}`) doit être **identique** au nom de la variable typée dans la
méthode (`Post $post`) pour que la liaison de modèle fonctionne.

## Contrôleurs

Création : `php artisan make:controller PostController` (fichier dans `app/Http/Controllers`).

```php
<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(): View
    {
        return view('posts.index', ['posts' => Post::all()]);
    }

    public function show(Post $post): View
    {
        return view('posts.show', ['post' => $post]);
    }

    public function create(): View|RedirectResponse
    {
        if (! Auth::check()) {
            return redirect('/login');
        }

        return view('posts.create');
    }

    public function store(Request $request): RedirectResponse
    {
        if (! Auth::check()) {
            return redirect('/login');
        }

        $validated = $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
        ]);

        Post::create([
            'title' => $validated['title'],
            'content' => $validated['content'],
            'user_id' => Auth::id(),
        ]);

        return redirect('/posts');
    }

    public function edit(Post $post): View
    {
        Gate::authorize('update-post', $post);

        return view('posts.edit', ['post' => $post]);
    }

    public function update(Request $request, Post $post): RedirectResponse
    {
        Gate::authorize('update-post', $post);

        $validated = $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
        ]);

        $post->title = $validated['title'];
        $post->content = $validated['content'];
        $post->save();

        return redirect('/posts/'.$post->id);
    }

    public function destroy(Post $post): RedirectResponse
    {
        Gate::authorize('delete-post', $post);

        $post->delete();

        return redirect('/posts');
    }
}
```

Points clés :

- `Auth::id()` fixe le propriétaire côté serveur : **ne jamais** prendre `user_id` dans le
  formulaire (un utilisateur pourrait le falsifier).
- `Gate::authorize()` renvoie automatiquement **403** si refusé, et refuse toujours un visiteur
  non connecté (voir [08-authentification-autorisation.md](08-authentification-autorisation.md)).
- Type de retour `View` (`Illuminate\View\View`) ou `RedirectResponse`
  (`Illuminate\Http\RedirectResponse`), comme dans le cours.

## Conventions de nommage

| Élément | Convention | Exemple |
|---------|-----------|---------|
| Modèle | Singulier, PascalCase | `Post`, `FlashCard` |
| Table | Pluriel, snake_case | `posts`, `flash_cards` |
| Clé étrangère | `<modele_singulier>_id` | `user_id`, `post_id` |
| Table pivot | Deux modèles au singulier, ordre alphabétique | `post_tag` |
| Contrôleur | `<Modele>Controller` | `PostController` |
| URI | Pluriel, kebab-case | `/posts`, `/flash-cards` |
| Dossier de vues | Pluriel | `resources/views/posts/` |
| Vues CRUD | `index`, `show`, `create`, `edit` | `posts/edit.blade.php` → `view('posts.edit')` |
| Méthodes de contrôleur | `index`, `show`, `create`, `store`, `edit`, `update`, `destroy` | — |
