<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class Produit
{
    private PDO $db;
    public function __construct() { $this->db = Database::get(); }

    /** Jointure produit ⟶ commercant (Back Office) */
    public function all(string $q = '', int $commercantId = 0, string $sort = 'date', string $dir = 'desc'): array
    {
        $sql = "SELECT p.*, cat.nom AS categorie, c.nom_boutique, c.statut AS statut_commercant
                FROM produit p
                INNER JOIN commercant c ON c.id = p.id_commercant
                LEFT JOIN categorie cat ON cat.id = p.id_categorie
                WHERE 1=1";
        $params = [];
        if ($q !== '') {
            $sql .= " AND (p.nom LIKE :q OR cat.nom LIKE :q OR c.nom_boutique LIKE :q)";
            $params['q'] = "%$q%";
        }
        if ($commercantId > 0) {
            $sql .= " AND p.id_commercant = :c";
            $params['c'] = $commercantId;
        }
        $cols = ['nom' => 'p.nom', 'commercant' => 'c.nom_boutique', 'categorie' => 'cat.nom', 'prix' => 'p.prix', 'stock' => 'p.stock', 'date' => 'p.created_at'];
        $col = $cols[$sort] ?? 'p.created_at';
        $dir = strtolower($dir) === 'asc' ? 'ASC' : 'DESC';
        $sql .= " ORDER BY $col $dir, p.id DESC";
        $st = $this->db->prepare($sql);
        $st->execute($params);
        return $st->fetchAll();
    }

    public function find(int $id): ?array
    {
        $st = $this->db->prepare(
            "SELECT p.*, cat.nom AS categorie, c.nom_boutique, c.ville, c.statut AS statut_commercant
             FROM produit p
             INNER JOIN commercant c ON c.id = p.id_commercant
             LEFT JOIN categorie cat ON cat.id = p.id_categorie
             WHERE p.id = ?"
        );
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    /** Catalogue public : produits actifs d'un commerçant VALIDÉ uniquement */
    public function catalogue(string $q = '', string $categorie = '', int $commercantId = 0, string $sort = 'newest'): array
    {
        $sql = "SELECT p.*, cat.nom AS categorie, c.nom_boutique, c.ville
                FROM produit p
                INNER JOIN commercant c ON c.id = p.id_commercant
                LEFT JOIN categorie cat ON cat.id = p.id_categorie
                WHERE p.actif = 1 AND c.statut = 'valide'";
        $params = [];
        if ($q !== '')            { $sql .= " AND (p.nom LIKE :q OR p.description LIKE :q)"; $params['q'] = "%$q%"; }
        if ($categorie !== '')    { $sql .= " AND cat.nom = :cat"; $params['cat'] = $categorie; }
        if ($commercantId > 0)    { $sql .= " AND p.id_commercant = :c"; $params['c'] = $commercantId; }
        $order = [
            'price_asc'  => 'COALESCE(p.prix_promo, p.prix) ASC',
            'price_desc' => 'COALESCE(p.prix_promo, p.prix) DESC',
            'name'       => 'p.nom ASC',
        ][$sort] ?? 'p.created_at DESC';
        $sql .= " ORDER BY $order, p.id DESC";
        $st = $this->db->prepare($sql);
        $st->execute($params);
        return $st->fetchAll();
    }

    public function categories(): array
    {
        return $this->db->query(
            "SELECT DISTINCT cat.nom FROM produit p
             INNER JOIN commercant c ON c.id = p.id_commercant
             INNER JOIN categorie cat ON cat.id = p.id_categorie
             WHERE p.actif = 1 AND c.statut = 'valide' ORDER BY cat.nom"
        )->fetchAll(PDO::FETCH_COLUMN);
    }

    public function exists(int $commercantId, string $nom, ?int $ignoreId = null): bool
    {
        $st = $this->db->prepare("SELECT COUNT(*) FROM produit WHERE id_commercant = ? AND nom = ? AND id <> ?");
        $st->execute([$commercantId, $nom, $ignoreId ?? 0]);
        return (int)$st->fetchColumn() > 0;
    }

    public function create(array $d): int
    {
        $st = $this->db->prepare(
            "INSERT INTO produit (id_commercant,id_categorie,nom,description,prix,prix_promo,stock,image,actif)
             VALUES (:id_commercant,:id_categorie,:nom,:description,:prix,:prix_promo,:stock,:image,:actif)"
        );
        $st->execute($this->bind($d));
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $d): void
    {
        $st = $this->db->prepare(
            "UPDATE produit SET id_commercant=:id_commercant, id_categorie=:id_categorie, nom=:nom, description=:description,
             prix=:prix, prix_promo=:prix_promo, stock=:stock, image=:image, actif=:actif
             WHERE id=:id"
        );
        $st->execute($this->bind($d) + ['id' => $id]);
    }

    public function toggle(int $id): void
    {
        $this->db->prepare("UPDATE produit SET actif = 1 - actif WHERE id = ?")->execute([$id]);
    }

    public function delete(int $id): void
    {
        $this->db->prepare("DELETE FROM produit WHERE id = ?")->execute([$id]);
    }

    public function stats(): array
    {
        return $this->db->query(
            "SELECT COUNT(*) AS total, SUM(actif=1) AS actifs, SUM(stock=0) AS ruptures,
                    SUM(prix_promo IS NOT NULL) AS promos FROM produit"
        )->fetch();
    }

    private function bind(array $d): array
    {
        return [
            'id_commercant' => (int)$d['id_commercant'],
            'nom' => $d['nom'],
            'description' => ($d['description'] ?? '') !== '' ? $d['description'] : null,
            'id_categorie' => (int)$d['id_categorie'],
            'prix' => $d['prix'],
            'prix_promo' => ($d['prix_promo'] ?? '') !== '' ? $d['prix_promo'] : null,
            'stock' => (int)$d['stock'],
            'image' => $d['image'] ?? null,
            'actif' => (int)$d['actif'],
        ];
    }
}
