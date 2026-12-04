# FlipStack

Réalisation du projet Laravel :
> Le sujet porte sur une application de création de carte de révision
> reprenant les méchanique de __Anki__ pour mettre les niveau de difficultés 
> sur chaque cartes.

- [X] : Création de documentation pour renseigner les informations importantes à la mise en place du projet (operation, schema, architecture).
- [X] : Mise en place d'un système de base pour la création de paquet de révision
- [] : Création de tests unitaire + autre données factice (voir `database/seeders/CardSeeder.php`)

## Compilation du projet

```sh
    docker compose up -d
```

Si besoin après changement de la base de données :
```sh
    docker compose exec app php artisan migrate
```
