<div class="pg-head"><h1><?= $id ? 'Modifier le produit' : 'Nouveau produit' ?></h1></div>
<form method="post" class="pg-form" enctype="multipart/form-data" data-validate="produit"
      action="<?= e($id ? url('back', 'produit', 'edit', ['id' => $id]) : url('back', 'produit', 'create')) ?>">
  <?= csrf() ?>
  <div class="<?= fcls($errors, 'id_commercant') ?>"><label for="id_commercant">Commerçant *</label>
    <select id="id_commercant" name="id_commercant">
      <option value="">— Choisir un commerçant validé —</option>
      <?php foreach ($commercants as $c): ?>
        <option value="<?= (int)$c['id'] ?>" <?= (int)old($data, 'id_commercant', 0) === (int)$c['id'] ? 'selected' : '' ?>>
          <?= e($c['nom_boutique']) ?><?= $c['statut'] !== 'valide' ? ' (' . e(statut_label($c['statut'])) . ')' : '' ?></option>
      <?php endforeach; ?>
    </select><?= err($errors, 'id_commercant') ?></div>
  <div class="row">
    <div class="<?= fcls($errors, 'nom') ?>"><label for="nom">Nom du produit *</label>
      <input type="text" id="nom" name="nom" value="<?= e(old($data, 'nom')) ?>"><?= err($errors, 'nom') ?></div>
    <div class="<?= fcls($errors, 'categorie') ?>"><label for="categorie">Catégorie *</label>
      <input type="text" id="categorie" name="categorie" list="cats" value="<?= e(old($data, 'categorie')) ?>">
      <datalist id="cats"><option value="Épicerie"><option value="Boulangerie"><option value="Pâtisserie"><option value="Fruits secs"><option value="Parapharmacie"><option value="Boissons"></datalist>
      <?= err($errors, 'categorie') ?></div>
  </div>
  <div class="row">
    <div class="<?= fcls($errors, 'prix') ?>"><label for="prix">Prix (DT) *</label>
      <input type="text" id="prix" name="prix" inputmode="decimal" value="<?= e(old($data, 'prix')) ?>"><?= err($errors, 'prix') ?></div>
    <div class="<?= fcls($errors, 'prix_promo') ?>"><label for="prix_promo">Prix promo (DT)</label>
      <input type="text" id="prix_promo" name="prix_promo" inputmode="decimal" value="<?= e(old($data, 'prix_promo')) ?>">
      <div class="hint">Optionnel — doit être inférieur au prix normal</div><?= err($errors, 'prix_promo') ?></div>
  </div>
  <div class="<?= fcls($errors, 'stock') ?>"><label for="stock">Stock *</label>
    <input type="number" id="stock" name="stock" min="0" step="1" value="<?= e(old($data, 'stock', 0)) ?>"><?= err($errors, 'stock') ?></div>
  <div class="<?= fcls($errors, 'description') ?>"><label for="description">Description</label>
    <textarea id="description" name="description" rows="4"><?= e(old($data, 'description')) ?></textarea><?= err($errors, 'description') ?></div>
  <div class="<?= fcls($errors, 'image') ?>"><label for="image">Image (JPG, PNG, WEBP — 2 Mo max)</label>
    <?php if (!empty($data['image'])): ?><div style="margin-bottom:8px"><img class="mini" style="width:70px;height:70px" src="<?= e(img_url($data['image'])) ?>" alt=""></div><?php endif; ?>
    <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp"><?= err($errors, 'image') ?></div>
  <div class="<?= fcls($errors, 'actif') ?>">
    <label><input type="checkbox" name="actif" value="1" <?= (int)old($data, 'actif', 1) === 1 ? 'checked' : '' ?>> Produit visible dans le catalogue</label>
    <?= err($errors, 'actif') ?></div>
  <div class="actions">
    <button class="pg-btn" type="submit"><?= $id ? 'Enregistrer' : 'Ajouter' ?></button>
    <a class="pg-btn outline" href="<?= e(url('back', 'produit')) ?>">Annuler</a>
  </div>
</form>
