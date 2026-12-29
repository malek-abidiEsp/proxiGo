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

                    DATEDIFF(
                        contracts.end_date,
                        CURDATE()
                    ) AS days_remaining,

                    CASE

                        WHEN contracts.end_date < CURDATE()
                            THEN 'expired'

                        WHEN contracts.start_date > CURDATE()
                            THEN 'upcoming'

                        WHEN DATEDIFF(
                            contracts.end_date,
                            CURDATE()
                        ) <= " . self::EXPIRING_DAYS . "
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
    // READ ONE CONTRACT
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
    // CHECK PARTNER
    // =========================================================

    private function findPartner(int $partnerId): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, status
             FROM partners
             WHERE id = :id
             LIMIT 1'
        );

        $stmt->execute([
            'id' => $partnerId
        ]);

        $row = $stmt->fetch();

        return $row ?: null;
    }

    // =========================================================
    // CSRF TOKEN VALIDATION
    // =========================================================

    private function validToken(array $post): bool
    {
        $token = $post['csrf_token'] ?? null;

        return is_string($token)
            && $this->auth->verifyCsrfToken($token);
    }

    // =========================================================
    // DATE VALIDATION
    // =========================================================

    private function isValidDate(string $date): bool
    {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/D', $date)) {
            return false;
        }

        if ((int) substr($date, 0, 4) < 1000) {
            return false;
        }

        $parsed = DateTime::createFromFormat(
            '!Y-m-d',
            $date
        );

        return $parsed !== false
            && $parsed->format('Y-m-d') === $date;
    }

    // =========================================================
    // PHP FORM VALIDATION
    // =========================================================

    private function validate(
        array $post,
        bool $isEdit = false
    ): array
    {
        $errors = [];

        // Check submitted data types

        $fields = [
            'partner_id',
            'title',
            'start_date',
            'end_date',
            'status',
            'renewal_date'
        ];

        foreach ($fields as $field) {

            if (isset($post[$field])
                && !is_string($post[$field])) {

                return ['Invalid form data.'];
            }
        }

        // Get submitted values

        $partnerId = filter_var(
            $post['partner_id'] ?? '',
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        $title = trim($post['title'] ?? '');

        $startDate = trim($post['start_date'] ?? '');

        $endDate = trim($post['end_date'] ?? '');

        $status = $post['status'] ?? '';

        $renewalDate = trim(
            $post['renewal_date'] ?? ''
        );

        $today = date('Y-m-d');

        // -----------------------------------------------------
        // PARTNER VALIDATION
        // -----------------------------------------------------

        $partner = $partnerId !== false
            ? $this->findPartner($partnerId)
            : null;

        if (!$partner) {

            $errors[] = 'Please select a valid partner.';

        } elseif (
            (!$isEdit || $endDate >= $today)
            && $partner['status'] !== 'active'
        ) {

            $errors[] = 'Please select an active partner.';
        }

        // -----------------------------------------------------
        // TITLE VALIDATION
        // -----------------------------------------------------

        if (
            mb_strlen($title) < 2 ||
            mb_strlen($title) > 150
        ) {

            $errors[] =
                'Contract title must be between 2 and 150 characters.';
        }

        // -----------------------------------------------------
        // START DATE VALIDATION
        // -----------------------------------------------------

        $validStartDate = $this->isValidDate($startDate);

        if (!$validStartDate) {

            $errors[] =
                'Please enter a valid start date.';
        }

        // -----------------------------------------------------
        // END DATE VALIDATION
        // -----------------------------------------------------

        $validEndDate = $this->isValidDate($endDate);

        if (!$validEndDate) {

            $errors[] =
                'Please enter a valid end date.';
        }

        // -----------------------------------------------------
        // DATE COMPARISON
        // -----------------------------------------------------

        if ($validStartDate && $validEndDate) {

            if ($endDate <= $startDate) {

                $errors[] =
                    'End date must be after start date.';
            }
        }

        // -----------------------------------------------------
        // STATUS VALIDATION
        // -----------------------------------------------------

        if (!in_array($status, self::STATUSES, true)) {

            $errors[] = 'Invalid contract status.';

        } elseif (
            $status === 'expired'
            && $validEndDate
            && $endDate >= $today
        ) {

            $errors[] =
                'A contract with a current or future end date cannot be expired.';
        }

        // -----------------------------------------------------
        // RENEWAL DATE VALIDATION
        // -----------------------------------------------------

        if ($renewalDate !== '') {

            if (!$this->isValidDate($renewalDate)) {

                $errors[] = 'Invalid renewal date.';

            } else {

                if ($renewalDate > $today) {

                    $errors[] =
                        'Renewal date cannot be in the future.';
                }

                if (
                    $validEndDate
                    && $renewalDate > $endDate
                ) {

                    $errors[] =
                        'Renewal date cannot be after the end date.';
                }
            }
        }

        return $errors;
    }

    // =========================================================
    // PREPARE FORM VALUES
    // =========================================================

    private function values(array $post): array
    {
        $renewalDate = trim(
            $post['renewal_date'] ?? ''
        );

        return [
            'partner_id' => (int) $post['partner_id'],

            'title' => trim($post['title']),

            'start_date' => trim($post['start_date']),

            'end_date' => trim($post['end_date']),

            'status' => $post['status'],

            'renewal_date' => $renewalDate !== ''
                ? $renewalDate
                : null
        ];
    }

    // =========================================================
    // CREATE CONTRACT
    // =========================================================

    public function create(array $post): array
    {
        AuthController::requireRole('admin');

        if (!$this->validToken($post)) {

            return [
                'Invalid security token. Please try again.'
            ];
        }

        $errors = $this->validate($post);

        if (!empty($errors)) {

            return $errors;
        }

        try {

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

            $ok = $stmt->execute(
                $this->values($post)
            );

            return $ok
                ? []
                : ['An error occurred while creating the contract.'];

        } catch (PDOException $e) {

            return [
                'An error occurred while creating the contract.'
            ];
        }
    }

    // =========================================================
    // UPDATE CONTRACT
    // =========================================================

    public function update(int $id, array $post): array
    {
        AuthController::requireRole('admin');

        if (!$this->validToken($post)) {

            return [
                'Invalid security token. Please try again.'
            ];
        }

        if (!$this->findById($id)) {

            return ['Contract not found.'];
        }

        $errors = $this->validate($post, true);

        if (!empty($errors)) {

            return $errors;
        }

        try {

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

            $values = $this->values($post);

            $values['id'] = $id;

            $ok = $stmt->execute($values);

            return $ok
                ? []
                : ['An error occurred while updating the contract.'];

        } catch (PDOException $e) {

            return [
                'An error occurred while updating the contract.'
            ];
        }
    }

    // =========================================================
    // RENEW CONTRACT
    // =========================================================

    public function renew(int $id, array $post): array
    {
        AuthController::requireRole('admin');

        if (!$this->validToken($post)) {

            return [
                'Invalid security token. Please try again.'
            ];
        }

        // Find contract

        $contract = $this->findById($id);

        if (!$contract) {

            return ['Contract not found.'];
        }

        // Check associated partner

        $partner = $this->findPartner(
            $contract->getPartnerId()
        );

        if (
            !$partner ||
            $partner['status'] !== 'active'
        ) {

            return [
                'Cannot renew a contract associated with an inactive partner.'
            ];
        }

        // Get new end date

        $newEndDate = $post['new_end_date'] ?? '';

        if (
            !is_string($newEndDate)
            || !$this->isValidDate($newEndDate)
        ) {

            return [
                'Please enter a valid new end date.'
            ];
        }

        // Compare with current end date

        if ($newEndDate <= $contract->getEndDate()) {

            return [
                'The new end date must be after the current end date.'
            ];
        }

        // New date must be in the future

        if ($newEndDate <= date('Y-m-d')) {

            return [
                'The new end date must be in the future.'
            ];
        }

        try {

            $stmt = $this->db->prepare(
                "UPDATE contracts

                 SET end_date = :new_end_date,
                     renewal_date = CURDATE(),
                     status = 'renewed'

                 WHERE id = :id

                   AND end_date = :old_end_date

                   AND :future_date > CURDATE()

                   AND EXISTS (
                       SELECT 1
                       FROM partners
                       WHERE partners.id = contracts.partner_id
                       AND partners.status = 'active'
                   )"
            );

            $stmt->execute([
                'new_end_date' => $newEndDate,

                'id' => $id,

                'old_end_date' =>
                    $contract->getEndDate(),

                'future_date' => $newEndDate
            ]);

            return $stmt->rowCount() === 1
                ? []
                : [
                    'Unable to renew the contract. Reload the page and try again.'
                ];

        } catch (PDOException $e) {

            return [
                'An error occurred while renewing the contract.'
            ];
        }
    }

    // =========================================================
    // DELETE CONTRACT
    // =========================================================

    public function delete(int $id, array $post): array
    {
        AuthController::requireRole('admin');

        if (!$this->validToken($post)) {

            return [
                'Invalid security token. Please try again.'
            ];
        }

        if (!$this->findById($id)) {

            return ['Contract not found.'];
        }

        try {

            $stmt = $this->db->prepare(
                'DELETE FROM contracts
                 WHERE id = :id'
            );

            $stmt->execute([
                'id' => $id
            ]);

            return $stmt->rowCount() === 1
                ? []
                : ['Contract could not be deleted.'];

        } catch (PDOException $e) {

            return [
                'An error occurred while deleting the contract.'
            ];
        }
    }
}