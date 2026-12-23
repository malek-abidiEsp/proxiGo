<?php

class ReponseModel
{
    private int $id = 0;
    private int $reclamationId = 0;
    private string $message = '';
    private string $dateReponse = '';

    public function getId(): int
    {
        return $this->id;
    }

    public function getReclamationId(): int
    {
        return $this->reclamationId;
    }

    public function getMessage(): string
    {
        return $this->message;
    }

    public function getDateReponse(): string
    {
        return $this->dateReponse;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setReclamationId(int $reclamationId): void
    {
        $this->reclamationId = $reclamationId;
    }

    public function setMessage(string $message): void
    {
        $this->message = $message;
    }

    public function setDateReponse(string $dateReponse): void
    {
        $this->dateReponse = $dateReponse;
    }

    public static function fromArray(array $row): self
    {
        $reponse = new self();

        $reponse->setId((int) ($row['id'] ?? 0));
        $reponse->setReclamationId((int) ($row['id_reclamation'] ?? 0));
        $reponse->setMessage((string) ($row['message'] ?? ''));
        $reponse->setDateReponse((string) ($row['date_reponse'] ?? ''));

        return $reponse;
    }
}