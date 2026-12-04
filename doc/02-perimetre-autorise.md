# 02 — Périmètre autorisé : notions du cours, écarts justifiés, interdits

Contrainte T3 du sujet : *« Ne pas utiliser des notions non vues en cours (sauf si c'est
justifiable) »*. Ce fichier est la **référence** pour décider si un élément de code est
acceptable.

## A. Notions vues en cours (utilisation libre)

| Domaine | Notions exactes du cours |
|---------|--------------------------|
| Architecture | MVC + POO ; flux Navigateur → Routing → Contrôleur ↔ Modèle → Vue → réponse HTML |
| Projet | `laravel new`, **sans starter kit**, frontend **Blade** ; structure `routes/web.php`, `resources/views`, `app/Models`, `app/Http/Controllers` |
| Artisan | `list`, `help`, `make:model` (option `-m`), `make:controller`, `make:view`, `make:migration`, `make:factory`, `make:seeder`, `migrate`, `migrate:reset`, `migrate:refresh`, `migrate:fresh --seed`, `db:seed --class=…`, `tinker` |
| Routes | `Route::get/post/put/patch/delete(URI, action)`, `Route::view()`, paramètres `{id}`, **liaison de modèle** `{user}` + `User $user`, action closure ou `[XController::class, 'methode']`, convention d'URI CRUD |
| Contrôleurs | Classe `extends Controller`, méthodes `index/show/create/store/edit/update/destroy`, type de retour `View` / `RedirectResponse` |
| Vues / Blade | `view('dossier.vue', [...])`, extension `.blade.php`, `{{ }}`, `@if/@endif`, `@for/@endfor`, `@foreach/@endforeach`, PHP brut autorisé dans les vues, layout en **composant** `resources/views/components/layout.blade.php`, `<x-layout>`, `{{ $slot }}`, slot nommé `<x-slot:title>` |
| Base de données | MySQL via `.env` (`DB_*`), migrations `up()`/`down()`, `Schema::create`, `Blueprint` (`id`, `string`, `unique`…), `Schema::dropIfExists`, `foreignIdFor(...)->constrained()->cascadeOnDelete()` |
| Eloquent | Modèle ↔ table (`User` ↔ `users`), `$table`, `$primaryKey`, `$incrementing`, `$keyType`, `$fillable`, `all()`, `find()`, `where()->take()->get()`, `create([...])`, `where()->update([...])`, modification d'attribut + `save()`, `where()->delete()`, `first()` |
| Relations | `hasMany` / `belongsTo` (types `HasMany`, `BelongsTo`), `belongsToMany` (type `BelongsToMany`), accès `$post->comments`, `$comment->post->title`, `$post->tags` |
| Données de test | Factories (`HasFactory`, `definition()`, `fake()`, états via `state()`), `Model::factory(n)->create()/make()`, seeders, `DatabaseSeeder` + `$this->call([...])` |
| Formulaires | `<form method="POST" action="...">`, `request('champ')`, `Hash::make()`, `redirect('/url')` |
| Sécurité | CSRF : `@csrf` dans tout formulaire POST/PUT/PATCH/DELETE |
| Validation | `$request->validate([...])` dans le contrôleur, règles prédéfinies (`required`, `max:`, `min:`, `unique:table`, `email`… cf. doc officielle des règles), `ValidationException` automatique, `$errors->any()`, `$errors->all()`, `@error('champ') … {{ $message }} @enderror` |
| Authentification | Implémentation manuelle : `Auth::attempt($credentials)`, `$request->session()->regenerate()`, `redirect()->intended('...')`, `back()->withErrors([...])->onlyInput('email')`, `Auth::user()`, `Auth::id()`, `Auth::check()` |
| Autorisation | **Gates** : `Gate::define()` dans `AppServiceProvider::boot()`, `Gate::authorize()` (403 automatique), `Gate::forUser($user)->allows()/denies()`, directives `@can` / `@cannot` / `@endcan` |

## B. Registre des écarts justifiés (autorisés, à défendre à l'oral)

Ces éléments ne sont pas dans les diapositives mais sont **indispensables** pour satisfaire
le sujet avec les notions du cours. Chacun est minimal et relève d'un mécanisme déjà vu.

| Écart | Pourquoi c'est nécessaire | Justification à donner |
|-------|---------------------------|------------------------|
| `@method('PATCH')` / `@method('DELETE')` dans les formulaires | Le cours impose `Route::patch` et `Route::delete` (convention CRUD), or un `<form>` HTML ne sait envoyer que GET/POST | Le cours mentionne les formulaires « PUT, PATCH, DELETE » (diapo CSRF) ; `@method` est le moyen Laravel de les émettre |
| `Auth::logout()`, `$request->session()->invalidate()`, `$request->session()->regenerateToken()` | La déconnexion est indispensable à une démo d'inscription/connexion | Symétrique de `Auth::attempt` + `session()->regenerate()` vus en cours |
| `old('champ')` dans les champs de formulaire | Ré-afficher la saisie après une erreur de validation | Le cours utilise `->onlyInput('email')`, qui sert précisément à alimenter `old()` |
| Règle de validation `confirmed` (+ champ `password_confirmation`) | Confirmer le mot de passe à l'inscription | Règle prédéfinie de la liste de règles référencée par le cours |
| Règles `array` et `champ.*` (ex. `'tags.*' => 'exists:tags,id'`) | Valider la liste des thèmes cochés (`name="tags[]"`) | Règles prédéfinies ; nécessaires pour alimenter la relation `belongsToMany` du cours |
| Règle `exists:table,id` | Valider une clé étrangère choisie dans un `<select>` | Règle prédéfinie |
| Table pivot (`post_tag`) + `attach()` / `detach()` / `sync()` | Rendre `belongsToMany` (vu en cours) réellement utilisable | Sans pivot ni ces méthodes, la relation `belongsToMany` du cours ne peut pas être alimentée |
| `$post->delete()` sur une instance | Variante directe de `Post::where('id', $id)->delete()` | Même opération Eloquent, plus lisible |
| CSS simple dans `public/css/app.css` lié par `<link href="/css/app.css">`, y compris l'effet de retournement des cartes (case à cocher cachée + `:checked` + `rotateY`) | Mise en forme et recto/verso des flash cards sans JavaScript | Le cours précise qu'une vue « peut contenir HTML, CSS, JS » ; pas de build front nécessaire |

**Option à décider par l'équipe (non activée par défaut)** :

| Écart | Usage | Justification |
|-------|-------|---------------|
| `->middleware('auth')` sur des routes/groupes + nom de route `->name('login')` sur `GET /login` | Protéger de nombreuses routes d'un coup au lieu de répéter `Auth::check()` | Évite d'oublier une vérification ; le middleware `auth` redirige vers la route nommée `login`, **qui doit donc exister** |

Par défaut, la doc applique l'approche **100 % cours** : `Auth::check()` + redirection dans le
contrôleur, et `Gate::authorize()` pour les droits sur une ressource (voir
[08-authentification-autorisation.md](08-authentification-autorisation.md)).

> Tout nouvel écart doit être **ajouté à ce tableau** avec sa justification avant d'être codé.

## C. Interdit (hors cours, non justifiable pour ce projet)

| Interdit | Utiliser à la place |
|----------|---------------------|
| Starter kits (Breeze, Jetstream), **Fortify**, Sanctum, Socialite | Authentification manuelle du cours |
| React, Vue, Inertia, Livewire, Alpine, SPA, appels AJAX/`fetch` | Vues Blade rendues côté serveur |
| `Route::resource()`, `Route::controller()`, `Route::apiResource()` | Déclarer les 7 routes CRUD une par une (diapo « Handling requests in controllers ») |
| Contrôleurs `--resource` générés | `php artisan make:controller XController` puis méthodes écrites à la main (noms CRUD standards) |
| Routes nommées + helper `route()` (hors option middleware ci-dessus) | URLs écrites en dur : `href="/posts/{{ $post->id }}/edit"`, `redirect('/posts')` |
| Form Requests (`make:request`) | `$request->validate([...])` dans le contrôleur |
| **Policies** (`make:policy`) | **Gates** dans `AppServiceProvider::boot()` |
| Query Builder `DB::table()`, `DB::select()`, SQL brut | Eloquent |
| Création de tables à la main (phpMyAdmin, SQL) | Migrations |
| SQLite ou autre SGBD | MySQL |
| Composants Blade à classe, `@extends`/`@section`/`@yield`, `@include` en cascade | Composant layout anonyme `<x-layout>` + `$slot` |
| `{!! !!}` (affichage non échappé) | `{{ }}` (échappement automatique, protège du XSS) |
| Pagination, upload de fichiers / `Storage`, mails, files d'attente, événements, observers, API JSON, cache applicatif | Hors périmètre ; si un besoin apparaît, l'ajouter d'abord au registre B avec justification |
| Packages Composer/npm supplémentaires | Rien n'est à installer pour l'application (Boost = outil d'agent, cf. README) |
| Tailwind/Vite (`@vite`) dans les vues de l'application | CSS statique dans `public/css/` (l'image Docker ne contient pas Node) |

## D. Cas ambigus — règle de décision

1. La notion apparaît-elle dans le tableau A ? → autorisée.
2. Sinon, figure-t-elle dans le registre B ? → autorisée, avec la justification indiquée.
3. Sinon, peut-on obtenir le même résultat avec les notions de A ? → le faire avec A.
4. Sinon → l'ajouter au registre B avec une justification **avant** de coder, ou y renoncer.
