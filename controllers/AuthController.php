
<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/UserModel.php';

class AuthController
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnexion();
    }

    private function logActivity(
        ?int $userId,
        ?int $performedBy,
        string $action,
        ?string $description = null
    ): void {
        try {
            $stmt = $this->db->prepare(
                'INSERT INTO user_activity_logs
                (user_id, performed_by, action, description, ip_address)
                VALUES (:user_id, :performed_by, :action, :description, :ip_address)'
            );

            $stmt->execute([
                'user_id' => $userId,
                'performed_by' => $performedBy,
                'action' => $action,
                'description' => $description,
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null
            ]);
        } catch (PDOException $e) {
        }
    }

    public static function isAuthenticated(): bool
    {
        return !empty($_SESSION['user_id']);
    }

    public static function requireAuth(): void
    {
        if (!self::isAuthenticated()) {
            header('Location: index.php?action=login');
            exit;
        }

        $db = Database::getConnexion();

        $stmt = $db->prepare(
            'SELECT is_banned FROM users WHERE id = :id LIMIT 1'
        );

        $stmt->execute([
            'id' => (int) $_SESSION['user_id']
        ]);

        $user = $stmt->fetch();

        if (!$user || (bool) $user['is_banned']) {
            $_SESSION = [];

            if (ini_get('session.use_cookies')) {
                $params = session_get_cookie_params();

                setcookie(
                    session_name(),
                    '',
                    time() - 42000,
                    $params['path'],
                    $params['domain'],
                    $params['secure'],
                    $params['httponly']
                );
            }

            session_destroy();

            header('Location: index.php?action=login');
            exit;
        }
    }

    public static function hasRole(string $role): bool
    {
        return self::isAuthenticated()
            && ($_SESSION['role'] ?? null) === $role;
    }

    public static function requireRole(string $role): void
    {
        self::requireAuth();

        if (($_SESSION['role'] ?? null) !== $role) {
            http_response_code(403);
            die('Access denied: you do not have the required permissions.');
        }
    }

    public function getCsrfToken(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    public function verifyCsrfToken(?string $token): bool
    {
        if (!$token || empty($_SESSION['csrf_token'])) {
            return false;
        }

        return hash_equals($_SESSION['csrf_token'], $token);
    }

    private function existsByEmailOrUsername(
        string $email,
        string $username
    ): bool {
        $stmt = $this->db->prepare(
            'SELECT id FROM users
             WHERE email = :email OR username = :username
             LIMIT 1'
        );

        $stmt->execute([
            'email' => $email,
            'username' => $username
        ]);

        return (bool) $stmt->fetch();
    }

    private function insertUser(UserModel $user): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO users
            (username, email, password, role_id)
            VALUES (:username, :email, :password, :role_id)'
        );

        return $stmt->execute([
            'username' => $user->getUsername(),
            'email' => $user->getEmail(),
            'password' => $user->getPassword(),
            'role_id' => $user->getRoleId()
        ]);
    }

    private function findByEmail(string $email): ?UserModel
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM users WHERE email = :email LIMIT 1'
        );

        $stmt->execute(['email' => $email]);

        $row = $stmt->fetch();

        return $row ? UserModel::fromArray($row) : null;
    }

    public function findById(int $id): ?UserModel
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM users WHERE id = :id LIMIT 1'
        );

        $stmt->execute(['id' => $id]);

        $row = $stmt->fetch();

        return $row ? UserModel::fromArray($row) : null;
    }

    public function requestPasswordReset(array $post): array
    {
        if (!$this->verifyCsrfToken($post['csrf_token'] ?? null)) {
            return [
                'message' => 'Invalid security token. Please try again.',
                'reset_link' => null,
                'error' => true
            ];
        }

        $email = trim($post['email'] ?? '');

        if (
            $email === '' ||
            strlen($email) > 150 ||
            !filter_var($email, FILTER_VALIDATE_EMAIL)
        ) {
            return [
                'message' => 'Please enter a valid email address.',
                'reset_link' => null,
                'error' => true
            ];
        }

        $user = $this->findByEmail($email);

        $result = [
            'message' => 'If an account exists with this email, a password reset link has been generated.',
            'reset_link' => null,
            'error' => false
        ];

        if (!$user) {
            return $result;
        }

        $token = bin2hex(random_bytes(32));
        $tokenHash = hash('sha256', $token);
        $expiresAt = date('Y-m-d H:i:s', time() + 1800);

        try {
            $this->db->beginTransaction();

            $deleteStmt = $this->db->prepare(
                'DELETE FROM password_resets
                 WHERE user_id = :user_id AND used_at IS NULL'
            );

            $deleteStmt->execute([
                'user_id' => $user->getId()
            ]);

            $insertStmt = $this->db->prepare(
                'INSERT INTO password_resets
                (user_id, token_hash, expires_at)
                VALUES (:user_id, :token_hash, :expires_at)'
            );

            $insertStmt->execute([
                'user_id' => $user->getId(),
                'token_hash' => $tokenHash,
                'expires_at' => $expiresAt
            ]);

            $this->db->commit();

            $this->logActivity(
                $user->getId(),
                null,
                'password_reset_requested',
                'Password reset link generated.'
            );

            $result['reset_link'] =
                'http://localhost/ProxiGo/index.php?action=reset_password&token='
                . urlencode($token);

        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            $result['message'] = 'An error occurred. Please try again.';
            $result['error'] = true;
        }

        return $result;
    }

    public function resetPassword(array $post, string $token): array
    {
        if (!$this->verifyCsrfToken($post['csrf_token'] ?? null)) {
            return ["Invalid security token. Please try again."];
        }

        $password = $post['password'] ?? '';
        $passwordConfirm = $post['password_confirm'] ?? '';

        if (strlen($password) < 8) {
            return ["Password must be at least 8 characters long."];
        }

        if ($password !== $passwordConfirm) {
            return ["Passwords do not match."];
        }

        if (!preg_match('/^[a-f0-9]{64}$/', $token)) {
            return ["This password reset link is invalid or has expired."];
        }

        $tokenHash = hash('sha256', $token);

        try {
            $this->db->beginTransaction();

            $stmt = $this->db->prepare(
                'SELECT id, user_id
                 FROM password_resets
                 WHERE token_hash = :token_hash
                   AND used_at IS NULL
                   AND expires_at > NOW()
                 LIMIT 1
                 FOR UPDATE'
            );

            $stmt->execute([
                'token_hash' => $tokenHash
            ]);

            $reset = $stmt->fetch();

            if (!$reset) {
                $this->db->rollBack();
                return ["This password reset link is invalid or has expired."];
            }

            $updateUser = $this->db->prepare(
                'UPDATE users
                 SET password = :password
                 WHERE id = :user_id'
            );

            $updateUser->execute([
                'password' => password_hash($password, PASSWORD_DEFAULT),
                'user_id' => $reset['user_id']
            ]);

            if ($updateUser->rowCount() !== 1) {
                $this->db->rollBack();
                return ["Unable to reset the password. Please try again."];
            }

            $updateToken = $this->db->prepare(
                'UPDATE password_resets
                 SET used_at = NOW()
                 WHERE id = :id AND used_at IS NULL'
            );

            $updateToken->execute([
                'id' => $reset['id']
            ]);

            if ($updateToken->rowCount() !== 1) {
                $this->db->rollBack();
                return ["This password reset link is invalid or has expired."];
            }

            $this->db->commit();

            $this->logActivity(
                (int) $reset['user_id'],
                (int) $reset['user_id'],
                'password_reset_completed',
                'Password successfully reset using a reset link.'
            );

            return [];

        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            return ["An error occurred. Please try again."];
        }
    }

    public function register(array $post): array
    {
        $errors = [];

        if (!$this->verifyCsrfToken($post['csrf_token'] ?? null)) {
            return ["Invalid security token. Please try again."];
        }

        $username = trim($post['username'] ?? '');
        $email = trim($post['email'] ?? '');
        $password = $post['password'] ?? '';
        $passwordConfirm = $post['password_confirm'] ?? '';

        if ($username === '' || $email === '' || $password === '') {
            $errors[] = "All fields are required.";
        }

        if (!preg_match('/^[a-zA-Z0-9_-]{3,50}$/', $username)) {
            $errors[] = "Username must be 3 to 50 characters (letters, digits, _ or -).";
        }

        if (
            strlen($email) > 150 ||
            !filter_var($email, FILTER_VALIDATE_EMAIL)
        ) {
            $errors[] = "Invalid email address.";
        }

        if (strlen($password) < 8) {
            $errors[] = "Password must be at least 8 characters long.";
        }

        if ($password !== $passwordConfirm) {
            $errors[] = "Passwords do not match.";
        }

        if (!empty($errors)) {
            return $errors;
        }

        if ($this->existsByEmailOrUsername($email, $username)) {
            return ["This email or username is already taken."];
        }

        $user = new UserModel();
        $user->setUsername($username);
        $user->setEmail($email);
        $user->setPassword(password_hash($password, PASSWORD_DEFAULT));
        $user->setRoleId(2);

        if (!$this->insertUser($user)) {
            return ["An error occurred while creating your account."];
        }

        $newUserId = (int) $this->db->lastInsertId();

        if ($newUserId > 0) {
            $this->logActivity(
                $newUserId,
                $newUserId,
                'register',
                'New account created.'
            );
        }

        return $errors;
    }

    public function login(array $post): array
    {
        if (!$this->verifyCsrfToken($post['csrf_token'] ?? null)) {
            return ["Invalid security token. Please try again."];
        }

        $email = trim($post['email'] ?? '');
        $password = $post['password'] ?? '';

        if ($email === '' || $password === '') {
            return ["Please enter your email and password."];
        }

        $user = $this->findByEmail($email);

        if (!$user || !password_verify($password, $user->getPassword())) {
            if ($user) {
                $this->logActivity(
                    $user->getId(),
                    null,
                    'login_failed',
                    'Failed login attempt.'
                );
            }

            return ["Incorrect email or password."];
        }

        if ($user->isBanned()) {
            $this->logActivity(
                $user->getId(),
                null,
                'login_blocked',
                'Login attempt on a blocked account.'
            );

            return ["Your account has been blocked. Please contact the administrator."];
        }

        session_regenerate_id(true);

        $_SESSION['user_id'] = $user->getId();
        $_SESSION['username'] = $user->getUsername();
        $_SESSION['role'] = $user->getRoleId() === 1 ? 'admin' : 'user';
        $_SESSION['last_activity'] = time();

        $this->logActivity(
            $user->getId(),
            $user->getId(),
            'login',
            'User logged in successfully.'
        );

        return [];
    }

    public function logout(): void
    {
        $userId = !empty($_SESSION['user_id'])
            ? (int) $_SESSION['user_id']
            : null;

        if ($userId !== null) {
            $this->logActivity(
                $userId,
                $userId,
                'logout',
                'User logged out.'
            );
        }

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();
    }

    public function getAllUsers(): array
    {
        $stmt = $this->db->query(
            'SELECT * FROM users ORDER BY id ASC'
        );

        return array_map(
            fn(array $row) => UserModel::fromArray($row),
            $stmt->fetchAll()
        );
    }

    public function countByRole(string $role): int
    {
        $stmt = $this->db->prepare(
            'SELECT COUNT(*)
             FROM users u
             INNER JOIN roles r ON u.role_id = r.id
             WHERE r.name = :role'
        );

        $stmt->execute(['role' => $role]);

        return (int) $stmt->fetchColumn();
    }

    public function countAllUsers(): int
    {
        return (int) $this->db
            ->query('SELECT COUNT(*) FROM users')
            ->fetchColumn();
    }

    public function countActiveUsers(): int
    {
        return (int) $this->db
            ->query('SELECT COUNT(*) FROM users WHERE is_banned = 0')
            ->fetchColumn();
    }

    public function countBlockedUsers(): int
    {
        return (int) $this->db
            ->query('SELECT COUNT(*) FROM users WHERE is_banned = 1')
            ->fetchColumn();
    }
}
