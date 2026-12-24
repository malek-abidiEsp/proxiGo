<div class="pg-head">
  <h1>Category management</h1>
  <a class="pg-btn" href="<?= e(url('back', 'categorie', 'create')) ?>">+ New category</a>
</div>

<div class="pg-panel">
<table>
  <thead><tr><th>Category</th><th>Description</th><th>Products</th><th>Actions</th></tr></thead>
  <tbody>
  <?php if (!$categories): ?><tr><td colspan="4" class="pg-empty">No categories.</td></tr><?php endif; ?>
  <?php foreach ($categories as $c): ?>
    <tr>
      <td><b><?= e($c['nom']) ?></b></td>
      <td><?= e($c['description'] ?? '') ?></td>
      <td><?= (int)$c['nb_produits'] ?></td>
      <td class="actions">
        <a class="pg-btn sm outline" href="<?= e(url('back', 'categorie', 'edit', ['id' => $c['id']])) ?>">Edit</a>
        <form method="post" class="inline" action="<?= e(url('back', 'categorie', 'delete')) ?>" data-confirm="Delete this category?">
          <?= csrf() ?><input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
          <button class="pg-btn sm danger" type="submit">Delete</button></form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
