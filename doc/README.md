# Documentation projet FlipStack — guide pour l'agent de génération de code

Ce dossier décrit **ce qui est attendu** pour le projet Laravel (ressource PHP, S5) et **les
connaissances autorisées** pour le réaliser. Il est rédigé à partir de deux sources :

- `doc/Projet Laravel.pdf` : le sujet officiel (contraintes et livrables) ;
- le cours `laravel_13.pdf` (50 diapositives, Laravel 13), résumé fidèlement ici.

> **Règle d'or** : tout code produit doit pouvoir être expliqué avec les notions du cours.
> Une notion hors cours n'est utilisée que si elle figure dans le registre des écarts
> justifiés ([02-perimetre-autorise.md](02-perimetre-autorise.md)) ou si elle est ajoutée à ce
> registre avec une justification.

## Ordre de lecture

| # | Fichier | Contenu |
|---|---------|---------|
| 1 | [01-cahier-des-charges.md](01-cahier-des-charges.md) | Contraintes du sujet, livrables, dates |
| 2 | [02-perimetre-autorise.md](02-perimetre-autorise.md) | Notions autorisées / interdites, registre des écarts justifiés |
| 3 | [03-environnement.md](03-environnement.md) | Docker, MySQL, `.env`, commandes Artisan |
| 4 | [04-routes-controleurs.md](04-routes-controleurs.md) | MVC, routes, conventions CRUD, contrôleurs |
| 5 | [05-vues-blade.md](05-vues-blade.md) | Vues, Blade, layout, directives |
| 6 | [06-base-de-donnees-eloquent.md](06-base-de-donnees-eloquent.md) | Migrations, modèles, Eloquent, relations, factories, seeders, Tinker |
| 7 | [07-formulaires-validation-csrf.md](07-formulaires-validation-csrf.md) | Formulaires, données de requête, CSRF, validation, erreurs |
| 8 | [08-authentification-autorisation.md](08-authentification-autorisation.md) | Inscription, connexion, déconnexion, accès restreint, Gates |
| 9 | [09-checklist-conformite.md](09-checklist-conformite.md) | Liste de vérification avant de considérer le travail terminé |
| 10 | [10-sujet.md](10-sujet.md) | **Sujet FlipStack** : modèles, droits, routes, vues, carte retournable, seeders |

## État actuel du dépôt (au 04/12/2026)

- Squelette Laravel 13 (`laravel/framework ^13.17`), **sans starter kit**, frontend Blade.
- Seuls fichiers applicatifs : `app/Models/User.php`, `app/Http/Controllers/Controller.php`,
  `app/Providers/AppServiceProvider.php`, `routes/web.php` (route `/` → `welcome`),
  les 3 migrations par défaut (`users`, `cache`, `jobs`), `UserFactory`, `DatabaseSeeder`.
- Environnement Docker : PHP 8.4-FPM + Nginx (port **8000**) + MySQL 8 (port hôte **13306**).
- Sujet fixé : application de flash cards (paquets, cartes recto/verso, thèmes, révision notée style Anki),
  spécifiée dans [10-sujet.md](10-sujet.md). Aucun code métier n'est encore écrit.

## Note sur Laravel Boost

`CLAUDE.md` / `AGENTS.md` demandent d'installer Laravel Boost (`laravel/boost`). C'est un
outil d'assistance pour agents, pas une fonctionnalité de l'application. Ses consignes
générées peuvent recommander des pratiques **hors cours** (Form Requests, Policies,
`Route::resource`, tests Pest, routes nommées…). **En cas de conflit, ce dossier `doc/`
prévaut** : le barème du projet impose de rester dans le cadre du cours.

## Exemples de code

Les exemples des fichiers 04 à 08 utilisent les entités du cours (`User`, `Post`, `Comment`,
`Tag`). Ils sont à **transposer** aux entités du sujet : `Post` → `Deck`, `Comment` → `Card`
(un paquet a plusieurs cartes), `Tag` → `Tag` (thèmes des paquets), Gate `update-post` →
`update-deck`. La spécification qui fait foi est [10-sujet.md](10-sujet.md).
