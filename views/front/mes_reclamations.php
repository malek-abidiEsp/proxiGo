<?php
require_once __DIR__ . '/../../controllers/ReclamationController.php';

$ctrl = new ReclamationController();
$idUser = 1; // id user connecté (session plus tard)
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['supprimer'])) {
    $id = (int)$_POST['id'];
    $rec = $ctrl->getById($id);
    if ($rec && (int)$rec['id_user'] === $idUser) {
        $res = $ctrl->remove($id);
        $message = $res['ok'] ? "Réclamation supprimée." : implode(' ', $res['errors']);
    }
}

$list = $ctrl->myList($idUser);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Mes réclamations</title>
  <style>
    body{font-family:Arial;margin:30px}
    .card{border:1px solid #ccc;border-radius:6px;padding:12px;margin-bottom:15px}
    .rep{background:#eef7ee;padding:8px;margin-top:8px;border-radius:4px}
    .msg{color:#b00;margin-bottom:10px}
    .statut{font-weight:bold}
  </style>
</head>
<body>
<h2>Mes réclamations</h2>
<a href="add_reclamation.php">+ Nouvelle réclamation</a>

<?php if ($message): ?><p class="msg"><?= htmlspecialchars($message) ?></p><?php endif; ?>

<?php if (!$list): ?>
  <p>Aucune réclamation.</p>
<?php endif; ?>

<?php foreach ($list as $r): ?>
  <div class="card">
    <h3><?= htmlspecialchars($r['sujet']) ?> <small>(<?= htmlspecialchars($r['type']) ?>)</small></h3>
    <p><?= nl2br(htmlspecialchars($r['description'])) ?></p>
    <p>Statut : <span class="statut"><?= $r['statut'] ?></span> | <?= $r['date_creation'] ?></p>

    <?php foreach ($ctrl->getReponses((int)$r['id']) as $rep): ?>
      <div class="rep">
        <strong>Réponse (<?= $rep['date_reponse'] ?>) :</strong><br>
        <?= nl2br(htmlspecialchars($rep['message'])) ?>
      </div>
    <?php endforeach; ?>

    <?php if ($r['statut'] === 'en attente'): ?>
      <a href="edit_reclamation.php?id=<?= $r['id'] ?>">Modifier</a>
    <?php endif; ?>

    <?php if ($r['statut'] !== 'traitee'): ?>
      <form method="POST" style="display:inline" onsubmit="return confirm('Supprimer cette réclamation ?')">
        <input type="hidden" name="id" value="<?= $r['id'] ?>">
        <button name="supprimer">Supprimer</button>
      </form>
    <?php endif; ?>
  </div>
<?php endforeach; ?>
</body>
</html>