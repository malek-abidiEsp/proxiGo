<div class="pg-head">
  <h1>Gestion des produits</h1>
  <a class="pg-btn" href="<?= e(url('back', 'produit', 'create')) ?>">+ Nouveau produit</a>
</div>

<form method="get" class="pg-searchbar">
  <input type="hidden" name="area" value="back"><input type="hidden" name="c" value="produit">
  <input type="search" name="q" value="<?= e($q) ?>" placeholder="Rechercher (produit, catégorie, boutique)…">
  <select name="commercant">
    <option value="0">Tous les commerçants</option>
    <?php foreach ($commercants as $c): ?>
      <option value="<?= (int)$c['id'] ?>" <?= $cid === (int)$c['id'] ? 'selected' : '' ?>><?= e($c['nom_boutique']) ?></option>
    <?php endforeach; ?>
  </select>
  <button class="pg-btn outline" type="submit">Filtrer</button>
</form>

<div class="pg-panel">
<table>
  <thead><tr><th></th><th>Produit</th><th>Commerçant</th><th>Catégorie</th><th>Prix</th><th>Stock</th><th>Visible</th><th>Actions</th></tr></thead>
  <tbody>
  <?php if (!$produits): ?><tr><td colspan="8" class="pg-empty">Aucun produit trouvé.</td></tr><?php endif; ?>
  <?php foreach ($produits as $p): $img = img_url($p['image']); ?>
    <tr>
      <td><?php if ($img): ?><img class="mini" src="<?= e($img) ?>" alt=""><?php else: ?><span class="mini">📦</span><?php endif; ?></td>
      <td><b><?= e($p['nom']) ?></b></td>
      <td><a href="<?= e(url('back', 'commercant', 'show', ['id' => $p['id_commercant']])) ?>"><?= e($p['nom_boutique']) ?></a>
        <?php if ($p['statut_commercant'] !== 'valide'): ?><br><span class="pg-badge <?= e($p['statut_commercant']) ?>"><?= e(statut_label($p['statut_commercant'])) ?></span><?php endif; ?></td>
      <td><?= e($p['categorie']) ?></td>
      <td><?= $p['prix_promo'] !== null ? '<b>' . e(dt($p['prix_promo'])) . '</b><br><s class="hint">' . e(dt($p['prix'])) . '</s>' : e(dt($p['prix'])) ?></td>
      <td><?= (int)$p['stock'] === 0 ? '<span class="pg-badge ko">Rupture</span>' : (int)$p['stock'] ?></td>
      <td><span class="pg-badge <?= $p['actif'] ? 'ok' : 'ko' ?>"><?= $p['actif'] ? 'Oui' : 'Non' ?></span></td>
      <td class="actions">
        <form method="post" class="inline" action="<?= e(url('back', 'produit', 'toggle')) ?>"><?= csrf() ?>
          <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
          <button class="pg-btn sm outline" type="submit"><?= $p['actif'] ? 'Masquer' : 'Activer' ?></button></form>
        <a class="pg-btn sm outline" href="<?= e(url('back', 'produit', 'edit', ['id' => $p['id']])) ?>">Modifier</a>
        <form method="post" class="inline" action="<?= e(url('back', 'produit', 'delete')) ?>" data-confirm="Supprimer ce produit ?"><?= csrf() ?>
          <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
          <button class="pg-btn sm danger" type="submit">Supprimer</button></form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
