# 01 — Cahier des charges (source : `Projet Laravel.pdf`)

## Contexte

- Projet réalisé en **trinôme**.
- Implémenter un **site web** dont le sujet est **libre** (« un sujet qui vous intéresse et qui
  peut être utile »).
- Le backend est développé avec **Laravel** et doit respecter le cahier des charges du sujet
  choisi (contenu du site et fonctionnalités).

## Contraintes fonctionnelles (obligatoires)

| ID | Contrainte | Traduction technique attendue |
|----|-----------|-------------------------------|
| F1 | Il faut pouvoir **s'inscrire** | Page `GET /register` + traitement `POST /register` (création d'un `User`, mot de passe haché) |
| F2 | Il faut pouvoir **se connecter** | Page `GET /login` + `POST /login` via `Auth::attempt()` ; déconnexion `POST /logout` |
| F3 | Certaines fonctionnalités **ne doivent pas être visibles** si non connecté | Dans les vues : `@if (Auth::check())`, `@can` / `@cannot` |
| F4 | Certaines fonctionnalités **ne doivent pas être accessibles** si non connecté | Dans les contrôleurs : vérification `Auth::check()` + redirection, et/ou `Gate::authorize()` (403) |
| F5 | Pages de **CRUD d'au moins une entité** | Les 7 actions `index`, `show`, `create`, `store`, `edit`, `update`, `destroy` avec leurs vues |
| F6 | Tables créées **par des migrations** | Aucune table créée à la main ni par SQL brut ; `php artisan migrate:fresh --seed` doit reconstruire toute la base |
| F7 | **Au moins 3 modèles** | Recommandé : `User` + **au moins 3 modèles métier**, pour qu'aucune lecture du critère ne pose problème |

> F3 **et** F4 sont tous deux nécessaires : cacher un bouton ne suffit pas, l'URL doit aussi
> être protégée côté serveur (un utilisateur peut taper l'URL à la main).

## Contraintes techniques (obligatoires)

| ID | Contrainte | Conséquence |
|----|-----------|-------------|
| T1 | Framework **Laravel** | Laravel 13 (déjà installé) |
| T2 | SGBD **MySQL** | `DB_CONNECTION=mysql` ; ne jamais basculer sur SQLite (le fichier `database/database.sqlite` du squelette est ignoré) |
| T3 | **Ne pas utiliser de notions non vues en cours**, sauf si c'est justifiable | Voir [02-perimetre-autorise.md](02-perimetre-autorise.md). Chaque écart doit être consigné et défendable à l'oral |

## Recommandations pour maximiser la note (déduites des contraintes)

- Montrer **plusieurs relations Eloquent** : au moins une `hasMany`/`belongsTo` et, si le sujet
  s'y prête, une `belongsToMany` (toutes deux au cours).
- Utiliser **factories + seeders** pour arriver à la démo avec une base remplie
  (`migrate:fresh --seed`).
- Utiliser un **Gate** pour qu'un utilisateur ne puisse modifier/supprimer que **ses propres**
  données (exemple direct du cours : `update-post`).
- **Valider** toutes les données entrantes et **afficher les erreurs** dans les formulaires.
- Un **layout Blade** commun (`<x-layout>`) avec une navigation qui change selon l'état connecté.

## Livrables et calendrier

| Livrable | Échéance | Remarque |
|----------|----------|----------|
| Sujet choisi + description des fonctionnalités (**minimum 1 page, PDF**) déposé sur Moodle | **avant le 09/12/2026** | Peut être rédigé à partir de [10-sujet.md](10-sujet.md) |
| Présentation orale de **10 minutes** devant la promo | Dernière séance : 1ʳᵉ semaine de janvier 2027 (non-alternants) / 3ᵉ semaine de janvier 2027 (alternants) | Prévoir une démo avec données seedées et un compte de test |

## Scénario de démo conseillé (10 min)

1. Présentation du sujet et du schéma de base (modèles + relations).
2. Visiteur non connecté : pages publiques visibles, actions protégées absentes, URL protégée
   → redirection vers `/login` (ou 403).
3. Inscription d'un nouveau compte, puis déconnexion / connexion.
4. CRUD complet sur l'entité principale, avec une erreur de validation volontaire.
5. Tentative de modification d'une ressource d'un autre utilisateur → refus (Gate, 403).
6. (Optionnel) `php artisan migrate:fresh --seed` en direct pour montrer migrations + seeders.
