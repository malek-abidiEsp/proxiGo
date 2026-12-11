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
require_once __DIR__ . '/controllers/CommandeController.php';

$authController = new AuthController();
$userController = new UserController($authController);
$reclamationController = new ReclamationController();
$commandeController = new CommandeController();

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

// POST + CSRF obligatoires pour toute action qui modifie des donnees (module commandes)
function requirePostWithCsrf(AuthController $auth): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        die('Method not allowed.');
    }
    if (!$auth->verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        die('Invalid CSRF token.');
    }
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

    case 'reclamations':
        AuthController::requireAuth();

        $user = $authController->findById((int) $_SESSION['user_id']);
        $list = $reclamationController->myList((int) $_SESSION['user_id']);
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
            $res = $reclamationController->add((int) $_SESSION['user_id'], $_POST);
            $old = array_merge($old, $_POST);

            if ($res['ok']) {
                setFlash('success', 'Réclamation envoyée.');
                header('Location: index.php?action=reclamations');
                exit;
            }
            $errors = $res['errors'];
        }

        $csrfToken = $authController->getCsrfToken();
        $formAction = 'index.php?action=reclamation_create';

        require __DIR__ . '/views/reclamation_form.php';
        break;

    case 'reclamation_edit':
        AuthController::requireAuth();

        $user = $authController->findById((int) $_SESSION['user_id']);
        $id = (int) ($_GET['id'] ?? 0);
        $rec = $reclamationController->getById($id);

        if (!$rec || (int) $rec['id_user'] !== (int) $_SESSION['user_id'] || $rec['statut'] !== 'en attente') {
            setFlash('error', 'Réclamation introuvable ou non modifiable.');
            header('Location: index.php?action=reclamations');
            exit;
        }

        $errors = [];
        $old = $rec;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $res = $reclamationController->edit($id, $_POST);
            $old = array_merge($rec, $_POST);

            if ($res['ok']) {
                setFlash('success', 'Réclamation modifiée.');
                header('Location: index.php?action=reclamations');
                exit;
            }
            $errors = $res['errors'];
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

        $id = (int) ($_POST['id'] ?? 0);
        $rec = $reclamationController->getById($id);

        if ($rec && (int) $rec['id_user'] === (int) $_SESSION['user_id']) {
            $res = $reclamationController->remove($id);
            if ($res['ok']) {
                setFlash('success', 'Réclamation supprimée.');
            } else {
                setFlash('error', implode(' ', $res['errors']));
            }
        }

        header('Location: index.php?action=reclamations');
        exit;


        case 'admin_reclamations':
            AuthController::requireRole('admin');
    
            $user = $authController->findById((int) $_SESSION['user_id']);
            $rows = $reclamationController->listAll(); // jointure reclamation + reponse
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

        $res = $reclamationController->answer((int) ($_POST['id'] ?? 0), $_POST['message'] ?? '');
        if ($res['ok']) {
            setFlash('success', 'Réponse envoyée.');
        } else {
            setFlash('error', implode(' ', $res['errors']));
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

        $res = $reclamationController->remove((int) ($_POST['id'] ?? 0));
        if ($res['ok']) {
            setFlash('success', 'Réclamation supprimée.');
        } else {
            setFlash('error', implode(' ', $res['errors']));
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
        // ================= Module 3 : Commandes et paiement =================
    case 'catalogue':
        AuthController::requireAuth();
        $produits = $commandeController->catalogue();
        $csrfToken = $authController->getCsrfToken();
        $flash = popFlash();
        require __DIR__ . '/views/front/catalogue.php';
        break;

    case 'cart':
        AuthController::requireAuth();
        $cart = $commandeController->cartDetails();
        $csrfToken = $authController->getCsrfToken();
        $flash = popFlash();
        require __DIR__ . '/views/front/panier.php';
        break;

    case 'cart_add':
        AuthController::requireAuth();
        requirePostWithCsrf($authController);
        $res = $commandeController->addToCart((int) ($_POST['produit_id'] ?? 0), (int) ($_POST['qte'] ?? 1));
        setFlash($res['ok'] ? 'success' : 'error', $res['ok'] ? 'Produit ajouté au panier.' : $res['errors'][0]);
        header('Location: index.php?action=' . ($res['ok'] ? 'cart' : 'catalogue'));
        exit;

    case 'cart_update':
        AuthController::requireAuth();
        requirePostWithCsrf($authController);
        $res = $commandeController->updateCart((int) ($_POST['produit_id'] ?? 0), (int) ($_POST['qte'] ?? 0));
        if (!$res['ok']) {
            setFlash('error', $res['errors'][0]);
        }
        header('Location: index.php?action=cart');
        exit;

    case 'cart_remove':
        AuthController::requireAuth();
        requirePostWithCsrf($authController);
        $commandeController->removeFromCart((int) ($_POST['produit_id'] ?? 0));
        header('Location: index.php?action=cart');
        exit;

    case 'checkout':
        AuthController::requireAuth();

        $cart = $commandeController->cartDetails();
        if (!$cart['lignes']) {
            setFlash('error', 'Votre panier est vide.');
            header('Location: index.php?action=cart');
            exit;
        }

        $errors = [];
        $old = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            requirePostWithCsrf($authController);
            $res = $commandeController->checkout((int) $_SESSION['user_id'], $_POST);

            if ($res['ok']) {
                setFlash('success', 'Commande #' . $res['id'] . ' enregistrée. Merci !');
                header('Location: index.php?action=order_view&id=' . $res['id']);
                exit;
            }

            $errors = $res['errors'];
            // On ne reaffiche jamais numero de carte ni CVV
            $old = array_intersect_key($_POST, array_flip(
                ['adresse', 'telephone', 'methode', 'carte_titulaire', 'carte_expiration']
            ));
            $cart = $commandeController->cartDetails();
        }

        $csrfToken = $authController->getCsrfToken();
        require __DIR__ . '/views/front/checkout.php';
        break;

    case 'orders':
        AuthController::requireAuth();
        $orders = $commandeController->myOrders((int) $_SESSION['user_id']);
        $flash = popFlash();
        require __DIR__ . '/views/front/mes_commandes.php';
        break;

    case 'order_view':
        AuthController::requireAuth();
        $order = $commandeController->getOrderFor((int) ($_GET['id'] ?? 0), (int) $_SESSION['user_id']);
        if (!$order) {
            http_response_code(404);
            echo '404 - Commande introuvable';
            break;
        }
        $csrfToken = $authController->getCsrfToken();
        $flash = popFlash();
        require __DIR__ . '/views/front/commande_detail.php';
        break;

    case 'order_cancel':
        AuthController::requireAuth();
        requirePostWithCsrf($authController);
        $isAdmin = AuthController::hasRole('admin');
        $res = $commandeController->cancel((int) ($_POST['id'] ?? 0), (int) $_SESSION['user_id'], $isAdmin);
        setFlash($res['ok'] ? 'success' : 'error', $res['ok'] ? 'Commande annulée.' : $res['errors'][0]);
        header('Location: index.php?action=' . ($isAdmin ? 'admin_orders' : 'order_view&id=' . (int) ($_POST['id'] ?? 0)));
        exit;

    case 'order_pay':
        AuthController::requireAuth();
        requirePostWithCsrf($authController);
        $oid = (int) ($_POST['id'] ?? 0);
        $res = $commandeController->payOrder($oid, (int) $_SESSION['user_id']);
        setFlash($res['ok'] ? 'success' : 'error', $res['ok'] ? 'Paiement confirmé. Merci !' : $res['errors'][0]);
        header('Location: index.php?action=order_view&id=' . $oid);
        exit;

    case 'order_edit':
        AuthController::requireAuth();
        requirePostWithCsrf($authController);
        $isAdmin = AuthController::hasRole('admin');
        $oid = (int) ($_POST['id'] ?? 0);
        $res = $commandeController->updateContact($oid, (int) $_SESSION['user_id'], $isAdmin, $_POST);
        setFlash($res['ok'] ? 'success' : 'error', $res['ok'] ? 'Commande mise à jour.' : $res['errors'][0]);
        header('Location: index.php?action=' . ($isAdmin ? 'admin_order_view' : 'order_view') . '&id=' . $oid);
        exit;

    case 'order_delete':
        AuthController::requireAuth();
        requirePostWithCsrf($authController);
        $isAdmin = AuthController::hasRole('admin');
        $res = $commandeController->deleteOrder((int) ($_POST['id'] ?? 0), (int) $_SESSION['user_id'], $isAdmin);
        setFlash($res['ok'] ? 'success' : 'error', $res['ok'] ? 'Commande supprimée.' : $res['errors'][0]);
        header('Location: index.php?action=' . ($isAdmin ? 'admin_orders' : 'orders'));
        exit;

    case 'admin_orders':
        AuthController::requireRole('admin');
        $q = trim((string) ($_GET['q'] ?? ''));
        $statutFiltre = (string) ($_GET['statut'] ?? '');
        $list = $commandeController->adminList($q, $statutFiltre, (int) ($_GET['page'] ?? 1));
        $stats = $commandeController->stats();
        $user = $authController->findById((int) $_SESSION['user_id']);
        $csrfToken = $authController->getCsrfToken();
        $flash = popFlash();
        require __DIR__ . '/views/back/commandes.php';
        break;

    case 'admin_order_view':
        AuthController::requireRole('admin');
        $order = $commandeController->getOrderFor((int) ($_GET['id'] ?? 0), (int) $_SESSION['user_id'], true);
        if (!$order) {
            setFlash('error', 'Commande introuvable.');
            header('Location: index.php?action=admin_orders');
            exit;
        }
        $backUrl = 'index.php?action=admin_orders';
        $backLabel = 'Toutes les commandes';
        $csrfToken = $authController->getCsrfToken();
        $flash = popFlash();
        require __DIR__ . '/views/front/commande_detail.php';
        break;

    case 'admin_order_status':
        AuthController::requireRole('admin');
        requirePostWithCsrf($authController);
        $res = $commandeController->changeStatus((int) ($_POST['id'] ?? 0), (string) ($_POST['statut'] ?? ''));
        setFlash($res['ok'] ? 'success' : 'error', $res['ok'] ? 'Statut mis à jour.' : $res['errors'][0]);
        header('Location: index.php?action=admin_orders');
        exit;

    default:
        http_response_code(404);
        echo '404 - Page not found';
        break;
}

