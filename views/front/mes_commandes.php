<?php
require_once __DIR__ . '/_helpers.php';
ob_start();
require __DIR__ . '/_orders_css.php';
?>
<div class="ord-wrap">
    <p class="ord-tag">PROXIGO</p>
    <h1 style="margin:0 0 20px">Mes commandes</h1>

    <?php if (!empty($flash)): ?>
        <div class="ord-alert <?= $flash['type'] === 'success' ? 'ok' : 'err' ?>"><?= h($flash['message']) ?></div>
    <?php endif; ?>

    <div class="ord-card">
    <?php if (!$orders): ?>
        <p>Vous n'avez encore passé aucune commande.</p>
        <a class="ord-btn" href="index.php?action=catalogue">Parcourir le catalogue</a>
    <?php else: ?>
        <table class="ord-table">
            <thead><tr><th>N°</th><th>Date</th><th>Total</th><th>Paiement</th><th>Statut</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($orders as $o): ?>
                <tr>
                    <td>#<?= (int)$o['id'] ?></td>
                    <td><?= h($o['created_at']) ?></td>
                    <td><?= money($o['total']) ?></td>
                    <td><?= $o['methode'] === 'carte' ? 'En ligne' : 'À la livraison' ?> (<?= h(statutLabel((string)$o['paiement_statut'])) ?>)</td>
                    <td><span class="ord-badge" style="color:<?= statutColor($o['statut']) ?>"><?= h(statutLabel($o['statut'])) ?></span></td>
                    <td><a class="ord-btn alt" href="index.php?action=order_view&id=<?= (int)$o['id'] ?>">Détails</a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
    </div>
</div>
<?php
$content = ob_get_clean();
$title = 'Mes commandes - ProxiGo';
require __DIR__ . '/../layout.php';
