
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/PointRetraitController.php';

AuthController::requireRole('admin');

$db = Database::getConnexion();
$authController = new AuthController();

$user = $authController->findById((int) $_SESSION['user_id']);

if ($user === null) {
    session_destroy();
    header('Location: index.php?action=login');
    exit;
}

$pointRetraitController = new PointRetraitController();
$action = $_GET['action'] ?? 'index';

if ($action === 'index') {

$pointsRetrait = $pointRetraitController->index();
$csrfToken = $authController->getCsrfToken();
    $flash = $_SESSION['point_retrait_flash'] ?? null;
    unset($_SESSION['point_retrait_flash']);

    require __DIR__ . '/views/point_retrait/index.php';

} elseif ($action === 'add') {

    $csrfToken = $authController->getCsrfToken();

    require __DIR__ . '/views/point_retrait/create.php';

} elseif ($action === 'save') {

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Method not allowed');
    }

    if (!$authController->verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        exit('Invalid security token.');
    }

    $nom = trim($_POST['nom'] ?? '');
    $adresse = trim($_POST['adresse'] ?? '');
    $horaires = trim($_POST['horaires'] ?? '');

    $pointRetrait = new PointRetrait($nom, $adresse, $horaires);
    $success = $pointRetraitController->store($pointRetrait);

    $_SESSION['point_retrait_flash'] = [
        'type' => $success ? 'success' : 'error',
        'message' => $success
            ? 'Pickup point added successfully.'
            : 'Unable to add pickup point. Check the information.'
    ];

    header('Location: PointRetrait.php');
    exit;

} elseif ($action === 'edit') {

    $id = (int) ($_GET['id'] ?? 0);
    $pointRetrait = $pointRetraitController->show($id);

    if ($pointRetrait !== null) {
        $csrfToken = $authController->getCsrfToken();
        require __DIR__ . '/views/point_retrait/edit.php';
    } else {
        header('Location: PointRetrait.php');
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
    $adresse = trim($_POST['adresse'] ?? '');
    $horaires = trim($_POST['horaires'] ?? '');

    $pointRetrait = new PointRetrait($nom, $adresse, $horaires);
    $success = $pointRetraitController->update($pointRetrait, $id);

    $_SESSION['point_retrait_flash'] = [
        'type' => $success ? 'success' : 'error',
        'message' => $success
            ? 'Pickup point updated successfully.'
            : 'Unable to update pickup point. Check the information.'
    ];

    header('Location: PointRetrait.php');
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
    $success = $pointRetraitController->destroy($id);

    $_SESSION['point_retrait_flash'] = [
        'type' => $success ? 'success' : 'error',
        'message' => $success
            ? 'Pickup point deleted successfully.'
            : 'Unable to delete this pickup point. It may be used by a delivery.'
    ];

    header('Location: PointRetrait.php');
    exit;

} else {
    http_response_code(404);
    exit('Action introuvable');
}
