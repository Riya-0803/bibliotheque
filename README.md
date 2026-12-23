# Gestion de bibliothèque

Application web pour gérer les livres, les adhérents, les emprunts et les retours d’une bibliothèque.

## Fonctionnalités

- Connexion administrateur
- Gestion des livres et des adhérents
- Enregistrement des emprunts et des retours
- Recherche, modification et suppression

## Outils utilisés

Laravel 12 (PHP 8.2), Vue.js, Vite et MySQL.

## Aperçu de l’application

![Capture 1 de l’application](captures/img1.png)

![Capture 2 de l’application](captures/img2.png)

![Capture 3 de l’application](captures/img3.png)

![Capture 4 de l’application](captures/img4.png)

![Capture 5 de l’application](captures/img5.png)

## Installation en local

1. Télécharger le projet, puis ouvrir un terminal dans son dossier.
2. Installer les dépendances : `composer install` puis `npm install`.
3. Copier `.env.example` sous le nom `.env`.
4. Créer une base MySQL `bibliotheque_laravel` et renseigner la connexion dans `.env`.
5. Lancer `php artisan key:generate`, puis `php artisan migrate`.
6. Préparer l’interface : `npm run build`.
7. Démarrer l’application : `php artisan serve`.

Un compte administrateur doit être créé avant la première connexion.

## Autrice

Samirath Kora Zaki, étudiante en Licence 3 Sécurité des Systèmes et Réseaux Informatiques.
