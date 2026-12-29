<?php
$labels = [
    'en_attente' => 'Pending',
    'assignee' => 'Assigned',
    'en_cours' => 'In progress',
    'livree' => 'Delivered',
    'annulee' => 'Cancelled'
];

$csrfToken = $authController->getCsrfToken();
ob_start();
?>

<style>
    .delivery-page {
        width: 100%;
        max-width: none;
        margin: auto;
        padding: 12px;
    }

    .delivery-card {
        background: #0b0c17;
        border: 1px solid rgba(255,255,255,.10);
        border-radius: 18px;
        padding: 22px;
    }

    .delivery-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(145px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }

    .delivery-stat {
        background: #0b0c17;
        border: 1px solid rgba(255,255,255,.09);
        border-radius: 15px;
        padding: 18px;
    }

    .delivery-stat span {
        display: block;
        color: #9b95aa;
        font-size: 12px;
        margin-bottom: 10px;
    }

    .delivery-stat strong {
        color: #40e0d0;
        font-size: 25px;
    }
    .delivery-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .delivery-table {
        width: 100%;
        table-layout: fixed;
        border-collapse: collapse;
        color: #dad4de;
    }

    .delivery-table th {
        color: #40e0d0;
        font-size: 12px;
        text-align: left;
        padding: 14px 10px;
        border-bottom: 1px solid rgba(255,255,255,.12);
        vertical-align: bottom;
        overflow-wrap: break-word;
    }

    .delivery-table td {
        padding: 14px 10px;
        border-bottom: 1px solid rgba(255,255,255,.07);
        font-size: 13px;
        vertical-align: middle;
        overflow-wrap: anywhere;
    }

    .delivery-table tr:hover {
        background: rgba(255,255,255,.025);
    }

    .delivery-badge {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: normal;
    }

    .delivery-pending {
        color: #f5c66a;
        background: rgba(245,198,106,.12);
    }

    .delivery-assigned {
        color: #937aff;
        background: rgba(147,122,255,.13);
    }

    .delivery-progress {
        color: #40e0d0;
        background: rgba(64,224,208,.12);
    }

    .delivery-done {
        color: #70d69b;
        background: rgba(112,214,155,.12);
    }

    .delivery-cancelled {
        color: #ff8585;
        background: rgba(255,90,90,.12);
    }

    .delivery-muted {
        color: #9b95aa;
    }

    .delivery-assignment-form {
        display: flex;
        flex-direction: column;
        gap: 8px;
        min-width: 0;
        width: 100%;
    }

    .delivery-assignment-form select {
        width: 100%;
        padding: 9px;
        color: #e8e3ef;
        background: #03010e;
        border: 1px solid rgba(64,224,208,.35);
        border-radius: 8px;
        font-size: 12px;
    }

    .delivery-assignment-form button {
        padding: 8px 12px;
        color: #03010e;
        background: #40e0d0;
        border: 0;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
    }

    .delivery-flash {
        margin-bottom: 18px;
        padding: 12px 15px;
        border-radius: 10px;
        font-size: 13px;
    }

    .delivery-flash-success {
        color: #70d69b;
        background: rgba(112,214,155,.12);
        border: 1px solid rgba(112,214,155,.25);
    }

    .delivery-flash-error {
        color: #ff8585;
        background: rgba(255,90,90,.12);
        border: 1px solid rgba(255,90,90,.25);
    }

    @media (max-width: 600px) {
        .delivery-page {
            padding: 12px;
        }

        .delivery-card {
            padding: 14px;
        }
    }
</style>

<div class="delivery-page">
    <?php if (!empty($assignmentFlash)): ?>
        <div class="delivery-flash delivery-flash-<?= $assignmentFlash['type'] === 'success' ? 'success' : 'error' ?>">
            <?= htmlspecialchars($assignmentFlash['message'], ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>
    <div class="mb-8">
        <p class="text-sm text-[#40e0d0] font-semibold mb-2">ADMINISTRATION</p>
        <h1 class="text-2xl font-bold text-white">Delivery Tracking</h1>
        <p class="text-sm text-[#9b95aa] mt-2">
            Monitor orders, delivery status and assigned delivery persons.
        </p>
    </div>

    <div class="delivery-stats">
        <div class="delivery-stat">
            <span>Total deliveries</span>
            <strong><?= (int) ($stats['total'] ?? 0) ?></strong>
        </div>
        <div class="delivery-stat">
            <span>Pending</span>
            <strong><?= (int) ($stats['en_attente'] ?? 0) ?></strong>
        </div>
        <div class="delivery-stat">
            <span>Assigned</span>
            <strong><?= (int) ($stats['assignee'] ?? 0) ?></strong>
        </div>
        <div class="delivery-stat">
            <span>In progress</span>
            <strong><?= (int) ($stats['en_cours'] ?? 0) ?></strong>
        </div>
        <div class="delivery-stat">
            <span>Delivered</span>
            <strong><?= (int) ($stats['livree'] ?? 0) ?></strong>
        </div>
        <div class="delivery-stat">
            <span>Cancelled</span>
            <strong><?= (int) ($stats['annulee'] ?? 0) ?></strong>
        </div>
    </div>

    <div class="delivery-card">
        <div class="flex flex-wrap justify-between items-center gap-3 mb-5">
            <div>
                <h2 class="text-lg font-bold text-white">All deliveries</h2>
                <p class="text-sm text-[#9b95aa] mt-1">
                    <?= count($livraisons) ?> delivery record(s)
                </p>
            </div>
        </div>

        <div class="delivery-table-wrap">
                        <table class="delivery-table">
                <colgroup>
                    <col style="width:12%">
                    <col style="width:16%">
                    <col style="width:20%">
                    <col style="width:15%">
                    <col style="width:15%">
                    <col style="width:22%">
                </colgroup>
                <thead>
                    <tr>
                        <th>Delivery / Order</th>
                        <th>Customer / Phone</th>
                        <th>Destination / Pickup</th>
                        <th>Delivery Person</th>
                        <th>Amount / Status</th>
                        <th>Created / Assignment</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($livraisons)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-8 delivery-muted">
                                No deliveries found.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($livraisons as $livraison): ?>
                            <?php
                            $status = $livraison['statut'];
                            $statusClass = [
                                'en_attente' => 'delivery-pending',
                                'assignee' => 'delivery-assigned',
                                'en_cours' => 'delivery-progress',
                                'livree' => 'delivery-done',
                                'annulee' => 'delivery-cancelled'
                            ][$status] ?? 'delivery-pending';
                            ?>
                            <tr>
                                <td>
                                    <strong class="text-white">Delivery #<?= (int) $livraison['id'] ?></strong>
                                    <div class="text-xs delivery-muted mt-1">
                                        Order #<?= (int) $livraison['commande_id'] ?> · <?= htmlspecialchars($livraison['commande_statut'], ENT_QUOTES, 'UTF-8') ?>
                                    </div>
                                </td>
                                <td>
                                    <strong class="text-white"><?= htmlspecialchars($livraison['username'], ENT_QUOTES, 'UTF-8') ?></strong>
                                    <div class="text-xs delivery-muted mt-1">
                                        <?= htmlspecialchars($livraison['telephone'], ENT_QUOTES, 'UTF-8') ?>
                                    </div>
                                </td>
                                <td>
                                    <?php if (!empty($livraison['point_nom'])): ?>
                                        <?= htmlspecialchars($livraison['point_nom'], ENT_QUOTES, 'UTF-8') ?>
                                        <div class="text-xs delivery-muted mt-1">Pickup point</div>
                                    <?php else: ?>
                                        <?= htmlspecialchars($livraison['adresse_livraison'], ENT_QUOTES, 'UTF-8') ?>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($livraison['livreur_nom'])): ?>
                                        <strong class="text-white"><?= htmlspecialchars($livraison['livreur_nom'], ENT_QUOTES, 'UTF-8') ?></strong>
                                        <div class="text-xs delivery-muted mt-1">
                                            <?= htmlspecialchars($livraison['livreur_telephone'], ENT_QUOTES, 'UTF-8') ?>
                                        </div>
                                    <?php else: ?>
                                        <span class="delivery-muted">Not assigned</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <strong class="text-white"><?= number_format((float) $livraison['total'], 2) ?> DT</strong>
                                    <div class="mt-2">
                                        <span class="delivery-badge <?= $statusClass ?>">
                                            <?= htmlspecialchars($labels[$status] ?? $status, ENT_QUOTES, 'UTF-8') ?>
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <div class="text-xs delivery-muted mb-2">
                                        <?= htmlspecialchars($livraison['date_creation'], ENT_QUOTES, 'UTF-8') ?>
                                    </div>
                                    <?php if (in_array($status, ['en_attente'], true)): ?>
                                        <?php if (!empty($livreursDisponibles)): ?>
                                            <form method="POST" class="delivery-assignment-form" onsubmit="return confirm('Confirm this delivery person assignment?');">
                                                <input type="hidden" name="action" value="assign_livreur">
                                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                                <input type="hidden" name="livraison_id" value="<?= (int) $livraison['id'] ?>">
                                                <select name="livreur_id" required>
                                                    <option value="">Select delivery person</option>
                                                    <?php foreach ($livreursDisponibles as $livreurOption): ?>
                                                        <?php
                                                        $destination = $livraison['point_nom'] ?: $livraison['adresse_livraison'];
                                                        $zoneMatch = !empty($livreurOption['zone'])
                                                            && !empty($destination)
                                                            && stripos($destination, $livreurOption['zone']) !== false;
                                                        ?>
                                                        <option value="<?= (int) $livreurOption['id'] ?>">
                                                            <?= htmlspecialchars($livreurOption['nom'], ENT_QUOTES, 'UTF-8') ?>
                                                            &mdash; <?= htmlspecialchars($livreurOption['zone'] ?: 'No zone', ENT_QUOTES, 'UTF-8') ?>
                                                            (<?= $zoneMatch ? 'Zone match' : 'Zone not confirmed' ?>)
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <button type="submit">Assign</button>
                                            </form>
                                        <?php else: ?>
                                            <span class="delivery-muted">No available delivery person</span>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="delivery-muted">Assignment closed</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
$title = 'Delivery Tracking';
$activePage = 'livraisons';
require __DIR__ . '/../layout_admin.php';
?>





