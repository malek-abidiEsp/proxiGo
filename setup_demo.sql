-- ProxiGo : base complete pour la demo (a importer dans phpMyAdmin, onglet Importer)
CREATE DATABASE IF NOT EXISTS `proxiGo` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `proxiGo`;
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS paiements, commande_items, commandes, reponse, reclamation, produit, boutique, users, roles;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE roles (id int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY, name varchar(50) NOT NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
INSERT INTO roles (id, name) VALUES (1,'admin'),(2,'user');

CREATE TABLE users (
  id int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  username varchar(50) NOT NULL UNIQUE,
  email varchar(150) NOT NULL UNIQUE,
  password varchar(255) NOT NULL,
  role_id int(11) NOT NULL DEFAULT 2,
  created_at timestamp NOT NULL DEFAULT current_timestamp(),
  profile_picture varchar(255) NULL DEFAULT NULL,
  is_banned tinyint(1) NOT NULL DEFAULT 0,
  FOREIGN KEY (role_id) REFERENCES roles(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
-- Comptes de demo : admin@proxigo.tn / Admin123!   et   client@proxigo.tn / Client123!
INSERT INTO users (username, email, password, role_id) VALUES
('admin', 'admin@proxigo.tn', '$2y$10$BRE.UU.LvIh1RORzY7PMvOTyIIQ9TUdfR8a.KFOYYka4UQVwrG8QW', 1),
('client', 'client@proxigo.tn', '$2y$10$G7TwLsmZV6msaofsTPW74OToHIwWRzM/s1kQ64lIz/dDLGUNtxEoC', 2);

CREATE TABLE boutique (
  id int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  nom varchar(100) NOT NULL, description text, adresse varchar(255), telephone varchar(30), horaires varchar(100), logo varchar(255)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
INSERT INTO boutique (id, nom, description, adresse, telephone, horaires) VALUES
(1, 'Epicerie du Cap', 'Produits du terroir', 'Tunis', '20123456', '8h-20h'),
(2, 'TechShop', 'Accessoires informatiques', 'Ariana', '20654321', '9h-19h');

CREATE TABLE produit (
  id int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  nom varchar(100) NOT NULL, description text DEFAULT NULL, prix float NOT NULL, stock int(11) NOT NULL DEFAULT 0,
  photo varchar(255) DEFAULT NULL, categorie varchar(100) DEFAULT NULL, id_boutique int(11) NOT NULL,
  FOREIGN KEY (id_boutique) REFERENCES boutique(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
INSERT INTO produit (id, nom, description, prix, stock, photo, categorie, id_boutique) VALUES
(1, 'Huile d olive 1L', 'Huile extra vierge', 25.5, 40, 'huile.jpg', 'Alimentaire', 1),
(2, 'Poterie traditionnelle', 'Vase fait main', 60, 10, 'poterie.jpg', 'Artisanat', 1),
(3, 'Souris sans fil', 'Souris optique USB', 35, 25, 'souris.jpg', 'Informatique', 2);

-- Reclamations (module de Salim) : structure deduite du code, a remplacer par la sienne si besoin
CREATE TABLE reclamation (
  id int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY, id_user int(11) NOT NULL,
  sujet varchar(150) NOT NULL, description text NOT NULL,
  type enum('service','produit','livraison','autre') NOT NULL DEFAULT 'autre',
  statut enum('en attente','en cours','traitee') NOT NULL DEFAULT 'en attente',
  date_creation timestamp NOT NULL DEFAULT current_timestamp(),
  FOREIGN KEY (id_user) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE reponse (
  id int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY, id_reclamation int(11) NOT NULL, message text NOT NULL,
  date_reponse timestamp NOT NULL DEFAULT current_timestamp(),
  FOREIGN KEY (id_reclamation) REFERENCES reclamation(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ===== Module 3 : Commandes et paiement =====
CREATE TABLE IF NOT EXISTS `commandes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `statut` enum('en_attente','payee','expediee','livree','annulee') NOT NULL DEFAULT 'en_attente',
  `adresse_livraison` varchar(255) NOT NULL,
  `telephone` varchar(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `commandes_user_fk` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Lignes de commande : nom et prix sont copies (snapshot) pour garder l'historique
CREATE TABLE IF NOT EXISTS `commande_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `commande_id` int(11) NOT NULL,
  `produit_id` int(11) NOT NULL,
  `nom_produit` varchar(150) NOT NULL,
  `prix_unitaire` decimal(10,2) NOT NULL,
  `quantite` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `commande_id` (`commande_id`),
  CONSTRAINT `items_commande_fk` FOREIGN KEY (`commande_id`) REFERENCES `commandes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Paiement : jamais de numero de carte complet ni de CVV, seulement les 4 derniers chiffres
CREATE TABLE IF NOT EXISTS `paiements` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `commande_id` int(11) NOT NULL,
  `methode` enum('carte','livraison') NOT NULL,
  `montant` decimal(10,2) NOT NULL,
  `statut` enum('en_attente','reussi','echoue','rembourse') NOT NULL DEFAULT 'en_attente',
  `carte_last4` char(4) DEFAULT NULL,
  `reference` varchar(40) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `commande_id` (`commande_id`),
  CONSTRAINT `paiements_commande_fk` FOREIGN KEY (`commande_id`) REFERENCES `commandes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
