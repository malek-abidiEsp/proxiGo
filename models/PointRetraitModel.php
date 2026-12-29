
<?php

class PointRetraitModel
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    // Afficher tous les points de retrait
    public function getAll()
    {
        $stmt = $this->db->query(
            "SELECT * FROM point_retrait ORDER BY id DESC"
        );

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Afficher un point de retrait par ID
    public function getById($id)
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM point_retrait WHERE id = ?"
        );

        $stmt->execute([(int)$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Ajouter un point de retrait
    public function add($nom, $adresse, $horaires, $latitude = null, $longitude = null)
    {
        $nom = trim($nom);
        $adresse = trim($adresse);
        $horaires = trim($horaires);

        if ($nom === '' || $adresse === '' || $horaires === '') {
            return false;
        }

        $stmt = $this->db->prepare(
            "INSERT INTO point_retrait (nom, adresse, horaires, latitude, longitude)
             VALUES (?, ?, ?, ?, ?)"
        );

        return $stmt->execute([$nom, $adresse, $horaires, $latitude, $longitude]);
    }

    // Modifier un point de retrait
    public function update($id, $nom, $adresse, $horaires, $latitude = null, $longitude = null)
    {
        $id = (int)$id;
        $nom = trim($nom);
        $adresse = trim($adresse);
        $horaires = trim($horaires);

        if ($id <= 0 || $nom === '' || $adresse === '' || $horaires === '') {
            return false;
        }

        $stmt = $this->db->prepare(
            "UPDATE point_retrait
             SET nom = ?, adresse = ?, horaires = ?, latitude = ?, longitude = ?
             WHERE id = ?"
        );

        return $stmt->execute([$nom, $adresse, $horaires, $latitude, $longitude, $id]);
    }

    // Supprimer un point de retrait
    public function delete($id)
    {
        $id = (int)$id;

        if ($id <= 0) {
            return false;
        }

        // EmpÃªcher la suppression si un retrait utilise ce point
        $check = $this->db->prepare(
            "SELECT COUNT(*) FROM livraison WHERE id_point_retrait = ?"
        );

        $check->execute([$id]);

        if ((int)$check->fetchColumn() > 0) {
            return false;
        }

        $stmt = $this->db->prepare(
            "DELETE FROM point_retrait WHERE id = ?"
        );

        return $stmt->execute([$id]);
    }
}

