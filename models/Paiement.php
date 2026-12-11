<?php
require_once __DIR__ . '/../config/database.php';

class Paiement
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function create(int $commandeId, string $methode, float $montant, string $statut, ?string $last4): string
    {
        $ref = 'PAY-' . strtoupper(bin2hex(random_bytes(5)));
        $this->db->prepare(
            "INSERT INTO paiements (commande_id, methode, montant, statut, carte_last4, reference)
             VALUES (:c, :m, :mt, :s, :l, :r)"
        )->execute([':c' => $commandeId, ':m' => $methode, ':mt' => $montant, ':s' => $statut, ':l' => $last4, ':r' => $ref]);
        return $ref;
    }

    public function updateStatut(int $commandeId, string $statut): bool
    {
        return $this->db->prepare("UPDATE paiements SET statut = :s WHERE commande_id = :c")
                        ->execute([':s' => $statut, ':c' => $commandeId]);
    }
}
