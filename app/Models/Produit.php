<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class Produit
{
    private PDO $db;
    public function __construct() { $this->db = Database::get(); }

    /** Jointure produit ⟶ commercant (Back Office) */
    public function all(string $q = '', int $commercantId = 0): array
    {
        $sql = "SELECT p.*, c.nom_boutique, c.statut AS statut_commercant
                FROM produit p
                INNER JOIN commercant c ON c.id = p.id_commercant
                WHERE 1=1";
        $params = [];
        if ($q !== '') {
            $sql .= " AND (p.nom LIKE :q OR p.categorie LIKE :q OR c.nom_boutique LIKE :q)";
            $params['q'] = "%$q%";
        }
        if ($commercantId > 0) {
            $sql .= " AND p.id_commercant = :c";
            $params['c'] = $commercantId;
        }
        $sql .= " ORDER BY p.created_at DESC, p.id DESC";
        $st = $this->db->prepare($sql);
        $st->execute($params);
        return $st->fetchAll();
    }

    public function find(int $id): ?array
    {
        $st = $this->db->prepare(
            "SELECT p.*, c.nom_boutique, c.ville, c.statut AS statut_commercant
             FROM produit p INNER JOIN commercant c ON c.id = p.id_commercant WHERE p.id = ?"
        );
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    /** Catalogue public : produits actifs d'un commerçant VALIDÉ uniquement */
    public function catalogue(string $q = '', string $categorie = '', int $commercantId = 0): array
    {
        $sql = "SELECT p.*, c.nom_boutique, c.ville
                FROM produit p
                INNER JOIN commercant c ON c.id = p.id_commercant
                WHERE p.actif = 1 AND c.statut = 'valide'";
        $params = [];
        if ($q !== '')            { $sql .= " AND (p.nom LIKE :q OR p.description LIKE :q)"; $params['q'] = "%$q%"; }
        if ($categorie !== '')    { $sql .= " AND p.categorie = :cat"; $params['cat'] = $categorie; }
        if ($commercantId > 0)    { $sql .= " AND p.id_commercant = :c"; $params['c'] = $commercantId; }
        $sql .= " ORDER BY p.created_at DESC, p.id DESC";
        $st = $this->db->prepare($sql);
        $st->execute($params);
        return $st->fetchAll();
    }

    public function categories(): array
    {
        return $this->db->query(
            "SELECT DISTINCT p.categorie FROM produit p
             INNER JOIN commercant c ON c.id = p.id_commercant
             WHERE p.actif = 1 AND c.statut = 'valide' ORDER BY p.categorie"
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
            "INSERT INTO produit (id_commercant,nom,description,categorie,prix,prix_promo,stock,image,actif)
             VALUES (:id_commercant,:nom,:description,:categorie,:prix,:prix_promo,:stock,:image,:actif)"
        );
        $st->execute($this->bind($d));
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $d): void
    {
        $st = $this->db->prepare(
            "UPDATE produit SET id_commercant=:id_commercant, nom=:nom, description=:description,
             categorie=:categorie, prix=:prix, prix_promo=:prix_promo, stock=:stock, image=:image, actif=:actif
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
            'categorie' => $d['categorie'],
            'prix' => $d['prix'],
            'prix_promo' => ($d['prix_promo'] ?? '') !== '' ? $d['prix_promo'] : null,
            'stock' => (int)$d['stock'],
            'image' => $d['image'] ?? null,
            'actif' => (int)$d['actif'],
        ];
    }
}
