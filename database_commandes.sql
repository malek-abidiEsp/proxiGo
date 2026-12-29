-- Module 3 : Commandes et paiement (Ayoub Nouassia)
-- A importer APRES database.sql (table users) et modules/commercants_produits/database/commerce.sql (table produit).

-- Necessite la table `produit` du module Commercants et produits (id, nom, prix, stock).

CREATE TABLE IF NOT EXISTS `commandes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `total` decimal(10,3) NOT NULL,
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
  `prix_unitaire` decimal(10,3) NOT NULL,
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
  `montant` decimal(10,3) NOT NULL,
  `statut` enum('en_attente','reussi','echoue','rembourse') NOT NULL DEFAULT 'en_attente',
  `carte_last4` char(4) DEFAULT NULL,
  `reference` varchar(40) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `commande_id` (`commande_id`),
  CONSTRAINT `paiements_commande_fk` FOREIGN KEY (`commande_id`) REFERENCES `commandes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
