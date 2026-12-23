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
(1,NULL,'Épicerie El Baraka','baraka@example.tn','22111222','Sfax','12 Rue de la République','Épicerie de quartier : produits frais et locaux.','valide'),
(2,NULL,'Boulangerie Dar Khobz','darkhobz@example.tn','98123456','Sfax','5 Avenue Habib Bourguiba','Pain, viennoiseries et pâtisserie traditionnelle.','valide'),
(3,NULL,'Pharmacie Ibn Sina','ibnsina@example.tn','55667788','Agareb','Route de Gabès km 2','Parapharmacie et produits de soin.','en_attente');

INSERT INTO `categorie` (`nom`,`description`) VALUES
('Épicerie','Produits d''épicerie et condiments'),
('Boulangerie','Pain et viennoiseries'),
('Pâtisserie','Gâteaux et pâtisseries'),
('Fruits secs','Dattes, amandes et fruits secs'),
('Parapharmacie','Soins et bien-être'),
('Boissons','Boissons fraîches et chaudes');

INSERT INTO `produit` (`id_commercant`,`id_categorie`,`nom`,`description`,`prix`,`prix_promo`,`stock`,`image`,`actif`) VALUES
(1,(SELECT id FROM categorie WHERE nom='Épicerie'),'Huile d''olive 1L','Huile d''olive extra vierge de Sfax.',18.500,16.900,40,'huile-olive.svg',1),
(1,(SELECT id FROM categorie WHERE nom='Épicerie'),'Harissa artisanale 380g','Harissa traditionnelle piquante.',3.200,NULL,120,'harissa.svg',1),
(1,(SELECT id FROM categorie WHERE nom='Fruits secs'),'Dattes Deglet Nour 500g','Dattes de Tozeur, qualité supérieure.',9.000,NULL,0,'dattes.svg',1),
(2,(SELECT id FROM categorie WHERE nom='Boulangerie'),'Baguette tradition','Baguette croustillante, cuite le matin.',0.250,NULL,300,'baguette.svg',1),
(2,(SELECT id FROM categorie WHERE nom='Pâtisserie'),'Baklawa (boîte de 12)','Assortiment de baklawa aux amandes.',24.000,21.000,15,'baklawa.svg',1),
(2,(SELECT id FROM categorie WHERE nom='Boulangerie'),'Croissant au beurre','Croissant pur beurre, cuit chaque matin.',1.200,1.000,50,'croissant.svg',1),
(3,(SELECT id FROM categorie WHERE nom='Parapharmacie'),'Crème hydratante 50ml','Crème pour peaux sensibles.',14.000,NULL,25,'creme.svg',0);
