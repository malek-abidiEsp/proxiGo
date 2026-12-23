-- ProxiGo : passage de produit.categorie (texte) à la table `categorie` (clé étrangère produit.id_categorie)
-- À exécuter UNE SEULE FOIS, sur une base qui a déjà les tables commercant et produit (ancienne version du module).

CREATE TABLE IF NOT EXISTS `categorie` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nom` varchar(60) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `nom` (`nom`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT IGNORE INTO `categorie` (`nom`) VALUES ('Épicerie'),('Boulangerie'),('Pâtisserie'),('Fruits secs'),('Parapharmacie'),('Boissons');

-- Reprend aussi les catégories déjà saisies à la main dans les produits
INSERT IGNORE INTO `categorie` (`nom`) SELECT DISTINCT `categorie` FROM `produit` WHERE `categorie` IS NOT NULL AND `categorie` <> '';

ALTER TABLE `produit` ADD COLUMN `id_categorie` int(11) DEFAULT NULL AFTER `id_commercant`;

UPDATE `produit` p JOIN `categorie` c ON c.`nom` = p.`categorie` SET p.`id_categorie` = c.`id`;

ALTER TABLE `produit` ADD CONSTRAINT `produit_ibfk_2` FOREIGN KEY (`id_categorie`) REFERENCES `categorie` (`id`);

ALTER TABLE `produit` DROP COLUMN `categorie`;
