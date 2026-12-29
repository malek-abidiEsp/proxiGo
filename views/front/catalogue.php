<?php
require_once __DIR__ . '/_helpers.php';
ob_start();
require __DIR__ . '/_orders_css.php';
?>
<div class="ord-wrap catalogue-page">
    <p class="ord-tag">PROXIGO</p>
    <h1 style="font-size:1.75rem;margin:0 0 20px">Product Catalog</h1>

    <?php if (!empty($flash)): ?>
        <div class="ord-alert <?= $flash['type'] === 'success' ? 'ok' : 'err' ?>"><?= h($flash['message']) ?></div>
    <?php endif; ?>

    <div class="ord-card">
        <?php if (!$produits): ?>
            <p>No products are currently available.</p>
        <?php else: ?>
        <table class="ord-table">
            <thead><tr><th>Product</th><th>Price</th><th>Stock</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($produits as $p): ?>
                <tr>
                    <td><?= h($p['nom']) ?></td>
                    <td>
    <?php if ((float)($p['prix_promo'] ?? 0) > 0 && (float)$p['prix_promo'] < (float)$p['prix']): ?>
        <strong><?= money($p['prix_effectif']) ?></strong>
        <del style="color:#817e84;margin-left:6px"><?= money($p['prix']) ?></del>
    <?php else: ?>
        <?= money($p['prix_effectif']) ?>
    <?php endif; ?>
</td>
                    <td><?= (int)$p['stock'] > 0 ? (int)$p['stock'] : '<span style="color:#ff7777">Out of Stock</span>' ?></td>
                    <td>
                        <?php if ((int)$p['stock'] > 0): ?>
                        <form method="POST" action="index.php?action=cart_add" style="display:flex;gap:8px;justify-content:flex-end">
                            <input type="hidden" name="csrf_token" value="<?= h($csrfToken) ?>">
                            <input type="hidden" name="produit_id" value="<?= (int)$p['id'] ?>">
                            <input class="ord-qty" style="padding:8px;background:#0b0c17;color:#e5e5e5;border:1px solid #292342;border-radius:8px" type="number" name="qte" value="1" min="1" max="<?= min(99, (int)$p['stock']) ?>">
                            <button class="ord-btn" type="submit">Add to Cart</button>
                        </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
    <a class="ord-btn alt" href="index.php?action=cart">View My Cart</a>
</div>
<?php
$content = ob_get_clean();
$title = 'Product Catalog - ProxiGo';