<?php
ob_start();
function historyDate($value) {
    return $value ? date('d/m/Y H:i', strtotime($value)) : '—';
}
?>
<style>
.history-page{width:100%;padding:12px}
.history-card{background:#0b0c17;border:1px solid rgba(255,255,255,.1);border-radius:18px;padding:22px}
.history-wrap{overflow-x:auto}
.history-table{width:100%;border-collapse:collapse;color:#dad4de;min-width:850px}
.history-table th{color:#40e0d0;text-align:left;font-size:12px;padding:14px 10px;border-bottom:1px solid rgba(255,255,255,.12)}
.history-table td{padding:14px 10px;border-bottom:1px solid rgba(255,255,255,.07);font-size:13px}
.history-muted{color:#9b95aa}
.history-badge{display:inline-block;padding:6px 10px;border-radius:20px;font-size:11px;font-weight:700}
.history-delivered{color:#70d69b;background:rgba(112,214,155,.12)}
.history-cancelled{color:#ff8585;background:rgba(255,90,90,.12)}
.history-filters{display:grid;grid-template-columns:2fr 1fr 1fr 1fr;gap:12px;margin-bottom:16px}
.history-filters input,.history-filters select{width:100%;padding:11px;background:#03010e;color:#e8e3ef;border:1px solid rgba(64,224,208,.3);border-radius:8px;min-width:0}
.history-filters label{color:#9b95aa;font-size:12px}
.history-filters label input{margin-top:5px}
.history-empty[hidden]{display:none}
@media(max-width:750px){.history-filters{grid-template-columns:1fr 1fr}}
</style>
<div class="history-page">
    <div class="mb-8">
        <p class="text-sm font-semibold mb-2" style="color:#40e0d0">ADMINISTRATION</p>
        <h1 class="text-2xl font-bold text-white">Delivery History</h1>
        <p class="text-sm history-muted mt-2">Completed and cancelled delivery records.</p>
    </div>
    <div class="history-card">
        <div class="mb-5">
            <h2 class="text-lg font-bold text-white">Past deliveries</h2>
            <p class="text-sm history-muted mt-1"><?= count($history) ?> record(s)</p>
        </div>
        <div class="history-filters">
            <input type="search" id="history-search" placeholder="Search delivery, order, customer or delivery person...">
            <select id="history-status">
                <option value="">All statuses</option>
                <option value="livree">Delivered</option>
                <option value="annulee">Cancelled</option>
            </select>
            <label>From <input type="date" id="history-from"></label>
            <label>To <input type="date" id="history-to"></label>
        </div>
        <p class="text-sm history-muted mb-3" id="history-visible-count"></p>
        <div class="history-wrap">
            <table class="history-table">
                <thead>
                    <tr>
                        <th>Delivery / Order</th>
                        <th>Customer</th>
                        <th>Delivery Person</th>
                        <th>Destination</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Assigned</th>
                        <th>Started</th>
                        <th>Delivered</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (!$history): ?>
                    <tr class="history-empty"><td colspan="10" class="text-center py-8 history-muted">No delivery history found.</td></tr>
                <?php else: ?>
                    <?php foreach ($history as $item): ?>
                    <tr data-status="<?= htmlspecialchars($item['statut'], ENT_QUOTES, 'UTF-8') ?>" data-date="<?= htmlspecialchars(substr($item['date_creation'], 0, 10), ENT_QUOTES, 'UTF-8') ?>">
                        <td><strong class="text-white">#<?= (int)$item['id'] ?></strong><div class="history-muted text-xs">Order #<?= (int)$item['commande_id'] ?></div></td>
                        <td><?= htmlspecialchars($item['username'], ENT_QUOTES, 'UTF-8') ?><div class="history-muted text-xs"><?= htmlspecialchars($item['telephone'] ?? '', ENT_QUOTES, 'UTF-8') ?></div></td>
                        <td><?= htmlspecialchars($item['livreur_nom'] ?: 'Not assigned', ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($item['adresse_livraison'] ?? '—', ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= number_format((float)$item['total'], 2) ?> DT</td>
                        <td><span class="history-badge <?= $item['statut'] === 'livree' ? 'history-delivered' : 'history-cancelled' ?>"><?= $item['statut'] === 'livree' ? 'Delivered' : 'Cancelled' ?></span></td>
                        <td><?= historyDate($item['date_creation']) ?></td>
                        <td><?= historyDate($item['date_assignation']) ?></td>
                        <td><?= historyDate($item['date_depart']) ?></td>
                        <td><?= historyDate($item['date_livraison']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const search = document.getElementById('history-search');
    const status = document.getElementById('history-status');
    const from = document.getElementById('history-from');
    const to = document.getElementById('history-to');
    const count = document.getElementById('history-visible-count');
    const rows = Array.from(document.querySelectorAll('.history-table tbody tr[data-status]'));

    function filterHistory() {
        let visible = 0;
        rows.forEach(function (row) {
            const matchesSearch = row.textContent.toLowerCase().includes(search.value.trim().toLowerCase());
            const matchesStatus = !status.value || row.dataset.status === status.value;
            const matchesFrom = !from.value || row.dataset.date >= from.value;
            const matchesTo = !to.value || row.dataset.date <= to.value;
            const show = matchesSearch && matchesStatus && matchesFrom && matchesTo;
            row.hidden = !show;
            if (show) visible++;
        });
        count.textContent = visible + ' matching delivery record(s)';
    }

    [search, status, from, to].forEach(function (field) {
        field.addEventListener('input', filterHistory);
        field.addEventListener('change', filterHistory);
    });

    filterHistory();
});
</script>
<?php
$content = ob_get_clean();
$title = 'Delivery History';
$activePage = 'delivery_history';
require __DIR__ . '/../layout_admin.php';
?>
