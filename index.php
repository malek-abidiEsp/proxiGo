<?php
declare(strict_types=1);
    
if (isset($_GET['controller'])) {
    $controllerName = $_GET['controller'];
    $action         = $_GET['action'] ?? 'index';

    $controllers = [
        'front'    => 'FrontController',
        'produit'  => 'ProduitController',
        'boutique' => 'BoutiqueController',
    ];

    if (!isset($controllers[$controllerName])) {
        die('Controller introuvable');
    }

    $class = $controllers[$controllerName];
    require_once __DIR__ . '/controllers/' . $class . '.php';

    $controller = new $class();

    if (!method_exists($controller, $action)) {
        die('Action introuvable');
    }

    $controller->$action();
    exit;
}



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
require_once __DIR__ . '/controllers/ReclamationController.php';

$authController = new AuthController();
$userController = new UserController($authController);
$reclamationController = new ReclamationController();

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
        $csrfToken = $authController->getCsrfToken();
        $flash = popFlash();

        require __DIR__ . '/views/admin_users.php';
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

    case 'admin_user_toggle_ban':
        AuthController::requireRole('admin');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            die('Method not allowed.');
        }

        $userId = (int) ($_POST['id'] ?? 0);
        $errors = $userController->toggleBan($userId, $_POST);

        if (empty($errors)) {
            setFlash('success', 'User status updated successfully.');
        } else {
            setFlash('error', $errors[0]);
        }

        header('Location: index.php?action=admin_users');
        exit;
            // ================= RÉCLAMATIONS : FRONT =================
    case 'reclamations':
        AuthController::requireAuth();

        $user = $authController->findById((int) $_SESSION['user_id']);
        $list = $reclamationController->findByUser((int) $_SESSION['user_id']);
        $flash = popFlash();
        $csrfToken = $authController->getCsrfToken();

        require __DIR__ . '/views/reclamations.php';
        break;

    case 'reclamation_create':
        AuthController::requireAuth();

        $user = $authController->findById((int) $_SESSION['user_id']);
        $errors = [];
        $old = ['sujet' => '', 'description' => '', 'type' => ''];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $errors = $reclamationController->add((int) $_SESSION['user_id'], $_POST);
            $old = array_merge($old, $_POST);

            if (empty($errors)) {
                setFlash('success', 'Réclamation envoyée.');
                header('Location: index.php?action=reclamations');
                exit;
            }
        }

        $csrfToken = $authController->getCsrfToken();
        $formAction = 'index.php?action=reclamation_create';

        require __DIR__ . '/views/reclamation_form.php';
        break;

    case 'reclamation_edit':
        AuthController::requireAuth();

        $user = $authController->findById((int) $_SESSION['user_id']);
        $id = (int) ($_GET['id'] ?? 0);
        $rec = $reclamationController->findById($id);

        if (!$rec || $rec->getUserId() !== (int) $_SESSION['user_id'] || $rec->getStatut() !== 'en attente') {
            setFlash('error', 'Réclamation introuvable ou non modifiable.');
            header('Location: index.php?action=reclamations');
            exit;
        }

        $errors = [];
        $old = [
            'sujet'       => $rec->getSujet(),
            'description' => $rec->getDescription(),
            'type'        => $rec->getType(),
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $errors = $reclamationController->edit($id, (int) $_SESSION['user_id'], $_POST);
            $old = array_merge($old, $_POST);

            if (empty($errors)) {
                setFlash('success', 'Réclamation modifiée.');
                header('Location: index.php?action=reclamations');
                exit;
            }
        }

        $csrfToken = $authController->getCsrfToken();
        $formAction = 'index.php?action=reclamation_edit&id=' . $id;

        require __DIR__ . '/views/reclamation_form.php';
        break;

    case 'reclamation_delete':
        AuthController::requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            die('Method not allowed.');
        }

        $errors = $reclamationController->remove((int) ($_POST['id'] ?? 0), (int) $_SESSION['user_id']);

        if (empty($errors)) {
            setFlash('success', 'Réclamation supprimée.');
        } else {
            setFlash('error', implode(' ', $errors));
        }

        header('Location: index.php?action=reclamations');
        exit;

    // ================= RÉCLAMATIONS : BACK (admin) =================
    case 'admin_reclamations':
        AuthController::requireRole('admin');

        $user = $authController->findById((int) $_SESSION['user_id']);

        $sort = $_GET['sort'] ?? 'date_creation';
        if (!in_array($sort, ['id', 'sujet', 'type', 'statut', 'date_creation'], true)) {
            $sort = 'date_creation';
        }
        $dir = strtoupper($_GET['dir'] ?? 'DESC') === 'ASC' ? 'ASC' : 'DESC';

        $rows = $reclamationController->findAllWithReponses($sort, $dir); // jointure + tri
        $flash = popFlash();
        $csrfToken = $authController->getCsrfToken();

        require __DIR__ . '/views/admin_reclamations.php';
        break;

    case 'admin_reclamation_answer':
        AuthController::requireRole('admin');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            die('Method not allowed.');
        }

        $errors = $reclamationController->answer((int) ($_POST['id'] ?? 0), $_POST['message'] ?? '');

        if (empty($errors)) {
            setFlash('success', 'Réponse envoyée.');
        } else {
            setFlash('error', implode(' ', $errors));
        }

        header('Location: index.php?action=admin_reclamations');
        exit;

    case 'admin_reponse_update':
        AuthController::requireRole('admin');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            die('Method not allowed.');
        }

        $errors = $reclamationController->editReponse((int) ($_POST['id_reponse'] ?? 0), $_POST['message'] ?? '');

        if (empty($errors)) {
            setFlash('success', 'Réponse modifiée.');
        } else {
            setFlash('error', implode(' ', $errors));
        }

        header('Location: index.php?action=admin_reclamations');
        exit;

    case 'admin_reponse_delete':
        AuthController::requireRole('admin');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            die('Method not allowed.');
        }

        $errors = $reclamationController->removeReponse((int) ($_POST['id_reponse'] ?? 0));

        if (empty($errors)) {
            setFlash('success', 'Réponse supprimée.');
        } else {
            setFlash('error', implode(' ', $errors));
        }

        header('Location: index.php?action=admin_reclamations');
        exit;

    case 'admin_reclamation_close':
        AuthController::requireRole('admin');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            die('Method not allowed.');
        }

        $reclamationController->close((int) ($_POST['id'] ?? 0));
        setFlash('success', 'Réclamation clôturée.');

        header('Location: index.php?action=admin_reclamations');
        exit;

    case 'admin_reclamation_delete':
        AuthController::requireRole('admin');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            die('Method not allowed.');
        }

        $errors = $reclamationController->remove((int) ($_POST['id'] ?? 0));

        if (empty($errors)) {
            setFlash('success', 'Réclamation supprimée.');
        } else {
            setFlash('error', implode(' ', $errors));
        }

        header('Location: index.php?action=admin_reclamations');
        exit;

        case 'admin_reponse_update':
            AuthController::requireRole('admin');
    
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                http_response_code(405);
                die('Method not allowed.');
            }
    
            $res = $reclamationController->editReponse((int) ($_POST['id_reponse'] ?? 0), $_POST['message'] ?? '');
            if ($res['ok']) {
                setFlash('success', 'Réponse modifiée.');
            } else {
                setFlash('error', implode(' ', $res['errors']));
            }
    
            header('Location: index.php?action=admin_reclamations');
            exit;
    
        case 'admin_reponse_delete':
            AuthController::requireRole('admin');
    
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                http_response_code(405);
                die('Method not allowed.');
            }
    
            $res = $reclamationController->removeReponse((int) ($_POST['id_reponse'] ?? 0));
            if ($res['ok']) {
                setFlash('success', 'Réponse supprimée.');
            } else {
                setFlash('error', implode(' ', $res['errors']));
            }
    
            header('Location: index.php?action=admin_reclamations');
            exit;
        default:
        http_response_code(404);
        echo '404 - Page not found';
        break;
}

