<?php
namespace App\Core;

use PDO;
use Throwable;

/**
 * Installation automatique du module.
 * Au premier accès, le module crée lui-même ses tables (commercant, categorie, produit),
 * met de côté l'ancienne table produit de l'ancien module, migre l'ancienne structure si besoin
 * et insère des données de démonstration quand les tables viennent d'être créées.
 * Résultat : aucun import SQL manuel à faire sur les machines des autres membres du groupe.
 */
class Installer
{
    private const FLAG = 'pg_schema_v3';

    public static function ensure(PDO $db): void
    {
        if (!empty($_SESSION[self::FLAG])) return;
        try {
            self::run($db);
            $_SESSION[self::FLAG] = true;
        } catch (Throwable $e) {
            error_log('ProxiGo installer : ' . $e->getMessage());
        }
    }

    private static function run(PDO $db): void
    {
        $newCommercant = !self::tableExists($db, 'commercant');
        $newCategorie  = !self::tableExists($db, 'categorie');

        // 1) Ancien module : table produit liée à une boutique -> mise de côté (les données ne sont pas supprimées)
        if (self::tableExists($db, 'produit') && !self::columnExists($db, 'produit', 'id_commercant')) {
            $db->exec('RENAME TABLE `produit` TO `produit_ancien_' . date('YmdHis') . '`');
        }

        // 2) Tables du module
        self::createCommercant($db);
        $db->exec("CREATE TABLE IF NOT EXISTS `categorie` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `nom` varchar(60) NOT NULL,
            `description` varchar(255) DEFAULT NULL,
            `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
            PRIMARY KEY (`id`),
            UNIQUE KEY `nom` (`nom`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");

        // 3) Version intermédiaire du module : catégorie en texte -> clé étrangère
        if (self::tableExists($db, 'produit') && self::columnExists($db, 'produit', 'categorie')
            && !self::columnExists($db, 'produit', 'id_categorie')) {
            self::migrateCategories($db);
        }

        $db->exec("CREATE TABLE IF NOT EXISTS `produit` (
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
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");

        // Dates de promotion (bases créées avec une version précédente du module)
        if (!self::columnExists($db, 'produit', 'promo_debut')) {
            $db->exec("ALTER TABLE `produit` ADD COLUMN `promo_debut` date DEFAULT NULL AFTER `prix_promo`");
        }
        if (!self::columnExists($db, 'produit', 'promo_fin')) {
            $db->exec("ALTER TABLE `produit` ADD COLUMN `promo_fin` date DEFAULT NULL AFTER `promo_debut`");
        }

        // 4) Données de démonstration, seulement quand les tables viennent d'être créées
        if ($newCategorie || $newCommercant) self::seedCategories($db);
        if ($newCommercant) self::seedDemo($db);
    }

    private static function createCommercant(PDO $db): void
    {
        $cols = "`id` int(11) NOT NULL AUTO_INCREMENT,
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
            KEY `user_id` (`user_id`)";
        $tail = ") ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";
        try {
            $db->exec("CREATE TABLE IF NOT EXISTS `commercant` ($cols,
                CONSTRAINT `commercant_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL $tail");
        } catch (Throwable $e) {
            // table users absente : on crée la table sans la clé étrangère
            $db->exec("CREATE TABLE IF NOT EXISTS `commercant` ($cols $tail");
        }
    }

    private static function migrateCategories(PDO $db): void
    {
        $db->exec("INSERT IGNORE INTO `categorie` (`nom`) SELECT DISTINCT `categorie` FROM `produit` WHERE `categorie` IS NOT NULL AND `categorie` <> ''");
        $db->exec("ALTER TABLE `produit` ADD COLUMN `id_categorie` int(11) DEFAULT NULL AFTER `id_commercant`");
        $db->exec("UPDATE `produit` p JOIN `categorie` c ON c.`nom` = p.`categorie` SET p.`id_categorie` = c.`id`");
        try {
            $db->exec("ALTER TABLE `produit` ADD CONSTRAINT `produit_ibfk_2` FOREIGN KEY (`id_categorie`) REFERENCES `categorie` (`id`)");
        } catch (Throwable $e) { /* clé déjà présente */ }
        $db->exec("ALTER TABLE `produit` DROP COLUMN `categorie`");
    }

    private static function seedCategories(PDO $db): void
    {
        $db->exec("INSERT IGNORE INTO `categorie` (`nom`,`description`) VALUES
            ('Grocery','Groceries and condiments'),
            ('Bakery','Bread and viennoiserie'),
            ('Pastry','Cakes and pastries'),
            ('Dried fruits','Dates, almonds and dried fruits'),
            ('Health & Care','Care and wellness'),
            ('Drinks','Cold and hot drinks')");
    }

    private static function seedDemo(PDO $db): void
    {
        $db->exec("INSERT INTO `commercant` (`id`,`user_id`,`nom_boutique`,`email`,`telephone`,`ville`,`adresse`,`description`,`statut`) VALUES
            (1,NULL,'El Baraka Grocery','baraka@example.tn','22111222','Sfax','12 Rue de la République','Neighborhood grocery: fresh local products.','valide'),
            (2,NULL,'Dar Khobz Bakery','darkhobz@example.tn','98123456','Sfax','5 Avenue Habib Bourguiba','Bread, viennoiserie and traditional pastries.','valide'),
            (3,NULL,'Ibn Sina Pharmacy','ibnsina@example.tn','55667788','Agareb','Route de Gabès km 2','Parapharmacy and care products.','en_attente')");
        $c = fn(string $nom) => '(SELECT `id` FROM `categorie` WHERE `nom` = ' . $db->quote($nom) . ' LIMIT 1)';
        $db->exec("INSERT INTO `produit` (`id_commercant`,`id_categorie`,`nom`,`description`,`prix`,`prix_promo`,`stock`,`image`,`actif`) VALUES
            (1," . $c('Grocery') . ",'Olive oil 1L','Extra virgin olive oil from Sfax.',18.500,16.900,40,'huile-olive.svg',1),
            (1," . $c('Grocery') . ",'Artisanal harissa 380g','Traditional spicy harissa.',3.200,NULL,120,'harissa.svg',1),
            (1," . $c('Dried fruits') . ",'Deglet Nour dates 500g','Dates from Tozeur, premium quality.',9.000,NULL,0,'dattes.svg',1),
            (2," . $c('Bakery') . ",'Traditional baguette','Crispy baguette, baked in the morning.',0.250,NULL,300,'baguette.svg',1),
            (2," . $c('Pastry') . ",'Baklawa (box of 12)','Assortment of almond baklawa.',24.000,21.000,15,'baklawa.svg',1),
            (2," . $c('Bakery') . ",'Butter croissant','Pure butter croissant, baked every morning.',1.200,1.000,50,'croissant.svg',1),
            (3," . $c('Health & Care') . ",'Moisturizing cream 50ml','Cream for sensitive skin.',14.000,NULL,25,'creme.svg',0)");
    }

    private static function tableExists(PDO $db, string $table): bool
    {
        return $db->query('SHOW TABLES LIKE ' . $db->quote($table))->fetch() !== false;
    }

    private static function columnExists(PDO $db, string $table, string $column): bool
    {
        return $db->query('SHOW COLUMNS FROM `' . $table . '` LIKE ' . $db->quote($column))->fetch() !== false;
    }
}
