<div class="pg-head"><h1><?= $id ? 'Modifier la catégorie' : 'Nouvelle catégorie' ?></h1></div>
<form method="post" class="pg-form" data-validate="categorie"
      action="<?= e($id ? url('back', 'categorie', 'edit', ['id' => $id]) : url('back', 'categorie', 'create')) ?>">
  <?= csrf() ?>
  <div class="<?= fcls($errors, 'nom') ?>"><label for="nom">Nom de la catégorie *</label>
    <input type="text" id="nom" name="nom" value="<?= e(old($data, 'nom')) ?>"><?= err($errors, 'nom') ?></div>
  <div class="<?= fcls($errors, 'description') ?>"><label for="description">Description</label>
    <textarea id="description" name="description" rows="3"><?= e(old($data, 'description')) ?></textarea><?= err($errors, 'description') ?></div>
  <div class="actions">
    <button class="pg-btn" type="submit"><?= $id ? 'Enregistrer' : 'Ajouter' ?></button>
    <a class="pg-btn outline" href="<?= e(url('back', 'categorie')) ?>">Annuler</a>
  </div>
</form>
