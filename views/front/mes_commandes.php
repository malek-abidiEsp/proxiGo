<?php
require_once __DIR__ . '/_helpers.php';
ob_start();
require __DIR__ . '/_orders_css.php';
 echo '<style>.account-orders-page{font-size:14px}.account-orders-page p,.account-orders-page td,.account-orders-page th,.account-orders-page a{font-size:14px}.account-orders-page .ord-btn{font-size:14px}.account-orders-page h1{font-size:1.75rem!important}</style>';
?>
<div class="ord-wrap account-orders-page">
    <p class="ord-tag">PROXIGO</p>
    <h1 style="font-size:1.75rem;margin:0 0 20px">My Orders</h1>

    <?php if (!empty($flash)): ?>
        <div class="ord-alert <?= $flash['type'] === 'success' ? 'ok' : 'err' ?>"><?= h($flash['message']) ?></div>
    <?php endif; ?>

    <div class="ord-card">
    <?php if (!$orders): ?>
        <p>You have not placed any orders yet.</p>
        <a class="ord-btn" href="index.php?action=catalogue">Browse Catalogue</a>
    <?php else: ?>
        <table class="ord-table">
            <thead><tr><th>Order #</th><th>Date</th><th>Total</th><th>Payment</th><th>Status</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($orders as $o): ?>
                <tr>
                    <td>#<?= (int)$o['id'] ?></td>
                    <td><?= h($o['created_at']) ?></td>
                    <td><?= money($o['total']) ?></td>
                    <td><?= $o['methode'] === 'carte' ? 'Online' : 'Cash on Delivery' ?> (<?= h(statutLabelEn((string)$o['paiement_statut'])) ?>)</td>
                    <td><span class="ord-badge" style="color:<?= statutColor($o['statut']) ?>"><?= h(statutLabelEn($o['statut'])) ?></span></td>
                    <td><a class="ord-btn alt" href="index.php?action=order_view&id=<?= (int)$o['id'] ?>">Details</a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
    </div>
</div>
<?php
$content = ob_get_clean();
$title = 'My Orders - ProxiGo';
require __DIR__ . '/../layout.php';
