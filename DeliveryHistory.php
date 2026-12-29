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
$history = $db->query(
    "SELECT l.id, l.commande_id, l.statut, l.date_creation,
            l.date_assignation, l.date_depart, l.date_livraison,
            c.total, c.adresse_livraison, c.telephone,
            u.username, lv.nom AS livreur_nom
     FROM livraison l
     INNER JOIN commandes c ON c.id = l.commande_id
     INNER JOIN users u ON u.id = c.user_id
     LEFT JOIN livreur lv ON lv.id = l.id_livreur
     WHERE l.statut IN ('livree', 'annulee')
     ORDER BY COALESCE(l.date_livraison, l.date_creation) DESC, l.id DESC"
)->fetchAll(PDO::FETCH_ASSOC);
require __DIR__ . '/views/livraison/history.php';
