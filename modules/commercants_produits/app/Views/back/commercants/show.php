<div class="pg-head">
  <div>
    <h1><?= e($c['nom_boutique']) ?> <span class="pg-badge <?= e($c['statut']) ?>"><?= e(statut_label($c['statut'])) ?></span></h1>
    <span class="hint"><?= e($c['adresse']) ?>, <?= e($c['ville']) ?> · <?= e($c['email']) ?> · <?= e($c['telephone']) ?></span>
  </div>
  <div>
    <a class="pg-btn outline" href="<?= e(url('back', 'commercant', 'edit', ['id' => $c['id']])) ?>">Modifier</a>
    <?php if ($c['statut'] === 'valide'): ?>
      <a class="pg-btn" href="<?= e(url('back', 'produit', 'create', ['commercant' => $c['id']])) ?>">+ Produit</a>
    <?php endif; ?>
  </div>
</div>
<?php if ($c['description']): ?><p><?= nl2br(e($c['description'])) ?></p><?php endif; ?>

<h2>Produits de ce commerçant (<?= count($produits) ?>)</h2>
<div class="pg-panel">
<table>
  <thead><tr><th>Produit</th><th>Catégorie</th><th>Prix</th><th>Stock</th><th>Visible</th><th></th></tr></thead>
  <tbody>
  <?php if (!$produits): ?><tr><td colspan="6" class="pg-empty">Aucun produit.</td></tr><?php endif; ?>
  <?php foreach ($produits as $p): ?>
    <tr>
      <td><?= e($p['nom']) ?></td><td><?= e($p['categorie']) ?></td>
      <td><?= $p['prix_promo'] !== null ? '<b>' . e(dt($p['prix_promo'])) . '</b> <s class="hint">' . e(dt($p['prix'])) . '</s>' : e(dt($p['prix'])) ?></td>
      <td><?= (int)$p['stock'] ?></td>
      <td><span class="pg-badge <?= $p['actif'] ? 'ok' : 'ko' ?>"><?= $p['actif'] ? 'Oui' : 'Non' ?></span></td>
      <td class="actions"><a class="pg-btn sm outline" href="<?= e(url('back', 'produit', 'edit', ['id' => $p['id']])) ?>">Modifier</a></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
<p><a href="<?= e(url('back', 'commercant')) ?>">← Retour à la liste</a></p>
