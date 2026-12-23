<div class="pg-form" style="margin:20px auto">
  <h1><?= $edit ? 'Modifier ma boutique' : 'Créer ma boutique' ?></h1>
  <form method="post" data-validate="commercant" action="<?= e(url('front', 'maboutique', $edit ? 'edit' : 'create')) ?>">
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
    <?php if (!$edit): ?><p class="hint">Votre boutique sera créée avec le statut « En attente » et validée ensuite par l'administrateur.</p><?php endif; ?>
    <div class="actions">
      <button class="pg-btn" type="submit"><?= $edit ? 'Enregistrer' : 'Envoyer ma demande' ?></button>
      <a class="pg-btn outline" href="<?= e(url('front', 'maboutique')) ?>">Annuler</a>
    </div>
  </form>
</div>
