<div class="pg-head">
    <div>
        <h1>Shop</h1>
        <p>Browse active products from approved merchants.</p>
    </div>
</div>

<form method="GET" action="index.php" class="pg-searchbar">
    <?php if (defined('PG_INTEGRATED') && PG_INTEGRATED): ?>
        <input type="hidden" name="module" value="commercants">
    <?php endif; ?>
    <input type="hidden" name="area" value="back">
    <input type="hidden" name="c" value="shop">

    <input type="search" name="q" value="<?= e($q) ?>" placeholder="Search products...">

    <select name="categorie">
        <option value="">All categories</option>
        <?php foreach ($categories as $cat): ?>
            <option value="<?= e($cat) ?>" <?= $categorie === $cat ? 'selected' : '' ?>>
                <?= e($cat) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <select name="commercant">
        <option value="0">All merchants</option>
        <?php foreach ($commercants as $merchant): ?>
            <option value="<?= (int)$merchant['id'] ?>" <?= $commercantId === (int)$merchant['id'] ? 'selected' : '' ?>>
                <?= e($merchant['nom_boutique']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit" class="pg-btn">Search</button>
    <a href="<?= e(url('back', 'shop')) ?>" class="pg-btn outline">Reset</a>
</form>

<?php if (empty($produits)): ?>
    <div class="pg-panel">
        <h2>No products found</h2>
        <p>Try changing your search or filters.</p>
    </div>
<?php else: ?>
    <div class="pg-grid">
        <?php foreach ($produits as $p): ?>
            <article class="pg-card">
                <div class="thumb">
                    <img src="<?= e(produit_image($p)) ?>" alt="<?= e($p['nom']) ?>" loading="lazy">
                </div>
                <div class="body">
                    <span class="shop">
                        <?= e($p['nom_boutique']) ?>
                        <?php if (!empty($p['ville'])): ?>
                            · <?= e($p['ville']) ?>
                        <?php endif; ?>
                    </span>

                    <b style="color:#fff"><?= e($p['nom']) ?></b>

                    <span class="pg-price">
                        <?php if ($p['prix_promo'] !== null): ?>
                            <span class="promo"><?= e(dt($p['prix_promo'])) ?></span>
                            <s><?= e(dt($p['prix'])) ?></s>
                        <?php else: ?>
                            <?= e(dt($p['prix'])) ?>
                        <?php endif; ?>
                    </span>

                    <span>
                        <?php if (!empty($p['categorie'])): ?>
                            <span class="pg-chip"><?= e($p['categorie']) ?></span>
                        <?php endif; ?>

                        <?php if ((int)$p['stock'] === 0): ?>
                            <span class="pg-badge ko">Out of stock</span>
                        <?php endif; ?>
                    </span>

                    <a class="pg-btn sm outline" href="<?= e(url('back', 'produit', 'edit', ['id' => $p['id']])) ?>">
                        Manage product
                    </a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>