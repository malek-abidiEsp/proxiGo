<?php
require_once __DIR__ . '/../../controllers/ReclamationController.php';
$ctrl = new ReclamationController();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['repondre'])) $ctrl->answer((int)$_POST['id'], $_POST['message']);
    if (isset($_POST['cloturer'])) $ctrl->close((int)$_POST['id']);
    if (isset($_POST['supprimer'])) $ctrl->remove((int)$_POST['id']);
    header('Location: liste_reclamations.php'); exit;
}
$rows = $ctrl->listAll();
?>
<!DOCTYPE html>
<html lang="fr"><head><meta charset="UTF-8"><title>Back Office - Réclamations</title></head>
<body>
<h2>Réclamations</h2>
<table border="1" cellpadding="6">
  <tr><th>ID</th><th>Sujet</th><th>Statut</th><th>Réponse</th><th>Actions</th></tr>
  <?php foreach ($rows as $r): ?>
  <tr>
    <td><?= $r['id'] ?></td>
    <td><?= htmlspecialchars($r['sujet']) ?></td>
    <td><?= $r['statut'] ?></td>
    <td><?= htmlspecialchars($r['message'] ?? '—') ?></td>
    <td>
      <form method="POST">
        <input type="hidden" name="id" value="<?= $r['id'] ?>">
        <input type="text" name="message" placeholder="Votre réponse">
        <button name="repondre">Répondre</button>
        <button name="cloturer">Clôturer</button>
        <button name="supprimer" onclick="return confirm('Supprimer ?')">Supprimer</button>
      </form>
    </td>
  </tr>
  <?php endforeach; ?>
</table>
</body></html>