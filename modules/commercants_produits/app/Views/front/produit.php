<?php $img = produit_image($p); ?>
<div class="pg-detail">
  <div class="pic"><img src="<?= e($img) ?>" alt="<?= e($p['nom']) ?>"></div>
  <div>
    <span class="pg-chip"><?= e($p['categorie']) ?></span>
    <h1 style="margin-top:10px"><?= e($p['nom']) ?></h1>
    <p>Sold by <a href="<?= e(url('front', 'boutique', 'commercant', ['id' => $p['id_commercant']])) ?>"><?= e($p['nom_boutique']) ?></a> (<?= e($p['ville']) ?>)</p>
    <p class="pg-price" style="font-size:1.6rem">
      <?php if ($p['prix_promo'] !== null): ?>
        <span class="promo"><?= e(dt($p['prix_promo'])) ?></span><s><?= e(dt($p['prix'])) ?></s>
        <span class="pg-badge ok">-<?= (int)round((1 - $p['prix_promo'] / $p['prix']) * 100) ?>%</span>
        <?php if (!empty($p['promo_fin'])): ?><span class="pg-badge warn">Promo until <?= e(date('d M Y', strtotime($p['promo_fin']))) ?></span><?php endif; ?>
      <?php else: ?><?= e(dt($p['prix'])) ?><?php endif; ?>
    </p>
    <?php if ($p['description']): ?><p><?= nl2br(e($p['description'])) ?></p><?php endif; ?>
    <p><?php if ((int)$p['stock'] === 0): ?><span class="pg-badge ko">Out of stock</span>
       <?php elseif ((int)$p['stock'] <= 5): ?><span class="pg-badge warn">Only <?= (int)$p['stock'] ?> left in stock</span>
       <?php else: ?><span class="pg-badge ok">In stock</span><?php endif; ?></p>
    <p><a href="<?= e(url('front', 'boutique')) ?>">← Back to catalog</a></p>
  </div>
</div>
