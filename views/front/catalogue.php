<?php
require_once __DIR__ . '/_helpers.php';
ob_start();
require __DIR__ . '/_orders_css.php';
?>
<div class="ord-wrap">
    <p class="ord-tag">PROXIGO</p>
    <h1 style="margin:0 0 20px">Catalogue</h1>

    <?php if (!empty($flash)): ?>
        <div class="ord-alert <?= $flash['type'] === 'success' ? 'ok' : 'err' ?>"><?= h($flash['message']) ?></div>
    <?php endif; ?>

    <div class="ord-card">
        <?php if (!$produits): ?>
            <p>Aucun produit disponible pour le moment.</p>
        <?php else: ?>
        <table class="ord-table">
            <thead><tr><th>Produit</th><th>Prix</th><th>Stock</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($produits as $p): ?>
                <tr>
                    <td><?= h($p['nom']) ?></td>
                    <td><?= money($p['prix']) ?></td>
                    <td><?= (int)$p['stock'] > 0 ? (int)$p['stock'] : '<span style="color:#ff7777">Rupture</span>' ?></td>
                    <td>
                        <?php if ((int)$p['stock'] > 0): ?>
                        <form method="POST" action="index.php?action=cart_add" style="display:flex;gap:8px;justify-content:flex-end">
                            <input type="hidden" name="csrf_token" value="<?= h($csrfToken) ?>">
                            <input type="hidden" name="produit_id" value="<?= (int)$p['id'] ?>">
                            <input class="ord-qty" style="padding:8px;background:#0b0c17;color:#e5e5e5;border:1px solid #292342;border-radius:8px" type="number" name="qte" value="1" min="1" max="<?= min(99, (int)$p['stock']) ?>">
                            <button class="ord-btn" type="submit">Ajouter</button>
                        </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
    <a class="ord-btn alt" href="index.php?action=cart">Voir mon panier</a>
</div>
<?php
$content = ob_get_clean();
$title = 'Catalogue - ProxiGo';
require __DIR__ . '/../layout.php';
