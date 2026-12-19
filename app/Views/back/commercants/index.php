<div class="pg-head">
  <h1>Gestion des commerçants</h1>
  <a class="pg-btn" href="<?= e(url('back', 'commercant', 'create')) ?>">+ Nouveau commerçant</a>
</div>

<div class="pg-stats">
  <div class="pg-stat"><b><?= (int)$stats['total'] ?></b><span>Commerçants</span></div>
  <div class="pg-stat"><b><?= (int)$stats['valides'] ?></b><span>Validés</span></div>
  <div class="pg-stat"><b><?= (int)$stats['en_attente'] ?></b><span>En attente</span></div>
  <div class="pg-stat"><b><?= (int)$stats['suspendus'] ?></b><span>Suspendus</span></div>
  <div class="pg-stat"><b><?= (int)$pstats['total'] ?></b><span>Produits (<?= (int)$pstats['actifs'] ?> actifs)</span></div>
</div>

<form method="get" class="pg-searchbar">
  <input type="hidden" name="area" value="back"><input type="hidden" name="c" value="commercant">
  <input type="search" name="q" value="<?= e($q) ?>" placeholder="Rechercher (boutique, ville, email)…">
  <select name="statut">
    <option value="">Tous les statuts</option>
    <?php foreach (\App\Models\Commercant::STATUTS as $k => $l): ?>
      <option value="<?= e($k) ?>" <?= $statut === $k ? 'selected' : '' ?>><?= e($l) ?></option>
    <?php endforeach; ?>
  </select>
  <button class="pg-btn outline" type="submit">Filtrer</button>
</form>

<div class="pg-panel">
<table>
  <thead><tr><th>Boutique</th><th>Contact</th><th>Ville</th><th>Produits</th><th>Statut</th><th>Actions</th></tr></thead>
  <tbody>
  <?php if (!$commercants): ?>
    <tr><td colspan="6" class="pg-empty">Aucun commerçant trouvé.</td></tr>
  <?php endif; ?>
  <?php foreach ($commercants as $c): ?>
    <tr>
      <td><a href="<?= e(url('back', 'commercant', 'show', ['id' => $c['id']])) ?>"><b><?= e($c['nom_boutique']) ?></b></a></td>
      <td><?= e($c['email']) ?><br><span class="hint"><?= e($c['telephone']) ?></span></td>
      <td><?= e($c['ville']) ?></td>
      <td><?= (int)$c['nb_produits'] ?></td>
      <td><span class="pg-badge <?= e($c['statut']) ?>"><?= e(statut_label($c['statut'])) ?></span></td>
      <td class="actions">
        <?php if ($c['statut'] !== 'valide'): ?>
          <form method="post" class="inline" action="<?= e(url('back', 'commercant', 'statut')) ?>"><?= csrf() ?>
            <input type="hidden" name="id" value="<?= (int)$c['id'] ?>"><input type="hidden" name="statut" value="valide">
            <button class="pg-btn sm" type="submit">Valider</button></form>
        <?php else: ?>
          <form method="post" class="inline" action="<?= e(url('back', 'commercant', 'statut')) ?>" data-confirm="Suspendre ce commerçant ? Tous ses produits seront désactivés.">
            <?= csrf() ?><input type="hidden" name="id" value="<?= (int)$c['id'] ?>"><input type="hidden" name="statut" value="suspendu">
            <button class="pg-btn sm outline" type="submit">Suspendre</button></form>
        <?php endif; ?>
        <a class="pg-btn sm outline" href="<?= e(url('back', 'commercant', 'edit', ['id' => $c['id']])) ?>">Modifier</a>
        <form method="post" class="inline" action="<?= e(url('back', 'commercant', 'delete')) ?>" data-confirm="Supprimer définitivement ce commerçant ?">
          <?= csrf() ?><input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
          <button class="pg-btn sm danger" type="submit">Supprimer</button></form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
