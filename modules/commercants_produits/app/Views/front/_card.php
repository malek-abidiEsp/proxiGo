<?php /** @var array $p */ $img = produit_image($p); ?>
<a class="pg-card" href="<?= e(url('front', 'boutique', 'produit', ['id' => $p['id']])) ?>" style="text-decoration:none;color:inherit">
  <div class="thumb"><img src="<?= e($img) ?>" alt="<?= e($p['nom']) ?>" loading="lazy"></div>
  <div class="body">
    <span class="shop"><?= e($p['nom_boutique']) ?> · <?= e($p['ville']) ?></span>
    <b style="color:#fff"><?= e($p['nom']) ?></b>
    <span class="pg-price">
      <?php if ($p['prix_promo'] !== null): ?><span class="promo"><?= e(dt($p['prix_promo'])) ?></span><s><?= e(dt($p['prix'])) ?></s>
        <?php if (!empty($p['promo_fin'])): ?><span class="pg-badge warn">Until <?= e(date('d M', strtotime($p['promo_fin']))) ?></span><?php endif; ?>
      <?php else: ?><?= e(dt($p['prix'])) ?><?php endif; ?>
    </span>
    <span><span class="pg-chip"><?= e($p['categorie']) ?></span>
      <?php if ((int)$p['stock'] === 0): ?><span class="pg-badge ko">Out of stock</span><?php endif; ?></span>
  </div>
</a>
