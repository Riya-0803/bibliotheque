# BiblioGest - Gestion de bibliothèque

Projet réalisé avec Laravel 12 et Vue.js.

## Fonctionnalités
- Connexion de l'administrateur
- Gestion des livres (ajout, modification, suppression, recherche)
- Gestion des adhérents (ajout, modification, suppression, recherche)
- Emprunts et retours, avec mise à jour du stock
- Tableau de bord avec statistiques

## Installation
1. composer install
2. npm install
3. copy .env.example .env
4. php artisan key:generate
5. Créer la base MySQL `bibliotheque_laravel` dans phpMyAdmin
6. Régler la section DB_ du fichier .env (voir ci-dessous)
7. php artisan migrate
8. php artisan db:seed
9. npm run build
10. php artisan serve

## Réglages de la base de données (.env)
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bibliotheque_laravel
DB_USERNAME=root
DB_PASSWORD=

## Compte administrateur (test)
- Email : admin@biblio.com
- Mot de passe : admin123