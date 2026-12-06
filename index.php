<?php
declare(strict_types=1);

ini_set('session.use_strict_mode', '1');
ini_set('session.cookie_httponly', '1');
ini_set('session.cookie_samesite', 'Lax');

session_start();

$sessionLifetime = 1800;

if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $sessionLifetime)) {
    $_SESSION = [];
    session_destroy();
    session_start();
}

$_SESSION['last_activity'] = time();

header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header("Content-Security-Policy: default-src 'self'; style-src 'self' 'unsafe-inline'");

require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/UserController.php';

$authController = new AuthController();
$userController = new UserController($authController);

function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function popFlash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

$action = $_GET['action'] ?? 'home';

switch ($action) {
    case 'home':
        if (AuthController::isAuthenticated()) {
            $destination = ($_SESSION['role'] ?? '') === 'admin' ? 'admin' : 'dashboard';
            header('Location: index.php?action=' . $destination);
        } else {
            header('Location: index.php?action=login');
        }
        exit;

    case 'register':
        if (AuthController::isAuthenticated()) {
            header('Location: index.php?action=dashboard');
            exit;
        }

        $errors = [];
        $old = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $errors = $authController->register($_POST);
            $old = [
                'username' => $_POST['username'] ?? '',
                'email' => $_POST['email'] ?? ''
            ];

            if (empty($errors)) {
                header('Location: index.php?action=login&registered=1');
                exit;
            }
        }

        $csrfToken = $authController->getCsrfToken();
        require __DIR__ . '/views/register.php';
        break;

    case 'login':
        if (AuthController::isAuthenticated()) {
            $destination = ($_SESSION['role'] ?? '') === 'admin' ? 'admin' : 'dashboard';
            header('Location: index.php?action=' . $destination);
            exit;
        }

        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $errors = $authController->login($_POST);

            if (empty($errors)) {
                $destination = ($_SESSION['role'] ?? '') === 'admin' ? 'admin' : 'dashboard';
                header('Location: index.php?action=' . $destination);
                exit;
            }
        }

        $csrfToken = $authController->getCsrfToken();
        require __DIR__ . '/views/login.php';
        break;

    case 'forgot_password':
        if (AuthController::isAuthenticated()) {
            header('Location: index.php?action=dashboard');
            exit;
        }

        $errors = [];
        $successMessage = null;
        $resetLink = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $result = $authController->requestPasswordReset($_POST);

            if (!empty($result['error'])) {
                $errors[] = $result['message'];
            } else {
                $successMessage = $result['message'];
                $resetLink = $result['reset_link'];
            }
        }

        $csrfToken = $authController->getCsrfToken();
        require __DIR__ . '/views/forgot_password.php';
        break;

    case 'reset_password':
        if (AuthController::isAuthenticated()) {
            header('Location: index.php?action=dashboard');
            exit;
        }

        $token = $_GET['token'] ?? '';
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $errors = $authController->resetPassword($_POST, $token);

            if (empty($errors)) {
                header('Location: index.php?action=login&password_reset=1');
                exit;
            }
        }

        $csrfToken = $authController->getCsrfToken();
        require __DIR__ . '/views/reset_password.php';
        break;



    case 'logout':
        $authController->logout();
        header('Location: index.php?action=login');
        exit;

    case 'dashboard':
        AuthController::requireAuth();

        $user = $authController->findById((int) $_SESSION['user_id']);

        if (!$user) {
            $authController->logout();
            header('Location: index.php?action=login');
            exit;
        }

        require __DIR__ . '/views/user_space.php';
        break;


    case 'admin':
        AuthController::requireRole('admin');

        $user = $authController->findById((int) $_SESSION['user_id']);

        if (!$user) {
            $authController->logout();
            header('Location: index.php?action=login');
            exit;
        }

        $allUsers = $authController->getAllUsers();
        $totalUsers = $authController->countAllUsers();
        $totalAdmins = $authController->countByRole('admin');
        $totalRegular = $authController->countByRole('user');
        $totalActive = $authController->countActiveUsers();
        $totalBlocked = $authController->countBlockedUsers();

        $pdo = Database::getConnexion();

        $monthlyQuery = $pdo->query("
            SELECT DATE_FORMAT(created_at, '%Y-%m') AS month_key, COUNT(*) AS total
            FROM users
            WHERE created_at >= DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 5 MONTH), '%Y-%m-01')
            GROUP BY DATE_FORMAT(created_at, '%Y-%m')
            ORDER BY month_key ASC
        ");

        $monthlyResults = $monthlyQuery->fetchAll(PDO::FETCH_ASSOC);

        $monthlyCounts = [];

        foreach ($monthlyResults as $row) {
            $monthlyCounts[$row['month_key']] = (int) $row['total'];
        }

        $userGrowth = [];
        $maxMonthlyUsers = 0;
        $currentMonth = new DateTime('first day of this month');

        for ($i = 5; $i >= 0; $i--) {
            $month = (clone $currentMonth)->modify("-{$i} months");
            $monthKey = $month->format('Y-m');
            $monthTotal = $monthlyCounts[$monthKey] ?? 0;

            $userGrowth[] = [
                'label' => $month->format('M Y'),
                'total' => $monthTotal
            ];

            $maxMonthlyUsers = max($maxMonthlyUsers, $monthTotal);
        }

        $roleDistribution = [
            ['label' => 'Regular Users', 'total' => $totalRegular],
            ['label' => 'Administrators', 'total' => $totalAdmins]
        ];

        $statusDistribution = [
            ['label' => 'Active Accounts', 'total' => $totalActive],
            ['label' => 'Blocked Accounts', 'total' => $totalBlocked]
        ];

        require __DIR__ . '/views/admin_space.php';
        break;



case 'admin_users':
    AuthController::requireRole('admin');

    $user = $authController->findById((int) $_SESSION['user_id']);

    if (!$user) {
        $authController->logout();
        header('Location: index.php?action=login');
        exit;
    }

    $allUsers = $userController->findAll();
    $filterRole = $_GET['role'] ?? 'all';

    $filteredUsers = $allUsers;

    if ($filterRole === 'admin') {
        $filteredUsers = array_filter(
            $allUsers,
            fn($u) => $u->getRoleId() === 1
        );
    } elseif ($filterRole === 'user') {
        $filteredUsers = array_filter(
            $allUsers,
            fn($u) => $u->getRoleId() === 2
        );
    } else {
        $filterRole = 'all';
    }

    $csrfToken = $authController->getCsrfToken();
    $flash = popFlash();

    require __DIR__ . '/views/admin_users.php';
    break;
case 'activity_logs':
    AuthController::requireRole('admin');

    $user = $authController->findById((int) $_SESSION['user_id']);

    if (!$user) {
        $authController->logout();
        header('Location: index.php?action=login');
        exit;
    }

    $db = Database::getConnexion();

    $stmt = $db->query("
        SELECT
            l.id,
            l.user_id,
            l.performed_by,
            l.action,
            l.description,
            l.ip_address,
            l.created_at,
            target.username AS target_username,
            actor.username AS actor_username
        FROM user_activity_logs l
        LEFT JOIN users target ON l.user_id = target.id
        LEFT JOIN users actor ON l.performed_by = actor.id
        ORDER BY l.created_at DESC
        LIMIT 200
    ");

    $activityLogs = $stmt->fetchAll();

    require __DIR__ . '/views/activity_logs.php';
    break;

    case 'admin_user_create':
        AuthController::requireRole('admin');

        $user = $authController->findById((int) $_SESSION['user_id']);

        if (!$user) {
            $authController->logout();
            header('Location: index.php?action=login');
            exit;
        }

        $mode = 'create';
        $errors = [];
        $old = [
            'username' => '',
            'email' => '',
            'role_id' => '2'
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $errors = $userController->create($_POST);

            $old = [
                'username' => $_POST['username'] ?? '',
                'email' => $_POST['email'] ?? '',
                'role_id' => $_POST['role_id'] ?? '2'
            ];

            if (empty($errors)) {
                setFlash('success', 'User created successfully.');
                header('Location: index.php?action=admin_users');
                exit;
            }
        }

        $csrfToken = $authController->getCsrfToken();
        $formAction = 'index.php?action=admin_user_create';

        require __DIR__ . '/views/admin_user_form.php';
        break;

    case 'admin_user_edit':
        AuthController::requireRole('admin');

        $user = $authController->findById((int) $_SESSION['user_id']);

        if (!$user) {
            $authController->logout();
            header('Location: index.php?action=login');
            exit;
        }

        $id = (int) ($_GET['id'] ?? 0);
        $editedUser = $userController->findById($id);

        if (!$editedUser) {
            setFlash('error', 'User not found.');
            header('Location: index.php?action=admin_users');
            exit;
        }

        $mode = 'edit';
        $errors = [];

        $old = [
            'username' => $editedUser->getUsername(),
            'email' => $editedUser->getEmail(),
            'role_id' => (string) $editedUser->getRoleId()
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $errors = $userController->update($id, $_POST);

            $old = [
                'username' => $_POST['username'] ?? '',
                'email' => $_POST['email'] ?? '',
                'role_id' => $_POST['role_id'] ?? '2'
            ];

            if (empty($errors)) {
                setFlash('success', 'User updated successfully.');
                header('Location: index.php?action=admin_users');
                exit;
            }
        }

        $csrfToken = $authController->getCsrfToken();
        $formAction = 'index.php?action=admin_user_edit&id=' . $id;

        require __DIR__ . '/views/admin_user_form.php';
        break;

        case 'profile':
            AuthController::requireAuth();

            $userId = (int) $_SESSION['user_id'];
            $user = $authController->findById($userId);

            if (!$user) {
                $authController->logout();
                header('Location: index.php?action=login');
                exit;
            }

            $errors = [];

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $errors = $userController->updateProfile($userId, $_POST);

                if (empty($errors)) {
                    setFlash('success', 'Profile updated successfully.');
                    header('Location: index.php?action=profile');
                    exit;
                }
            }

            $user = $authController->findById($userId);
            $csrfToken = $authController->getCsrfToken();
            $flash = popFlash();

            require __DIR__ . '/views/profile.php';
            break;
case 'upload_profile_picture':
    AuthController::requireAuth();

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: index.php?action=profile');
        exit;
    }

    $userId = (int) $_SESSION['user_id'];

    $errors = $userController->uploadProfilePicture(
        $userId,
        $_POST,
        $_FILES['profile_picture'] ?? []
    );

    if (empty($errors)) {
        setFlash('success', 'Profile picture updated successfully.');
    } else {
        setFlash('error', implode(' ', $errors));
    }

    header('Location: index.php?action=profile');
    exit;

        case 'change_password':
                AuthController::requireAuth();

                if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                    http_response_code(405);
                    die('Method not allowed.');
                }

                $userId = (int) $_SESSION['user_id'];

                $errors = $userController->changePassword($userId, $_POST);

                if (empty($errors)) {
                    setFlash('success', 'Password changed successfully.');
                } else {
                    setFlash('error', $errors[0]);
                }

                header('Location: index.php?action=profile');
                exit;

case 'admin_user_toggle_ban':
    AuthController::requireRole('admin');

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        die('Method not allowed.');
    }

    $errors = $userController->toggleBan(
        (int) ($_POST['id'] ?? 0),
        $_POST
    );

    if (empty($errors)) {
        setFlash('success', 'User status updated successfully.');
    } else {
        setFlash('error', $errors[0]);
    }

    header('Location: index.php?action=admin_users');
    exit;

    case 'admin_user_delete':
        AuthController::requireRole('admin');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            die('Method not allowed.');
        }

        $errors = $userController->delete((int) ($_POST['id'] ?? 0), $_POST);

        if (empty($errors)) {
            setFlash('success', 'User deleted successfully.');
        } else {
            setFlash('error', $errors[0]);
        }

        header('Location: index.php?action=admin_users');
        exit;


case 'notifications':
    AuthController::requireAuth();

    $userId = (int) $_SESSION['user_id'];
    $user = $authController->findById($userId);

    if (!$user) {
        $authController->logout();
        header('Location: index.php?action=login');
        exit;
    }

    $notifications = $userController->getNotifications($userId);
    $unreadCount = $userController->countUnreadNotifications($userId);
    $csrfToken = $authController->getCsrfToken();

    if ($user->getRoleId() === 1) {
        require __DIR__ . '/views/notifications.php';
    } else {
        require __DIR__ . '/views/notifications.php';
    }
    break;

case 'mark_notification_read':
    AuthController::requireAuth();

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        die('Method not allowed.');
    }

    $userId = (int) $_SESSION['user_id'];
    $notificationId = (int) ($_POST['notification_id'] ?? 0);

    $userController->markNotificationAsRead($notificationId, $userId, $_POST);

    header('Location: index.php?action=notifications');
    exit;

case 'mark_all_notifications_read':
    AuthController::requireAuth();

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        die('Method not allowed.');
    }

    $userId = (int) $_SESSION['user_id'];

    $userController->markAllNotificationsAsRead($userId, $_POST);

    header('Location: index.php?action=notifications');
    exit;
    default:
    http_response_code(404);

    $title = 'Page Not Found';

    ob_start();
    ?>
    <div class="container" style="text-align: center; margin-top: 100px;">
        <div style="font-size: 72px; font-weight: 800; color: #937aff; margin-bottom: 10px;">
            404
        </div>
        <h1 style="color: #dad4de;">Page not found</h1>
        <p style="color: #817e84; margin: 20px 0 30px;">
            The page you are looking for doesn't exist or may have been moved.
        </p>
        <a href="index.php?action=home"
           style="display: inline-block; padding: 12px 24px; background: #937aff; color: white; text-decoration: none; border-radius: 8px; font-weight: 600;">
            Back to Home
        </a>
    </div>
    <?php
    $content = ob_get_clean();

    require __DIR__ . '/views/layout.php';
    break;}
