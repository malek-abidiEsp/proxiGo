<div class="pg-head"><h1><?= $id ? 'Edit merchant' : 'New merchant' ?></h1></div>
<form method="post" class="pg-form" data-validate="commercant" action="<?= e($id ? url('back', 'commercant', 'edit', ['id' => $id]) : url('back', 'commercant', 'create')) ?>">
  <?= csrf() ?>
  <div class="row">
    <div class="<?= fcls($errors, 'nom_boutique') ?>"><label for="nom_boutique">Shop name *</label>
      <input type="text" id="nom_boutique" name="nom_boutique" value="<?= e(old($data, 'nom_boutique')) ?>"><?= err($errors, 'nom_boutique') ?></div>
    <div class="<?= fcls($errors, 'email') ?>"><label for="email">Email *</label>
      <input type="email" id="email" name="email" value="<?= e(old($data, 'email')) ?>"><?= err($errors, 'email') ?></div>
  </div>
  <div class="row">
    <div class="<?= fcls($errors, 'telephone') ?>"><label for="telephone">Phone *</label>
      <input type="text" id="telephone" name="telephone" maxlength="8" inputmode="numeric" value="<?= e(old($data, 'telephone')) ?>">
      <div class="hint">8 digits, starting with 2, 4, 5 or 9</div><?= err($errors, 'telephone') ?></div>
    <div class="<?= fcls($errors, 'ville') ?>"><label for="ville">City *</label>
      <input type="text" id="ville" name="ville" value="<?= e(old($data, 'ville')) ?>"><?= err($errors, 'ville') ?></div>
  </div>
  <div class="<?= fcls($errors, 'adresse') ?>"><label for="adresse">Address *</label>
    <input type="text" id="adresse" name="adresse" value="<?= e(old($data, 'adresse')) ?>"><?= err($errors, 'adresse') ?></div>
  <div class="<?= fcls($errors, 'description') ?>"><label for="description">Description</label>
    <textarea id="description" name="description" rows="4"><?= e(old($data, 'description')) ?></textarea><?= err($errors, 'description') ?></div>
  <div class="<?= fcls($errors, 'statut') ?>"><label for="statut">Status *</label>
    <select id="statut" name="statut">
      <?php foreach (\App\Models\Commercant::STATUTS as $k => $l): ?>
        <option value="<?= e($k) ?>" <?= old($data, 'statut', 'en_attente') === $k ? 'selected' : '' ?>><?= e($l) ?></option>
      <?php endforeach; ?>
    </select>
    <div class="hint">A merchant who is not approved cannot have visible products: their products are automatically deactivated.</div>
    <?= err($errors, 'statut') ?></div>
  <div class="actions">
    <button class="pg-btn" type="submit"><?= $id ? 'Save' : 'Add' ?></button>
    <a class="pg-btn outline" href="<?= e(url('back', 'commercant')) ?>">Cancel</a>
  </div>
</form>
