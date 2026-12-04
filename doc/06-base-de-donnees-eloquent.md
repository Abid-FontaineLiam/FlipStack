# 06 — Base de données : migrations, modèles, Eloquent, relations, factories, seeders

SGBD imposé : **MySQL** (voir [03-environnement.md](03-environnement.md)). Toute table est
créée **par une migration**.

## 1. Migrations

Les migrations sont le « contrôle de version » du schéma. Une classe de migration a deux
méthodes :

- `up()` : ajoute tables, colonnes, index ;
- `down()` : annule exactement ce que fait `up()`.

Création : `php artisan make:model Post -m` (modèle + migration) ou
`php artisan make:migration create_post_tag_table` (migration seule, ex. table pivot).

```php
<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(User::class)->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('content');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
```

- Clé étrangère (cours) : `$table->foreignIdFor(\App\Models\ModelName::class)->constrained()->cascadeOnDelete();`
  → crée `user_id` + contrainte vers `users.id` + suppression en cascade.
- Types de colonnes courants (documentation officielle) : `string`, `text`, `integer`,
  `unsignedInteger`, `boolean`, `date`, `dateTime`, `decimal`, `timestamps()` ; modificateurs
  `->unique()`, `->nullable()`, `->default(...)`.
- **Ordre** : une table référencée doit être créée avant celle qui la référence. L'ordre
  d'exécution suit l'horodatage du nom de fichier : générer les migrations dans l'ordre des
  dépendances.
- Ne jamais modifier une migration déjà partagée dans une base de production ; ici (projet
  étudiant), modifier puis `migrate:fresh --seed` est acceptable.

Table pivot pour une relation `belongsToMany` (écart justifié, cf. 02) :

```php
Schema::create('post_tag', function (Blueprint $table) {
    $table->id();
    $table->foreignIdFor(Post::class)->constrained()->cascadeOnDelete();
    $table->foreignIdFor(Tag::class)->constrained()->cascadeOnDelete();
});
// down() : Schema::dropIfExists('post_tag');
```

Commandes : `migrate`, `migrate:reset`, `migrate:refresh`, `migrate:fresh --seed`.

## 2. Modèles Eloquent

- Eloquent est un **ORM** : une ligne de table ↔ un objet PHP ; il masque le SQL.
- Chaque table a un modèle ; `User` ↔ `users` par convention.
- Modèles dans `app/Models`, créés par `php artisan make:model Post` (`-m` pour la migration).

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Post extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'content', 'user_id'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }
}
```

Propriétés à ne définir **que si la convention n'est pas respectée** (cours) :

```php
protected $table = 'tableName';          // nom de table non conventionnel
protected $primaryKey = 'primaryKeyName'; // clé primaire différente de id
public $incrementing = false;             // clé non auto-incrémentée ou non numérique
protected $keyType = 'string';            // clé primaire non entière
```

**Mass assignment** : tout attribut passé à `create([...])` ou `update([...])` doit figurer dans
`$fillable`, sinon il est ignoré. Le modèle `User` fourni par Laravel 13 utilise l'attribut PHP
`#[Fillable(['name', 'email', 'password'])]`, équivalent moderne de `$fillable` : **le laisser
tel quel** ; pour les nouveaux modèles, utiliser `protected $fillable = [...]` comme dans le
cours.

## 3. Méthodes Eloquent (cours)

| Opération | Code |
|-----------|------|
| Toutes les lignes | `Post::all()` |
| Par clé primaire | `Post::find(5)` |
| Filtrer + limiter | `Post::where('colonne', 'valeur')->take(10)->get()` |
| Premier résultat | `->first()` |
| Insérer | `Post::create(['colonne' => 'valeur', ...])` |
| Mettre à jour en masse | `Post::where('colonne', 'valeur')->update(['colonne' => 'valeur'])` |
| Modifier une ligne | `$p = Post::find(1); $p->title = 'x'; $p->save();` |
| Supprimer | `Post::where('colonne', 'valeur')->delete()` (ou `$post->delete()`, écart justifié) |

Référence : https://laravel.com/docs/13.x/eloquent

## 4. Relations (cours)

| Relation | Côté « un » / propriétaire | Côté inverse | Accès |
|----------|---------------------------|--------------|-------|
| Un-à-plusieurs | `hasMany(Comment::class)` dans `Post` | `belongsTo(Post::class)` dans `Comment` | `$post->comments`, `$comment->post->title` |
| Plusieurs-à-plusieurs | `belongsToMany(Tag::class)` dans `Post` | `belongsToMany(Post::class)` dans `Tag` | `$post->tags`, `$tag->posts` |

- Une relation se déclare comme **méthode** du modèle, avec son type de retour
  (`HasMany`, `BelongsTo`, `BelongsToMany` de `Illuminate\Database\Eloquent\Relations`).
- On l'utilise comme **propriété** (`$post->comments`) pour obtenir le résultat.
- Ajouter dans `User` les relations inverses utiles (ex. `posts(): HasMany`).
- Alimenter une `belongsToMany` (écart justifié) : `$post->tags()->attach($tagId)`,
  `->detach($tagId)`, `->sync($tableauIds)` (idéal pour un formulaire à cases à cocher).

## 5. Tinker (vérification rapide)

`php artisan tinker` ouvre une console REPL sur l'application :

```php
App\Models\User::create(['name' => 'jean', 'email' => 'jean@gmail.com', 'password' => 'toto']);
App\Models\Post::find(1)->comments->first();
App\Models\Comment::find(1)->post->title;
App\Models\Tag::find(1)->posts;
```

## 6. Factories

- Génèrent rapidement des données pour un modèle ; stockées dans `database/factories`.
- Création : `php artisan make:factory PostFactory`.
- Le modèle doit utiliser le trait **`HasFactory`**.
- Utilisation : `Post::factory(5)->make()` (sans enregistrer) / `->create()` (enregistre) ;
  états : `User::factory(5)->unverified()->make()`.

```php
<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PostFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(),
            'content' => fake()->paragraphs(3, true),
            // user_id fourni par le seeder (voir ci-dessous)
        ];
    }
}
```

Un état personnalisé se définit comme dans `UserFactory::unverified()` :
`return $this->state(fn (array $attributes) => ['champ' => valeur]);`

## 7. Seeders

- Remplissent les tables ; stockés dans `database/seeders`.
- `DatabaseSeeder` est le point d'entrée ; il appelle les autres seeders **dans l'ordre des
  dépendances** via `$this->call([...])`.
- Création : `php artisan make:seeder PostSeeder` ; exécution d'un seul :
  `php artisan db:seed --class=PostSeeder` ; tout reconstruire : `php artisan migrate:fresh --seed`.

```php
// database/seeders/DatabaseSeeder.php
public function run(): void
{
    // compte de démonstration connu (mot de passe : "password", via UserFactory)
    User::factory()->create([
        'name' => 'Test User',
        'email' => 'test@example.com',
    ]);

    User::factory(10)->create();

    $this->call([
        TagSeeder::class,
        PostSeeder::class,
        CommentSeeder::class,
    ]);
}

// database/seeders/PostSeeder.php
public function run(): void
{
    foreach (User::all() as $user) {
        Post::factory(3)->create(['user_id' => $user->id]);
    }
}
```

> Le `DatabaseSeeder` du squelette crée déjà `test@example.com` (mot de passe `password`) :
> le conserver, il sert de compte de démonstration.
