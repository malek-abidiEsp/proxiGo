<?php
require_once __DIR__ . '/_helpers.php';
ob_start();
require __DIR__ . '/_orders_css.php';
?>
<div class="ord-wrap">
    <p class="ord-tag">COMMANDE #<?= (int)$order['id'] ?></p>
    <h1 style="margin:0 0 20px">Détail de la commande</h1>

    <?php if (!empty($flash)): ?>
        <div class="ord-alert <?= $flash['type'] === 'success' ? 'ok' : 'err' ?>"><?= h($flash['message']) ?></div>
    <?php endif; ?>

    <div class="ord-card">
        <p style="margin:0 0 6px">Statut : <span class="ord-badge" style="color:<?= statutColor($order['statut']) ?>"><?= h(statutLabel($order['statut'])) ?></span></p>
        <p style="margin:0 0 6px">Date : <?= h($order['created_at']) ?></p>
        <p style="margin:0 0 6px">Livraison : <?= h($order['adresse_livraison']) ?> — <?= h($order['telephone']) ?></p>
        <p style="margin:0">Paiement : <?= $order['methode'] === 'carte' ? 'En ligne (service de paiement)' : 'À la livraison' ?>
            (<?= h(statutLabel((string)$order['paiement_statut'])) ?>) — réf. <?= h($order['reference']) ?></p>
    </div>

    <div class="ord-card">
        <table class="ord-table">
            <thead><tr><th>Produit</th><th>Prix</th><th>Qté</th><th>Sous-total</th></tr></thead>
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
        <p style="text-align:right;font-size:20px;margin:18px 0 0">Total : <strong style="color:#40e0d0"><?= money($order['total']) ?></strong></p>
    </div>

    <?php $isAdminView = ($_GET['action'] ?? '') === 'admin_order_view'; ?>
    <?php if (in_array($order['statut'], ['en_attente', 'payee'], true)): ?>
    <div class="ord-card">
        <h3 style="margin-top:0">Modifier la livraison</h3>
        <form method="POST" action="index.php?action=order_edit" id="edit-form" novalidate>
            <input type="hidden" name="csrf_token" value="<?= h($csrfToken) ?>">
            <input type="hidden" name="id" value="<?= (int)$order['id'] ?>">
            <div class="ord-field"><label for="e_adresse">Adresse</label>
                <textarea id="e_adresse" name="adresse" rows="2" maxlength="255"><?= h($order['adresse_livraison']) ?></textarea></div>
            <div class="ord-field"><label for="e_tel">Téléphone</label>
                <input id="e_tel" name="telephone" value="<?= h($order['telephone']) ?>"></div>
            <button class="ord-btn" type="submit">Enregistrer</button>
        </form>
    </div>
    <script>
    document.getElementById('edit-form').addEventListener('submit', function (e) {
        var a = this.adresse.value.trim(), t = this.telephone.value.replace(/[\s.-]/g, ''), msg = '';
        if (a.length < 10) msg = "Adresse trop courte (10 caractères minimum).";
        else if (!/^(\+216)?[2459]\d{7}$/.test(t)) msg = "Numéro de téléphone tunisien invalide.";
        if (msg) { e.preventDefault(); alert(msg); }
    });
    </script>
    <?php endif; ?>

    <?php if (!$isAdminView && $order['methode'] === 'carte' && $order['statut'] === 'en_attente' && $order['paiement_statut'] === 'en_attente'): ?>
        <form method="POST" action="index.php?action=order_pay" style="display:inline">
            <input type="hidden" name="csrf_token" value="<?= h($csrfToken) ?>">
            <input type="hidden" name="id" value="<?= (int)$order['id'] ?>">
            <button class="ord-btn" type="submit">Payer maintenant</button>
        </form>
    <?php endif; ?>
    <a class="ord-btn alt" href="<?= h($backUrl ?? 'index.php?action=orders') ?>">← <?= h($backLabel ?? 'Mes commandes') ?></a>
    <?php if (in_array($order['statut'], ['en_attente', 'payee'], true)): ?>
        <form method="POST" action="index.php?action=order_cancel" style="display:inline" onsubmit="return confirm('Annuler cette commande ?')">
            <input type="hidden" name="csrf_token" value="<?= h($csrfToken) ?>">
            <input type="hidden" name="id" value="<?= (int)$order['id'] ?>">
            <button class="ord-btn danger" type="submit">Annuler la commande</button>
        </form>
    <?php endif; ?>
    <?php if ($order['statut'] === 'annulee' || ($isAdminView && $order['statut'] === 'livree')): ?>
        <form method="POST" action="index.php?action=order_delete" style="display:inline" onsubmit="return confirm('Supprimer définitivement cette commande ?')">
            <input type="hidden" name="csrf_token" value="<?= h($csrfToken) ?>">
            <input type="hidden" name="id" value="<?= (int)$order['id'] ?>">
            <button class="ord-btn danger" type="submit">Supprimer</button>
        </form>
    <?php endif; ?>
</div>
<?php
$content = ob_get_clean();
$title = 'Commande #' . (int)$order['id'] . ' - ProxiGo';
require __DIR__ . '/../layout.php';
