<?php

class ContractModel
{
    private int $id = 0;
    private int $partnerId = 0;
    private string $title = '';
    private string $startDate = '';
    private string $endDate = '';
    private string $status = 'active';
    private ?string $renewalDate = null;
    private string $createdAt = '';

    public function getId(): int
    {
        return $this->id;
    }

    public function getPartnerId(): int
    {
        return $this->partnerId;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getStartDate(): string
    {
        return $this->startDate;
    }

    public function getEndDate(): string
    {
        return $this->endDate;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getRenewalDate(): ?string
    {
        return $this->renewalDate;
    }

    public function getCreatedAt(): string
    {
        return $this->createdAt;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setPartnerId(int $partnerId): void
    {
        $this->partnerId = $partnerId;
    }

    public function setTitle(string $title): void
    {
        $this->title = $title;
    }

    public function setStartDate(string $startDate): void
    {
        $this->startDate = $startDate;
    }

    public function setEndDate(string $endDate): void
    {
        $this->endDate = $endDate;
    }

    public function setStatus(string $status): void
    {
        $this->status = $status;
    }

    public function setRenewalDate(?string $renewalDate): void
    {
        $this->renewalDate = $renewalDate;
    }

    public function setCreatedAt(string $createdAt): void
    {
        $this->createdAt = $createdAt;
    }

    public static function fromArray(array $row): self
    {
        $contract = new self();

        $contract->setId((int) ($row['id'] ?? 0));
        $contract->setPartnerId((int) ($row['partner_id'] ?? 0));
        $contract->setTitle((string) ($row['title'] ?? ''));
        $contract->setStartDate((string) ($row['start_date'] ?? ''));
        $contract->setEndDate((string) ($row['end_date'] ?? ''));
        $contract->setStatus((string) ($row['status'] ?? 'active'));
        $contract->setRenewalDate(
            isset($row['renewal_date']) && $row['renewal_date'] !== ''
                ? (string) $row['renewal_date']
                : null
        );
        $contract->setCreatedAt((string) ($row['created_at'] ?? ''));

        return $contract;
    }
}