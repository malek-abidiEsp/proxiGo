<div class="pg-head">
  <h1>Product management</h1>
  <a class="pg-btn" href="<?= e(url('back', 'produit', 'create')) ?>">+ New product</a>
</div>

<form method="get" class="pg-searchbar">
  <?= route_fields('back', 'produit') ?>
  <input type="search" name="q" value="<?= e($q) ?>" placeholder="Search (product, category, shop)…">
  <select name="commercant">
    <option value="0">All merchants</option>
    <?php foreach ($commercants as $c): ?>
      <option value="<?= (int)$c['id'] ?>" <?= $cid === (int)$c['id'] ? 'selected' : '' ?>><?= e($c['nom_boutique']) ?></option>
    <?php endforeach; ?>
  </select>
  <button class="pg-btn outline" type="submit">Filter</button>
</form>

<div class="pg-panel">
<table>
  <thead><tr><th></th><th><?= sort_link('Product', 'nom', $sort, $dir) ?></th><th><?= sort_link('Merchant', 'commercant', $sort, $dir) ?></th><th><?= sort_link('Category', 'categorie', $sort, $dir) ?></th><th><?= sort_link('Price', 'prix', $sort, $dir) ?></th><th><?= sort_link('Stock', 'stock', $sort, $dir) ?></th><th>Visible</th><th>Actions</th></tr></thead>
  <tbody>
  <?php if (!$produits): ?><tr><td colspan="8" class="pg-empty">No products found.</td></tr><?php endif; ?>
  <?php foreach ($produits as $p): $img = produit_image($p); ?>
    <tr>
      <td><img class="mini" src="<?= e($img) ?>" alt=""></td>
      <td><b><?= e($p['nom']) ?></b></td>
      <td><a href="<?= e(url('back', 'commercant', 'show', ['id' => $p['id_commercant']])) ?>"><?= e($p['nom_boutique']) ?></a>
        <?php if ($p['statut_commercant'] !== 'valide'): ?><br><span class="pg-badge <?= e($p['statut_commercant']) ?>"><?= e(statut_label($p['statut_commercant'])) ?></span><?php endif; ?></td>
      <td><?= e($p['categorie']) ?></td>
      <td><?= $p['prix_promo'] !== null ? '<b>' . e(dt($p['prix_promo'])) . '</b><br><s class="hint">' . e(dt($p['prix'])) . '</s>' : e(dt($p['prix'])) ?>
        <?php if (($p['promo_state'] ?? null) === 'scheduled'): ?><br><span class="pg-badge warn">Promo scheduled</span>
        <?php elseif (($p['promo_state'] ?? null) === 'expired'): ?><br><span class="pg-badge ko">Promo expired</span><?php endif; ?></td>
      <td><?= (int)$p['stock'] === 0 ? '<span class="pg-badge ko">Out of stock</span>' : (int)$p['stock'] ?></td>
      <td><span class="pg-badge <?= $p['actif'] ? 'ok' : 'ko' ?>"><?= $p['actif'] ? 'Yes' : 'No' ?></span></td>
      <td class="actions">
        <form method="post" class="inline" action="<?= e(url('back', 'produit', 'toggle')) ?>"><?= csrf() ?>
          <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
          <button class="pg-btn sm outline" type="submit"><?= $p['actif'] ? 'Hide' : 'Activate' ?></button></form>
        <a class="pg-btn sm outline" href="<?= e(url('back', 'produit', 'edit', ['id' => $p['id']])) ?>">Edit</a>
        <form method="post" class="inline" action="<?= e(url('back', 'produit', 'delete')) ?>" data-confirm="Delete this product?"><?= csrf() ?>
          <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
          <button class="pg-btn sm danger" type="submit">Delete</button></form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
