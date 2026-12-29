<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/controllers/AuthController.php';

AuthController::requireRole('admin');

$db = Database::getConnexion();
$authController = new AuthController();
$user = $authController->findById((int) $_SESSION['user_id']);

if ($user === null) {
    session_destroy();
    header('Location: index.php?action=login');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'assign_livreur') {
    $flash = [
        'type' => 'error',
        'message' => 'The assignment could not be completed.'
    ];

    try {
        if (!$authController->verifyCsrfToken($_POST['csrf_token'] ?? null)) {
            throw new RuntimeException('Invalid security token. Please try again.');
        }

        $livraisonId = (int) ($_POST['livraison_id'] ?? 0);
        $livreurId = (int) ($_POST['livreur_id'] ?? 0);

        if ($livraisonId <= 0 || $livreurId <= 0) {
            throw new RuntimeException('Please select a valid delivery and delivery person.');
        }

        $db->beginTransaction();

        $deliveryStmt = $db->prepare(
            "SELECT id, statut
             FROM livraison
             WHERE id = :id
             FOR UPDATE"
        );
        $deliveryStmt->execute([':id' => $livraisonId]);
        $delivery = $deliveryStmt->fetch(PDO::FETCH_ASSOC);

        if (!$delivery) {
            throw new RuntimeException('Delivery not found.');
        }

        if (!in_array($delivery['statut'], ['en_attente'], true)) {
            throw new RuntimeException('This delivery can no longer be assigned.');
        }

        $courierStmt = $db->prepare(
            "SELECT id, disponibilite
             FROM livreur
             WHERE id = :id
             FOR UPDATE"
        );
        $courierStmt->execute([':id' => $livreurId]);
        $courier = $courierStmt->fetch(PDO::FETCH_ASSOC);

        if (!$courier || (int) $courier['disponibilite'] !== 1) {
            throw new RuntimeException('This delivery person is not available.');
        }

        $busyStmt = $db->prepare(
            "SELECT id
             FROM livraison
             WHERE id_livreur = :livreur_id
               AND id <> :livraison_id
               AND statut IN ('assignee', 'en_cours')
             LIMIT 1
             FOR UPDATE"
        );
        $busyStmt->execute([
            ':livreur_id' => $livreurId,
            ':livraison_id' => $livraisonId
        ]);

        if ($busyStmt->fetch(PDO::FETCH_ASSOC)) {
            throw new RuntimeException('This delivery person already has an active delivery.');
        }

        $updateStmt = $db->prepare(
            "UPDATE livraison
             SET id_livreur = :livreur_id,
                 statut = 'assignee',
                 date_assignation = NOW()
             WHERE id = :livraison_id"
        );
        $updateStmt->execute([
            ':livreur_id' => $livreurId,
            ':livraison_id' => $livraisonId
        ]);

        $db->commit();

        $flash = [
            'type' => 'success',
            'message' => 'Delivery person assigned successfully.'
        ];
    } catch (Throwable $e) {
        if ($db->inTransaction()) {
            $db->rollBack();
        }

        $flash = [
            'type' => 'error',
            'message' => $e instanceof RuntimeException
                ? $e->getMessage()
                : 'An unexpected error occurred. No assignment was saved.'
        ];
    }

    $_SESSION['livraison_flash'] = $flash;
    header('Location: Livraison.php');
    exit;
}

$assignmentFlash = $_SESSION['livraison_flash'] ?? null;
unset($_SESSION['livraison_flash']);

$livreursDisponibles = $db->query(
    "SELECT lv.id, lv.nom, lv.telephone, lv.zone, lv.vehicule
     FROM livreur lv
     WHERE lv.disponibilite = 1
       AND NOT EXISTS (
           SELECT 1
           FROM livraison active
           WHERE active.id_livreur = lv.id
             AND active.statut IN ('assignee', 'en_cours')
       )
     ORDER BY lv.zone, lv.nom"
)->fetchAll(PDO::FETCH_ASSOC);

$stats = $db->query(
    "SELECT
        COUNT(*) AS total,
        SUM(statut = 'en_attente') AS en_attente,
        SUM(statut = 'assignee') AS assignee,
        SUM(statut = 'en_cours') AS en_cours,
        SUM(statut = 'livree') AS livree,
        SUM(statut = 'annulee') AS annulee
     FROM livraison"
)->fetch(PDO::FETCH_ASSOC);

$livraisons = $db->query(
    "SELECT
        l.id,
        l.commande_id,
        l.statut,
        l.date_creation,
        l.date_assignation,
        l.date_depart,
        l.date_livraison,
        c.user_id,
        c.total,
        c.statut AS commande_statut,
        c.adresse_livraison,
        c.telephone,
        u.username,
        lv.nom AS livreur_nom,
        lv.telephone AS livreur_telephone,
        pr.nom AS point_nom
     FROM livraison l
     INNER JOIN commandes c ON c.id = l.commande_id
     INNER JOIN users u ON u.id = c.user_id
     LEFT JOIN livreur lv ON lv.id = l.id_livreur
     LEFT JOIN point_retrait pr ON pr.id = l.id_point_retrait
     ORDER BY l.date_creation DESC, l.id DESC"
)->fetchAll(PDO::FETCH_ASSOC);

require __DIR__ . '/views/livraison/index.php';

