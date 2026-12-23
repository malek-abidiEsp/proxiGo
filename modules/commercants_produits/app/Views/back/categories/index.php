<div class="pg-head">
  <h1>Gestion des catégories</h1>
  <a class="pg-btn" href="<?= e(url('back', 'categorie', 'create')) ?>">+ Nouvelle catégorie</a>
</div>

<div class="pg-panel">
<table>
  <thead><tr><th>Catégorie</th><th>Description</th><th>Produits</th><th>Actions</th></tr></thead>
  <tbody>
  <?php if (!$categories): ?><tr><td colspan="4" class="pg-empty">Aucune catégorie.</td></tr><?php endif; ?>
  <?php foreach ($categories as $c): ?>
    <tr>
      <td><b><?= e($c['nom']) ?></b></td>
      <td><?= e($c['description'] ?? '') ?></td>
      <td><?= (int)$c['nb_produits'] ?></td>
      <td class="actions">
        <a class="pg-btn sm outline" href="<?= e(url('back', 'categorie', 'edit', ['id' => $c['id']])) ?>">Modifier</a>
        <form method="post" class="inline" action="<?= e(url('back', 'categorie', 'delete')) ?>" data-confirm="Supprimer cette catégorie ?">
          <?= csrf() ?><input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
          <button class="pg-btn sm danger" type="submit">Supprimer</button></form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
