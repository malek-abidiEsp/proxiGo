
<?php

class LivreurModel
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    // Afficher tous les livreurs
    public function getAll()
    {
        $sql = "SELECT l.*, u.username, u.email
                FROM livreur l
                INNER JOIN users u ON l.user_id = u.id
                ORDER BY l.id DESC";

        $stmt = $this->db->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Afficher un livreur par ID
    public function getById($id)
    {
        $stmt = $this->db->prepare(
            "SELECT l.*, u.username, u.email
             FROM livreur l
             INNER JOIN users u ON l.user_id = u.id
             WHERE l.id = ?"
        );

        $stmt->execute([(int)$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Ajouter un livreur
    public function add($user_id, $nom, $telephone, $zone, $vehicule)
    {
        $user_id = (int)$user_id;
        $nom = trim($nom);
        $telephone = trim($telephone);
        $zone = trim($zone);
        $vehicule = trim($vehicule);

        if (
            $user_id <= 0 ||
            $nom === '' ||
            !preg_match('/^[0-9]{8}$/', $telephone) ||
            $zone === ''
        ) {
            return false;
        }

        $check = $this->db->prepare(
            "SELECT COUNT(*) FROM livreur WHERE user_id = ?"
        );
        $check->execute([$user_id]);

        if ((int)$check->fetchColumn() > 0) {
            return false;
        }

        $checkUser = $this->db->prepare(
            "SELECT COUNT(*) FROM users WHERE id = ?"
        );
        $checkUser->execute([$user_id]);

        if ((int)$checkUser->fetchColumn() === 0) {
            return false;
        }

        $sql = "INSERT INTO livreur
                (user_id, nom, telephone, zone, disponibilite, vehicule)
                VALUES (?, ?, ?, ?, 1, ?)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            $user_id,
            $nom,
            $telephone,
            $zone,
            $vehicule
        ]);
    }

    // Modifier un livreur
    public function update($id, $nom, $telephone, $zone, $vehicule)
    {
        $id = (int)$id;
        $nom = trim($nom);
        $telephone = trim($telephone);
        $zone = trim($zone);
        $vehicule = trim($vehicule);

        if (
            $id <= 0 ||
            $nom === '' ||
            !preg_match('/^[0-9]{8}$/', $telephone) ||
            $zone === ''
        ) {
            return false;
        }

        $sql = "UPDATE livreur
                SET nom = ?, telephone = ?, zone = ?, vehicule = ?
                WHERE id = ?";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            $nom,
            $telephone,
            $zone,
            $vehicule,
            $id
        ]);
    }

    // Modifier la disponibilité
    public function updateDisponibilite($id, $disponibilite)
    {
        $id = (int)$id;

        if ($id <= 0 || !in_array((int)$disponibilite, [0, 1], true)) {
            return false;
        }

        $stmt = $this->db->prepare(
            "UPDATE livreur SET disponibilite = ? WHERE id = ?"
        );

        return $stmt->execute([(int)$disponibilite, $id]);
    }

    // Supprimer un livreur
    public function delete($id)
    {
        $id = (int)$id;

        if ($id <= 0) {
            return false;
        }

        $check = $this->db->prepare(
            "SELECT COUNT(*) FROM livraison
             WHERE id_livreur = ?
             AND statut IN ('en_attente', 'acceptee', 'en_cours')"
        );
        $check->execute([$id]);

        if ((int)$check->fetchColumn() > 0) {
            return false;
        }

        $stmt = $this->db->prepare(
            "DELETE FROM livreur WHERE id = ?"
        );

        return $stmt->execute([$id]);
    }
}
