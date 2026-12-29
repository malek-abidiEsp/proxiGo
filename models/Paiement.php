<?php
require_once __DIR__ . '/../config/database.php';

class Paiement
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function create(
        int $commandeId,
        string $methode,
        float $montant,
        string $statut,
        ?string $last4 = null
    ): string {
        if (!in_array($methode, ['carte', 'livraison'], true)) {
            throw new InvalidArgumentException('Invalid payment method.');
        }

        if (!in_array($statut, ['en_attente', 'reussi', 'echoue', 'rembourse'], true)) {
            throw new InvalidArgumentException('Invalid payment status.');
        }

        if ($montant < 0 || ($last4 !== null && !preg_match('/^\d{4}$/', $last4))) {
            throw new InvalidArgumentException('Invalid payment information.');
        }

        $reference = 'PAY-' . strtoupper(bin2hex(random_bytes(5)));

        $stmt = $this->db->prepare(
            "INSERT INTO paiements
                (commande_id, methode, montant, statut, carte_last4, reference)
             VALUES
                (:commande_id, :methode, :montant, :statut, :last4, :reference)"
        );

        $stmt->execute([
            ':commande_id' => $commandeId,
            ':methode' => $methode,
            ':montant' => number_format($montant, 2, '.', ''),
            ':statut' => $statut,
            ':last4' => $last4,
            ':reference' => $reference
        ]);

        return $reference;
    }

    public function updateStatut(int $commandeId, string $statut): bool
    {
        if (!in_array($statut, ['en_attente', 'reussi', 'echoue', 'rembourse'], true)) {
            return false;
        }

        $stmt = $this->db->prepare(
            "UPDATE paiements SET statut = :statut WHERE commande_id = :commande_id"
        );

        return $stmt->execute([
            ':statut' => $statut,
            ':commande_id' => $commandeId
        ]);
    }
}
