<?php
$b = $boutique ?? [];
$errors = $errors ?? [];
?>

<form method="POST" id="boutiqueForm" novalidate>
    <label>Nom</label>
    <input type="text" name="nom" id="nom" value="<?= htmlspecialchars($b['nom'] ?? '') ?>">
    <small class="error" id="err-nom"><?= $errors['nom'] ?? '' ?></small>

    <label>Description</label>
    <textarea name="description" rows="3"><?= htmlspecialchars($b['description'] ?? '') ?></textarea>

    <label>Adresse</label>
    <input type="text" name="adresse" id="adresse" value="<?= htmlspecialchars($b['adresse'] ?? '') ?>">
    <small class="error" id="err-adresse"><?= $errors['adresse'] ?? '' ?></small>

    <label>Téléphone (8 chiffres)</label>
    <input type="text" name="telephone" id="telephone" value="<?= htmlspecialchars($b['telephone'] ?? '') ?>">
    <small class="error" id="err-telephone"><?= $errors['telephone'] ?? '' ?></small>

    <label>Horaires (ex: 09:00-19:00)</label>
    <input type="text" name="horaires" id="horaires" value="<?= htmlspecialchars($b['horaires'] ?? '') ?>">
    <small class="error" id="err-horaires"><?= $errors['horaires'] ?? '' ?></small>

    <label>Logo (nom du fichier)</label>
    <input type="text" name="logo" value="<?= htmlspecialchars($b['logo'] ?? '') ?>">

    <br><br>
    <button type="submit" class="btn btn-add">Enregistrer</button>
    <a href="index.php?controller=boutique&action=index" class="btn btn-edit">Annuler</a>
</form>

<script src="public/js/validation_boutique.js"></script>