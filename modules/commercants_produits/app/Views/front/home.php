<section class="pg-hero">
  <h1>Les commerçants de votre quartier, livrés chez vous</h1>
  <p>Découvrez les produits des boutiques locales validées par ProxiGo.</p>
  <p class="hint">Vous êtes commerçant ? <a href="<?= e(url('front', 'maboutique', 'create')) ?>">Ouvrez votre boutique</a></p>
</section>

<form method="get" class="pg-searchbar">
  <input type="search" name="q" value="<?= e($q) ?>" placeholder="Rechercher un produit…">
  <select name="categorie">
    <option value="">Toutes les catégories</option>
    <?php foreach ($categories as $c): ?><option value="<?= e($c) ?>" <?= $cat === $c ? 'selected' : '' ?>><?= e($c) ?></option><?php endforeach; ?>
  </select>
  <button class="pg-btn" type="submit">Rechercher</button>
</form>

<?php if ($commercants && $q === '' && $cat === ''): ?>
  <h2>Nos boutiques</h2>
  <div class="pg-grid" style="margin-bottom:34px">
    <?php foreach ($commercants as $c): ?>
      <a class="pg-card" href="<?= e(url('front', 'boutique', 'commercant', ['id' => $c['id']])) ?>" style="text-decoration:none;color:inherit">
        <div class="body">
          <b style="color:#fff">🏪 <?= e($c['nom_boutique']) ?></b>
          <span class="shop"><?= e($c['ville']) ?> · <?= (int)$c['nb_produits'] ?> produit(s)</span>
          <span class="hint"><?= e(mb_strimwidth((string)$c['description'], 0, 80, '…')) ?></span>
        </div>
      </a>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<h2>Produits (<?= count($produits) ?>)</h2>
<?php if (!$produits): ?><p class="pg-empty">Aucun produit ne correspond à votre recherche.</p><?php endif; ?>
<div class="pg-grid">
  <?php foreach ($produits as $p) { require __DIR__ . '/_card.php'; } ?>
</div>
