# 03 — Environnement, configuration et commandes

## Ce que dit le cours

- Prérequis : **PHP, Composer, Node.js** ; installation : `composer global require laravel/installer`.
- Création : `laravel new nom_projet`, **sans starter kit**, frontend **Blade**.
- Lancement local : `composer run dev`, puis `http://127.0.0.1:8000/`.
- Base : SQLite par défaut, **mais en cours seule MySQL est utilisée**, configurée dans `.env` :

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=[port_number]
DB_DATABASE=[database_name]
DB_USERNAME=[user_name]
DB_PASSWORD=[user_password]
```

## Ce qui est en place dans ce dépôt (Docker)

Le projet est déjà créé et tourne sous Docker (`docker-compose.yml`) :

| Service | Image | Rôle | Accès depuis l'hôte |
|---------|-------|------|---------------------|
| `app` | `Dockerfile` (php:8.4-fpm + `pdo_mysql`, Composer) | Exécute Laravel / Artisan | — |
| `web` | `nginx:alpine` (`nginx.conf`, racine `public/`) | Serveur HTTP | **http://localhost:8000** |
| `db` | `mysql:8` (base `laravel`) | SGBD MySQL | `127.0.0.1:13306` |

Le `.env` pointe donc sur `DB_HOST=db` et `DB_PORT=3306` (adresse **interne** au réseau
Docker) au lieu de `127.0.0.1` du cours. C'est la même configuration `DB_*` du cours, seule la
valeur de l'hôte change. **Ne pas modifier ces valeurs**, ni committer de secrets.

> L'image `app` ne contient **pas Node.js** : pas de `npm run build` / `@vite` dans le
> conteneur. Le style passe par un fichier CSS statique (voir
> [05-vues-blade.md](05-vues-blade.md)).

## Commandes usuelles

Toutes les commandes Artisan s'exécutent **dans le conteneur `app`** :

```bash
docker compose up -d --build
```

```bash
docker compose exec app composer install
```

```bash
docker compose exec app php artisan key:generate
```

```bash
docker compose exec app php artisan migrate:fresh --seed
```

Équivalences Artisan du cours (préfixer par `docker compose exec app`) :

| Besoin | Commande |
|--------|----------|
| Lister les commandes / aide | `php artisan list` / `php artisan help make:model` |
| Modèle + migration | `php artisan make:model Post -m` |
| Contrôleur | `php artisan make:controller PostController` |
| Vue | `php artisan make:view posts.index` |
| Migration seule (ex. table pivot) | `php artisan make:migration create_post_tag_table` |
| Factory | `php artisan make:factory PostFactory` |
| Seeder | `php artisan make:seeder PostSeeder` |
| Exécuter les migrations | `php artisan migrate` |
| Annuler toutes les migrations | `php artisan migrate:reset` |
| Annuler puis rejouer | `php artisan migrate:refresh` |
| Reconstruire toute la base + données | `php artisan migrate:fresh --seed` |
| Un seul seeder | `php artisan db:seed --class=UserSeeder` |
| Console interactive | `php artisan tinker` |

## Points d'attention

- `SESSION_DRIVER=database` et `CACHE_STORE=database` : les tables `sessions` et `cache`
  viennent des migrations par défaut → **lancer les migrations avant d'ouvrir le site**, sinon
  erreur « table sessions doesn't exist ».
- Les fichiers générés par `php artisan` dans le conteneur peuvent appartenir à `root` ; en cas
  d'erreur d'écriture sur `storage/` ou `bootstrap/cache/`, corriger les droits de ces deux
  dossiers.
- Ne pas supprimer les 3 migrations par défaut (`users`, `cache`, `jobs`) : la session et le
  cache en dépendent.
