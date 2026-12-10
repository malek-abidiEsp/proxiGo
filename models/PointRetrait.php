<?php

class PointRetrait
{
    private int $id;
    private string $nom;
    private string $adresse;
    private string $horaires;

    public function __construct(string $nom, string $adresse, string $horaires)
    {
        $this->id = 0;
        $this->nom = $nom;
        $this->adresse = $adresse;
        $this->horaires = $horaires;
    }

    public function getId(): int { return $this->id; }
    public function getNom(): string { return $this->nom; }
    public function getAdresse(): string { return $this->adresse; }
    public function getHoraires(): string { return $this->horaires; }

    public function setId(int $id): void { $this->id = $id; }
    public function setNom(string $nom): void { $this->nom = $nom; }
    public function setAdresse(string $adresse): void { $this->adresse = $adresse; }
    public function setHoraires(string $horaires): void { $this->horaires = $horaires; }

    public static function fromArray(array $row): self
    {
        $point = new self(
            (string) $row['nom'],
            (string) $row['adresse'],
            (string) $row['horaires']
        );

        $point->setId((int) $row['id']);

        return $point;
    }
}
