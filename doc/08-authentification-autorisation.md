# 08 — Authentification et autorisation

Le projet est créé **sans starter kit** : l'authentification est écrite **à la main**, avec la
façade `Auth` comme dans le cours. Fortify / Breeze / Jetstream sont interdits.

- **Authentification** = savoir *qui* est connecté (inscription, connexion, déconnexion).
- **Autorisation** = savoir si *cet utilisateur* a le droit de faire *cette action* sur *cette
  ressource* (Gates).

## 1. Routes d'authentification

```php
use App\Http\Controllers\AuthController;

Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'authenticate']);
Route::post('/logout', [AuthController::class, 'logout']);
```

La déconnexion est en **POST** (avec `@csrf`) : un simple lien GET pourrait être déclenché par
un site tiers.

## 2. Contrôleur d'authentification

```php
<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showRegister(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect('/');
        }

        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        // connexion immédiate avec les identifiants saisis (méthode du cours)
        Auth::attempt([
            'email' => $validated['email'],
            'password' => $validated['password'],
        ]);
        $request->session()->regenerate();

        return redirect('/');
    }

    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect('/');
        }

        return view('auth.login');
    }

    // repris du cours (« Manual authentication »)
    public function authenticate(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->intended('/');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    // écart justifié : symétrique de la connexion
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
```

Pourquoi `session()->regenerate()` : changer l'identifiant de session à la connexion empêche la
**fixation de session**.

Vues attendues : `resources/views/auth/register.blade.php` (champs `name`, `email`, `password`,
`password_confirmation`) et `resources/views/auth/login.blade.php` (champs `email`, `password`),
toutes deux dans `<x-layout>`, avec `@csrf` et affichage des erreurs.

## 3. Utilisateur connecté (cours)

```php
$user = Auth::user();   // l'utilisateur connecté (ou null)
$id = Auth::id();       // son id (ou null)
if (Auth::check()) {    // est-il connecté ?
    // ...
}
```

## 4. Restreindre l'accès aux non-connectés (contraintes F3 + F4)

**Approche par défaut (100 % cours)** — dans chaque méthode de contrôleur réservée aux membres :

```php
if (! Auth::check()) {
    return redirect('/login');
}
```

**Masquer** les éléments dans les vues :

```blade
@if (Auth::check())
    <a href="/posts/create">Nouveau post</a>
@endif
```

> Les deux sont nécessaires : masquer le lien (F3) **et** bloquer l'URL côté serveur (F4).

**Option (écart justifié à activer explicitement, cf. 02)** : regrouper les routes protégées.

```php
Route::get('/login', [AuthController::class, 'showLogin'])->name('login'); // requis par 'auth'

Route::middleware('auth')->group(function () {
    Route::get('/posts/create', [PostController::class, 'create']);
    Route::post('/posts', [PostController::class, 'store']);
    // ...
});
```

Ne pas mélanger les deux approches sans raison : choisir l'une et l'appliquer partout.

## 5. Autorisation avec les Gates (cours)

Un utilisateur connecté n'a pas forcément le droit de modifier/supprimer **toutes** les
données. Laravel propose Gates et Policies ; **seuls les Gates sont détaillés en cours → les
utiliser exclusivement**.

- Un Gate est une closure qui reçoit **toujours l'utilisateur en premier argument**, puis
  éventuellement la ressource.
- Les Gates se définissent dans `boot()` de `App\Providers\AppServiceProvider` avec la façade
  `Gate`.

```php
<?php

namespace App\Providers;

use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::define('update-post', function (User $user, Post $post) {
            return $user->id === $post->user_id;
        });

        Gate::define('delete-post', function (User $user, Post $post) {
            return $user->id === $post->user_id;
        });
    }
}
```

Utilisation (cours) :

| Où | Code | Effet si refusé |
|----|------|-----------------|
| Contrôleur | `Gate::authorize('update-post', $post);` | Abandon automatique en **403** |
| Contrôleur | `if (Gate::forUser($user)->allows('update-post', $post)) { … }` | À gérer soi-même |
| Contrôleur | `if (Gate::forUser($user)->denies('update-post', $post)) { … }` | À gérer soi-même |
| Vue | `@can('update-post', $post) … @endcan` / `@cannot(...) … @endcannot` | Bloc non affiché |

Un visiteur **non connecté** est toujours refusé par un Gate dont le premier paramètre est
typé `User` : `Gate::authorize()` suffit donc aussi à protéger `edit`/`update`/`destroy` contre
les invités.

Attention aux types lors de la comparaison stricte `===` : `user_id` doit être casté en entier
(c'est le cas avec MySQL + `foreignIdFor`). En cas de doute :
`return $user->id === (int) $post->user_id;`.

## 6. Matrice d'accès type (à adapter au sujet)

| Action | Visiteur | Connecté | Propriétaire |
|--------|----------|----------|--------------|
| `index`, `show` | ✅ (ou ❌ selon le sujet) | ✅ | ✅ |
| `create`, `store` | ❌ → `/login` | ✅ | ✅ |
| `edit`, `update`, `destroy` | ❌ (403) | ❌ (403) | ✅ |
