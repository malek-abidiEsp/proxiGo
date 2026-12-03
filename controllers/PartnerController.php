<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/PartnerModel.php';
require_once __DIR__ . '/AuthController.php';

class PartnerController
{
    private PDO $db;
    private AuthController $auth;

    public const STATUSES = ['active', 'inactive'];

    public function __construct(AuthController $auth)
    {
        $this->db = Database::getConnexion();
        $this->auth = $auth;
    }

    // ==============================================================
    // READ
    // ==============================================================

    /** @return PartnerModel[] */
    public function findAll(): array
    {
        $stmt = $this->db->query(
            'SELECT * FROM partners ORDER BY id ASC'
        );

        return array_map(
            fn(array $row) => PartnerModel::fromArray($row),
            $stmt->fetchAll()
        );
    }

    public function findById(int $id): ?PartnerModel
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM partners WHERE id = :id LIMIT 1'
        );

        $stmt->execute(['id' => $id]);

        $row = $stmt->fetch();

        return $row
            ? PartnerModel::fromArray($row)
            : null;
    }

    // ==============================================================
    // VALIDATION
    // ==============================================================

    private function validate(array $post): array
    {
        $errors = [];

        $name = trim($post['name'] ?? '');
        $email = trim($post['email'] ?? '');
        $phone = trim($post['phone'] ?? '');
        $address = trim($post['address'] ?? '');
        $status = $post['status'] ?? '';

        if ($name === '' || strlen($name) < 2 || strlen($name) > 100) {
            $errors[] = 'Partner name must be between 2 and 100 characters.';
        }

        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Invalid email address.';
        }

        if (strlen($phone) > 30) {
            $errors[] = 'Phone number is too long.';
        }

        if (strlen($address) > 255) {
            $errors[] = 'Address is too long.';
        }

        if (!in_array($status, self::STATUSES, true)) {
            $errors[] = 'Invalid partner status.';
        }

        return $errors;
    }

    // ==============================================================
    // CREATE
    // ==============================================================

    public function create(array $post): array
    {
        if (!$this->auth->verifyCsrfToken($post['csrf_token'] ?? null)) {
            return ['Invalid security token. Please try again.'];
        }

        $errors = $this->validate($post);

        if (!empty($errors)) {
            return $errors;
        }

        $stmt = $this->db->prepare(
            'INSERT INTO partners
            (name, email, phone, address, status)
            VALUES
            (:name, :email, :phone, :address, :status)'
        );

        $ok = $stmt->execute([
            'name' => trim($post['name']),
            'email' => trim($post['email'] ?? ''),
            'phone' => trim($post['phone'] ?? ''),
            'address' => trim($post['address'] ?? ''),
            'status' => $post['status'],
        ]);

        return $ok
            ? []
            : ['An error occurred while creating the partner.'];
    }

    // ==============================================================
    // UPDATE
    // ==============================================================

    public function update(int $id, array $post): array
    {
        if (!$this->auth->verifyCsrfToken($post['csrf_token'] ?? null)) {
            return ['Invalid security token. Please try again.'];
        }

        if (!$this->findById($id)) {
            return ['Partner not found.'];
        }

        $errors = $this->validate($post);

        if (!empty($errors)) {
            return $errors;
        }

        $stmt = $this->db->prepare(
            'UPDATE partners
             SET name = :name,
                 email = :email,
                 phone = :phone,
                 address = :address,
                 status = :status
             WHERE id = :id'
        );

        $ok = $stmt->execute([
            'name' => trim($post['name']),
            'email' => trim($post['email'] ?? ''),
            'phone' => trim($post['phone'] ?? ''),
            'address' => trim($post['address'] ?? ''),
            'status' => $post['status'],
            'id' => $id,
        ]);

        return $ok
            ? []
            : ['An error occurred while updating the partner.'];
    }

    // ==============================================================
    // DELETE
    // ==============================================================

    public function delete(int $id, array $post): array
    {
        if (!$this->auth->verifyCsrfToken($post['csrf_token'] ?? null)) {
            return ['Invalid security token. Please try again.'];
        }

        if (!$this->findById($id)) {
            return ['Partner not found.'];
        }

        $stmt = $this->db->prepare(
            'DELETE FROM partners WHERE id = :id'
        );

        $ok = $stmt->execute(['id' => $id]);

        return $ok
            ? []
            : ['An error occurred while deleting the partner.'];
    }
}