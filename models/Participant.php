<?php

class Participant
{
    private ?int $id = null;
    private int $id_evenement;
    private int $id_user;
    private string $statut;
    private int $presence;

    public function __construct(
        int $id_evenement,
        int $id_user,
        string $statut,
        int $presence
    ) {
        $this->id_evenement = $id_evenement;
        $this->id_user = $id_user;
        $this->statut = $statut;
        $this->presence = $presence;
    }

    public function getId(): ?int { return $this->id; }
    public function getIdEvenement(): int { return $this->id_evenement; }
    public function getIdUser(): int { return $this->id_user; }
    public function getStatut(): string { return $this->statut; }
    public function getPresence(): int { return $this->presence; }

    public function setId(int $id): void { $this->id = $id; }
    public function setIdEvenement(int $id_evenement): void { $this->id_evenement = $id_evenement; }
    public function setIdUser(int $id_user): void { $this->id_user = $id_user; }
    public function setStatut(string $statut): void { $this->statut = $statut; }
    public function setPresence(int $presence): void { $this->presence = $presence; }
}
