<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/ContractModel.php';
require_once __DIR__ . '/../models/PartnerModel.php';
require_once __DIR__ . '/AuthController.php';

class ContractController
{
    private PDO $db;
    private AuthController $auth;

    public const STATUSES = [
        'active',
        'expired',
        'renewed'
    ];

    public const EXPIRING_DAYS = 30;

    public function __construct(AuthController $auth)
    {
        $this->db = Database::getConnexion();
        $this->auth = $auth;
    }

    // =========================================================
    // AUTOMATIC CONTRACT STATUS
    // =========================================================

    public function updateExpiredContracts(): void
    {
        $stmt = $this->db->prepare(
            "UPDATE contracts
             SET status = 'expired'
             WHERE end_date < CURDATE()
             AND status IN ('active', 'renewed')"
        );

        $stmt->execute();
    }

    // =========================================================
    // READ ALL + CONTRACT MONITORING
    // =========================================================

    public function findAll(): array
    {
        $this->updateExpiredContracts();

        $stmt = $this->db->query(
            "SELECT contracts.*,
                    partners.name AS partner_name,
                    DATEDIFF(contracts.end_date, CURDATE())
                        AS days_remaining,

                    CASE
                        WHEN contracts.end_date < CURDATE()
                            THEN 'expired'

                        WHEN contracts.start_date > CURDATE()
                            THEN 'upcoming'

                        WHEN DATEDIFF(
                            contracts.end_date,
                            CURDATE()
                        ) <= 30
                            THEN 'expiring_soon'

                        WHEN contracts.status = 'renewed'
                            THEN 'renewed'

                        ELSE 'active'
                    END AS display_status

             FROM contracts

             INNER JOIN partners
                ON contracts.partner_id = partners.id

             ORDER BY contracts.end_date ASC"
        );

        return $stmt->fetchAll();
    }

    // =========================================================
    // CONTRACT STATISTICS
    // =========================================================

    public function getStatistics(): array
    {
        $contracts = $this->findAll();

        $stats = [
            'total' => count($contracts),
            'active' => 0,
            'expired' => 0,
            'expiring_soon' => 0,
            'renewed' => 0,
            'upcoming' => 0
        ];

        foreach ($contracts as $contract) {

            $status = $contract['display_status'];

            if (isset($stats[$status])) {
                $stats[$status]++;
            }
        }

        return $stats;
    }

    // =========================================================
    // READ ONE
    // =========================================================

    public function findById(int $id): ?ContractModel
    {
        $stmt = $this->db->prepare(
            'SELECT *
             FROM contracts
             WHERE id = :id
             LIMIT 1'
        );

        $stmt->execute([
            'id' => $id
        ]);

        $row = $stmt->fetch();

        return $row
            ? ContractModel::fromArray($row)
            : null;
    }

    // =========================================================
    // GET ALL PARTNERS
    // =========================================================

    public function getPartners(): array
    {
        $stmt = $this->db->query(
            'SELECT *
             FROM partners
             ORDER BY name ASC'
        );

        return array_map(
            fn(array $row) => PartnerModel::fromArray($row),
            $stmt->fetchAll()
        );
    }

    // =========================================================
    // DATE VALIDATION
    // =========================================================

    private function isValidDate(string $date): bool
    {
        $parsed = DateTime::createFromFormat('!Y-m-d', $date);

        return $parsed !== false
            && $parsed->format('Y-m-d') === $date;
    }

    // =========================================================
    // VALIDATION
    // =========================================================

    private function validate(array $post): array
    {
        $errors = [];

        $partnerId = (int) ($post['partner_id'] ?? 0);
        $title = trim($post['title'] ?? '');
        $startDate = trim($post['start_date'] ?? '');
        $endDate = trim($post['end_date'] ?? '');
        $status = $post['status'] ?? '';
        $renewalDate = trim($post['renewal_date'] ?? '');

        // Partner

        if (
            $partnerId <= 0 ||
            !$this->partnerExists($partnerId)
        ) {
            $errors[] = 'Please select a valid partner.';
        }

        // Title

        if (strlen($title) < 2 || strlen($title) > 150) {
            $errors[] = 'Contract title must be between 2 and 150 characters.';
        }

        // Start date

        if (!$this->isValidDate($startDate)) {
            $errors[] = 'Please enter a valid start date.';
        }

        // End date

        if (!$this->isValidDate($endDate)) {
            $errors[] = 'Please enter a valid end date.';
        }

        // Date comparison

        if (
            $this->isValidDate($startDate) &&
            $this->isValidDate($endDate)
        ) {
            if ($endDate < $startDate) {
                $errors[] = 'End date must not be before start date.';
            }
        }

        // Status

        if (!in_array($status, self::STATUSES, true)) {
            $errors[] = 'Invalid contract status.';
        }

        // Renewal date

        if ($renewalDate !== '') {

            if (!$this->isValidDate($renewalDate)) {

                $errors[] = 'Invalid renewal date.';


            }
        }

        return $errors;
    }

    // =========================================================
    // CHECK PARTNER
    // =========================================================

    private function partnerExists(int $partnerId): bool
    {
        $stmt = $this->db->prepare(
            'SELECT id
             FROM partners
             WHERE id = :id
             LIMIT 1'
        );

        $stmt->execute([
            'id' => $partnerId
        ]);

        return (bool) $stmt->fetch();
    }

    // =========================================================
    // CREATE
    // =========================================================

    public function create(array $post): array
    {
        if (
            !$this->auth->verifyCsrfToken(
                $post['csrf_token'] ?? null
            )
        ) {
            return ['Invalid security token. Please try again.'];
        }

        $errors = $this->validate($post);

        if (!empty($errors)) {
            return $errors;
        }

        $stmt = $this->db->prepare(
            'INSERT INTO contracts
            (
                partner_id,
                title,
                start_date,
                end_date,
                status,
                renewal_date
            )
            VALUES
            (
                :partner_id,
                :title,
                :start_date,
                :end_date,
                :status,
                :renewal_date
            )'
        );

        $ok = $stmt->execute([
            'partner_id' => (int) $post['partner_id'],
            'title' => trim($post['title']),
            'start_date' => trim($post['start_date']),
            'end_date' => trim($post['end_date']),
            'status' => $post['status'],

            'renewal_date' =>
                trim($post['renewal_date'] ?? '') !== ''
                    ? trim($post['renewal_date'])
                    : null
        ]);

        return $ok
            ? []
            : ['An error occurred while creating the contract.'];
    }

    // =========================================================
    // UPDATE
    // =========================================================

    public function update(int $id, array $post): array
    {
        if (
            !$this->auth->verifyCsrfToken(
                $post['csrf_token'] ?? null
            )
        ) {
            return ['Invalid security token. Please try again.'];
        }

        if (!$this->findById($id)) {
            return ['Contract not found.'];
        }

        $errors = $this->validate($post);

        if (!empty($errors)) {
            return $errors;
        }

        $stmt = $this->db->prepare(
            'UPDATE contracts
             SET partner_id = :partner_id,
                 title = :title,
                 start_date = :start_date,
                 end_date = :end_date,
                 status = :status,
                 renewal_date = :renewal_date
             WHERE id = :id'
        );

        $ok = $stmt->execute([
            'partner_id' => (int) $post['partner_id'],
            'title' => trim($post['title']),
            'start_date' => trim($post['start_date']),
            'end_date' => trim($post['end_date']),
            'status' => $post['status'],

            'renewal_date' =>
                trim($post['renewal_date'] ?? '') !== ''
                    ? trim($post['renewal_date'])
                    : null,

            'id' => $id
        ]);

        return $ok
            ? []
            : ['An error occurred while updating the contract.'];
    }

    // =========================================================
    // RENEW CONTRACT
    // =========================================================

    public function renew(int $id, array $post): array
    {
        AuthController::requireRole('admin');

        $token = $post['csrf_token'] ?? null;
        if (!is_string($token) || !$this->auth->verifyCsrfToken($token)) {
            return ['Invalid security token. Please try again.'];
        }

        $contract = $this->findById($id);
        if (!$contract) {
            return ['Contract not found.'];
        }

        $newEndDate = $post['new_end_date'] ?? '';
        if (!is_string($newEndDate) || !$this->isValidDate($newEndDate)) {
            return ['Please enter a valid new end date.'];
        }

        if ($newEndDate <= $contract->getEndDate()) {
            return ['The new end date must be after the current end date.'];
        }

        $stmt = $this->db->prepare(
            "UPDATE contracts
             SET end_date = :new_end_date,
                 renewal_date = CURDATE(),
                 status = 'renewed'
             WHERE id = :id
               AND end_date = :old_end_date
               AND :future_date > CURDATE()"
        );

        $stmt->execute([
            'new_end_date' => $newEndDate,
            'id' => $id,
            'old_end_date' => $contract->getEndDate(),
            'future_date' => $newEndDate
        ]);

        return $stmt->rowCount() === 1
            ? []
            : ['Choose a future end date or reload the contract and try again.'];
    }

    // =========================================================
    // DELETE
    // =========================================================

    public function delete(int $id, array $post): array
    {
        if (
            !$this->auth->verifyCsrfToken(
                $post['csrf_token'] ?? null
            )
        ) {
            return ['Invalid security token. Please try again.'];
        }

        if (!$this->findById($id)) {
            return ['Contract not found.'];
        }

        $stmt = $this->db->prepare(
            'DELETE FROM contracts
             WHERE id = :id'
        );

        $ok = $stmt->execute([
            'id' => $id
        ]);

        return $ok
            ? []
            : ['An error occurred while deleting the contract.'];
    }
}