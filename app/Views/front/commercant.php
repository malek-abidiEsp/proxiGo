<section class="pg-hero">
  <h1>🏪 <?= e($c['nom_boutique']) ?></h1>
  <p><?= e($c['adresse']) ?>, <?= e($c['ville']) ?> · Tél : <?= e($c['telephone']) ?></p>
  <?php if ($c['description']): ?><p><?= nl2br(e($c['description'])) ?></p><?php endif; ?>
</section>
<h2>Produits (<?= count($produits) ?>)</h2>
<?php if (!$produits): ?><p class="pg-empty">Cette boutique n'a pas encore de produit disponible.</p><?php endif; ?>
<div class="pg-grid">
  <?php foreach ($produits as $p) { require __DIR__ . '/_card.php'; } ?>
</div>
<p style="margin-top:24px"><a href="<?= e(url('front', 'boutique')) ?>">← Retour au catalogue</a></p>
