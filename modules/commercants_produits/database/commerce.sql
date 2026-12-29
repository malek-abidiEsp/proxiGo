-- ProxiGo : module Commerçants & Produits (installation neuve)
-- À importer APRÈS proxigo.sql (la table `users` doit exister).
-- Base qui contient déjà l'ancienne table `produit` (avec la colonne texte `categorie`) : utiliser migration_categories.sql

CREATE TABLE IF NOT EXISTS `commercant` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `nom_boutique` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `telephone` varchar(8) NOT NULL,
  `ville` varchar(80) NOT NULL,
  `adresse` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `statut` enum('en_attente','valide','suspendu') NOT NULL DEFAULT 'en_attente',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `nom_boutique` (`nom_boutique`),
  UNIQUE KEY `email` (`email`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `commercant_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `categorie` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nom` varchar(60) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `nom` (`nom`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `produit` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_commercant` int(11) NOT NULL,
  `id_categorie` int(11) DEFAULT NULL,
  `nom` varchar(120) NOT NULL,
  `description` text DEFAULT NULL,
  `prix` decimal(10,3) NOT NULL,
  `prix_promo` decimal(10,3) DEFAULT NULL,
  `promo_debut` date DEFAULT NULL,
  `promo_fin` date DEFAULT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `actif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_nom_commercant` (`id_commercant`,`nom`),
  KEY `id_commercant` (`id_commercant`),
  KEY `id_categorie` (`id_categorie`),
  CONSTRAINT `produit_ibfk_1` FOREIGN KEY (`id_commercant`) REFERENCES `commercant` (`id`),
  CONSTRAINT `produit_ibfk_2` FOREIGN KEY (`id_categorie`) REFERENCES `categorie` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `commercant` (`id`,`user_id`,`nom_boutique`,`email`,`telephone`,`ville`,`adresse`,`description`,`statut`) VALUES
(1,NULL,'El Baraka Grocery','baraka@example.tn','22111222','Sfax','12 Rue de la République','Neighborhood grocery: fresh local products.','valide'),
(2,NULL,'Dar Khobz Bakery','darkhobz@example.tn','98123456','Sfax','5 Avenue Habib Bourguiba','Bread, viennoiserie and traditional pastries.','valide'),
(3,NULL,'Ibn Sina Pharmacy','ibnsina@example.tn','55667788','Agareb','Route de Gabès km 2','Parapharmacy and care products.','en_attente');

INSERT INTO `categorie` (`nom`,`description`) VALUES
('Grocery','Groceries and condiments'),
('Bakery','Bread and viennoiserie'),
('Pastry','Cakes and pastries'),
('Dried fruits','Dates, almonds and dried fruits'),
('Health & Care','Care and wellness'),
('Drinks','Cold and hot drinks');

INSERT INTO `produit` (`id_commercant`,`id_categorie`,`nom`,`description`,`prix`,`prix_promo`,`stock`,`image`,`actif`) VALUES
(1,(SELECT id FROM categorie WHERE nom='Grocery'),'Olive oil 1L','Extra virgin olive oil from Sfax.',18.500,16.900,40,'huile-olive.svg',1),
(1,(SELECT id FROM categorie WHERE nom='Grocery'),'Artisanal harissa 380g','Traditional spicy harissa.',3.200,NULL,120,'harissa.svg',1),
(1,(SELECT id FROM categorie WHERE nom='Dried fruits'),'Deglet Nour dates 500g','Dates from Tozeur, premium quality.',9.000,NULL,0,'dattes.svg',1),
(2,(SELECT id FROM categorie WHERE nom='Bakery'),'Traditional baguette','Crispy baguette, baked in the morning.',0.250,NULL,300,'baguette.svg',1),
(2,(SELECT id FROM categorie WHERE nom='Pastry'),'Baklawa (box of 12)','Assortment of almond baklawa.',24.000,21.000,15,'baklawa.svg',1),
(2,(SELECT id FROM categorie WHERE nom='Bakery'),'Butter croissant','Pure butter croissant, baked every morning.',1.200,1.000,50,'croissant.svg',1),
(3,(SELECT id FROM categorie WHERE nom='Health & Care'),'Moisturizing cream 50ml','Cream for sensitive skin.',14.000,NULL,25,'creme.svg',0);
