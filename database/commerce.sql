-- ProxiGo : module Commerçants & Produits
-- À importer APRÈS proxigo.sql (la table `users` doit exister)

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

CREATE TABLE IF NOT EXISTS `produit` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_commercant` int(11) NOT NULL,
  `nom` varchar(120) NOT NULL,
  `description` text DEFAULT NULL,
  `categorie` varchar(60) NOT NULL,
  `prix` decimal(10,3) NOT NULL,
  `prix_promo` decimal(10,3) DEFAULT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `actif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_nom_commercant` (`id_commercant`,`nom`),
  KEY `id_commercant` (`id_commercant`),
  CONSTRAINT `produit_ibfk_1` FOREIGN KEY (`id_commercant`) REFERENCES `commercant` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `commercant` (`id`,`user_id`,`nom_boutique`,`email`,`telephone`,`ville`,`adresse`,`description`,`statut`) VALUES
(1,NULL,'Épicerie El Baraka','baraka@example.tn','22111222','Sfax','12 Rue de la République','Épicerie de quartier : produits frais et locaux.','valide'),
(2,NULL,'Boulangerie Dar Khobz','darkhobz@example.tn','98123456','Sfax','5 Avenue Habib Bourguiba','Pain, viennoiseries et pâtisserie traditionnelle.','valide'),
(3,NULL,'Pharmacie Ibn Sina','ibnsina@example.tn','55667788','Agareb','Route de Gabès km 2','Parapharmacie et produits de soin.','en_attente');

INSERT INTO `produit` (`id_commercant`,`nom`,`description`,`categorie`,`prix`,`prix_promo`,`stock`,`actif`) VALUES
(1,'Huile d''olive 1L','Huile d''olive extra vierge de Sfax.','Épicerie',18.500,16.900,40,1),
(1,'Harissa artisanale 380g','Harissa traditionnelle piquante.','Épicerie',3.200,NULL,120,1),
(1,'Dattes Deglet Nour 500g','Dattes de Tozeur, qualité supérieure.','Fruits secs',9.000,NULL,0,1),
(2,'Baguette tradition','Baguette croustillante, cuite le matin.','Boulangerie',0.250,NULL,300,1),
(2,'Baklawa (boîte de 12)','Assortiment de baklawa aux amandes.','Pâtisserie',24.000,21.000,15,1),
(3,'Crème hydratante 50ml','Crème pour peaux sensibles.','Parapharmacie',14.000,NULL,25,0);
