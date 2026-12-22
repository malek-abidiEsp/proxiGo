<?php require __DIR__ . '/../layout/header.php'; ?>

<div class="card">
    <h2><?= htmlspecialchars($produit['nom']) ?></h2>
    <div class="shop">🏪 Vendu par: <strong><?= htmlspecialchars($produit['boutique_nom']) ?></strong></div>
    <div class="shop">Catégorie: <?= htmlspecialchars($produit['categorie'] ?? '-') ?></div>
    <p><?= nl2br(htmlspecialchars($produit['description'] ?? '')) ?></p>
    <div class="price"><?= $produit['prix'] ?> DT</div>
    <p>Stock: <?= $produit['stock'] ?></p>

    <?php if ($produit['stock'] > 0): ?>
        <span class="badge ok">Disponible</span>
    <?php else: ?>
        <span class="badge out">Indisponible</span>
    <?php endif; ?>

    <br>
    <a class="btn" href="index.php">← Retour</a>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>