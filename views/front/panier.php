<?php
require_once __DIR__ . '/_helpers.php';
ob_start();
require __DIR__ . '/_orders_css.php';
?>
<div class="ord-wrap">
    <p class="ord-tag">PROXIGO</p>
    <h1 style="margin:0 0 20px">Mon panier</h1>

    <?php if (!empty($flash)): ?>
        <div class="ord-alert <?= $flash['type'] === 'success' ? 'ok' : 'err' ?>"><?= h($flash['message']) ?></div>
    <?php endif; ?>

    <?php if (!$cart['lignes']): ?>
        <div class="ord-card"><p>Votre panier est vide.</p></div>
        <a class="ord-btn" href="index.php?action=catalogue">Parcourir le catalogue</a>
    <?php else: ?>
    <div class="ord-card">
        <table class="ord-table">
            <thead><tr><th>Produit</th><th>Prix</th><th>Quantité</th><th>Sous-total</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($cart['lignes'] as $l): ?>
                <tr>
                    <td><?= h($l['nom']) ?></td>
                    <td><?= money($l['prix']) ?></td>
                    <td>
                        <form method="POST" action="index.php?action=cart_update" style="display:flex;gap:8px">
                            <input type="hidden" name="csrf_token" value="<?= h($csrfToken) ?>">
                            <input type="hidden" name="produit_id" value="<?= (int)$l['id'] ?>">
                            <input class="ord-qty" style="padding:8px;background:#0b0c17;color:#e5e5e5;border:1px solid #292342;border-radius:8px" type="number" name="qte" value="<?= (int)$l['qte'] ?>" min="0" max="<?= min(99, $l['stock']) ?>">
                            <button class="ord-btn alt" type="submit">OK</button>
                        </form>
                    </td>
                    <td><?= money($l['sous_total']) ?></td>
                    <td>
                        <form method="POST" action="index.php?action=cart_remove">
                            <input type="hidden" name="csrf_token" value="<?= h($csrfToken) ?>">
                            <input type="hidden" name="produit_id" value="<?= (int)$l['id'] ?>">
                            <button class="ord-btn danger" type="submit">Retirer</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <p style="text-align:right;font-size:20px;margin:18px 0 0">Total : <strong style="color:#40e0d0"><?= money($cart['total']) ?></strong></p>
    </div>
    <a class="ord-btn alt" href="index.php?action=catalogue">Continuer mes achats</a>
    <a class="ord-btn" href="index.php?action=checkout">Passer la commande</a>
    <?php endif; ?>
</div>
<?php
$content = ob_get_clean();
$title = 'Panier - ProxiGo';
require __DIR__ . '/../layout.php';
