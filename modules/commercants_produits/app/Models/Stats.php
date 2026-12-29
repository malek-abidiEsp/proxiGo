<?php
namespace App\Models;

use App\Core\Database;
use PDO;

/** Statistiques du Back Office (requêtes d'agrégation : COUNT, SUM, AVG, GROUP BY, jointures) */
class Stats
{
    public const LOW_STOCK = 5;

    private PDO $db;
    public function __construct() { $this->db = Database::get(); }

    public function totals(): array
    {
        return $this->db->query(
            "SELECT
               (SELECT COUNT(*) FROM commercant) AS merchants,
               (SELECT COUNT(*) FROM commercant WHERE statut = 'valide') AS approved,
               (SELECT COUNT(*) FROM commercant WHERE statut = 'en_attente') AS pending,
               (SELECT COUNT(*) FROM commercant WHERE statut = 'suspendu') AS suspended,
               (SELECT COUNT(*) FROM produit) AS products,
               (SELECT COUNT(*) FROM produit WHERE actif = 1) AS active,
               (SELECT COUNT(*) FROM produit WHERE stock = 0) AS out_of_stock,
               (SELECT COUNT(*) FROM produit p WHERE " . Produit::PROMO_ACTIVE . ") AS promos,
               (SELECT COUNT(*) FROM categorie) AS categories,
               (SELECT COALESCE(AVG(prix), 0) FROM produit) AS avg_price,
               (SELECT COALESCE(SUM(p.stock * " . Produit::PRICE_SQL . "), 0) FROM produit p WHERE p.actif = 1) AS stock_value"
        )->fetch();
    }

    /** Nombre de produits par catégorie (LEFT JOIN + GROUP BY) */
    public function byCategory(): array
    {
        return $this->db->query(
            "SELECT cat.nom, COUNT(p.id) AS nb
             FROM categorie cat
             LEFT JOIN produit p ON p.id_categorie = cat.id
             GROUP BY cat.id, cat.nom
             ORDER BY nb DESC, cat.nom"
        )->fetchAll();
    }

    /** Classement des commerçants : produits actifs, stock total et valeur du stock */
    public function topMerchants(int $limit = 5): array
    {
        $st = $this->db->prepare(
            "SELECT c.id, c.nom_boutique, c.statut,
                    COUNT(p.id) AS nb_produits,
                    COALESCE(SUM(p.stock), 0) AS stock_total,
                    COALESCE(SUM(p.stock * " . Produit::PRICE_SQL . "), 0) AS valeur
             FROM commercant c
             LEFT JOIN produit p ON p.id_commercant = c.id AND p.actif = 1
             GROUP BY c.id, c.nom_boutique, c.statut
             ORDER BY nb_produits DESC, valeur DESC
             LIMIT :lim"
        );
        $st->bindValue('lim', $limit, PDO::PARAM_INT);
        $st->execute();
        return $st->fetchAll();
    }

    /** Alertes de stock bas (stock <= seuil) */
    public function lowStock(int $threshold = self::LOW_STOCK, int $limit = 10): array
    {
        $st = $this->db->prepare(
            "SELECT p.id, p.nom, p.stock, p.actif, c.nom_boutique
             FROM produit p
             INNER JOIN commercant c ON c.id = p.id_commercant
             WHERE p.stock <= :t
             ORDER BY p.stock ASC, p.nom
             LIMIT :lim"
        );
        $st->bindValue('t', $threshold, PDO::PARAM_INT);
        $st->bindValue('lim', $limit, PDO::PARAM_INT);
        $st->execute();
        return $st->fetchAll();
    }
}
