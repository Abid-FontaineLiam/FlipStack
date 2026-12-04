# 09 — Checklist de conformité

À parcourir **avant** de considérer une fonctionnalité ou le projet comme terminé.

## Contraintes du sujet

- [ ] Inscription fonctionnelle (`GET`/`POST /register`), mot de passe haché, e-mail unique.
- [ ] Connexion (`Auth::attempt`) et déconnexion (`POST /logout`) fonctionnelles.
- [ ] Au moins une fonctionnalité **invisible** pour un visiteur (`@if (Auth::check())` / `@can`).
- [ ] La même fonctionnalité **inaccessible** par URL directe pour un visiteur (redirection
      `/login` ou 403).
- [ ] CRUD complet (7 actions + 4 vues `index/show/create/edit`) sur **au moins une** entité.
- [ ] Toutes les tables créées par migrations ; `php artisan migrate:fresh --seed` passe sans
      erreur sur MySQL.
- [ ] Au moins 3 modèles (ici : `User` + 4 modèles métier : Deck, Card, Tag, Review).
- [ ] Base MySQL uniquement (`DB_CONNECTION=mysql`).

## Respect du cours

- [ ] Aucune notion de la section C de [02-perimetre-autorise.md](02-perimetre-autorise.md).
- [ ] Chaque notion hors cours utilisée figure dans le registre B avec sa justification.
- [ ] Routes déclarées une à une, conformes à la convention CRUD ; `/x/create` avant `/x/{x}`.
- [ ] Contrôleurs dans `app/Http/Controllers`, méthodes `index/show/create/store/edit/update/destroy`.
- [ ] Modèles dans `app/Models`, `$fillable` à jour, relations typées (`HasMany`, `BelongsTo`,
      `BelongsToMany`).
- [ ] Vues `.blade.php` dans des dossiers au pluriel, toutes basées sur `<x-layout>`.
- [ ] Affichage uniquement via `{{ }}`.
- [ ] Factories (`HasFactory`) + seeders appelés depuis `DatabaseSeeder` dans le bon ordre.

## Sécurité

- [ ] `@csrf` dans **tous** les formulaires POST/PATCH/PUT/DELETE.
- [ ] `@method('PATCH')` / `@method('DELETE')` pour les formulaires de modification/suppression.
- [ ] `$request->validate()` en tête de chaque `store`/`update` ; seules les données validées
      sont écrites.
- [ ] `user_id` toujours fixé via `Auth::id()`, jamais lu depuis le formulaire.
- [ ] `Gate::authorize()` dans `edit`, `update`, `destroy` des ressources appartenant à un
      utilisateur ; `@can` pour masquer les boutons correspondants.
- [ ] `session()->regenerate()` après connexion ; `invalidate()` + `regenerateToken()` à la
      déconnexion.

## Qualité / démo

- [ ] Erreurs de validation affichées à côté des champs ; saisie conservée avec `old()`.
- [ ] Navigation du layout différente selon l'état connecté.
- [ ] Compte de démonstration seedé (`test@example.com` / `password`).
- [ ] Parcours de démo de [01-cahier-des-charges.md](01-cahier-des-charges.md) testé de bout en
      bout dans le navigateur (`http://localhost:8000`).
- [ ] Vérifications ponctuelles faites dans `php artisan tinker` (relations, données seedées).
- [ ] `php artisan route:list` relu : aucune route oubliée ni en double.
