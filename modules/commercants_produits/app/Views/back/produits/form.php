<div class="pg-head"><h1><?= $id ? 'Edit product' : 'New product' ?></h1></div>
<form method="post" class="pg-form" enctype="multipart/form-data" data-validate="produit"
      action="<?= e($id ? url('back', 'produit', 'edit', ['id' => $id]) : url('back', 'produit', 'create')) ?>">
  <?= csrf() ?>
  <div class="<?= fcls($errors, 'id_commercant') ?>"><label for="id_commercant">Merchant *</label>
    <select id="id_commercant" name="id_commercant">
      <option value="">— Choose an approved merchant —</option>
      <?php foreach ($commercants as $c): ?>
        <option value="<?= (int)$c['id'] ?>" <?= (int)old($data, 'id_commercant', 0) === (int)$c['id'] ? 'selected' : '' ?>>
          <?= e($c['nom_boutique']) ?><?= $c['statut'] !== 'valide' ? ' (' . e(statut_label($c['statut'])) . ')' : '' ?></option>
      <?php endforeach; ?>
    </select><?= err($errors, 'id_commercant') ?></div>
  <div class="row">
    <div class="<?= fcls($errors, 'nom') ?>"><label for="nom">Product name *</label>
      <input type="text" id="nom" name="nom" value="<?= e(old($data, 'nom')) ?>"><?= err($errors, 'nom') ?></div>
    <div class="<?= fcls($errors, 'id_categorie') ?>"><label for="id_categorie">Category *</label>
      <select id="id_categorie" name="id_categorie">
        <option value="">— Choose a category —</option>
        <?php foreach ($categories as $cat): ?>
          <option value="<?= (int)$cat['id'] ?>" <?= (int)old($data, 'id_categorie', 0) === (int)$cat['id'] ? 'selected' : '' ?>><?= e($cat['nom']) ?></option>
        <?php endforeach; ?>
      </select><?= err($errors, 'id_categorie') ?></div>
  </div>
  <div class="row">
    <div class="<?= fcls($errors, 'prix') ?>"><label for="prix">Price (TND) *</label>
      <input type="text" id="prix" name="prix" inputmode="decimal" value="<?= e(old($data, 'prix')) ?>"><?= err($errors, 'prix') ?></div>
    <div class="<?= fcls($errors, 'prix_promo') ?>"><label for="prix_promo">Promo price (TND)</label>
      <input type="text" id="prix_promo" name="prix_promo" inputmode="decimal" value="<?= e(old($data, 'prix_promo')) ?>">
      <div class="hint">Optional — must be lower than the regular price</div><?= err($errors, 'prix_promo') ?></div>
  </div>
  <div class="row">
    <div class="<?= fcls($errors, 'promo_debut') ?>"><label for="promo_debut">Promo starts</label>
      <input type="date" id="promo_debut" name="promo_debut" value="<?= e(old($data, 'promo_debut')) ?>">
      <div class="hint">Optional — the promo applies from this date</div><?= err($errors, 'promo_debut') ?></div>
    <div class="<?= fcls($errors, 'promo_fin') ?>"><label for="promo_fin">Promo ends</label>
      <input type="date" id="promo_fin" name="promo_fin" value="<?= e(old($data, 'promo_fin')) ?>">
      <div class="hint">Optional — after this date the regular price applies again</div><?= err($errors, 'promo_fin') ?></div>
  </div>
  <div class="<?= fcls($errors, 'stock') ?>"><label for="stock">Stock *</label>
    <input type="number" id="stock" name="stock" min="0" step="1" value="<?= e(old($data, 'stock', 0)) ?>"><?= err($errors, 'stock') ?></div>
  <div class="<?= fcls($errors, 'description') ?>"><label for="description">Description</label>
    <textarea id="description" name="description" rows="4"><?= e(old($data, 'description')) ?></textarea><?= err($errors, 'description') ?></div>
  <div class="<?= fcls($errors, 'image') ?>"><label for="image">Image (JPG, PNG, WEBP — max 2 MB)</label>
    <?php if (!empty($data['image'])): ?><div style="margin-bottom:8px"><img class="mini" style="width:70px;height:70px" src="<?= e(img_url($data['image'])) ?>" alt=""></div><?php endif; ?>
    <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp"><?= err($errors, 'image') ?></div>
  <div class="<?= fcls($errors, 'actif') ?>">
    <label><input type="checkbox" name="actif" value="1" <?= (int)old($data, 'actif', 1) === 1 ? 'checked' : '' ?>> Product visible in the catalog</label>
    <?= err($errors, 'actif') ?></div>
  <div class="actions">
    <button class="pg-btn" type="submit"><?= $id ? 'Save' : 'Add' ?></button>
    <a class="pg-btn outline" href="<?= e(url('back', 'produit')) ?>">Cancel</a>
  </div>
</form>
