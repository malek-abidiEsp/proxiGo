# ProxiGo — Module « Commerçants et produits »

Architecture **MVC**, **POO**, **PDO**, template **AutoMark** (thème sombre violet `#937AFF`).

## Installation (XAMPP)
1. Copier le dossier dans `htdocs/` (ex. `htdocs/proxigo_commercants_produits`).
2. Importer `proxigo.sql` (base `proxigo`), puis **`database/commerce.sql`** (tables `commercant` + `produit` + données de test).
3. Vérifier `config/config.php` (host, user, pass).
4. Ouvrir `http://localhost/proxigo_commercants_produits/`
   - Front Office : `index.php` (catalogue public)
   - Back Office : `index.php?area=back` (connexion avec un compte **admin** de la table `users`)

## Entités et jointure
`commercant (1) ──< (N) produit` via `produit.id_commercant` (clé étrangère).
Jointures utilisées : `INNER JOIN` (liste produits + nom boutique, catalogue public), `LEFT JOIN` + `COUNT` (nombre de produits par commerçant).

## CRUD
| Entité | Back Office | Front Office |
|---|---|---|
| Commerçant | Liste/recherche/filtre statut, ajout, modification, détail (+ ses produits), validation/suspension, suppression | Liste des boutiques validées, page boutique |
| Produit | Liste/recherche/filtre par commerçant, ajout, modification (upload image), activer/masquer, suppression | Catalogue, recherche, filtre catégorie, fiche produit |

## Validation des formulaires
- **JavaScript** : `assets/js/validation.js` (messages en direct sous chaque champ, blocage de l'envoi).
- **PHP** : `app/Core/Validator.php` + contrôleurs (le serveur revalide toujours).
- Téléphone tunisien 8 chiffres (2/4/5/9), email, longueurs, prix > 0, stock entier ≥ 0, image JPG/PNG/WEBP ≤ 2 Mo (MIME vérifié).

## Règles métiers implémentées
1. **Prix promo < prix normal.**
2. Un produit ne peut être **actif** que si son commerçant est **validé**.
3. Si un commerçant passe à *en attente* ou *suspendu* → **tous ses produits sont désactivés automatiquement** (transaction SQL).
4. Seuls les commerçants **validés** apparaissent dans la liste déroulante d'ajout de produit.
5. **Nom de boutique et email uniques** ; **nom de produit unique par commerçant**.
6. **Suppression d'un commerçant refusée** s'il possède encore des produits.
7. Front Office : seuls les produits actifs de commerçants validés sont visibles ; badge « Rupture de stock » (stock = 0) et « Plus que N en stock » (≤ 5).

## Sécurité
Requêtes préparées PDO, `htmlspecialchars` partout (`e()`), jeton CSRF sur tous les POST, accès Back Office réservé à `role_id = 1`, upload sécurisé + `.htaccess` dans `assets/uploads`.

## Intégration dans le projet commun
- Le module lit la session `$_SESSION['user'] = ['id','username','role_id']`. `AuthController` est un login minimal (table `users`) : **supprimez-le** si le module « Gestion des comptes » a déjà le sien, en gardant la même structure de session.
- Copier `app/Models/{Commercant,Produit}.php`, `app/Controllers/{Back,Front}`, `app/Views/{back,front}` et `assets/` ; adapter `layouts/` à votre layout commun.
- Le champ `commercant.user_id` (nullable) permet de lier plus tard un commerçant à un compte utilisateur.

## Structure
```
index.php            point d'entrée (routeur : ?area=front|back&c=...&a=...)
config/config.php    connexion BD + upload
app/Core/            Database (PDO), Router, Controller, Validator, helpers
app/Models/          Commercant.php, Produit.php
app/Controllers/     Back/ (admin) · Front/ (public) · AuthController
app/Views/           layouts/ · back/ · front/ · auth/
assets/CSS/          template AutoMark + commerce.css
assets/js/           validation.js
database/            commerce.sql
```

## Git (à faire par vous, commits conseillés)
`feat: tables commercant/produit` · `feat: CRUD commercants back office` · `feat: CRUD produits + upload` · `feat: validation JS/PHP` · `feat: regles metiers` · `feat: front office catalogue`

## Mise à jour : catégories et « Ma boutique »
- **Catégories** : nouvelle entité `categorie` (CRUD Back Office) liée à `produit.id_categorie` (clé étrangère). Règles : nom unique, suppression refusée si des produits l'utilisent. Base existante : exécuter `database/migration_categories.sql` une seule fois ; installation neuve : `database/commerce.sql`.
- **Ma boutique** (Front Office) : un utilisateur connecté crée sa boutique (statut « en attente »), l'admin la valide dans le Back Office. Une boutique par compte.

## Installation automatique de la base
Aucun import SQL n'est nécessaire : au premier accès, `app/Core/Installer.php` crée les tables `commercant`, `categorie` et `produit`
(avec les clés étrangères), met de côté l'ancienne table `produit` de l'ancien module (renommée `produit_ancien_...`), migre l'ancienne structure
si besoin et insère des données de démonstration quand les tables viennent d'être créées. Les fichiers `database/*.sql` restent fournis à titre de référence.

## Language
The whole interface (menus, forms, validation messages, demo data) is in English. `database/translate_demo_data_en.sql` translates demo data already present in an existing database.

## Back Office dans le layout du projet commun
Quand le module est appelé via `index.php?module=commercants` (bloc ajouté dans le index.php racine), ses pages Back Office s'affichent dans `views/layout_admin.php` du projet : la sidebar du groupe reste visible. Sans ce bloc, le module garde son propre layout.
