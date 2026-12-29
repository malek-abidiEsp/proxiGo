<?php

class PartnerModel
{
    private int $id = 0;
    private string $name = '';
    private string $email = '';
    private string $phone = '';
    private string $address = '';
    private string $status = 'active';
    private string $createdAt = '';

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getPhone(): string
    {
        return $this->phone;
    }

    public function getAddress(): string
    {
        return $this->address;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getCreatedAt(): string
    {
        return $this->createdAt;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    public function setPhone(string $phone): void
    {
        $this->phone = $phone;
    }

    public function setAddress(string $address): void
    {
        $this->address = $address;
    }

    public function setStatus(string $status): void
    {
        $this->status = $status;
    }

    public function setCreatedAt(string $createdAt): void
    {
        $this->createdAt = $createdAt;
    }

    public static function fromArray(array $row): self
    {
        $partner = new self();

        $partner->setId((int) ($row['id'] ?? 0));
        $partner->setName((string) ($row['name'] ?? ''));
        $partner->setEmail((string) ($row['email'] ?? ''));
        $partner->setPhone((string) ($row['phone'] ?? ''));
        $partner->setAddress((string) ($row['address'] ?? ''));
        $partner->setStatus((string) ($row['status'] ?? 'active'));
        $partner->setCreatedAt((string) ($row['created_at'] ?? ''));

        return $partner;
    }
}