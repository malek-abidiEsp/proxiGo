<section class="pg-hero">
  <h1>Your neighborhood merchants, delivered to you</h1>
  <p>Discover products from local shops approved by ProxiGo.</p>
  <p class="hint">Are you a merchant? <a href="<?= e(url('front', 'maboutique', 'create')) ?>">Open your shop</a></p>
</section>

<form method="get" class="pg-searchbar">
  <?= route_fields('front', 'boutique') ?>
  <input type="search" name="q" value="<?= e($q) ?>" placeholder="Search for a product…">
  <select name="categorie">
    <option value="">All categories</option>
    <?php foreach ($categories as $c): ?><option value="<?= e($c) ?>" <?= $cat === $c ? 'selected' : '' ?>><?= e($c) ?></option><?php endforeach; ?>
  </select>
  <select name="sort">
    <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Newest first</option>
    <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>Price: low to high</option>
    <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Price: high to low</option>
    <option value="name" <?= $sort === 'name' ? 'selected' : '' ?>>Name A–Z</option>
  </select>
  <button class="pg-btn" type="submit">Search</button>
</form>

<?php if ($commercants && $q === '' && $cat === ''): ?>
  <h2>Our shops</h2>
  <div class="pg-grid" style="margin-bottom:34px">
    <?php foreach ($commercants as $c): ?>
      <a class="pg-card" href="<?= e(url('front', 'boutique', 'commercant', ['id' => $c['id']])) ?>" style="text-decoration:none;color:inherit">
        <div class="body">
          <b style="color:#fff">🏪 <?= e($c['nom_boutique']) ?></b>
          <span class="shop"><?= e($c['ville']) ?> · <?= (int)$c['nb_produits'] ?> product(s)</span>
          <span class="hint"><?= e(mb_strimwidth((string)$c['description'], 0, 80, '…')) ?></span>
        </div>
      </a>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<h2>Products (<?= count($produits) ?>)</h2>
<?php if (!$produits): ?><p class="pg-empty">No product matches your search.</p><?php endif; ?>
<div class="pg-grid">
  <?php foreach ($produits as $p) { require __DIR__ . '/_card.php'; } ?>
</div>
