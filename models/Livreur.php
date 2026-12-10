<?php

class Livreur
{
    private int $id;
    private int $userId;
    private string $nom;
    private string $telephone;
    private string $zone;
    private int $disponibilite;
    private string $vehicule;
    private float $noteMoyenne;
    private int $nbLivraisons;

    public function __construct(
        int $userId,
        string $nom,
        string $telephone,
        string $zone,
        string $vehicule,
        int $disponibilite = 1,
        float $noteMoyenne = 0,
        int $nbLivraisons = 0
    ) {
        $this->id = 0;
        $this->userId = $userId;
        $this->nom = $nom;
        $this->telephone = $telephone;
        $this->zone = $zone;
        $this->disponibilite = $disponibilite;
        $this->vehicule = $vehicule;
        $this->noteMoyenne = $noteMoyenne;
        $this->nbLivraisons = $nbLivraisons;
    }

    public function getId(): int { return $this->id; }
    public function getUserId(): int { return $this->userId; }
    public function getNom(): string { return $this->nom; }
    public function getTelephone(): string { return $this->telephone; }
    public function getZone(): string { return $this->zone; }
    public function getDisponibilite(): int { return $this->disponibilite; }
    public function getVehicule(): string { return $this->vehicule; }
    public function getNoteMoyenne(): float { return $this->noteMoyenne; }
    public function getNbLivraisons(): int { return $this->nbLivraisons; }

    public function setId(int $id): void { $this->id = $id; }
    public function setUserId(int $userId): void { $this->userId = $userId; }
    public function setNom(string $nom): void { $this->nom = $nom; }
    public function setTelephone(string $telephone): void { $this->telephone = $telephone; }
    public function setZone(string $zone): void { $this->zone = $zone; }
    public function setDisponibilite(int $disponibilite): void { $this->disponibilite = $disponibilite; }
    public function setVehicule(string $vehicule): void { $this->vehicule = $vehicule; }
    public function setNoteMoyenne(float $noteMoyenne): void { $this->noteMoyenne = $noteMoyenne; }
    public function setNbLivraisons(int $nbLivraisons): void { $this->nbLivraisons = $nbLivraisons; }

    public static function fromArray(array $row): self
    {
        $livreur = new self(
            (int) $row['user_id'],
            (string) $row['nom'],
            (string) $row['telephone'],
            (string) $row['zone'],
            (string) $row['vehicule'],
            (int) ($row['disponibilite'] ?? 1),
            (float) ($row['note_moyenne'] ?? 0),
            (int) ($row['nb_livraisons'] ?? 0)
        );

        $livreur->setId((int) $row['id']);

        return $livreur;
    }
}
