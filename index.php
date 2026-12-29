<?php
declare(strict_types=1);
if (($_GET['module'] ?? '') === 'commercants') {
    define('PG_FROM_ROOT', true);
    require __DIR__ . '/modules/commercants_produits/bootstrap.php';
    exit;
}
    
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
header("Content-Security-Policy: default-src 'self'; script-src 'self' https://unpkg.com; style-src 'self' 'unsafe-inline' https://unpkg.com; img-src 'self' data: https://*.tile.openstreetmap.org https://unpkg.com; connect-src 'self' https://*.tile.openstreetmap.org");

require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/UserController.php';
require_once __DIR__ . '/controllers/ReclamationController.php';
require_once __DIR__ . '/controllers/EvenementController.php';
require_once __DIR__ . '/controllers/ParticipantController.php';
require_once __DIR__ . '/controllers/CommandeController.php';
require_once __DIR__ . '/controllers/PartnerController.php';
require_once __DIR__ . '/controllers/ContractController.php';

$authController = new AuthController();
$userController = new UserController($authController);
$reclamationController = new ReclamationController();
$evenementController = new EvenementController();
$participantController = new ParticipantController();
$commandeController = new CommandeController();
$partnerController = new PartnerController($authController);
$contractController = new ContractController($authController);

function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function requirePostWithCsrf(AuthController $auth): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Method not allowed.');
    }
    if (!$auth->verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        http_response_code(419);
        exit('Invalid CSRF token.');
    }
}

function popFlash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

$action = $_GET['action'] ?? 'home';

switch ($action) {
    case 'events':
    $events = $evenementController->getPublishedEvenements();
 
    if (!empty($_SESSION['user_id'])) {
        $user = $authController->findById((int) $_SESSION['user_id']);

        if (!$user) {
            $authController->logout();
            header('Location: index.php?action=login');
            exit;
        }

        $csrfToken = $authController->getCsrfToken();
    }
    $title = 'Events | ProxiGo';
    $activePage = 'events';

    ob_start();
    require __DIR__ . '/views/evenements.php';
    $content = ob_get_clean();

    if (($_SESSION['role'] ?? '') === 'admin') {
        require __DIR__ . '/views/layout_admin.php';
    } elseif (!empty($_SESSION['user_id'])) {
        require __DIR__ . '/views/layout_user.php';
    } else {
        require __DIR__ . '/views/layout.php';
    }
    break;
    case 'my_events':
    AuthController::requireAuth();

    $userId = (int) $_SESSION['user_id'];
    $csrfToken = $authController->getCsrfToken();

    if (($_SESSION['role'] ?? '') === 'admin') {
        $events = $evenementController->getAllEvenements();
    } else {
        $events = $evenementController->getEvenementsByUser($userId);
    }

    $title = 'My Events | ProxiGo';

    ob_start();
    require __DIR__ . '/views/mes_evenements.php';
    $content = ob_get_clean();

    require __DIR__ . '/views/layout.php';
    break;
    case 'event_details':
    $eventId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

    if (!$eventId || $eventId < 1) {
        header('Location: index.php?action=events');
        exit;
    }

    $event = $evenementController->getEvenementById($eventId);

    if (!$event) {
        header('Location: index.php?action=events');
        exit;
    }

    $userId = (int) ($_SESSION['user_id'] ?? 0);
    $role = $_SESSION['role'] ?? '';
    $user = $userId > 0 ? $authController->findById($userId) : null;
    $isOwner = $userId > 0 && (int) $event['created_by'] === $userId;
    $isAdmin = $role === 'admin';

    if ($event['statut'] !== 'publie' && !$isOwner && !$isAdmin) {
        header('Location: index.php?action=events');
        exit;
    }

    $csrfToken = $authController->getCsrfToken();
    $userRegistration = null;

    if ($userId > 0) {
        $userParticipants = $participantController->getParticipantsByUser($userId);

        foreach ($userParticipants as $participant) {
            if (
                (int) $participant['id_evenement'] === $eventId &&
                $participant['statut'] === 'confirmee'
            ) {
                $userRegistration = $participant;
                break;
            }
        }
    }

    require_once __DIR__ . '/services/WeatherService.php';

    $weather = null;
    $eventAddress = trim(($event['lieu'] ?? '') . ', ' . ($event['ville'] ?? ''));

    if ($eventAddress !== ',') {
        $weather = WeatherService::getForecast(
            $eventAddress,
            $event['date_debut'] ?? ''
        );
    }

    $title = 'Event Details | ProxiGo';

    require_once __DIR__ . '/services/QrCodeService.php';
    $qrCode = QrCodeService::generate($eventId);
    ob_start();
    require __DIR__ . '/views/evenement_details.php';
    $content = ob_get_clean();

    if ($userId > 0 && $user) {
    if ($isAdmin) {
        require __DIR__ . '/views/layout_admin.php';
    } else {
        require __DIR__ . '/views/layout_user.php';
    }
} else {
    require __DIR__ . '/views/layout.php';
}
    break;
    case 'event_participants':
    AuthController::requireAuth();

    $eventId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

    if (!$eventId || $eventId < 1) {
        header('Location: index.php?action=my_events');
        exit;
    }

    $event = $evenementController->getEvenementById($eventId);

    if (!$event) {
        header('Location: index.php?action=my_events');
        exit;
    }

    $userId = (int) $_SESSION['user_id'];
    $role = $_SESSION['role'] ?? '';
    $isOwner = (int) $event['created_by'] === $userId;

    if (!$isOwner && $role !== 'admin') {
        http_response_code(403);
        require __DIR__ . '/views/errors/403.php';
        exit;
    }

    $participants = $participantController->getParticipantsByEvenement($eventId);
    $csrfToken = $authController->getCsrfToken();
    $title = 'Event Participants | ProxiGo';

    ob_start();
    require __DIR__ . '/views/event_participants.php';
    $content = ob_get_clean();

    require __DIR__ . '/views/layout.php';
    break;
    case 'event_create':
    AuthController::requireAuth();

    $userId = (int) $_SESSION['user_id'];
    $user = $authController->findById($userId);

    if (!$user) {
        $authController->logout();
        header('Location: index.php?action=login');
        exit;
    }

    $errors = [];
    $old = [];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!$authController->verifyCsrfToken($_POST['csrf_token'] ?? null)) {
            $errors[] = 'Invalid security token. Please try again.';
        } else {
            $imagePath = null;

            if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
                $file = $_FILES['image'];

                if ($file['error'] !== UPLOAD_ERR_OK) {
                    $errors[] = 'Image upload failed. Please try again.';
                } elseif ($file['size'] > 5 * 1024 * 1024) {
                    $errors[] = 'Image size must not exceed 5 MB.';
                } else {
                    $finfo = new finfo(FILEINFO_MIME_TYPE);
                    $mimeType = $finfo->file($file['tmp_name']);

                    $allowedTypes = [
                        'image/jpeg' => 'jpg',
                        'image/png' => 'png',
                        'image/webp' => 'webp'
                    ];

                    if (!isset($allowedTypes[$mimeType]) || getimagesize($file['tmp_name']) === false) {
                        $errors[] = 'Only valid JPG, PNG or WEBP images are allowed.';
                    } else {
                        $uploadDir = __DIR__ . '/assets/images/events';

                        if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true)) {
                            $errors[] = 'Unable to create the image upload directory.';
                        } else {
                            $filename = bin2hex(random_bytes(16)) . '.' . $allowedTypes[$mimeType];

                            if (move_uploaded_file($file['tmp_name'], $uploadDir . '/' . $filename)) {
                                $imagePath = 'assets/images/events/' . $filename;
                            } else {
                                $errors[] = 'Unable to save the uploaded image.';
                            }
                        }
                    }
                }
            }

            if (empty($errors)) {
                $evenement = new Evenement(
                    trim($_POST['titre'] ?? ''),
                    trim($_POST['description'] ?? '') ?: null,
                    $_POST['date_debut'] ?? '',
                    $_POST['date_fin'] ?? '',
                    trim($_POST['lieu'] ?? ''),
                    trim($_POST['ville'] ?? '') ?: null,
                    trim($_POST['categorie'] ?? ''),
                    (int) ($_POST['capacite_max'] ?? 0),
                    $imagePath,
                    'brouillon',
                    $userId,
                    null
                );

                if ($evenementController->addEvenement($evenement, $userId)) {
                    setFlash('success', 'Event created successfully. Waiting for admin approval.');
                    header('Location: index.php?action=my_events');
                    exit;
                }

                if ($imagePath !== null && file_exists(__DIR__ . '/' . $imagePath)) {
                    unlink(__DIR__ . '/' . $imagePath);
                }

                $errors[] = 'Unable to create the event. Please check the information.';
            }
        }

        $old = $_POST;
    }

    $csrfToken = $authController->getCsrfToken();
    $title = 'Create Event | ProxiGo';

    ob_start();
    require __DIR__ . '/views/evenement_form.php';
    $content = ob_get_clean();

if (($_SESSION['role'] ?? '') === 'admin') {
    $activePage = 'events';
    require __DIR__ . '/views/layout_admin.php';
} else {
    $activePage = 'events';
    require __DIR__ . '/views/layout_user.php';
}
    break;
    case 'event_edit':
    AuthController::requireAuth();

    $eventId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

    if (!$eventId || $eventId < 1) {
        header('Location: index.php?action=my_events');
        exit;
    }

    $event = $evenementController->getEvenementById($eventId);

    $userId = (int) $_SESSION['user_id'];
    $user = $authController->findById($userId);
    $role = $_SESSION['role'] ?? '';
    $isOwner = $event && (int) $event['created_by'] === $userId;

    if (!$event || (!$isOwner && $role !== 'admin')) {
        setFlash('error', 'You are not allowed to edit this event.');
        header('Location: index.php?action=my_events');
        exit;
    }

    $errors = [];
    $old = [];
    $csrfToken = $authController->getCsrfToken();
    $title = 'Edit Event | ProxiGo';

    ob_start();
    require __DIR__ . '/views/evenement_form.php';
    $content = ob_get_clean();

if ($role === 'admin') {
    $activePage = 'events';
    require __DIR__ . '/views/layout_admin.php';
} else {
    $activePage = 'events';
    require __DIR__ . '/views/layout_user.php';
}
break;
    case 'event_update':
    AuthController::requireAuth();

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        die('Method not allowed.');
    }

    if (!$authController->verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        setFlash('error', 'Invalid security token. Please try again.');
        header('Location: index.php?action=my_events');
        exit;
    }

    $eventId = filter_var($_POST['id_evenement'] ?? null, FILTER_VALIDATE_INT);
    $userId = (int) $_SESSION['user_id'];
    $role = $_SESSION['role'] ?? '';

    $event = $eventId && $eventId > 0
        ? $evenementController->getEvenementById($eventId)
        : null;

    $isOwner = $event && (int) $event['created_by'] === $userId;

    if (!$event || (!$isOwner && $role !== 'admin')) {
        setFlash('error', 'You are not allowed to edit this event.');
        header('Location: index.php?action=my_events');
        exit;
    }

    $errors = [];
    $old = $_POST;
    $imagePath = $event['image'];
    $newImageUploaded = false;

    if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
        $file = $_FILES['image'];

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'Image upload failed. Please try again.';
        } elseif ($file['size'] > 5 * 1024 * 1024) {
            $errors[] = 'Image size must not exceed 5 MB.';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mimeType = $finfo->file($file['tmp_name']);

            $allowedTypes = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp'
            ];

            if (!isset($allowedTypes[$mimeType]) || getimagesize($file['tmp_name']) === false) {
                $errors[] = 'Only valid JPG, PNG or WEBP images are allowed.';
            } else {
                $uploadDir = __DIR__ . '/assets/images/events';

                if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true)) {
                    $errors[] = 'Unable to create the image upload directory.';
                } else {
                    $filename = bin2hex(random_bytes(16)) . '.' . $allowedTypes[$mimeType];

                    if (move_uploaded_file($file['tmp_name'], $uploadDir . '/' . $filename)) {
                        $imagePath = 'assets/images/events/' . $filename;
                        $newImageUploaded = true;
                    } else {
                        $errors[] = 'Unable to save the uploaded image.';
                    }
                }
            }
        }
    }

    if (empty($errors)) {
        $evenement = new Evenement(
            trim($_POST['titre'] ?? ''),
            trim($_POST['description'] ?? '') ?: null,
            $_POST['date_debut'] ?? '',
            $_POST['date_fin'] ?? '',
            trim($_POST['lieu'] ?? ''),
            trim($_POST['ville'] ?? '') ?: null,
            trim($_POST['categorie'] ?? ''),
            (int) ($_POST['capacite_max'] ?? 0),
            $imagePath,
            $event['statut'],
            (int) $event['created_by'],
            $event['id_commercant'] !== null ? (int) $event['id_commercant'] : null
        );

        if ($evenementController->updateEvenement($evenement, $eventId, $userId, $role)) {
            if ($newImageUploaded && !empty($event['image'])) {
                $uploadDir = realpath(__DIR__ . '/assets/images/events');
                $oldImage = realpath(__DIR__ . '/' . $event['image']);

                if (
                    $uploadDir !== false &&
                    $oldImage !== false &&
                    strpos($oldImage, $uploadDir . DIRECTORY_SEPARATOR) === 0 &&
                    is_file($oldImage)
                ) {
                    unlink($oldImage);
                }
            }

            setFlash('success', 'Event updated successfully.');
            header('Location: index.php?action=events');            exit;
        }

        if ($newImageUploaded && file_exists(__DIR__ . '/' . $imagePath)) {
            unlink(__DIR__ . '/' . $imagePath);
        }

        $errors[] = 'Unable to update the event. Please check the information.';
    } elseif ($newImageUploaded && file_exists(__DIR__ . '/' . $imagePath)) {
        unlink(__DIR__ . '/' . $imagePath);
    }

    $csrfToken = $authController->getCsrfToken();
    $title = 'Edit Event | ProxiGo';

    ob_start();
    require __DIR__ . '/views/evenement_form.php';
    $content = ob_get_clean();

    require __DIR__ . '/views/layout.php';
    break;
    case 'event_delete':
    AuthController::requireAuth();

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        die('Method not allowed.');
    }

    if (!$authController->verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        setFlash('error', 'Invalid security token. Please try again.');
        header('Location: index.php?action=my_events');
        exit;
    }

    $eventId = filter_var($_POST['id_evenement'] ?? null, FILTER_VALIDATE_INT);

    if (
        !$eventId ||
        $eventId < 1 ||
        !$evenementController->deleteEvenement(
            $eventId,
            (int) $_SESSION['user_id'],
            $_SESSION['role'] ?? ''
        )
    ) {
        setFlash('error', 'Unable to delete the event.');
    } else {
        setFlash('success', 'Event deleted successfully.');
    }

    header('Location: index.php?action=my_events');
    exit;
    case 'participate':
    AuthController::requireAuth();

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        die('Method not allowed.');
    }

    if (!$authController->verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        setFlash('error', 'Invalid security token. Please try again.');
        header('Location: index.php?action=events');
        exit;
    }

    $userId = (int) $_SESSION['user_id'];
    $eventId = filter_var(
        $_POST['id_evenement'] ?? null,
        FILTER_VALIDATE_INT
    );

    if (!$eventId || $eventId < 1) {
        setFlash('error', 'Invalid event.');
        header('Location: index.php?action=events');
        exit;
    }

    $participant = new Participant(
        $eventId,
        $userId,
        'confirmee',
        0
    );

    if ($participantController->addParticipant($participant, $userId)) {
        setFlash('success', 'Your registration was successful.');
    } else {
        setFlash('error', 'Unable to register. The event may be full or unavailable.');
    }

    header('Location: index.php?action=event_details&id=' . $eventId);
    exit;
    case 'publish_event':
    AuthController::requireRole('admin');

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        die('Method not allowed.');
    }

    if (!$authController->verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        setFlash('error', 'Invalid security token. Please try again.');
        header('Location: index.php?action=events');
        exit;
    }

    $eventId = filter_var(
        $_POST['id_evenement'] ?? null,
        FILTER_VALIDATE_INT
    );

    if (!$eventId || $eventId < 1) {
        setFlash('error', 'Invalid event.');
        header('Location: index.php?action=events');
        exit;
    }

    if ($evenementController->publishEvenement($eventId)) {
        setFlash('success', 'Event published successfully.');
    } else {
        setFlash('error', 'Unable to publish this event.');
    }

    header('Location: index.php?action=my_events');
    exit;
    case 'cancel_participation':
    AuthController::requireAuth();

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        die('Method not allowed.');
    }

    if (!$authController->verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        setFlash('error', 'Invalid security token. Please try again.');
        header('Location: index.php?action=events');
        exit;
    }

    $userId = (int) $_SESSION['user_id'];
    $eventId = filter_var(
        $_POST['id_evenement'] ?? null,
        FILTER_VALIDATE_INT
    );

    if (!$eventId || $eventId < 1) {
        setFlash('error', 'Invalid event.');
        header('Location: index.php?action=events');
        exit;
    }

    $participants = $participantController->getParticipantsByUser($userId);
    $registrationId = null;

    foreach ($participants as $participant) {
        if (
            (int) $participant['id_evenement'] === $eventId &&
            $participant['statut'] === 'confirmee'
        ) {
            $registrationId = (int) $participant['id'];
            break;
        }
    }

    if (
        $registrationId &&
        $participantController->cancelRegistration($registrationId, $userId)
    ) {
        setFlash('success', 'Your participation has been cancelled.');
    } else {
        setFlash('error', 'Unable to cancel your participation.');
    }

    header('Location: index.php?action=event_details&id=' . $eventId);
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

    require __DIR__ . '/views/notifications.php';
    break;

case 'mark_notification_read':
    AuthController::requireAuth();

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        die('Method not allowed.');
    }

    $userId = (int) $_SESSION['user_id'];
    $notificationId = (int) ($_POST['notification_id'] ?? 0);

    $userController->markNotificationAsRead(
        $notificationId,
        $userId,
        $_POST
    );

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

    $activityLogs = $stmt->fetchAll(PDO::FETCH_ASSOC);

   require __DIR__ . '/views/activity_logs.php';
    break;
    case 'participants':
    AuthController::requireRole('admin');

    $user = $authController->findById((int) $_SESSION['user_id']);

    if (!$user) {
        $authController->logout();
        header('Location: index.php?action=login');
        exit;
    }

    $participants = $participantController->getAllParticipants();

$search = trim($_GET['search'] ?? '');
$statusFilter = $_GET['status'] ?? '';
$attendanceFilter = $_GET['attendance'] ?? '';

$participants = array_filter($participants, function ($p) use ($search, $statusFilter, $attendanceFilter) {
    $matchesSearch = $search === ''
        || stripos($p['username'] ?? '', $search) !== false
        || stripos($p['email'] ?? '', $search) !== false
        || stripos($p['titre_evenement'] ?? '', $search) !== false;

    $matchesStatus = $statusFilter === ''
        || ($p['statut'] ?? '') === $statusFilter;

    $matchesAttendance = $attendanceFilter === ''
        || (string) ($p['presence'] ?? 0) === $attendanceFilter;

    return $matchesSearch && $matchesStatus && $matchesAttendance;
});

$participants = array_values($participants);
    $csrfToken = $authController->getCsrfToken();
    $title = 'Participants';
    $activePage = 'participants';

    ob_start();
    require __DIR__ . '/views/participants.php';
    $content = ob_get_clean();

    require __DIR__ . '/views/layout_admin.php';
    break;
    case 'participant_update':
    AuthController::requireAuth();

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        die('Method not allowed.');
    }

    $role = $_SESSION['role'] ?? '';
    $redirectUrl = $role === 'admin'
        ? 'index.php?action=participants'
        : 'index.php?action=my_events';

    if (!$authController->verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        setFlash('error', 'Invalid security token.');
        header('Location: ' . $redirectUrl);
        exit;
    }

    $id = filter_var($_POST['id_participant'] ?? null, FILTER_VALIDATE_INT);
    $statut = $_POST['statut'] ?? '';
    $presence = filter_var($_POST['presence'] ?? null, FILTER_VALIDATE_INT);
    $userId = (int) $_SESSION['user_id'];

    $participantData = $id && $id > 0
        ? $participantController->getParticipantById($id)
        : null;

    $event = $participantData
        ? $evenementController->getEvenementById((int) $participantData['id_evenement'])
        : null;

    $isOwner = $event && (int) $event['created_by'] === $userId;

    if (!$participantData || !$event || ($role !== 'admin' && !$isOwner)) {
        setFlash('error', 'You are not allowed to manage this participant.');
    } elseif (
        !in_array($statut, ['confirmee', 'annulee'], true) ||
        !in_array($presence, [0, 1], true)
    ) {
        setFlash('error', 'Invalid participant information.');
    } else {
        $participant = new Participant(
            (int) $participantData['id_evenement'],
            (int) $participantData['id_user'],
            $statut,
            $presence
        );

        if ($participantController->updateParticipant($participant, $id, $userId, $role)) {
            setFlash('success', 'Participant updated successfully.');
        } else {
            setFlash('error', 'Unable to update participant.');
        }
    }

    if ($role === 'admin') {
        header('Location: index.php?action=participants');
    } elseif (!empty($participantData['id_evenement'])) {
        header('Location: index.php?action=event_participants&id=' . (int) $participantData['id_evenement']);
    } else {
        header('Location: index.php?action=my_events');
    }
    exit;
    case 'participant_delete':
    AuthController::requireAuth();

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        die('Method not allowed.');
    }

    $role = $_SESSION['role'] ?? '';
    $id = filter_var($_POST['id_participant'] ?? null, FILTER_VALIDATE_INT);
    $userId = (int) $_SESSION['user_id'];

    $participantData = $id && $id > 0
        ? $participantController->getParticipantById($id)
        : null;

    $event = $participantData
        ? $evenementController->getEvenementById((int) $participantData['id_evenement'])
        : null;

    $isOwner = $event && (int) $event['created_by'] === $userId;

    if (!$authController->verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        setFlash('error', 'Invalid security token.');
    } elseif (!$participantData || !$event || ($role !== 'admin' && !$isOwner)) {
        setFlash('error', 'You are not allowed to delete this participant.');
    } elseif ($participantController->deleteParticipant($id, $userId, $role)) {
        setFlash('success', 'Participant deleted successfully.');
    } else {
        setFlash('error', 'Unable to delete participant.');
    }

    if ($role === 'admin') {
        header('Location: index.php?action=participants');
    } elseif (!empty($participantData['id_evenement'])) {
        header('Location: index.php?action=event_participants&id=' . (int) $participantData['id_evenement']);
    } else {
        header('Location: index.php?action=my_events');
    }
    exit;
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

$search = trim($_GET['search'] ?? '');
$roleFilter = $_GET['role'] ?? '';
$statusFilter = $_GET['status'] ?? '';

$allUsers = array_filter($allUsers, function ($u) use ($search, $roleFilter, $statusFilter) {
    $matchesSearch = $search === ''
        || stripos($u->getUsername(), $search) !== false
        || stripos($u->getEmail(), $search) !== false;

    $matchesRole = $roleFilter === ''
        || (int) $u->getRoleId() === (int) $roleFilter;

    $matchesStatus = $statusFilter === ''
        || ($statusFilter === 'banned' && $u->isBanned())
        || ($statusFilter === 'active' && !$u->isBanned());

    return $matchesSearch && $matchesRole && $matchesStatus;
});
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
    // ================= COMPLAINTS: FRONT =================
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
            requirePostWithCsrf($authController);
            $errors = $reclamationController->add((int) $_SESSION['user_id'], $_POST);
            $old = array_merge($old, $_POST);

            if (empty($errors)) {
        setFlash('success', 'Complaint submitted successfully.');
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
        setFlash('error', 'Complaint not found or cannot be edited.');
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
            requirePostWithCsrf($authController);
            $errors = $reclamationController->edit($id, (int) $_SESSION['user_id'], $_POST);
            $old = array_merge($old, $_POST);

            if (empty($errors)) {
        setFlash('success', 'Complaint updated successfully.');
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

        requirePostWithCsrf($authController);

        $errors = $reclamationController->remove((int) ($_POST['id'] ?? 0), (int) $_SESSION['user_id']);

        if (empty($errors)) {
        setFlash('success', 'Complaint deleted successfully.');
        } else {
            setFlash('error', implode(' ', $errors));
        }

        header('Location: index.php?action=reclamations');
        exit;

    // ================= COMPLAINTS: FRONT =================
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

        requirePostWithCsrf($authController);

        $errors = $reclamationController->answer((int) ($_POST['id'] ?? 0), $_POST['message'] ?? '');

        if (empty($errors)) {
            setFlash('success', 'Response sent successfully.');
        } else {
            setFlash('error', implode(' ', $errors));
        }

        header('Location: index.php?action=admin_reclamations');
        exit;

    case 'admin_reponse_update':
        AuthController::requireRole('admin');

        requirePostWithCsrf($authController);

        $errors = $reclamationController->editReponse((int) ($_POST['id_reponse'] ?? 0), $_POST['message'] ?? '');

        if (empty($errors)) {
            setFlash('success', 'Response updated successfully.');
        } else {
            setFlash('error', implode(' ', $errors));
        }

        header('Location: index.php?action=admin_reclamations');
        exit;

    case 'admin_reponse_delete':
        AuthController::requireRole('admin');

        requirePostWithCsrf($authController);

        $errors = $reclamationController->removeReponse((int) ($_POST['id_reponse'] ?? 0));

        if (empty($errors)) {
            setFlash('success', 'Response deleted successfully.');
        } else {
            setFlash('error', implode(' ', $errors));
        }

        header('Location: index.php?action=admin_reclamations');
        exit;

    case 'admin_reclamation_close':
        AuthController::requireRole('admin');

        requirePostWithCsrf($authController);

        if ($reclamationController->close((int) ($_POST['id'] ?? 0))) {
            setFlash('success', 'Complaint closed successfully.');
        } else {
            setFlash('error', 'Complaint not found.');
        }

        header('Location: index.php?action=admin_reclamations');
        exit;

    case 'admin_reclamation_delete':
        AuthController::requireRole('admin');

        requirePostWithCsrf($authController);

        $errors = $reclamationController->remove((int) ($_POST['id'] ?? 0));

        if (empty($errors)) {
        setFlash('success', 'Complaint deleted successfully.');
        } else {
            setFlash('error', implode(' ', $errors));
        }

        header('Location: index.php?action=admin_reclamations');
        exit;

                case 'catalogue':
            AuthController::requireAuth();
            $user = $authController->findById((int) $_SESSION['user_id']);
            $produits = $commandeController->catalogue();
            $csrfToken = $authController->getCsrfToken();
            $flash = popFlash();
            require __DIR__ . '/views/front/catalogue.php';

            if (($_SESSION['role'] ?? '') === 'admin') {
                $activePage = 'catalogue';
                require __DIR__ . '/views/layout_admin.php';
            } else {
                $activePage = 'catalogue';
                require __DIR__ . '/views/layout_user.php';
            }
            break;

        case 'cart':
            AuthController::requireAuth();
            $user = $authController->findById((int) $_SESSION['user_id']);
            $cart = $commandeController->cartDetails();
            $csrfToken = $authController->getCsrfToken();
            $flash = popFlash();
            require __DIR__ . '/views/front/panier.php';
            if (($_SESSION['role'] ?? '') === 'admin') {
                $activePage = 'cart';
                require __DIR__ . '/views/layout_admin.php';
            } else {
                $activePage = 'cart';
                require __DIR__ . '/views/layout_user.php';
            }
            break;

        case 'cart_add':
            AuthController::requireAuth();
            requirePostWithCsrf($authController);
            $res = $commandeController->addToCart((int) ($_POST['produit_id'] ?? 0), (int) ($_POST['qte'] ?? 1));
            setFlash($res['ok'] ? 'success' : 'error', $res['ok'] ? 'Product added to cart successfully.' : ($res['errors'][0] ?? 'An error occurred.'));
            header('Location: index.php?action=' . ($res['ok'] ? 'cart' : 'catalogue'));
            exit;

        case 'cart_update':
            AuthController::requireAuth();
            requirePostWithCsrf($authController);
            $res = $commandeController->updateCart((int) ($_POST['produit_id'] ?? 0), (int) ($_POST['qte'] ?? 0));
            if (!$res['ok']) {
                setFlash('error', $res['errors'][0] ?? 'An error occurred.');
            }
            header('Location: index.php?action=cart');
            exit;

        case 'cart_remove':
            AuthController::requireAuth();
            requirePostWithCsrf($authController);
            $commandeController->removeFromCart((int) ($_POST['produit_id'] ?? 0));
            setFlash('success', 'Product removed from cart.');
            header('Location: index.php?action=cart');
            exit;

        case 'checkout':
            AuthController::requireAuth();
            $user = $authController->findById((int) $_SESSION['user_id']);
            $cart = $commandeController->cartDetails();
            if (!$cart['lignes']) {
                setFlash('error', 'Your cart is empty.');
                header('Location: index.php?action=cart');
                exit;
            }
            $errors = [];
            $old = [];
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                requirePostWithCsrf($authController);
                $res = $commandeController->checkout((int) $_SESSION['user_id'], $_POST);
                if ($res['ok']) {
                    setFlash('success', 'Order #' . $res['id'] . ' placed successfully.');
                    header('Location: index.php?action=order_view&id=' . $res['id']);
                    exit;
                }
                $errors = ['serveur' => implode(' ', $res['errors'] ?? ['Error while placing the order.'])];
                $old = array_intersect_key($_POST, array_flip(['adresse', 'telephone', 'methode']));
                $cart = $commandeController->cartDetails();
            }
            $csrfToken = $authController->getCsrfToken();
            require __DIR__ . '/views/front/checkout.php';
            if (($_SESSION['role'] ?? '') === 'admin') {
                $activePage = 'checkout';
                require __DIR__ . '/views/layout_admin.php';
            } else {
                $activePage = 'checkout';
                require __DIR__ . '/views/layout_user.php';
            }
            break;

        case 'orders':
            AuthController::requireAuth();
            $orders = $commandeController->myOrders((int) $_SESSION['user_id']);
            $flash = popFlash();
            require __DIR__ . '/views/front/mes_commandes.php';
            break;

        case 'order_view':
            AuthController::requireAuth();
            $order = $commandeController->getOrderFor((int) ($_GET['id'] ?? 0), (int) $_SESSION['user_id'], AuthController::hasRole('admin'));
            if (!$order) {
                http_response_code(404);
                echo '404 - Commande introuvable';
                break;
            }
            $csrfToken = $authController->getCsrfToken();
            $flash = popFlash();
            $user = $authController->findById((int) $_SESSION['user_id']);
            require __DIR__ . '/views/front/commande_detail.php';
            $activePage = 'orders';
            if (($_SESSION['role'] ?? '') === 'admin') {
                require __DIR__ . '/views/layout_admin.php';
            } else {
                require __DIR__ . '/views/layout_user.php';
            }
            break;

        case 'order_cancel':
            AuthController::requireAuth();
            requirePostWithCsrf($authController);
            $isAdmin = AuthController::hasRole('admin');
            $oid = (int) ($_POST['id'] ?? 0);
            $res = $commandeController->cancel($oid, (int) $_SESSION['user_id'], $isAdmin);
            setFlash($res['ok'] ? 'success' : 'error', $res['ok'] ? 'Order cancelled successfully.' : ($res['errors'][0] ?? 'An error occurred.'));
            header('Location: index.php?action=' . ($isAdmin ? 'admin_orders' : 'order_view&id=' . $oid));
            exit;

        case 'order_pay':
            AuthController::requireAuth();
            requirePostWithCsrf($authController);
            $oid = (int) ($_POST['id'] ?? 0);
            $res = $commandeController->payOrder($oid, (int) $_SESSION['user_id']);
            setFlash($res['ok'] ? 'success' : 'error', $res['ok'] ? 'Simulated payment confirmed successfully.' : ($res['errors'][0] ?? 'An error occurred.'));
            header('Location: index.php?action=order_view&id=' . $oid);
            exit;

        case 'order_edit':
            AuthController::requireAuth();
            requirePostWithCsrf($authController);
            $isAdmin = AuthController::hasRole('admin');
            $oid = (int) ($_POST['id'] ?? 0);
            $res = $commandeController->updateContact($oid, (int) $_SESSION['user_id'], $isAdmin, $_POST);
            setFlash($res['ok'] ? 'success' : 'error', $res['ok'] ? 'Order updated successfully.' : ($res['errors'][0] ?? 'An error occurred.'));
            header('Location: index.php?action=' . ($isAdmin ? 'admin_order_view' : 'order_view') . '&id=' . $oid);
            exit;

        case 'order_delete':
            AuthController::requireAuth();
            requirePostWithCsrf($authController);
            $isAdmin = AuthController::hasRole('admin');
            $res = $commandeController->deleteOrder((int) ($_POST['id'] ?? 0), (int) $_SESSION['user_id'], $isAdmin);
            setFlash($res['ok'] ? 'success' : 'error', $res['ok'] ? 'Order deleted successfully.' : ($res['errors'][0] ?? 'An error occurred.'));
            header('Location: index.php?action=' . ($isAdmin ? 'admin_orders' : 'orders'));
            exit;

        case 'admin_orders':
            AuthController::requireRole('admin');
            $activePage = 'orders';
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
            $user = $authController->findById((int) $_SESSION['user_id']);
            require __DIR__ . '/views/front/commande_detail.php';
            $activePage = 'orders';
            if (($_SESSION['role'] ?? '') === 'admin') {
                require __DIR__ . '/views/layout_admin.php';
            } else {
                require __DIR__ . '/views/layout_user.php';
            }
            break;

        case 'admin_order_status':
            AuthController::requireRole('admin');
            requirePostWithCsrf($authController);
            $res = $commandeController->changeStatus((int) ($_POST['id'] ?? 0), (string) ($_POST['statut'] ?? ''));
            setFlash($res['ok'] ? 'success' : 'error', $res['ok'] ? 'Status updated successfully.' : ($res['errors'][0] ?? 'An error occurred.'));
            header('Location: index.php?action=admin_orders');
            exit;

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
    break;
}




