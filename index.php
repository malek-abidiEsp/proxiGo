<?php
declare(strict_types=1);

// 1. Secure session configuration
ini_set('session.use_strict_mode', '1');
ini_set('session.cookie_httponly', '1');
ini_set('session.cookie_samesite', 'Lax');

session_start();

// 2. Session expiration
$sessionLifetime = 1800;

if (
    isset($_SESSION['last_activity']) &&
    (time() - $_SESSION['last_activity'] > $sessionLifetime)
) {
    $_SESSION = [];
    session_regenerate_id(true);
}

$_SESSION['last_activity'] = time();

// 3. HTTP security headers
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header("Content-Security-Policy: default-src 'self'; style-src 'self' 'unsafe-inline'");

// 4. Controllers
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/UserController.php';
require_once __DIR__ . '/controllers/PartnerController.php';
require_once __DIR__ . '/controllers/ContractController.php';

$authController = new AuthController();
$userController = new UserController($authController);
$partnerController = new PartnerController($authController);
$contractController = new ContractController($authController);

// 5. Flash message helpers
function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}

function popFlash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);

    return $flash;
}

// 6. Routing
$action = $_GET['action'] ?? 'home';

switch ($action) {

    // ======================================================
    // HOME
    // ======================================================

    case 'home':

        if (AuthController::isAuthenticated()) {
            $redirect = ($_SESSION['role'] ?? '') === 'admin'
                ? 'admin'
                : 'dashboard';

            header('Location: index.php?action=' . $redirect);
        } else {
            header('Location: index.php?action=login');
        }

        exit;


    // ======================================================
    // REGISTER
    // ======================================================

    case 'register':

        if (AuthController::isAuthenticated()) {
            header('Location: index.php?action=home');
            exit;
        }

        $errors = [];
        $old = [];

        $csrfToken = $authController->getCsrfToken();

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

        require __DIR__ . '/views/register.php';
        break;


    // ======================================================
    // LOGIN
    // ======================================================

    case 'login':

        if (AuthController::isAuthenticated()) {
            header('Location: index.php?action=home');
            exit;
        }

        $errors = [];
        $csrfToken = $authController->getCsrfToken();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $errors = $authController->login($_POST);

            if (empty($errors)) {

                $redirect = ($_SESSION['role'] ?? '') === 'admin'
                    ? 'admin'
                    : 'dashboard';

                header('Location: index.php?action=' . $redirect);
                exit;
            }
        }

        require __DIR__ . '/views/login.php';
        break;


    // ======================================================
    // LOGOUT
    // ======================================================

    case 'logout':

        $authController->logout();

        header('Location: index.php?action=login');
        exit;


    // ======================================================
    // USER DASHBOARD
    // ======================================================

    case 'dashboard':

        AuthController::requireAuth();

        $user = $authController->findById(
            (int) $_SESSION['user_id']
        );

        if (!$user) {

            $authController->logout();

            header('Location: index.php?action=login');
            exit;
        }

        require __DIR__ . '/views/user_space.php';
        break;


    // ======================================================
    // ADMIN DASHBOARD
    // ======================================================

    case 'admin':

        AuthController::requireRole('admin');

        $user = $authController->findById(
            (int) $_SESSION['user_id']
        );

        $allUsers = $authController->getAllUsers();

        $totalUsers = $authController->countAllUsers();

        $totalAdmins = $authController->countByRole('admin');

        $totalRegular = $authController->countByRole('user');

        require __DIR__ . '/views/admin_space.php';
        break;


    // ======================================================
    // USERS - LIST
    // ======================================================

    case 'admin_users':

        AuthController::requireRole('admin');

        $user = $authController->findById(
            (int) $_SESSION['user_id']
        );

        $allUsers = $userController->findAll();

        $csrfToken = $authController->getCsrfToken();

        $flash = popFlash();

        require __DIR__ . '/views/admin_users.php';
        break;


    // ======================================================
    // USERS - CREATE
    // ======================================================

    case 'admin_user_create':

        AuthController::requireRole('admin');

        $user = $authController->findById(
            (int) $_SESSION['user_id']
        );

        $mode = 'create';

        $errors = [];

        $old = [
            'username' => '',
            'email' => '',
            'role' => 'user'
        ];

        $csrfToken = $authController->getCsrfToken();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $errors = $userController->create($_POST);

            $old = [
                'username' => $_POST['username'] ?? '',
                'email' => $_POST['email'] ?? '',
                'role' => $_POST['role'] ?? 'user'
            ];

            if (empty($errors)) {

                setFlash(
                    'success',
                    'User created successfully.'
                );

                header('Location: index.php?action=admin_users');
                exit;
            }
        }

        $formAction = 'index.php?action=admin_user_create';

        require __DIR__ . '/views/admin_user_form.php';
        break;


    // ======================================================
    // USERS - EDIT
    // ======================================================

    case 'admin_user_edit':

        AuthController::requireRole('admin');

        $user = $authController->findById(
            (int) $_SESSION['user_id']
        );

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
            'role' => $editedUser->getRole()
        ];

        $csrfToken = $authController->getCsrfToken();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $errors = $userController->update($id, $_POST);

            $old = [
                'username' => $_POST['username'] ?? '',
                'email' => $_POST['email'] ?? '',
                'role' => $_POST['role'] ?? 'user'
            ];

            if (empty($errors)) {

                setFlash(
                    'success',
                    'User updated successfully.'
                );

                header('Location: index.php?action=admin_users');
                exit;
            }
        }

        $formAction = 'index.php?action=admin_user_edit&id=' . $id;

        require __DIR__ . '/views/admin_user_form.php';
        break;


    // ======================================================
    // USERS - DELETE
    // ======================================================

    case 'admin_user_delete':

        AuthController::requireRole('admin');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

            http_response_code(405);
            die('Method Not Allowed');
        }

        $id = (int) ($_POST['id'] ?? 0);

        $errors = $userController->delete($id, $_POST);

        if (empty($errors)) {

            setFlash(
                'success',
                'User deleted successfully.'
            );

        } else {

            setFlash(
                'error',
                implode(' ', $errors)
            );
        }

        header('Location: index.php?action=admin_users');
        exit;


    // ======================================================
    // PARTNERS - LIST
    // ======================================================

    // FRONTOFFICE - PARTNERS
    case 'user_partners':
        AuthController::requireAuth();

        $search = is_string($_GET['search'] ?? null)
            ? trim($_GET['search']) : '';

        $partners = $partnerController->findActivePartners($search);
        require __DIR__ . '/views/user_partners.php';
        break;

    case 'admin_partners':

        AuthController::requireRole('admin');

        $user = $authController->findById(
            (int) $_SESSION['user_id']
        );

        $allPartners = $partnerController->findAll();

        $csrfToken = $authController->getCsrfToken();

        $flash = popFlash();

        require __DIR__ . '/views/admin_partners.php';
        break;


    // ======================================================
    // PARTNERS - CREATE
    // ======================================================

    case 'admin_partner_create':

        AuthController::requireRole('admin');

        $user = $authController->findById(
            (int) $_SESSION['user_id']
        );

        $csrfToken = $authController->getCsrfToken();

        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $errors = $partnerController->create($_POST);

            if (empty($errors)) {

                setFlash(
                    'success',
                    'Partner created successfully.'
                );

                header('Location: index.php?action=admin_partners');
                exit;
            }
        }

        require __DIR__ . '/views/admin_partner_form.php';
        break;


    // ======================================================
    // PARTNERS - EDIT
    // ======================================================

    case 'admin_partner_edit':

        AuthController::requireRole('admin');

        $user = $authController->findById(
            (int) $_SESSION['user_id']
        );

        $id = (int) ($_GET['id'] ?? 0);

        $editPartner = $partnerController->findById($id);

        if (!$editPartner) {

            http_response_code(404);
            die('Partner not found.');
        }

        $csrfToken = $authController->getCsrfToken();

        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $errors = $partnerController->update($id, $_POST);

            if (empty($errors)) {

                setFlash(
                    'success',
                    'Partner updated successfully.'
                );

                header('Location: index.php?action=admin_partners');
                exit;
            }
        }

        require __DIR__ . '/views/admin_partner_form.php';
        break;


    // ======================================================
    // PARTNERS - DELETE
    // ======================================================

    case 'admin_partner_delete':

        AuthController::requireRole('admin');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

            http_response_code(405);
            die('Method Not Allowed');
        }

        $id = (int) ($_POST['id'] ?? 0);

        $errors = $partnerController->delete($id, $_POST);

        if (empty($errors)) {

            setFlash(
                'success',
                'Partner deleted successfully.'
            );

        } else {

            setFlash(
                'error',
                implode(' ', $errors)
            );
        }

        header('Location: index.php?action=admin_partners');
        exit;


    // ======================================================
    // CONTRACTS - LIST
    // ======================================================

    case 'admin_contracts':

        AuthController::requireRole('admin');

        $user = $authController->findById(
            (int) $_SESSION['user_id']
        );

        $allContracts = $contractController->findAll();

        $csrfToken = $authController->getCsrfToken();

        $flash = popFlash();

        require __DIR__ . '/views/admin_contracts.php';
        break;


    // ======================================================
    // CONTRACTS - CREATE
    // ======================================================

    case 'admin_contract_create':

        AuthController::requireRole('admin');

        $user = $authController->findById(
            (int) $_SESSION['user_id']
        );

        $partners = $contractController->getPartners();

        $csrfToken = $authController->getCsrfToken();

        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $errors = $contractController->create($_POST);

            if (empty($errors)) {

                setFlash(
                    'success',
                    'Contract created successfully.'
                );

                header('Location: index.php?action=admin_contracts');
                exit;
            }
        }

        require __DIR__ . '/views/admin_contract_form.php';
        break;


    // ======================================================
    // CONTRACTS - EDIT
    // ======================================================

    case 'admin_contract_edit':

        AuthController::requireRole('admin');

        $user = $authController->findById(
            (int) $_SESSION['user_id']
        );

        $id = (int) ($_GET['id'] ?? 0);

        $editContract = $contractController->findById($id);

        if (!$editContract) {

            http_response_code(404);
            die('Contract not found.');
        }

        $partners = $contractController->getPartners();

        $csrfToken = $authController->getCsrfToken();

        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $errors = $contractController->update($id, $_POST);

            if (empty($errors)) {

                setFlash(
                    'success',
                    'Contract updated successfully.'
                );

                header('Location: index.php?action=admin_contracts');
                exit;
            }
        }

        require __DIR__ . '/views/admin_contract_form.php';
        break;


    // ======================================================
    // CONTRACTS - RENEW
    // ======================================================

    case 'admin_contract_renew':
        AuthController::requireRole('admin');
        $user = $authController->findById((int) $_SESSION['user_id']);
        $id = (int) ($_GET['id'] ?? 0);
        $renewContract = $contractController->findById($id);

        if (!$renewContract) {
            setFlash('error', 'Contract not found.');
            header('Location: index.php?action=admin_contracts');
            exit;
        }

        $csrfToken = $authController->getCsrfToken();
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $errors = $contractController->renew($id, $_POST);
            if (empty($errors)) {
                setFlash('success', 'Contract renewed successfully.');
                header('Location: index.php?action=admin_contracts');
                exit;
            }
        }

        require __DIR__ . '/views/admin_contract_renew.php';
        break;


    // ======================================================
    // CONTRACTS - DELETE
    // ======================================================

    case 'admin_contract_delete':

        AuthController::requireRole('admin');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

            http_response_code(405);
            die('Method Not Allowed');
        }

        $id = (int) ($_POST['id'] ?? 0);

        $errors = $contractController->delete($id, $_POST);

        if (empty($errors)) {

            setFlash(
                'success',
                'Contract deleted successfully.'
            );

        } else {

            setFlash(
                'error',
                implode(' ', $errors)
            );
        }

        header('Location: index.php?action=admin_contracts');
        exit;


    // ======================================================
    // PARTNERSHIP TRACKING
    // ======================================================

    case 'admin_partnership_tracking':
        AuthController::requireRole('admin');
        $user = $authController->findById((int) $_SESSION['user_id']);
        $allPartners = $partnerController->findAll();
        $allContracts = $contractController->findAll();
        require __DIR__ . '/views/admin_partnership_tracking.php';
        break;

    // ======================================================
    // RENEWALS
    // ======================================================

    case 'admin_renewals':
        AuthController::requireRole('admin');
        $user = $authController->findById((int) $_SESSION['user_id']);
        $allContracts = $contractController->findAll();
        require __DIR__ . '/views/admin_renewals.php';
        break;


    // ======================================================
    // 404
    // ======================================================

    default:

        http_response_code(404);

        echo '404 - Page not found';

        break;
}
