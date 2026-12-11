<?php
require_once __DIR__ . '/../front/_helpers.php';
require_once __DIR__ . '/../../models/Commande.php';
ob_start();
require __DIR__ . '/../front/_orders_css.php';
$qs = fn(int $p) => 'index.php?action=admin_orders&' . http_build_query(['q' => $q, 'statut' => $statutFiltre, 'page' => $p]);
?>
<?php if (!empty($flash)): ?>
    <div class="ord-alert <?= $flash['type'] === 'success' ? 'ok' : 'err' ?>"><?= h($flash['message']) ?></div>
<?php endif; ?>

<p class="ord-tag" style="margin:0">PROXIGO ADMIN</p>
<h2 style="margin:0 0 16px">Commandes et paiements</h2>

<div style="display:flex;gap:16px;flex-wrap:wrap;margin-bottom:20px">
    <div class="ord-card" style="flex:1;min-width:160px;margin:0"><span style="color:#817e84">Commandes</span><br><strong style="font-size:24px"><?= (int)$stats['nb'] ?></strong></div>
    <div class="ord-card" style="flex:1;min-width:160px;margin:0"><span style="color:#817e84">Chiffre d'affaires</span><br><strong style="font-size:24px;color:#40e0d0"><?= money($stats['ca']) ?></strong></div>
    <div class="ord-card" style="flex:1;min-width:160px;margin:0"><span style="color:#817e84">En attente</span><br><strong style="font-size:24px;color:#937aff"><?= (int)$stats['en_attente'] ?></strong></div>
</div>

<form method="GET" action="index.php" style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:16px">
    <input type="hidden" name="action" value="admin_orders">
    <input name="q" value="<?= h($q) ?>" placeholder="N° ou client" style="padding:10px;background:#0b0c17;color:#e5e5e5;border:1px solid #292342;border-radius:8px">
    <select name="statut" style="padding:10px;background:#0b0c17;color:#e5e5e5;border:1px solid #292342;border-radius:8px">
        <option value="">Tous les statuts</option>
        <?php foreach (Commande::STATUTS as $s): ?>
            <option value="<?= h($s) ?>" <?= $statutFiltre === $s ? 'selected' : '' ?>><?= h(statutLabel($s)) ?></option>
        <?php endforeach; ?>
    </select>
    <button class="ord-btn" type="submit">Filtrer</button>
</form>

<div class="ord-card" style="overflow-x:auto">
<?php if (!$list['rows']): ?>
    <p>Aucune commande.</p>
<?php else: ?>
    <table class="ord-table">
        <thead><tr><th>N°</th><th>Client</th><th>Date</th><th>Total</th><th>Paiement</th><th>Statut</th><th>Action</th></tr></thead>
        <tbody>
        <?php foreach ($list['rows'] as $o): $next = Commande::TRANSITIONS[$o['statut']] ?? []; ?>
            <tr>
                <td><a href="index.php?action=admin_order_view&id=<?= (int)$o['id'] ?>" style="color:#937aff">#<?= (int)$o['id'] ?></a></td>
                <td><?= h($o['username']) ?></td>
                <td><?= h($o['created_at']) ?></td>
                <td><?= money($o['total']) ?></td>
                <td><?= $o['methode'] === 'carte' ? 'En ligne' : 'Livraison' ?> · <span style="color:<?= statutColor((string)$o['paiement_statut']) ?>"><?= h(statutLabel((string)$o['paiement_statut'])) ?></span></td>
                <td><span class="ord-badge" style="color:<?= statutColor($o['statut']) ?>"><?= h(statutLabel($o['statut'])) ?></span></td>
                <td>
                <?php if ($next): ?>
                    <form method="POST" action="index.php?action=admin_order_status" style="display:flex;gap:6px">
                        <input type="hidden" name="csrf_token" value="<?= h($csrfToken) ?>">
                        <input type="hidden" name="id" value="<?= (int)$o['id'] ?>">
                        <select name="statut" style="padding:6px;background:#0b0c17;color:#e5e5e5;border:1px solid #292342;border-radius:8px">
                            <?php foreach ($next as $s): ?><option value="<?= h($s) ?>"><?= h(statutLabel($s)) ?></option><?php endforeach; ?>
                        </select>
                        <button class="ord-btn alt" type="submit">OK</button>
                    </form>
                <?php else: ?>—<?php endif; ?>
                <?php if (in_array($o['statut'], ['annulee', 'livree'], true)): ?>
                    <form method="POST" action="index.php?action=order_delete" style="display:inline" onsubmit="return confirm('Supprimer cette commande ?')">
                        <input type="hidden" name="csrf_token" value="<?= h($csrfToken) ?>">
                        <input type="hidden" name="id" value="<?= (int)$o['id'] ?>">
                        <button class="ord-btn danger" style="padding:6px 12px" type="submit">Suppr.</button>
                    </form>
                <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php if ($list['pages'] > 1): ?>
    <div style="display:flex;gap:6px;margin-top:16px;flex-wrap:wrap">
        <?php for ($p = 1; $p <= $list['pages']; $p++): ?>
            <a class="ord-btn <?= $p === $list['page'] ? '' : 'alt' ?>" style="padding:6px 12px" href="<?= h($qs($p)) ?>"><?= $p ?></a>
        <?php endfor; ?>
    </div>
    <?php endif; ?>
<?php endif; ?>
</div>
<?php
$content = ob_get_clean();
$title = 'Commandes - ProxiGo';
$activePage = 'orders';
require __DIR__ . '/../layout_admin.php';
