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

    /** @return PartnerModel[] */
    public function findAll(): array
    {
        $stmt = $this->db->query('SELECT * FROM partners ORDER BY id ASC');
        return array_map(fn(array $row) => PartnerModel::fromArray($row), $stmt->fetchAll());
    }

    /** @return PartnerModel[] */
    public function findActivePartners(string $search = ''): array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM partners
             WHERE status = 'active'
               AND name LIKE :search
             ORDER BY name ASC"
        );

        $stmt->execute(['search' => '%' . $search . '%']);

        return array_map(
            fn(array $row) => PartnerModel::fromArray($row),
            $stmt->fetchAll()
        );
    }

    public function findById(int $id): ?PartnerModel
    {
        $stmt = $this->db->prepare('SELECT * FROM partners WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ? PartnerModel::fromArray($row) : null;
    }

    private function validate(array $post, ?int $id = null): array
    {
        $errors = [];
        foreach (['name', 'email', 'phone', 'address', 'status'] as $field) {
            if (isset($post[$field]) && !is_string($post[$field])) {
                return ['Invalid form data.'];
            }
        }
        $name = trim($post['name'] ?? '');
        $email = trim($post['email'] ?? '');
        $phone = trim($post['phone'] ?? '');
        $address = trim($post['address'] ?? '');
        $status = $post['status'] ?? '';
        if (mb_strlen($name) < 2 || mb_strlen($name) > 100) {
            $errors[] = 'Partner name must be between 2 and 100 characters.';
        }
        if ($email !== '') {
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Invalid email address.';
            } elseif ($this->emailExists($email, $id)) {
                $errors[] = 'This email is already used by another partner.';
            }
        }
        if ($phone !== '') {
            $digits = preg_replace('/\D/', '', $phone);
            if (strlen($phone) > 30 || !preg_match('/^\+?[0-9 ()-]+$/D', $phone)
                || strlen($digits) < 8 || strlen($digits) > 15) {
                $errors[] = 'Enter a valid phone number (8 to 15 digits).';
            }
        }
        if (mb_strlen($address) > 255) {
            $errors[] = 'Address is too long.';
        }
        if (!in_array($status, self::STATUSES, true)) {
            $errors[] = 'Invalid partner status.';
        }
        if ($id !== null && $status === 'inactive' && $this->hasUnexpiredContracts($id)) {
            $errors[] = 'A partner with current or upcoming contracts cannot be deactivated.';
        }
        return $errors;
    }

    private function emailExists(string $email, ?int $id): bool
    {
        $sql = 'SELECT id FROM partners WHERE LOWER(email) = LOWER(:email)';
        $params = ['email' => $email];
        if ($id !== null) {
            $sql .= ' AND id <> :id';
            $params['id'] = $id;
        }
        $stmt = $this->db->prepare($sql . ' LIMIT 1');
        $stmt->execute($params);
        return (bool) $stmt->fetch();
    }

    private function hasUnexpiredContracts(int $id): bool
    {
        $stmt = $this->db->prepare('SELECT id FROM contracts WHERE partner_id = :id AND end_date >= CURDATE() LIMIT 1');
        $stmt->execute(['id' => $id]);
        return (bool) $stmt->fetch();
    }

    private function hasContracts(int $id): bool
    {
        $stmt = $this->db->prepare('SELECT id FROM contracts WHERE partner_id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        return (bool) $stmt->fetch();
    }

    private function validToken(array $post): bool
    {
        $token = $post['csrf_token'] ?? null;
        return is_string($token) && $this->auth->verifyCsrfToken($token);
    }

    private function values(array $post): array
    {
        return [
            'name' => trim($post['name']),
            'email' => trim($post['email'] ?? ''),
            'phone' => trim($post['phone'] ?? ''),
            'address' => trim($post['address'] ?? ''),
            'status' => $post['status'],
        ];
    }

    public function create(array $post): array
    {
        AuthController::requireRole('admin');
        if (!$this->validToken($post)) return ['Invalid security token. Please try again.'];
        $errors = $this->validate($post);
        if ($errors) return $errors;
        $stmt = $this->db->prepare('INSERT INTO partners (name, email, phone, address, status) VALUES (:name, :email, :phone, :address, :status)');
        return $stmt->execute($this->values($post)) ? [] : ['An error occurred while creating the partner.'];
    }

    public function update(int $id, array $post): array
    {
        AuthController::requireRole('admin');
        if (!$this->validToken($post)) return ['Invalid security token. Please try again.'];
        if (!$this->findById($id)) return ['Partner not found.'];
        $errors = $this->validate($post, $id);
        if ($errors) return $errors;
        $stmt = $this->db->prepare('UPDATE partners SET name = :name, email = :email, phone = :phone, address = :address, status = :status WHERE id = :id');
        return $stmt->execute($this->values($post) + ['id' => $id]) ? [] : ['An error occurred while updating the partner.'];
    }

    public function delete(int $id, array $post): array
    {
        AuthController::requireRole('admin');
        if (!$this->validToken($post)) return ['Invalid security token. Please try again.'];
        if (!$this->findById($id)) return ['Partner not found.'];
        if ($this->hasContracts($id)) return ['Cannot delete a partner with associated contracts.'];
        $stmt = $this->db->prepare('DELETE FROM partners WHERE id = :id AND NOT EXISTS (SELECT 1 FROM contracts WHERE partner_id = :partner_id)');
        $stmt->execute(['id' => $id, 'partner_id' => $id]);
        return $stmt->rowCount() === 1 ? [] : ['Partner could not be deleted. Check associated contracts.'];
    }
}
