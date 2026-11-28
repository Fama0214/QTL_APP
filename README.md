# QTL — API Backend (Laravel + Sanctum)

API REST pour l'application de gestion commerciale de la Quincaillerie Takku Liggey (QTL),
consommée par le frontend Angular (`qtl-frontend`).

## ⚠️ Important

Ce dossier contient le **code source complet** du backend (migrations, modèles, contrôleurs,
routes, vues PDF/e-mail), écrit selon les conventions Laravel 11. Il n'a **pas pu être exécuté
ni testé** dans l'environnement où il a été généré (PHP et Composer n'y sont pas disponibles).
Avant de l'utiliser, installe-le dans un vrai environnement Laravel et vérifie son bon
fonctionnement.

## Installation

```bash
# 1. Créer un projet Laravel neuf
composer create-project laravel/laravel qtl-backend "11.*"
cd qtl-backend

# 2. Installer Sanctum et DomPDF
composer require laravel/sanctum barryvdh/laravel-dompdf
php artisan install:api   # publie la config Sanctum et le middleware

# 3. Copier les fichiers de ce dossier par-dessus le projet généré :
#    - app/Models/*.php
#    - app/Http/Controllers/Api/*.php
#    - app/Mail/FacturePdfMail.php
#    - database/migrations/*.php
#    - database/seeders/UtilisateurSeeder.php
#    - resources/views/pdf/facture.blade.php
#    - resources/views/emails/facture.blade.php
#    - routes/api.php
#    - config/cors.php, config/sanctum.php
#    - .env.example (fusionner avec le .env généré par Laravel)

# 4. Configurer la base de données PostgreSQL dans .env, puis :
php artisan key:generate
php artisan migrate
php artisan db:seed --class=UtilisateurSeeder
php artisan storage:link

# 5. Lancer le serveur de développement
php artisan serve
# API disponible sur http://localhost:8000/api
```

## Comptes de démonstration (créés par le seeder)

| Rôle           | E-mail          | Mot de passe  |
|----------------|------------------|--------------|
| Administrateur | admin@qtl.sn     | password123  |
| Gérant         | gerant@qtl.sn    | password123  |
| Vendeur        | vendeur@qtl.sn   | password123  |

**À changer avant tout déploiement réel.**

## Authentification

Le frontend envoie `POST /api/login` avec `{ email, motDePasse }` et reçoit un jeton Sanctum.
Toutes les autres routes exigent l'en-tête :

```
Authorization: Bearer {token}
```

## Endpoints principaux

| Méthode | Route                              | Description                                  |
|---------|-------------------------------------|-----------------------------------------------|
| POST    | /api/login                          | Connexion, émission du jeton Sanctum          |
| POST    | /api/logout                         | Révoque le jeton courant                      |
| GET     | /api/dashboard                      | Statistiques + alertes de stock (Gérant/Admin)|
| GET     | /api/produits                       | Liste / recherche des produits                |
| POST    | /api/produits                       | Créer un produit                              |
| GET     | /api/clients                        | Liste des clients                             |
| POST    | /api/commandes                      | Créer une commande (avec ses lignes)          |
| POST    | /api/commandes/{id}/valider         | Valider une commande (décrémente le stock)    |
| POST    | /api/commandes/{id}/facture         | Générer la facture PDF + envoi e-mail         |
| GET     | /api/factures/{id}/pdf              | Télécharger le PDF de la facture              |
| POST    | /api/achats                         | Enregistrer un achat (incrémente le stock)    |

## Génération de facture (DomPDF + Laravel Mail)

`FactureController::generer()` reproduit le diagramme de séquence Facturation du mémoire :
génération du PDF, sauvegarde, puis tentative d'envoi par e-mail au client. Un échec de
génération du PDF renvoie une erreur 500 ; un échec d'envoi d'e-mail n'annule pas la facture
déjà créée (seul `email_envoye` reste à `false`).
"# QTL_APP" 
