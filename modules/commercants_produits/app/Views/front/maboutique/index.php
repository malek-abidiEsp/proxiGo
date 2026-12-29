<?php if (!$c): ?>
  <section class="pg-hero">
    <h1>Open your shop on ProxiGo</h1>
    <p>Are you a merchant? Create your shop: once approved by the administrator, you can add your products and they will be visible in the catalog.</p>
    <p><a class="pg-btn" href="<?= e(url('front', 'maboutique', 'create')) ?>">Create my shop</a></p>
  </section>
<?php else: ?>
  <?php $approved = $c['statut'] === 'valide'; ?>
  <section class="pg-hero">
    <h1>🏪 <?= e($c['nom_boutique']) ?> <span class="pg-badge <?= e($c['statut']) ?>"><?= e(statut_label($c['statut'])) ?></span></h1>
    <p>
      <?php if ($c['statut'] === 'en_attente'): ?>Your shop is waiting for approval by the administrator.
      <?php elseif ($approved): ?>Your shop is visible in the catalog.
      <?php else: ?>Your shop is suspended: contact the administrator.<?php endif; ?>
    </p>
    <p class="hint"><?= e($c['adresse']) ?>, <?= e($c['ville']) ?> · <?= e($c['email']) ?> · <?= e($c['telephone']) ?></p>
    <p>
      <a class="pg-btn outline" href="<?= e(url('front', 'maboutique', 'edit')) ?>">Edit my information</a>
      <?php if ($approved): ?>
        <a class="pg-btn" href="<?= e(url('front', 'maboutique', 'addProduct')) ?>">+ Add a product</a>
        <a class="pg-btn outline" href="<?= e(url('front', 'boutique', 'commercant', ['id' => $c['id']])) ?>">View my shop</a>
      <?php endif; ?>
    </p>
  </section>

  <h2>My products (<?= count($produits) ?>)</h2>
  <div class="pg-panel">
  <table>
    <thead><tr><th>Product</th><th>Category</th><th>Price</th><th>Stock</th><th>Visible</th><?php if ($approved): ?><th>Actions</th><?php endif; ?></tr></thead>
    <tbody>
    <?php if (!$produits): ?>
      <tr><td colspan="6" class="pg-empty"><?= $approved ? 'No products yet. Click "+ Add a product".' : 'Your shop must be approved before you can add products.' ?></td></tr>
    <?php endif; ?>
    <?php foreach ($produits as $p): ?>
      <tr>
        <td><?= e($p['nom']) ?></td><td><?= e($p['categorie'] ?? '') ?></td>
        <td><?= $p['prix_promo'] !== null ? '<b>' . e(dt($p['prix_promo'])) . '</b> <s class="hint">' . e(dt($p['prix'])) . '</s>' : e(dt($p['prix'])) ?>
          <?php if (($p['promo_state'] ?? null) === 'scheduled'): ?><br><span class="pg-badge warn">Promo scheduled</span>
          <?php elseif (($p['promo_state'] ?? null) === 'expired'): ?><br><span class="pg-badge ko">Promo expired</span><?php endif; ?></td>
        <td><?= (int)$p['stock'] ?></td>
        <td><span class="pg-badge <?= $p['actif'] ? 'ok' : 'ko' ?>"><?= $p['actif'] ? 'Yes' : 'No' ?></span></td>
        <?php if ($approved): ?>
        <td class="actions">
          <a class="pg-btn sm outline" href="<?= e(url('front', 'maboutique', 'editProduct', ['id' => $p['id']])) ?>">Edit</a>
          <form method="post" class="inline" action="<?= e(url('front', 'maboutique', 'toggleProduct')) ?>"><?= csrf() ?>
            <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
            <button class="pg-btn sm outline" type="submit"><?= $p['actif'] ? 'Hide' : 'Activate' ?></button></form>
          <form method="post" class="inline" action="<?= e(url('front', 'maboutique', 'deleteProduct')) ?>" data-confirm="Delete this product?"><?= csrf() ?>
            <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
            <button class="pg-btn sm danger" type="submit">Delete</button></form>
        </td>
        <?php endif; ?>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  </div>
<?php endif; ?>
