<?php

class ReclamationModel
{
    private int $id = 0;
    private int $userId = 0;
    private string $sujet = '';
    private string $description = '';
    private string $type = '';
    private string $statut = 'en attente';
    private string $dateCreation = '';
    private array $reponses = [];

    public function getId(): int
    {
        return $this->id;
    }

    public function getUserId(): int
    {
        return $this->userId;
    }

    public function getSujet(): string
    {
        return $this->sujet;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getStatut(): string
    {
        return $this->statut;
    }

    public function getDateCreation(): string
    {
        return $this->dateCreation;
    }

    /** @return ReponseModel[] */
    public function getReponses(): array
    {
        return $this->reponses;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setUserId(int $userId): void
    {
        $this->userId = $userId;
    }

    public function setSujet(string $sujet): void
    {
        $this->sujet = $sujet;
    }

    public function setDescription(string $description): void
    {
        $this->description = $description;
    }

    public function setType(string $type): void
    {
        $this->type = $type;
    }

    public function setStatut(string $statut): void
    {
        $this->statut = $statut;
    }

    public function setDateCreation(string $dateCreation): void
    {
        $this->dateCreation = $dateCreation;
    }

    public function addReponse(ReponseModel $reponse): void
    {
        $this->reponses[] = $reponse;
    }

    public static function fromArray(array $row): self
    {
        $reclamation = new self();

        $reclamation->setId((int) ($row['id'] ?? 0));
        $reclamation->setUserId((int) ($row['id_user'] ?? 0));
        $reclamation->setSujet((string) ($row['sujet'] ?? ''));
        $reclamation->setDescription((string) ($row['description'] ?? ''));
        $reclamation->setType((string) ($row['type'] ?? ''));
        $reclamation->setStatut((string) ($row['statut'] ?? 'en attente'));
        $reclamation->setDateCreation((string) ($row['date_creation'] ?? ''));

        return $reclamation;
    }
}