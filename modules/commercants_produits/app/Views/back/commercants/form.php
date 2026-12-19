<div class="pg-head"><h1><?= $id ? 'Modifier le commerçant' : 'Nouveau commerçant' ?></h1></div>
<form method="post" class="pg-form" data-validate="commercant" action="<?= e($id ? url('back', 'commercant', 'edit', ['id' => $id]) : url('back', 'commercant', 'create')) ?>">
  <?= csrf() ?>
  <div class="row">
    <div class="<?= fcls($errors, 'nom_boutique') ?>"><label for="nom_boutique">Nom de la boutique *</label>
      <input type="text" id="nom_boutique" name="nom_boutique" value="<?= e(old($data, 'nom_boutique')) ?>"><?= err($errors, 'nom_boutique') ?></div>
    <div class="<?= fcls($errors, 'email') ?>"><label for="email">Email *</label>
      <input type="email" id="email" name="email" value="<?= e(old($data, 'email')) ?>"><?= err($errors, 'email') ?></div>
  </div>
  <div class="row">
    <div class="<?= fcls($errors, 'telephone') ?>"><label for="telephone">Téléphone *</label>
      <input type="text" id="telephone" name="telephone" maxlength="8" inputmode="numeric" value="<?= e(old($data, 'telephone')) ?>">
      <div class="hint">8 chiffres, commence par 2, 4, 5 ou 9</div><?= err($errors, 'telephone') ?></div>
    <div class="<?= fcls($errors, 'ville') ?>"><label for="ville">Ville *</label>
      <input type="text" id="ville" name="ville" value="<?= e(old($data, 'ville')) ?>"><?= err($errors, 'ville') ?></div>
  </div>
  <div class="<?= fcls($errors, 'adresse') ?>"><label for="adresse">Adresse *</label>
    <input type="text" id="adresse" name="adresse" value="<?= e(old($data, 'adresse')) ?>"><?= err($errors, 'adresse') ?></div>
  <div class="<?= fcls($errors, 'description') ?>"><label for="description">Description</label>
    <textarea id="description" name="description" rows="4"><?= e(old($data, 'description')) ?></textarea><?= err($errors, 'description') ?></div>
  <div class="<?= fcls($errors, 'statut') ?>"><label for="statut">Statut *</label>
    <select id="statut" name="statut">
      <?php foreach (\App\Models\Commercant::STATUTS as $k => $l): ?>
        <option value="<?= e($k) ?>" <?= old($data, 'statut', 'en_attente') === $k ? 'selected' : '' ?>><?= e($l) ?></option>
      <?php endforeach; ?>
    </select>
    <div class="hint">Un commerçant non validé ne peut pas avoir de produits visibles : ses produits sont désactivés automatiquement.</div>
    <?= err($errors, 'statut') ?></div>
  <div class="actions">
    <button class="pg-btn" type="submit"><?= $id ? 'Enregistrer' : 'Ajouter' ?></button>
    <a class="pg-btn outline" href="<?= e(url('back', 'commercant')) ?>">Annuler</a>
  </div>
</form>
