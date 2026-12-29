<div class="pg-head"><h1>Dashboard</h1></div>

<div class="pg-stats">
  <div class="pg-stat"><b><?= (int)$t['merchants'] ?></b><span>Merchants</span></div>
  <div class="pg-stat"><b><?= (int)$t['approved'] ?></b><span>Approved</span></div>
  <div class="pg-stat"><b><?= (int)$t['pending'] ?></b><span>Pending
    <?php if ((int)$t['pending'] > 0): ?>· <a href="<?= e(url('back', 'commercant', 'index', ['statut' => 'en_attente'])) ?>">review</a><?php endif; ?></span></div>
  <div class="pg-stat"><b><?= (int)$t['suspended'] ?></b><span>Suspended</span></div>
  <div class="pg-stat"><b><?= (int)$t['products'] ?></b><span>Products (<?= (int)$t['active'] ?> active)</span></div>
  <div class="pg-stat"><b><?= (int)$t['out_of_stock'] ?></b><span>Out of stock</span></div>
  <div class="pg-stat"><b><?= (int)$t['promos'] ?></b><span>On promotion</span></div>
  <div class="pg-stat"><b><?= (int)$t['categories'] ?></b><span>Categories</span></div>
  <div class="pg-stat"><b><?= e(dt($t['avg_price'])) ?></b><span>Average price</span></div>
  <div class="pg-stat"><b><?= e(dt($t['stock_value'])) ?></b><span>Stock value (active products)</span></div>
</div>

<div class="pg-grid2">
  <div class="pg-panel">
    <h2>Products by category</h2>
    <?php $max = 1; foreach ($byCategory as $r) { $max = max($max, (int)$r['nb']); } ?>
    <div class="pg-bars">
      <?php if (!$byCategory): ?><p class="pg-empty">No categories.</p><?php endif; ?>
      <?php foreach ($byCategory as $r): ?>
        <div class="row">
          <span><?= e($r['nom']) ?></span>
          <span class="track"><span class="fill" style="width:<?= (int)round(((int)$r['nb'] / $max) * 100) ?>%"></span></span>
          <b><?= (int)$r['nb'] ?></b>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

  <div class="pg-panel">
    <h2>Top merchants</h2>
    <table>
      <thead><tr><th>Shop</th><th>Active products</th><th>Stock</th><th>Stock value</th></tr></thead>
      <tbody>
      <?php if (!$top): ?><tr><td colspan="4" class="pg-empty">No merchants.</td></tr><?php endif; ?>
      <?php foreach ($top as $m): ?>
        <tr>
          <td><a href="<?= e(url('back', 'commercant', 'show', ['id' => $m['id']])) ?>"><?= e($m['nom_boutique']) ?></a>
            <?php if ($m['statut'] !== 'valide'): ?><span class="pg-badge <?= e($m['statut']) ?>"><?= e(statut_label($m['statut'])) ?></span><?php endif; ?></td>
          <td><?= (int)$m['nb_produits'] ?></td>
          <td><?= (int)$m['stock_total'] ?></td>
          <td><?= e(dt($m['valeur'])) ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="pg-panel">
  <h2>Low stock alerts (stock ≤ <?= (int)$threshold ?>)</h2>
  <table>
    <thead><tr><th>Product</th><th>Merchant</th><th>Stock</th><th>Visible</th><th></th></tr></thead>
    <tbody>
    <?php if (!$low): ?><tr><td colspan="5" class="pg-empty">No product is running low. 🎉</td></tr><?php endif; ?>
    <?php foreach ($low as $p): ?>
      <tr>
        <td><b><?= e($p['nom']) ?></b></td>
        <td><?= e($p['nom_boutique']) ?></td>
        <td><?= (int)$p['stock'] === 0 ? '<span class="pg-badge ko">Out of stock</span>' : '<span class="pg-badge warn">' . (int)$p['stock'] . ' left</span>' ?></td>
        <td><span class="pg-badge <?= $p['actif'] ? 'ok' : 'ko' ?>"><?= $p['actif'] ? 'Yes' : 'No' ?></span></td>
        <td class="actions"><a class="pg-btn sm outline" href="<?= e(url('back', 'produit', 'edit', ['id' => $p['id']])) ?>">Restock</a></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
