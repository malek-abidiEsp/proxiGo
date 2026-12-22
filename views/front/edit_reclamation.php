<?php
require_once __DIR__ . '/../../controllers/ReclamationController.php';

$ctrl = new ReclamationController();
$idUser = 1;
$id = (int)($_GET['id'] ?? 0);

$rec = $ctrl->getById($id);
if (!$rec || (int)$rec['id_user'] !== $idUser || $rec['statut'] !== 'en attente') {
    die("Réclamation introuvable ou non modifiable.");
}

$errors = [];
$old = $rec;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $res = $ctrl->edit($id, $_POST);
    if ($res['ok']) { header('Location: mes_reclamations.php'); exit; }
    $errors = $res['errors'];
    $old = array_merge($rec, $_POST);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Modifier réclamation</title>
<style>.err{color:red;font-size:13px}</style></head>
<body>
<h2>Modifier la réclamation</h2>

<?php if (isset($errors['statut'])): ?><p class="err"><?= $errors['statut'] ?></p><?php endif; ?>

<form id="formRec" method="POST" novalidate>
  <label>Sujet</label>
  <input type="text" name="sujet" id="sujet" value="<?= htmlspecialchars($old['sujet']) ?>">
  <div class="err" id="e_sujet"><?= $errors['sujet'] ?? '' ?></div>

  <label>Type</label>
  <select name="type" id="type">
    <?php foreach (['service','produit','livraison','autre'] as $t): ?>
      <option value="<?= $t ?>" <?= $old['type']===$t?'selected':'' ?>><?= ucfirst($t) ?></option>
    <?php endforeach; ?>
  </select>
  <div class="err" id="e_type"><?= $errors['type'] ?? '' ?></div>

  <label>Description</label>
  <textarea name="description" id="description" rows="5"><?= htmlspecialchars($old['description']) ?></textarea>
  <div class="err" id="e_description"><?= $errors['description'] ?? '' ?></div>

  <button type="submit">Enregistrer</button>
  <a href="mes_reclamations.php">Annuler</a>
</form>

<script>
document.getElementById('formRec').addEventListener('submit', function (e) {
  let ok = true;
  const show = (id, msg) => { document.getElementById('e_' + id).textContent = msg; if (msg) ok = false; };
  const sujet = document.getElementById('sujet').value.trim();
  const desc  = document.getElementById('description').value.trim();

  show('sujet', sujet.length < 5 ? 'Le sujet doit contenir au moins 5 caractères.' : '');
  show('description', desc.length < 20 ? 'La description doit contenir au moins 20 caractères.' : '');
  if (!ok) e.preventDefault();
});
</script>
</body>
</html>