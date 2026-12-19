<?php $img = img_url($p['image']); ?>
<div class="pg-detail">
  <div class="pic"><?php if ($img): ?><img src="<?= e($img) ?>" alt="<?= e($p['nom']) ?>"><?php else: ?>📦<?php endif; ?></div>
  <div>
    <span class="pg-chip"><?= e($p['categorie']) ?></span>
    <h1 style="margin-top:10px"><?= e($p['nom']) ?></h1>
    <p>Vendu par <a href="<?= e(url('front', 'boutique', 'commercant', ['id' => $p['id_commercant']])) ?>"><?= e($p['nom_boutique']) ?></a> (<?= e($p['ville']) ?>)</p>
    <p class="pg-price" style="font-size:1.6rem">
      <?php if ($p['prix_promo'] !== null): ?>
        <span class="promo"><?= e(dt($p['prix_promo'])) ?></span><s><?= e(dt($p['prix'])) ?></s>
        <span class="pg-badge ok">-<?= (int)round((1 - $p['prix_promo'] / $p['prix']) * 100) ?>%</span>
      <?php else: ?><?= e(dt($p['prix'])) ?><?php endif; ?>
    </p>
    <?php if ($p['description']): ?><p><?= nl2br(e($p['description'])) ?></p><?php endif; ?>
    <p><?php if ((int)$p['stock'] === 0): ?><span class="pg-badge ko">Rupture de stock</span>
       <?php elseif ((int)$p['stock'] <= 5): ?><span class="pg-badge warn">Plus que <?= (int)$p['stock'] ?> en stock</span>
       <?php else: ?><span class="pg-badge ok">En stock</span><?php endif; ?></p>
    <p><a href="<?= e(url('front', 'boutique')) ?>">← Retour au catalogue</a></p>
  </div>
</div>
