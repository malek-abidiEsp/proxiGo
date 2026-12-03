<?php require __DIR__ . '/../layout/header.php'; ?>

<h2>Nos produits</h2>

<div class="grid">
    <?php foreach ($produits as $p): ?>
    <div class="card">
        <h3><?= htmlspecialchars($p['nom']) ?></h3>
        <div class="shop">🏪 <?= htmlspecialchars($p['boutique_nom']) ?></div>
        <div class="shop"><?= htmlspecialchars($p['categorie'] ?? '') ?></div>
        <div class="price"><?= $p['prix'] ?> DT</div>

        <?php if ($p['stock'] > 0): ?>
            <span class="badge ok">Disponible</span>
        <?php else: ?>
            <span class="badge out">Indisponible</span>
        <?php endif; ?>

        <br>
        <a class="btn" href="index.php?controller=front&action=show&id=<?= $p['id'] ?>">Voir détails</a>
    </div>
    <?php endforeach; ?>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>