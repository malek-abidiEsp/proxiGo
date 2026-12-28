<div class="pg-head">
  <h1>Merchant management</h1>
  <a class="pg-btn" href="<?= e(url('back', 'commercant', 'create')) ?>">+ New merchant</a>
</div>

<div class="pg-stats">
  <div class="pg-stat"><b><?= (int)$stats['total'] ?></b><span>Merchants</span></div>
  <div class="pg-stat"><b><?= (int)$stats['valides'] ?></b><span>Approved</span></div>
  <div class="pg-stat"><b><?= (int)$stats['en_attente'] ?></b><span>Pending</span></div>
  <div class="pg-stat"><b><?= (int)$stats['suspendus'] ?></b><span>Suspended</span></div>
  <div class="pg-stat"><b><?= (int)$pstats['total'] ?></b><span>Products (<?= (int)$pstats['actifs'] ?> active)</span></div>
</div>

<form method="get" class="pg-searchbar">
  <?= route_fields('back', 'commercant') ?>
  <input type="search" name="q" value="<?= e($q) ?>" placeholder="Search (shop, city, email)…">
  <select name="statut">
    <option value="">All statuses</option>
    <?php foreach (\App\Models\Commercant::STATUTS as $k => $l): ?>
      <option value="<?= e($k) ?>" <?= $statut === $k ? 'selected' : '' ?>><?= e($l) ?></option>
    <?php endforeach; ?>
  </select>
  <button class="pg-btn outline" type="submit">Filter</button>
</form>

<div class="pg-panel">
<table>
  <thead><tr><th><?= sort_link('Shop', 'nom', $sort, $dir) ?></th><th>Contact</th><th><?= sort_link('City', 'ville', $sort, $dir) ?></th><th><?= sort_link('Products', 'produits', $sort, $dir) ?></th><th><?= sort_link('Status', 'statut', $sort, $dir) ?></th><th>Actions</th></tr></thead>
  <tbody>
  <?php if (!$commercants): ?>
    <tr><td colspan="6" class="pg-empty">No merchants found.</td></tr>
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
            <button class="pg-btn sm" type="submit">Approve</button></form>
        <?php else: ?>
          <form method="post" class="inline" action="<?= e(url('back', 'commercant', 'statut')) ?>" data-confirm="Suspend this merchant? All their products will be deactivated.">
            <?= csrf() ?><input type="hidden" name="id" value="<?= (int)$c['id'] ?>"><input type="hidden" name="statut" value="suspendu">
            <button class="pg-btn sm outline" type="submit">Suspend</button></form>
        <?php endif; ?>
        <a class="pg-btn sm outline" href="<?= e(url('back', 'commercant', 'edit', ['id' => $c['id']])) ?>">Edit</a>
        <form method="post" class="inline" action="<?= e(url('back', 'commercant', 'delete')) ?>" data-confirm="Permanently delete this merchant?">
          <?= csrf() ?><input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
          <button class="pg-btn sm danger" type="submit">Delete</button></form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
