# 10 — Sujet fonctionnel : FlipStack, application de flash cards

> Spécification de référence pour le code métier. Elle sert aussi de base au PDF (1 page
> minimum) à déposer sur Moodle **avant le 09/12/2026**.
> Seul le nom des membres du trinôme reste à compléter ; tout le reste est arrêté.

## 1. Présentation

- **Nom du site** : FlipStack
- **Équipe (trinôme)** : À COMPLÉTER
- **Sujet** : application web de création et de révision de **flash cards**, dans l'esprit
  d'Anki. Chaque carte a une **question au recto**, une **réponse au verso** (la carte se
  retourne d'un clic). Comme dans Anki, **chaque utilisateur note la difficulté** de chaque carte
  pendant la révision (`facile`, `moyen`, `difficile`) : une carte jugée difficile **revient plus
  tôt** dans le paquet, une carte facile plus tard.
- **Utilité** : permettre aux étudiants de créer leurs propres paquets de révision, de les
  classer par thème et de réviser aussi les paquets partagés par les autres.

## 2. Modèles et relations (User + 4 modèles métier)

| Modèle | Table | Attributs (type migration) | Relations |
|--------|-------|----------------------------|-----------|
| `User` | `users` | name, email, password (existants) | `decks(): HasMany`, `reviews(): HasMany` |
| `Deck` (paquet) | `decks` | `id`, `foreignIdFor(User::class)` (cascade), `title` string(100), `description` text nullable, `timestamps` | `user(): BelongsTo`, `cards(): HasMany`, `tags(): BelongsToMany` |
| `Card` (carte) | `cards` | `id`, `foreignIdFor(Deck::class)` (cascade), `question` text, `answer` text, `timestamps` | `deck(): BelongsTo`, `reviews(): HasMany` |
| `Tag` (thème) | `tags` | `id`, `name` string(50) unique, `timestamps` | `decks(): BelongsToMany` |
| `Review` (note de révision) | `reviews` | `id`, `foreignIdFor(User::class)` (cascade), `foreignIdFor(Card::class)` (cascade), `rating` string(10), `reviewed_turn` unsignedInteger, `due_turn` unsignedInteger, `timestamps` | `user(): BelongsTo`, `card(): BelongsTo` |
| *(pivot)* | `deck_tag` | `id`, `foreignIdFor(Deck::class)` (cascade), `foreignIdFor(Tag::class)` (cascade) | — |

- `rating` prend exactement l'une des valeurs **`facile`**, **`moyen`**, **`difficile`**
  (règle `in:facile,moyen,difficile`). Elle est fixée **par l'utilisateur qui révise**, pas par
  l'auteur : une seule ligne `reviews` par couple (utilisateur, carte), mise à jour à chaque note.
- Ordre des migrations : `decks` → `cards` → `tags` → `deck_tag` → `reviews`
  (`php artisan make:model Deck -m`, `make:model Card -m`, `make:model Tag -m`,
  `make:migration create_deck_tag_table`, `make:model Review -m`).
- `$fillable` : Deck `['title', 'description', 'user_id']`, Card
  `['question', 'answer', 'deck_id']`, Tag `['name']`, Review
  `['user_id', 'card_id', 'rating', 'reviewed_turn', 'due_turn']`.
- Supprimer un paquet supprime ses cartes et ses liens de thèmes (cascade en base).

```
User 1───* Deck 1───* Card
 1          *           1
 │          │ (deck_tag)│
 *          *           *
Review     Tag        Review   (Review = User × Card)
```

## 3. Fonctionnalités et droits d'accès

| Fonctionnalité | Visiteur | Connecté | Propriétaire du paquet |
|----------------|:--------:|:--------:|:----------------------:|
| Accueil (présentation + 6 paquets) | ✅ | ✅ | ✅ |
| Liste de tous les paquets, avec leurs thèmes et leur nombre de cartes | ✅ | ✅ | ✅ |
| Liste des paquets d'un thème | ✅ | ✅ | ✅ |
| Voir un paquet et **retourner ses cartes** | ✅ | ✅ | ✅ |
| **Mode révision** (une carte à la fois) et **noter** sa difficulté | ❌ → `/login` | ✅ | ✅ |
| Inscription / connexion | ✅ | — | — |
| Déconnexion | — | ✅ | ✅ |
| Tableau de bord « Mes paquets » | ❌ → `/login` | ✅ | ✅ |
| Créer un paquet | ❌ → `/login` | ✅ | ✅ |
| Modifier / supprimer un paquet | ❌ (403) | ❌ (403) | ✅ |
| Ajouter / modifier / supprimer une carte d'un paquet | ❌ (403) | ❌ (403) | ✅ |

- Visibilité (F3) : les liens « Mes paquets » et « Nouveau paquet » n'apparaissent que si
  `Auth::check()`. Les boutons « Modifier », « Supprimer » et « Ajouter une carte »
  n'apparaissent que via `@can`.
- Accès (F4) : `Auth::check()` + `redirect('/login')` pour le tableau de bord, la création de
  paquet et la révision ; `Gate::authorize()` pour tout le reste.
- La révision n'a pas besoin de Gate : tout paquet est public et une note est **toujours**
  enregistrée pour `Auth::id()` (jamais lue depuis le formulaire).
- Les thèmes (`Tag`) ne sont **pas** éditables dans l'interface. Ils sont créés par le seeder
  et choisis par cases à cocher dans le formulaire de paquet.

### Gates (`AppServiceProvider::boot()`)

```php
Gate::define('update-deck', function (User $user, Deck $deck) {
    return $user->id === $deck->user_id;
});

Gate::define('delete-deck', function (User $user, Deck $deck) {
    return $user->id === $deck->user_id;
});

// ajouter / modifier / supprimer une carte = être propriétaire de son paquet
Gate::define('manage-card', function (User $user, Card $card) {
    return $user->id === $card->deck->user_id;
});
```

Pour l'ajout d'une carte, la carte n'existe pas encore : on vérifie `update-deck` sur le paquet.

## 4. Routes (`routes/web.php`)

Déclarées une à une, dans cet ordre (les URI `/create` **avant** les URI à paramètre).

| Verbe | URI | Contrôleur@méthode | Accès |
|-------|-----|--------------------|-------|
| GET | `/` | `HomeController@index` | Public |
| GET | `/register` | `AuthController@showRegister` | Visiteur |
| POST | `/register` | `AuthController@register` | Visiteur |
| GET | `/login` | `AuthController@showLogin` | Visiteur |
| POST | `/login` | `AuthController@authenticate` | Visiteur |
| POST | `/logout` | `AuthController@logout` | Connecté |
| GET | `/dashboard` | `DashboardController@index` | Connecté |
| GET | `/decks` | `DeckController@index` | Public |
| GET | `/decks/create` | `DeckController@create` | Connecté |
| POST | `/decks` | `DeckController@store` | Connecté |
| GET | `/decks/{deck}` | `DeckController@show` | Public |
| GET | `/decks/{deck}/edit` | `DeckController@edit` | Gate `update-deck` |
| PATCH | `/decks/{deck}` | `DeckController@update` | Gate `update-deck` |
| DELETE | `/decks/{deck}` | `DeckController@destroy` | Gate `delete-deck` |
| GET | `/decks/{deck}/cards/create` | `CardController@create` | Gate `update-deck` |
| POST | `/decks/{deck}/cards` | `CardController@store` | Gate `update-deck` |
| GET | `/cards/{card}/edit` | `CardController@edit` | Gate `manage-card` |
| PATCH | `/cards/{card}` | `CardController@update` | Gate `manage-card` |
| DELETE | `/cards/{card}` | `CardController@destroy` | Gate `manage-card` |
| GET | `/tags/{tag}` | `TagController@show` | Public |
| GET | `/decks/{deck}/review` | `ReviewController@create` | Connecté |
| POST | `/cards/{card}/reviews` | `ReviewController@store` | Connecté |

- **CRUD complet (F5)** : `Deck` (7 actions). Les cartes ont aussi leur CRUD : la liste et le
  détail des cartes sont affichés dans `decks/show`, d'où l'absence de `cards.index` et de
  `cards.show`.
- `redirect()->intended('/dashboard')` après la connexion, `redirect('/dashboard')` après
  l'inscription.
- Après une action sur une carte : `redirect('/decks/'.$card->deck_id)`.
- Après une note : `redirect('/decks/'.$card->deck_id.'/review')` (carte suivante).

### Algorithme de reprise (style Anki, compté en cartes et non en jours)

Pour un utilisateur et un paquet, le **tour courant** vaut `1 + max(reviewed_turn)` de ses notes
sur les cartes du paquet (1 s'il n'a encore rien noté). Noter une carte au tour `t` enregistre
`reviewed_turn = t` et `due_turn = t + écart` :

| Note | Écart | Effet |
|------|:-----:|-------|
| `difficile` | 2 | la carte revient après ~2 autres cartes |
| `moyen` | 5 | revient après ~5 cartes |
| `facile` | 10 | revient après ~10 cartes |

Choix de la carte suivante (`ReviewController@create`) :
1. une carte **due** (`due_turn <= tour courant`), celle de plus petit `due_turn` ;
2. sinon une carte **jamais notée** (dans l'ordre du paquet) ;
3. sinon la carte de plus petit `due_turn` (on avance dans le temps).

Tout est calculé avec `where()`, `first()`, `create()`, `save()` et des boucles `foreach` (cours).

## 5. Vues (`resources/views`)

| Vue | Contenu |
|-----|---------|
| `components/layout.blade.php` | Navigation : Accueil, Paquets ; si connecté : Mes paquets, Nouveau paquet, nom de l'utilisateur, bouton Déconnexion ; sinon : Connexion, Inscription |
| `home.blade.php` | Présentation du site + 6 paquets : `Deck::take(6)->get()` (méthode `take` du cours) |
| `auth/register.blade.php`, `auth/login.blade.php` | Formulaires d'authentification |
| `dashboard.blade.php` | `Auth::user()->decks`, avec liens modifier/supprimer |
| `decks/index.blade.php` | Tous les paquets : titre, auteur, thèmes, `count($deck->cards)` cartes |
| `decks/show.blade.php` | Infos du paquet + **grille de cartes retournables** + boutons propriétaire |
| `decks/create.blade.php`, `decks/edit.blade.php` | Titre, description, cases à cocher des thèmes |
| `cards/create.blade.php`, `cards/edit.blade.php` | Question, réponse |
| `reviews/create.blade.php` | **Mode révision** : une seule carte retournable, puis 3 boutons de notation (visibles une fois la carte retournée), compteurs (nouvelles / difficiles / moyennes / faciles) |
| `tags/show.blade.php` | Paquets du thème : `$tag->decks` |

### Carte retournable (CSS pur, sans JavaScript)

Un clic sur la carte coche une case cachée. Le sélecteur CSS `:checked` fait alors pivoter la
carte de 180° pour afficher le verso. Sous chaque carte de `decks/show`, on affiche **la note de
l'utilisateur connecté** (ou « pas encore notée ») ; le contrôleur passe à la vue un tableau
`$ratings` indexé par `card_id`.

```blade
@foreach ($deck->cards as $card)
    <div class="flashcard-wrapper">
        <label class="flashcard">
            <input type="checkbox" class="flashcard-toggle">
            <div class="flashcard-inner">
                <div class="flashcard-front">{{ $card->question }}</div>
                <div class="flashcard-back">{{ $card->answer }}</div>
            </div>
        </label>
        @if (isset($ratings[$card->id]))
            <p class="difficulty difficulty-{{ $ratings[$card->id] }}">
                Ma note : {{ $ratings[$card->id] }}
            </p>
        @endif

        @can('manage-card', $card)
            <a href="/cards/{{ $card->id }}/edit">Modifier</a>
            <form method="POST" action="/cards/{{ $card->id }}">
                @csrf
                @method('DELETE')
                <button type="submit">Supprimer</button>
            </form>
        @endcan
    </div>
@endforeach
```

`public/css/app.css` (extrait obligatoire) :

```css
.flashcard { display: block; width: 280px; height: 180px; perspective: 1000px; cursor: pointer; }
.flashcard-toggle { display: none; }
.flashcard-inner {
    position: relative; width: 100%; height: 100%;
    transition: transform 0.5s; transform-style: preserve-3d;
}
.flashcard-toggle:checked + .flashcard-inner { transform: rotateY(180deg); }
.flashcard-front, .flashcard-back {
    position: absolute; inset: 0; display: flex; align-items: center; justify-content: center;
    padding: 1rem; border-radius: 12px; backface-visibility: hidden;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15); text-align: center;
}
.flashcard-front { background: #ffffff; }
.flashcard-back { background: #eef4ff; transform: rotateY(180deg); }
.difficulty-facile { color: #1a7f37; }
.difficulty-moyen { color: #9a6700; }
.difficulty-difficile { color: #cf222e; }
```

Le libellé de la note est affiché tel quel (`facile`, `moyen`, `difficile`). Sa couleur vient de
la classe CSS `difficulty-<valeur>`.

En mode révision, la case à cocher est placée **avant** le `<label>` (lié par `for`) pour que le
sélecteur `#flip:checked ~ .rating` affiche les boutons de notation seulement après le retournement.

## 6. Validation

| Formulaire | Règles |
|-----------|--------|
| Paquet (`store`, `update`) | `'title' => 'required|max:100'`, `'description' => 'nullable|max:500'`, `'tags' => 'nullable|array'`, `'tags.*' => 'exists:tags,id'` |
| Carte (`store`, `update`) | `'question' => 'required|max:1000'`, `'answer' => 'required|max:1000'` |
| Note (`reviews.store`) | `'rating' => 'required|in:facile,moyen,difficile'` |
| Inscription / connexion | Voir [08-authentification-autorisation.md](08-authentification-autorisation.md) |

Thèmes cochés : `<input type="checkbox" name="tags[]" value="{{ $tag->id }}">`. Après
l'enregistrement du paquet : `$deck->tags()->sync($validated['tags'] ?? []);`.
En édition, cocher les thèmes déjà liés : `@if ($deck->tags->contains($tag)) checked @endif`.

## 7. Données de démonstration (seeders)

| Seeder | Contenu |
|--------|---------|
| `DatabaseSeeder` | Compte `test@example.com` / `password` (déjà présent), + `User::factory(5)->create()`, puis `$this->call([TagSeeder::class, DeckSeeder::class, CardSeeder::class])` |
| `TagSeeder` | Thèmes fixes : Langues, Histoire, Informatique, Mathématiques, Sciences, Géographie (`Tag::create([...])`) |
| `DeckSeeder` | 2 paquets par utilisateur (`Deck::factory(2)->create(['user_id' => $user->id])`), chacun lié à 1 ou 2 thèmes au hasard (`attach`) |
| `CardSeeder` | 8 cartes par paquet (`Card::factory(8)->create(['deck_id' => $deck->id])`) |

Factories : `DeckFactory` (`title` ← `fake()->words(3, true)`, `description` ←
`fake()->sentence()`) et `CardFactory` (`question` ← `fake()->sentence()` terminée par « ? »,
`answer` ← `fake()->sentence()`). Aucune note n'est seedée : les notes viennent de la révision.
Pour la démo, le paquet du compte de test peut contenir quelques cartes réalistes écrites à la
main (ex. « Capitale de l'Australie ? » / « Canberra »).

## 8. Hors périmètre (volontairement)

- Planification d'Anki **en jours** (dates de révision, facteur de facilité) : ici la reprise est
  comptée en nombre de cartes (§4), ce qui suffit pour une session de révision et reste
  explicable avec les notions du cours.
- Statistiques détaillées, import/export de paquets, images dans les cartes, paquets privés.
