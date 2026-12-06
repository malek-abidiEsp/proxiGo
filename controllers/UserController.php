
<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/AuthController.php';

class UserController
{
    private PDO $db;
    private AuthController $auth;

    public const ROLES = [
        'user' => 2,
        'admin' => 1
    ];

    public function __construct(AuthController $auth)
    {
        $this->db = Database::getConnexion();
        $this->auth = $auth;
    }

    private function createNotification(
        int $userId,
        string $title,
        string $message,
        string $type = 'info'
    ): void {
        try {
            $stmt = $this->db->prepare(
                'INSERT INTO user_notifications (user_id, title, message, type)
                 VALUES (:user_id, :title, :message, :type)'
            );

            $stmt->execute([
                'user_id' => $userId,
                'title' => $title,
                'message' => $message,
                'type' => $type
            ]);
        } catch (Throwable $e) {
        }
    }

    public function getNotifications(int $userId): array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM user_notifications
             WHERE user_id = :user_id
             ORDER BY created_at DESC, id DESC
             LIMIT 100'
        );

        $stmt->execute(['user_id' => $userId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countUnreadNotifications(int $userId): int
    {
        $stmt = $this->db->prepare(
            'SELECT COUNT(*) FROM user_notifications
             WHERE user_id = :user_id AND is_read = 0'
        );

        $stmt->execute(['user_id' => $userId]);

        return (int) $stmt->fetchColumn();
    }

    public function markNotificationAsRead(
        int $notificationId,
        int $userId,
        array $post
    ): bool {
        if (!$this->auth->verifyCsrfToken($post['csrf_token'] ?? null)) {
            return false;
        }

        $stmt = $this->db->prepare(
            'UPDATE user_notifications
             SET is_read = 1, read_at = NOW()
             WHERE id = :id AND user_id = :user_id'
        );

        return $stmt->execute([
            'id' => $notificationId,
            'user_id' => $userId
        ]);
    }

    public function markAllNotificationsAsRead(
        int $userId,
        array $post
    ): bool {
        if (!$this->auth->verifyCsrfToken($post['csrf_token'] ?? null)) {
            return false;
        }

        $stmt = $this->db->prepare(
            'UPDATE user_notifications
             SET is_read = 1, read_at = NOW()
             WHERE user_id = :user_id AND is_read = 0'
        );

        return $stmt->execute(['user_id' => $userId]);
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
        } catch (Throwable $e) {
        }
    }

    private function currentUserId(): ?int
    {
        return !empty($_SESSION['user_id'])
            ? (int) $_SESSION['user_id']
            : null;
    }

    public function findAll(): array
    {
        $stmt = $this->db->query(
            'SELECT * FROM users ORDER BY id ASC'
        );

        return array_map(
            fn(array $row) => UserModel::fromArray($row),
            $stmt->fetchAll()
        );
    }

    public function updateProfile(int $id, array $post): array
    {
        if (!$this->auth->verifyCsrfToken($post['csrf_token'] ?? null)) {
            return ["Invalid security token. Please try again."];
        }

        $user = $this->findById($id);

        if (!$user) {
            return ["User not found."];
        }

        $username = trim($post['username'] ?? '');
        $email = trim($post['email'] ?? '');

        $errors = [];

        if (!preg_match('/^[a-zA-Z0-9_-]{3,50}$/', $username)) {
            $errors[] = "Username must be 3 to 50 characters.";
        }

        if (
            strlen($email) > 150 ||
            !filter_var($email, FILTER_VALIDATE_EMAIL)
        ) {
            $errors[] = "Invalid email address.";
        }

        if (!empty($errors)) {
            return $errors;
        }

        if ($this->isTaken($email, $username, $id)) {
            return ["This email or username is already taken."];
        }

        $stmt = $this->db->prepare(
            'UPDATE users
             SET username = :username, email = :email
             WHERE id = :id'
        );

        $ok = $stmt->execute([
            'username' => $username,
            'email' => $email,
            'id' => $id
        ]);

        if ($ok) {
            if ($id === $this->currentUserId()) {
                $_SESSION['username'] = $username;
            }

            $this->logActivity(
                $id,
                $this->currentUserId(),
                'profile_updated',
                'User updated personal profile information.'
            );
        }

        return $ok ? [] : ["Unable to update profile."];
    }

    public function changePassword(int $id, array $post): array
    {
        if (!$this->auth->verifyCsrfToken($post['csrf_token'] ?? null)) {
            return ["Invalid security token. Please try again."];
        }

        $user = $this->findById($id);

        if (!$user) {
            return ["User not found."];
        }

        $currentPassword = $post['current_password'] ?? '';
        $newPassword = $post['new_password'] ?? '';
        $confirmPassword = $post['confirm_password'] ?? '';

        $errors = [];

        if (!password_verify($currentPassword, $user->getPassword())) {
            $errors[] = "Current password is incorrect.";
        }

        if (strlen($newPassword) < 8) {
            $errors[] = "New password must contain at least 8 characters.";
        }

        if ($newPassword !== $confirmPassword) {
            $errors[] = "New passwords do not match.";
        }

        if (!empty($errors)) {
            return $errors;
        }

        $stmt = $this->db->prepare(
            'UPDATE users
             SET password = :password
             WHERE id = :id'
        );

        $ok = $stmt->execute([
            'password' => password_hash($newPassword, PASSWORD_DEFAULT),
            'id' => $id
        ]);

        if ($ok) {
            $this->logActivity(
                $id,
                $this->currentUserId(),
                'password_changed',
                'User changed account password.'
            );
        }

        return $ok ? [] : ["Unable to change password."];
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

    public function toggleBan(int $id, array $post): array
    {
        if (!$this->auth->verifyCsrfToken($post['csrf_token'] ?? null)) {
            return ["Invalid security token. Please try again."];
        }

        if ($id === (int) ($_SESSION['user_id'] ?? 0)) {
            return ["You cannot block your own account."];
        }

        $user = $this->findById($id);

        if (!$user) {
            return ["User not found."];
        }

        if ($user->getRoleId() === 1) {
            return ["You cannot block an administrator account."];
        }

        $newStatus = $user->isBanned() ? 0 : 1;

        $stmt = $this->db->prepare(
            'UPDATE users SET is_banned = :is_banned WHERE id = :id'
        );

        $ok = $stmt->execute([
            'is_banned' => $newStatus,
            'id' => $id
        ]);

        if ($ok) {
            $this->logActivity(
                $id,
                $this->currentUserId(),
                $newStatus ? 'user_blocked' : 'user_unblocked',
                $newStatus
                    ? 'Administrator blocked this user account.'
                    : 'Administrator unblocked this user account.'
            );

            $this->createNotification(
                $id,
                $newStatus ? 'Account blocked' : 'Account restored',
                $newStatus
                    ? 'An administrator has blocked your account. Contact support if you believe this is a mistake.'
                    : 'Your account has been unblocked. You can now log in again.',
                $newStatus ? 'warning' : 'success'
            );
        }

        return $ok ? [] : ["Unable to update user status."];
    }

    public function uploadProfilePicture(
        int $id,
        array $post,
        array $file
    ): array {
        if (!$this->auth->verifyCsrfToken($post['csrf_token'] ?? null)) {
            return ["Invalid security token. Please try again."];
        }

        $user = $this->findById($id);

        if (!$user) {
            return ["User not found."];
        }

        if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
            return ["Please select a valid image."];
        }

        if ($file['size'] > 2 * 1024 * 1024) {
            return ["Image size must not exceed 2 MB."];
        }

        if (!is_uploaded_file($file['tmp_name'])) {
            return ["Invalid uploaded file."];
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($file['tmp_name']);

        $allowedTypes = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp'
        ];

        if (!isset($allowedTypes[$mimeType])) {
            return ["Only JPG, PNG and WEBP images are allowed."];
        }

        if (@getimagesize($file['tmp_name']) === false) {
            return ["The uploaded file is not a valid image."];
        }

        $uploadDirectory = __DIR__ . '/../assets/uploads/profiles/';

        if (
            !is_dir($uploadDirectory) &&
            !mkdir($uploadDirectory, 0755, true)
        ) {
            return ["Unable to create upload directory."];
        }

        $filename = bin2hex(random_bytes(16)) . '.' . $allowedTypes[$mimeType];
        $destination = $uploadDirectory . $filename;

        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            return ["Unable to save the uploaded image."];
        }

        $relativePath = 'assets/uploads/profiles/' . $filename;

        try {
            $stmt = $this->db->prepare(
                'UPDATE users SET profile_picture = :picture WHERE id = :id'
            );

            $stmt->execute([
                'picture' => $relativePath,
                'id' => $id
            ]);
        } catch (Throwable $e) {
            if (is_file($destination)) {
                unlink($destination);
            }

            return ["Unable to update profile picture."];
        }

        $oldPicture = $user->getProfilePicture();

        if (
            $oldPicture &&
            str_starts_with($oldPicture, 'assets/uploads/profiles/') &&
            basename($oldPicture) === $oldPicture
        ) {
            $oldFile = __DIR__ . '/../' . $oldPicture;

            if (is_file($oldFile)) {
                unlink($oldFile);
            }
        }

        $this->logActivity(
            $id,
            $this->currentUserId(),
            'profile_picture_updated',
            'User updated profile picture.'
        );

        return [];
    }

    private function isTaken(
        string $email,
        string $username,
        int $excludeId = 0
    ): bool {
        $stmt = $this->db->prepare(
            'SELECT id FROM users
             WHERE (email = :email OR username = :username)
             AND id <> :id
             LIMIT 1'
        );

        $stmt->execute([
            'email' => $email,
            'username' => $username,
            'id' => $excludeId
        ]);

        return (bool) $stmt->fetch();
    }

    private function validate(
        array $post,
        bool $passwordRequired
    ): array {
        $errors = [];

        $username = trim($post['username'] ?? '');
        $email = trim($post['email'] ?? '');
        $password = $post['password'] ?? '';
        $roleId = (int) ($post['role_id'] ?? 0);

        if (!preg_match('/^[a-zA-Z0-9_-]{3,50}$/', $username)) {
            $errors[] = "Username must be 3 to 50 characters (letters, digits, _ or -).";
        }

        if (
            strlen($email) > 150 ||
            !filter_var($email, FILTER_VALIDATE_EMAIL)
        ) {
            $errors[] = "Invalid email address.";
        }

        if (!in_array($roleId, self::ROLES, true)) {
            $errors[] = "Invalid role.";
        }

        if ($passwordRequired || $password !== '') {
            if (strlen($password) < 8) {
                $errors[] = "Password must be at least 8 characters long.";
            }
        }

        return $errors;
    }

    public function create(array $post): array
    {
        if (!$this->auth->verifyCsrfToken($post['csrf_token'] ?? null)) {
            return ["Invalid security token. Please try again."];
        }

        $errors = $this->validate($post, true);

        if (!empty($errors)) {
            return $errors;
        }

        $username = trim($post['username']);
        $email = trim($post['email']);
        $roleId = (int) $post['role_id'];

        if ($this->isTaken($email, $username)) {
            return ["This email or username is already taken."];
        }

        $stmt = $this->db->prepare(
            'INSERT INTO users
            (username, email, password, role_id)
            VALUES
            (:username, :email, :password, :role_id)'
        );

        $ok = $stmt->execute([
            'username' => $username,
            'email' => $email,
            'password' => password_hash($post['password'], PASSWORD_DEFAULT),
            'role_id' => $roleId
        ]);

        if (!$ok) {
            return ["An error occurred while creating the user."];
        }

        $newUserId = (int) $this->db->lastInsertId();

        $this->logActivity(
            $newUserId,
            $this->currentUserId(),
            'user_created',
            'Administrator created a new user account.'
        );

        return [];
    }

    public function update(int $id, array $post): array
    {
        if (!$this->auth->verifyCsrfToken($post['csrf_token'] ?? null)) {
            return ["Invalid security token. Please try again."];
        }

        $oldUser = $this->findById($id);

        if (!$oldUser) {
            return ["User not found."];
        }

        $errors = $this->validate($post, false);

        if (!empty($errors)) {
            return $errors;
        }

        $username = trim($post['username']);
        $email = trim($post['email']);
        $roleId = (int) $post['role_id'];

        $isSelf = $id === (int) ($_SESSION['user_id'] ?? 0);

        if ($isSelf && $roleId !== 1) {
            return ["You cannot remove your own admin role."];
        }

        if ($this->isTaken($email, $username, $id)) {
            return ["This email or username is already taken."];
        }

        $oldRoleId = $oldUser->getRoleId();

        $params = [
            'username' => $username,
            'email' => $email,
            'role_id' => $roleId,
            'id' => $id
        ];

        if (($post['password'] ?? '') !== '') {
            $sql = 'UPDATE users
                    SET username = :username,
                        email = :email,
                        role_id = :role_id,
                        password = :password
                    WHERE id = :id';

            $params['password'] = password_hash(
                $post['password'],
                PASSWORD_DEFAULT
            );
        } else {
            $sql = 'UPDATE users
                    SET username = :username,
                        email = :email,
                        role_id = :role_id
                    WHERE id = :id';
        }

        $ok = $this->db->prepare($sql)->execute($params);

        if (!$ok) {
            return ["An error occurred while updating the user."];
        }

        if ($isSelf) {
            $_SESSION['username'] = $username;
        }

        $actorId = $this->currentUserId();

        $this->logActivity(
            $id,
            $actorId,
            'user_updated',
            'Administrator updated user account information.'
        );

        if ($oldRoleId !== $roleId) {
            $this->logActivity(
                $id,
                $actorId,
                'role_changed',
                'User role changed from ID ' . $oldRoleId . ' to ID ' . $roleId . '.'
            );

            $roleName = $roleId === 1 ? 'Administrator' : 'Regular User';

            $this->createNotification(
                $id,
                'Account role updated',
                'Your account role has been changed to ' . $roleName . '.',
                'info'
            );
        }

        if (($post['password'] ?? '') !== '') {
            $this->logActivity(
                $id,
                $actorId,
                'password_reset_by_admin',
                'Administrator changed this user password.'
            );

            $this->createNotification(
                $id,
                'Password changed by administrator',
                'An administrator has changed your account password. If you did not expect this, contact support.',
                'warning'
            );
        }

        return [];
    }

    public function delete(int $id, array $post): array
    {
        if (!$this->auth->verifyCsrfToken($post['csrf_token'] ?? null)) {
            return ["Invalid security token. Please try again."];
        }

        if ($id === (int) ($_SESSION['user_id'] ?? 0)) {
            return ["You cannot delete your own account."];
        }

        $user = $this->findById($id);

        if (!$user) {
            return ["User not found."];
        }

        $username = $user->getUsername();
        $actorId = $this->currentUserId();

        $stmt = $this->db->prepare(
            'DELETE FROM users WHERE id = :id'
        );

        $ok = $stmt->execute(['id' => $id]);

        if (!$ok) {
            return ["An error occurred while deleting the user."];
        }

        $this->logActivity(
            null,
            $actorId,
            'user_deleted',
            'Deleted user ID ' . $id . ' with username ' . $username . '.'
        );

        return [];
    }
}
