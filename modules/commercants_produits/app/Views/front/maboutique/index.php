<?php if (!$c): ?>
  <section class="pg-hero">
    <h1>Open your shop on ProxiGo</h1>
    <p>Are you a merchant? Create your shop: once approved by the administrator, your products will be visible in the catalog.</p>
    <p><a class="pg-btn" href="<?= e(url('front', 'maboutique', 'create')) ?>">Create my shop</a></p>
  </section>
<?php else: ?>
  <section class="pg-hero">
    <h1>🏪 <?= e($c['nom_boutique']) ?> <span class="pg-badge <?= e($c['statut']) ?>"><?= e(statut_label($c['statut'])) ?></span></h1>
    <p>
      <?php if ($c['statut'] === 'en_attente'): ?>Your shop is waiting for approval by the administrator.
      <?php elseif ($c['statut'] === 'valide'): ?>Your shop is visible in the catalog.
      <?php else: ?>Your shop is suspended: contact the administrator.<?php endif; ?>
    </p>
    <p class="hint"><?= e($c['adresse']) ?>, <?= e($c['ville']) ?> · <?= e($c['email']) ?> · <?= e($c['telephone']) ?></p>
    <p>
      <a class="pg-btn outline" href="<?= e(url('front', 'maboutique', 'edit')) ?>">Edit my information</a>
      <?php if ($c['statut'] === 'valide'): ?>
        <a class="pg-btn" href="<?= e(url('front', 'boutique', 'commercant', ['id' => $c['id']])) ?>">View my shop</a>
      <?php endif; ?>
    </p>
  </section>

  <h2>My products (<?= count($produits) ?>)</h2>
  <div class="pg-panel">
  <table>
    <thead><tr><th>Product</th><th>Category</th><th>Price</th><th>Stock</th><th>Visible</th></tr></thead>
    <tbody>
    <?php if (!$produits): ?><tr><td colspan="5" class="pg-empty">No products yet (the administrator adds them to your shop).</td></tr><?php endif; ?>
    <?php foreach ($produits as $p): ?>
      <tr>
        <td><?= e($p['nom']) ?></td><td><?= e($p['categorie'] ?? '') ?></td>
        <td><?= $p['prix_promo'] !== null ? '<b>' . e(dt($p['prix_promo'])) . '</b> <s class="hint">' . e(dt($p['prix'])) . '</s>' : e(dt($p['prix'])) ?></td>
        <td><?= (int)$p['stock'] ?></td>
        <td><span class="pg-badge <?= $p['actif'] ? 'ok' : 'ko' ?>"><?= $p['actif'] ? 'Yes' : 'No' ?></span></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  </div>
<?php endif; ?>
