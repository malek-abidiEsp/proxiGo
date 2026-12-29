<?php
require_once __DIR__ . '/_helpers.php';
ob_start();
require __DIR__ . '/_orders_css.php';
?>
<style>#order-detail{font-size:14px}#order-detail h1{font-size:26px!important;line-height:1.25}#order-detail h3{font-size:17px}#order-detail .ord-card{padding:18px}#order-detail .ord-card p{font-size:14px}#order-detail .ord-table th,#order-detail .ord-table td{font-size:13px;padding:9px 8px}#order-detail .ord-btn{font-size:13px;padding:9px 15px}#order-detail .ord-field label,#order-detail .ord-field input,#order-detail .ord-field textarea{font-size:14px}#order-detail .ord-card p[style*="font-size:20px"]{font-size:16px!important}</style>
<div class="ord-wrap" id="order-detail">
    <p class="ord-tag">ORDER #<?= (int)$order['id'] ?></p>
    <h1 style="margin:0 0 20px">Order Details</h1>

    <?php if (!empty($flash)): ?>
        <div class="ord-alert <?= $flash['type'] === 'success' ? 'ok' : 'err' ?>"><?= h($flash['message']) ?></div>
    <?php endif; ?>

    <div class="ord-card">
        <p style="margin:0 0 6px">Status: <span class="ord-badge" style="color:<?= statutColor($order['statut']) ?>"><?= h(statutLabel($order['statut'])) ?></span></p>
        <p style="margin:0 0 6px">Date : <?= h($order['created_at']) ?></p>
        <p style="margin:0 0 6px">Delivery: <?= h($order['adresse_livraison']) ?>  |  <?= h($order['telephone']) ?></p>
        <p style="margin:0">Payment : <?= $order['methode'] === 'carte' ? 'Card (test simulation)' : 'Cash on delivery' ?>
            (<?= h(statutLabel((string)$order['paiement_statut'])) ?>)  |  ref. <?= h($order['reference']) ?></p>
    </div>

    <div class="ord-card">
        <table class="ord-table">
            <thead><tr><th>Product</th><th>Price</th><th>Qty</th><th>Subtotal</th></tr></thead>
            <tbody>
            <?php foreach ($order['items'] as $i): ?>
                <tr>
                    <td><?= h($i['nom_produit']) ?></td>
                    <td><?= money($i['prix_unitaire']) ?></td>
                    <td><?= (int)$i['quantite'] ?></td>
                    <td><?= money($i['prix_unitaire'] * $i['quantite']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <p style="text-align:right;font-size:20px;margin:18px 0 0">Total: <strong style="color:#40e0d0"><?= money($order['total']) ?></strong></p>
    </div>

    <?php $isAdminView = ($_GET['action'] ?? '') === 'admin_order_view'; ?>
    <?php if (in_array($order['statut'], ['en_attente', 'payee'], true)): ?>
    <div class="ord-card">
        <h3 style="margin-top:0">Edit Delivery Details</h3>
        <form method="POST" action="index.php?action=order_edit" id="edit-form" novalidate>
            <input type="hidden" name="csrf_token" value="<?= h($csrfToken) ?>">
            <input type="hidden" name="id" value="<?= (int)$order['id'] ?>">
            <div class="ord-field"><label for="e_adresse">Address</label>
                <textarea id="e_adresse" name="adresse" rows="2" maxlength="255"><?= h($order['adresse_livraison']) ?></textarea></div>
            <div class="ord-field"><label for="e_tel">Phone</label>
                <input id="e_tel" name="telephone" value="<?= h($order['telephone']) ?>"></div>
            <button class="ord-btn" type="submit">Enregistrer</button>
        </form>
    </div>
    <?php endif; ?>

    <?php if (!$isAdminView && $order['methode'] === 'carte' && $order['statut'] === 'en_attente' && $order['paiement_statut'] === 'en_attente'): ?>
        <form method="POST" action="index.php?action=order_pay" style="display:inline">
            <input type="hidden" name="csrf_token" value="<?= h($csrfToken) ?>">
            <input type="hidden" name="id" value="<?= (int)$order['id'] ?>">
            <button class="ord-btn" type="submit">Payer maintenant</button>
        </form>
    <?php endif; ?>
    <a class="ord-btn alt" href="<?= h($backUrl ?? 'index.php?action=orders') ?>"> |  <?= h($backLabel ?? 'My Orders') ?></a>
    <?php if (in_array($order['statut'], ['en_attente', 'payee'], true)): ?>
        <form method="POST" action="index.php?action=order_cancel" style="display:inline" data-confirm="Cancel this order?">
            <input type="hidden" name="csrf_token" value="<?= h($csrfToken) ?>">
            <input type="hidden" name="id" value="<?= (int)$order['id'] ?>">
            <button class="ord-btn danger" type="submit">Cancel Order</button>
        </form>
    <?php endif; ?>
    <?php if ($order['statut'] === 'annulee'): ?>
        <form method="POST" action="index.php?action=order_delete" style="display:inline" data-confirm="Permanently delete this order?">
            <input type="hidden" name="csrf_token" value="<?= h($csrfToken) ?>">
            <input type="hidden" name="id" value="<?= (int)$order['id'] ?>">
            <button class="ord-btn danger" type="submit">Delete</button>
        </form>
    <?php endif; ?>
</div>
<?php
$content = ob_get_clean();
$title = 'Order #' . (int)$order['id'] . ' - ProxiGo';

