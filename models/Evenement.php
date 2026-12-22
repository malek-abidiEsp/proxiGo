<?php

class Evenement
{
    private ?int $id = null;
    private string $titre;
    private ?string $description;
    private string $date_debut;
    private string $date_fin;
    private string $lieu;
    private ?string $ville;
    private string $categorie;
    private int $capacite_max;
    private ?string $image;
    private string $statut;
    private ?int $created_by;
    private ?int $id_commercant;

    public function __construct(
        string $titre,
        ?string $description,
        string $date_debut,
        string $date_fin,
        string $lieu,
        ?string $ville,
        string $categorie,
        int $capacite_max,
        ?string $image,
        string $statut,
        ?int $created_by,
        ?int $id_commercant
    ) {
        $this->titre = $titre;
        $this->description = $description;
        $this->date_debut = $date_debut;
        $this->date_fin = $date_fin;
        $this->lieu = $lieu;
        $this->ville = $ville;
        $this->categorie = $categorie;
        $this->capacite_max = $capacite_max;
        $this->image = $image;
        $this->statut = $statut;
        $this->created_by = $created_by;
        $this->id_commercant = $id_commercant;
    }

    public function getId(): ?int { return $this->id; }
    public function getTitre(): string { return $this->titre; }
    public function getDescription(): ?string { return $this->description; }
    public function getDateDebut(): string { return $this->date_debut; }
    public function getDateFin(): string { return $this->date_fin; }
    public function getLieu(): string { return $this->lieu; }
    public function getVille(): ?string { return $this->ville; }
    public function getCategorie(): string { return $this->categorie; }
    public function getCapaciteMax(): int { return $this->capacite_max; }
    public function getImage(): ?string { return $this->image; }
    public function getStatut(): string { return $this->statut; }
    public function getCreatedBy(): ?int { return $this->created_by; }
    public function getIdCommercant(): ?int { return $this->id_commercant; }

    public function setId(int $id): void { $this->id = $id; }
    public function setTitre(string $titre): void { $this->titre = $titre; }
    public function setDescription(?string $description): void { $this->description = $description; }
    public function setDateDebut(string $date_debut): void { $this->date_debut = $date_debut; }
    public function setDateFin(string $date_fin): void { $this->date_fin = $date_fin; }
    public function setLieu(string $lieu): void { $this->lieu = $lieu; }
    public function setVille(?string $ville): void { $this->ville = $ville; }
    public function setCategorie(string $categorie): void { $this->categorie = $categorie; }
    public function setCapaciteMax(int $capacite_max): void { $this->capacite_max = $capacite_max; }
    public function setImage(?string $image): void { $this->image = $image; }
    public function setStatut(string $statut): void { $this->statut = $statut; }
    public function setCreatedBy(?int $created_by): void { $this->created_by = $created_by; }
    public function setIdCommercant(?int $id_commercant): void { $this->id_commercant = $id_commercant; }
}
