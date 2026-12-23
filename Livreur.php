
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/LivreurController.php';

AuthController::requireRole('admin');

$db = Database::getConnexion();
$authController = new AuthController();

$user = $authController->findById((int) $_SESSION['user_id']);

if ($user === null) {
    session_destroy();
    header('Location: index.php?action=login');
    exit;
}

$livreurController = new LivreurController($db);
$action = $_GET['action'] ?? 'index';

if ($action === 'index') {

    $livreurs = $livreurController->index();

    $flash = $_SESSION['livreur_flash'] ?? null;
    unset($_SESSION['livreur_flash']);

    require __DIR__ . '/views/livreur/index.php';

} elseif ($action === 'add') {

    $csrfToken = $authController->getCsrfToken();

    // Get users who are not already delivery persons
    $stmt = $db->query(
        "SELECT u.id, u.username
         FROM users u
         LEFT JOIN livreur l ON l.user_id = u.id
         WHERE u.role_id = 2
         AND l.id IS NULL
         ORDER BY u.id ASC"
    );

    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

    require __DIR__ . '/views/livreur/create.php';

} elseif ($action === 'save') {

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Method not allowed');
    }

    if (!$authController->verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        exit('Invalid security token.');
    }

    $userId = (int) ($_POST['user_id'] ?? 0);
    $nom = trim($_POST['nom'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');
    $zone = trim($_POST['zone'] ?? '');
    $vehicule = trim($_POST['vehicule'] ?? '');

    $success = $livreurController->add(
        $userId,
        $nom,
        $telephone,
        $zone,
        $vehicule
    );

    $_SESSION['livreur_flash'] = [
        'type' => $success ? 'success' : 'error',
        'message' => $success
            ? 'Delivery person added successfully.'
            : 'Unable to add delivery person. Check the information or user account.'
    ];

    header('Location: Livreur.php');
    exit;

} elseif ($action === 'edit') {

    $id = (int) ($_GET['id'] ?? 0);
    $livreur = $livreurController->show($id);

    if ($livreur !== null) {
        $csrfToken = $authController->getCsrfToken();
        require __DIR__ . '/views/livreur/edit.php';
    } else {
        header('Location: Livreur.php');
        exit;
    }

} elseif ($action === 'update') {

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Method not allowed');
    }

    if (!$authController->verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        exit('Invalid security token.');
    }

    $id = (int) ($_POST['id'] ?? 0);
    $nom = trim($_POST['nom'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');
    $zone = trim($_POST['zone'] ?? '');
    $vehicule = trim($_POST['vehicule'] ?? '');

    $success = $livreurController->update(
        $id,
        $nom,
        $telephone,
        $zone,
        $vehicule
    );

    $_SESSION['livreur_flash'] = [
        'type' => $success ? 'success' : 'error',
        'message' => $success
            ? 'Delivery person updated successfully.'
            : 'Unable to update delivery person. Check the information.'
    ];

    header('Location: Livreur.php');
    exit;
} elseif ($action === 'availability') {

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Method not allowed');
    }

    if (!$authController->verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        exit('Invalid security token.');
    }

    $id = (int) ($_POST['id'] ?? 0);
    $disponibilite = (int) ($_POST['disponibilite'] ?? -1);

    $success = false;

    if ($id > 0 && in_array($disponibilite, [0, 1], true)) {
        $success = $livreurController->updateDisponibilite(
            $id,
            $disponibilite
        );
    }

    $_SESSION['livreur_flash'] = [
        'type' => $success ? 'success' : 'error',
        'message' => $success
            ? 'Availability updated successfully.'
            : 'Unable to update availability.'
    ];

    header('Location: Livreur.php');
    exit;
} elseif ($action === 'delete') {

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Method not allowed');
    }

    if (!$authController->verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        exit('Invalid security token.');
    }

    $id = (int) ($_POST['id'] ?? 0);
    $success = $livreurController->delete($id);

    $_SESSION['livreur_flash'] = [
        'type' => $success ? 'success' : 'error',
        'message' => $success
            ? 'Delivery person deleted successfully.'
            : 'Unable to delete this delivery person. There may be active deliveries.'
    ];

    header('Location: Livreur.php');
    exit;

} else {
    http_response_code(404);
    exit('Action introuvable');
}
