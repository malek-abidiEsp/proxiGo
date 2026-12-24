<section class="pg-hero">
  <h1>🏪 <?= e($c['nom_boutique']) ?></h1>
  <p><?= e($c['adresse']) ?>, <?= e($c['ville']) ?> · Tel: <?= e($c['telephone']) ?></p>
  <?php if ($c['description']): ?><p><?= nl2br(e($c['description'])) ?></p><?php endif; ?>
</section>
<h2>Products (<?= count($produits) ?>)</h2>
<?php if (!$produits): ?><p class="pg-empty">This shop has no available products yet.</p><?php endif; ?>
<div class="pg-grid">
  <?php foreach ($produits as $p) { require __DIR__ . '/_card.php'; } ?>
</div>
<p style="margin-top:24px"><a href="<?= e(url('front', 'boutique')) ?>">← Back to catalog</a></p>
