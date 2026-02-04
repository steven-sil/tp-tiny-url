# TP Tiny

# Prérequis :
- Php 8.2
- node version >= 24
- npm version >= 11
- Base de données mysql version 8 ou sqlite

# Installation :
- Cloner le projet
- Installer les dépendances composer (`composer install`)
- Installer les dépendances node (`npm install`)
- Compiler les assets (`npm run dev`)
- Copier le .env à partir du .env.exemple 
- Générer l'app key (`php artisan key:generate`)
- Jouer les migrations bdd et seeders (`php artisan migrate --seed`)
- Lancer le serveur local de développement (`php artisan serve`)

## Dashboard :

![](/doc/dashboard.png)

## Create :

![](/doc/create.png)

## Edit :

![](/doc/edit.png)
