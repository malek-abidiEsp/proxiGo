# ProxiGo

Application web développée dans le cadre du module Technologies Web 2A à ESPRIT.

ProxiGo est une plateforme organisée autour de six modules fonctionnels : gestion des comptes, commerçants et produits, commandes et paiement, livraison et retrait, avis et fidélité, partenariat et contrat.

## 1. Modules fonctionnels et répartition de l'équipe

| N°  | Module                  | Membres responsables       |
| --- | ----------------------- | -------------------------- |
| 1   | Gestion des comptes     | Malek Abidi                |
| 2   | Commerçants et produits | Chayma Ben Abdallah        |
| 3   | Commandes et paiement   | Ayoub Nouassia             |
| 4   | Livraison et retrait    | Mohamed Yassine Ouerchfani |
| 5   | Réclamation et réponse  | Salim Bouallegue           |
| 6   | Partenariat et contrat  | Mohamed Ali Chraiet        |

## 2. Technologies utilisées

- PHP 8.2
- MySQL / MariaDB
- PDO
- HTML5
- CSS3
- JavaScript
- XAMPP (Apache)
- Git et GitHub

## 3. Architecture du projet

Le projet adopte une architecture MVC (Model – View – Controller).

- **Models :** gestion des données et interactions avec la base de données.
- **Views :** affichage des interfaces utilisateur.
- **Controllers :** traitement des requêtes et coordination entre les modèles et les vues.

### Structure du projet

```text
ProxiGo/
├── assets/
│   ├── CSS/
│   ├── images/
│   └── uploads/
├── config/
│   └── database.php
├── controllers/
│   ├── AuthController.php
│   ├── RoleController.php
│   └── UserController.php
├── models/
│   ├── RoleModel.php
│   └── UserModel.php
├── views/
│   ├── admin_space.php
│   ├── admin_users.php
│   ├── admin_user_form.php
│   ├── user_space.php
│   ├── login.php
│   ├── register.php
│   ├── profile.php
│   ├── layout.php
│   └── layout_admin.php
├── database.sql
├── index.php
├── Role.php
└── README.md
```

## 4. Base de données

La base de données utilisée est `proxiGo`.

### Table users

| Champ           | Description                  |
| --------------- | ---------------------------- |
| id              | Identifiant unique           |
| username        | Nom d'utilisateur            |
| email           | Adresse e-mail               |
| password        | Mot de passe haché           |
| role_id         | Référence vers le rôle       |
| created_at      | Date de création du compte   |
| profile_picture | Chemin de la photo de profil |
| is_banned       | État du blocage du compte    |

### Table roles

| Champ | Description         |
| ----- | ------------------- |
| id    | Identifiant du rôle |
| name  | Nom du rôle         |

Rôles prédéfinis :

- 1 : admin
- 2 : user

La table `users` possède une clé étrangère `role_id` qui référence la table `roles`.

## 5. Fonctionnalités du module Gestion des comptes

### Authentification

- Inscription des utilisateurs.
- Connexion et déconnexion.
- Vérification des identifiants.
- Hachage des mots de passe.
- Gestion des sessions.
- Expiration automatique après 30 minutes d'inactivité.

### Gestion des utilisateurs

- Affichage de la liste des utilisateurs.
- Ajout, modification et suppression des comptes par l'administrateur.
- Validation des données.
- Gestion des rôles et des accès.

### Gestion du profil

- Consultation et modification du profil.
- Changement du mot de passe.
- Ajout et modification de la photo de profil.
- Vérification du format et de la taille des images (2 Mo maximum).

### Sécurité

- Protection des pages selon le rôle.
- Blocage et déblocage des comptes.
- Refus de connexion pour les comptes bloqués.
- Protection CSRF.
- Utilisation de requêtes préparées PDO.

## 5 bis. Module Avis et fidélité : Réclamation et Réponse (Salim Bouallegue)

### Entités

- **reclamation** : id, id_user, sujet, description, type, statut (en attente / en cours / traitee), date_creation
- **reponse** : id, id_reclamation (clé étrangère), message, date_reponse

Jointure : LEFT JOIN reclamation / reponse (findAllWithReponse) pour le Back Office.

### Front Office (utilisateur)

- Créer, consulter, modifier et supprimer ses réclamations
- Consulter les réponses de l'administrateur

### Back Office (administrateur)

- Consulter toutes les réclamations avec leur réponse
- Répondre, modifier et supprimer une réponse
- Clôturer ou supprimer une réclamation

### Règles métiers

- Modification possible uniquement si la réclamation est « en attente »
- Statut « en cours » après réponse, « traitee » après clôture
- Plus de réponse ni de suppression si la réclamation est « traitee »
- Retour à « en attente » si toutes les réponses sont supprimées
- Mots interdits refusés, chaque utilisateur ne voit que ses réclamations

### Validation

- Côté client : assets/reclamation.js, assets/admin-reclamation.js
- Côté serveur : validate() dans ReclamationController

### Fichiers

models/Reclamation.php, models/Reponse.php, controllers/ReclamationController.php,
views/reclamations.php, views/reclamation_form.php, views/admin_reclamations.php

## 6. Installation et configuration

### Prérequis

- XAMPP.
- PHP 8.2 ou version compatible.
- MySQL ou MariaDB.
- Git.
- Un navigateur web.

### Étape 1 : Cloner le projet

```bash
git clone https://github.com/malek-abidiEsp/proxiGo.git
```

Placer le projet dans le dossier `htdocs` de XAMPP.

### Étape 2 : Démarrer XAMPP

Démarrer Apache et MySQL depuis le panneau de contrôle XAMPP.

### Étape 3 : Créer la base de données

1. Ouvrir http://localhost/phpmyadmin
2. Créer une base de données nommée `proxiGo`.
3. Sélectionner la base.
4. Importer le fichier `database.sql`.

### Étape 4 : Mettre à jour la structure

Le fichier `database.sql` contient la structure initiale. Pour une nouvelle installation, exécuter les commandes suivantes dans l'onglet SQL :

```sql
ALTER TABLE users
ADD COLUMN profile_picture VARCHAR(255) NULL DEFAULT NULL;

ALTER TABLE users
ADD COLUMN is_banned TINYINT(1) NOT NULL DEFAULT 0;
```

Ne pas exécuter ces commandes si les colonnes existent déjà.

### Étape 5 : Configuration de la connexion

Le fichier `config/database.php` utilise les paramètres suivants :

- Host : localhost
- Database : proxiGo
- Username : root
- Password : vide

Adapter ces paramètres si nécessaire.

### Étape 6 : Lancer l'application

Ouvrir :

http://localhost/ProxiGo/

Pour accéder à l'inscription :

http://localhost/ProxiGo/index.php?action=register

## 7. Création d'un compte administrateur

1. Créer un compte depuis la page d'inscription.
2. Ouvrir phpMyAdmin et sélectionner `proxiGo`.
3. Exécuter la commande suivante en remplaçant l'adresse e-mail :

```sql
UPDATE users
SET role_id = 1
WHERE email = 'admin@example.com';
```

Le compte possède désormais le rôle administrateur.

## 8. Travail en équipe avec Git

- Ne jamais pousser directement sur `main`.
- Créer une branche pour chaque fonctionnalité.
- Utiliser des noms de branches explicites.

Exemple :

```bash
git checkout main
git pull origin main
git checkout -b feature/nom-de-la-fonctionnalite
```

Après le développement :

```bash
git add .
git commit -m "Description de la modification"
git push origin feature/nom-de-la-fonctionnalite
```

Créer ensuite une Pull Request vers `main` et effectuer une relecture avant le merge.

## 9. Équipe de développement

Projet réalisé en équipe dans le cadre du module Technologies Web 2A à ESPRIT.

| Membre                     | Module                  |
| -------------------------- | ----------------------- |
| Malek Abidi                | Gestion des comptes     |
| Chayma Ben Abdallah        | Commerçants et produits |
| Ayoub Nouassia             | Commandes et paiement   |
| Mohamed Yassine Ouerchfani | Livraison et retrait    |
| Salim Bouallegue           | Réclamation et réponse  |
| Mohamed Ali Chraiet        | Partenariat et contrat  |

---

**ProxiGo — Projet Technologies Web 2A**
