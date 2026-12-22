<?php
$p = $produit ?? [];
$errors = $errors ?? [];
?>

<form method="POST" id="produitForm" novalidate>
    <label>Nom</label>
    <input type="text" name="nom" id="nom" value="<?= htmlspecialchars($p['nom'] ?? '') ?>">
    <small class="error" id="err-nom"><?= $errors['nom'] ?? '' ?></small>

    <label>Description</label>
    <textarea name="description" id="description" rows="3"><?= htmlspecialchars($p['description'] ?? '') ?></textarea>
    <small class="error" id="err-description"><?= $errors['description'] ?? '' ?></small>

    <label>Prix (DT)</label>
    <input type="text" name="prix" id="prix" value="<?= htmlspecialchars($p['prix'] ?? '') ?>">
    <small class="error" id="err-prix"><?= $errors['prix'] ?? '' ?></small>

    <label>Stock</label>
    <input type="text" name="stock" id="stock" value="<?= htmlspecialchars($p['stock'] ?? '') ?>">
    <small class="error" id="err-stock"><?= $errors['stock'] ?? '' ?></small>

    <label>Photo (nom du fichier)</label>
    <input type="text" name="photo" value="<?= htmlspecialchars($p['photo'] ?? '') ?>">

    <label>Catégorie</label>
    <input type="text" name="categorie" value="<?= htmlspecialchars($p['categorie'] ?? '') ?>">

    <label>Boutique</label>
    <select name="id_boutique" id="id_boutique">
        <option value="">-- Choisir --</option>
        <?php foreach ($boutiques as $b): ?>
            <option value="<?= $b['id'] ?>"
                <?= (isset($p['id_boutique']) && $p['id_boutique'] == $b['id']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($b['nom']) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <small class="error" id="err-id_boutique"><?= $errors['id_boutique'] ?? '' ?></small>

    <br><br>
    <button type="submit" class="btn btn-add">Enregistrer</button>
    <a href="index.php?controller=produit&action=index" class="btn btn-edit">Annuler</a>
</form>

<script src="public/js/validation.js"></script>