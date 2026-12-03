<?php

ob_start();

// Search and filter
$search = is_string($_GET['search'] ?? null)
    ? trim($_GET['search'])
    : '';

$statusFilter = $_GET['status'] ?? 'all';

// Contract statuses
$statusLabels = [
    'active' => 'Active',
    'expired' => 'Expired',
    'expiring_soon' => 'Expiring soon',
    'renewed' => 'Renewed',
    'upcoming' => 'Upcoming'
];

if (!in_array(
    $statusFilter,
    array_merge(['all'], array_keys($statusLabels)),
    true
)) {
    $statusFilter = 'all';
}

// Statistics
$stats = [
    'active' => 0,
    'expired' => 0,
    'expiring_soon' => 0,
    'renewed' => 0,
    'upcoming' => 0
];

foreach ($allContracts as $contract) {

    $status = $contract['display_status'];

    if (isset($stats[$status])) {
        $stats[$status]++;
    }
}

// Filter contracts
$filteredContracts = array_filter(
    $allContracts,
    function ($contract) use ($search, $statusFilter) {

        $matchesSearch = $search === ''
            || stripos($contract['title'], $search) !== false
            || stripos($contract['partner_name'], $search) !== false;

        $matchesStatus = $statusFilter === 'all'
            || $contract['display_status'] === $statusFilter;

        return $matchesSearch && $matchesStatus;
    }
);

// Escape HTML
$escape = static function ($value): string {
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
};

?>

<style>

/* Page heading */

.contracts-heading {
    margin-bottom: 25px;
}

.contracts-heading h2 {
    font-size: 24px;
    margin: 0 0 8px;
    color: #111827;
}

.contracts-heading p {
    color: #6b7280;
    font-size: 14px;
    margin: 0;
}

/* Statistics */

.contract-stats {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 20px;
    margin-bottom: 28px;
}

.contract-stat {
    position: relative;
    padding-right: 75px;
    min-height: 105px;
}

.contract-stat .stat-icon {
    position: absolute;
    right: 18px;
    top: 20px;
    width: 45px;
    height: 45px;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 12px;
    background: #e0e7ff;
    font-size: 22px;
    color: #4f46e5;
}

.contract-stat .icon-green {
    background: #dcfce7;
    color: #16a34a;
}

.contract-stat .icon-orange {
    background: #fef3c7;
    color: #d97706;
}

.contract-stat .icon-red {
    background: #fee2e2;
    color: #dc2626;
}

.contract-stat .icon-blue {
    background: #dbeafe;
    color: #1d4ed8;
}

.stat-card .value.orange {
    color: #d97706;
}

/* Search and filters */

.contract-filters {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    margin: 20px 0;
    padding: 16px;
    background: #f9fafb;
    border: 1px solid #e5e7eb;
    border-radius: 10px;
}

.contract-filters input,
.contract-filters select {
    padding: 10px 12px;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    background: #fff;
    color: #111827;
    font-size: 14px;
}

.contract-filters input {
    flex: 1;
    min-width: 180px;
}

.contract-filters input:focus,
.contract-filters select:focus {
    outline: none;
    border-color: #6366f1;
    box-shadow: 0 0 0 3px rgba(99,102,241,0.1);
}

.contract-results {
    font-size: 13px;
    color: #6b7280;
    margin: 12px 0;
}

/* Table */

.contracts-table tbody tr:hover {
    background: #f9fafb;
}

.contract-name {
    display: flex;
    align-items: center;
    gap: 10px;
    font-weight: 600;
}

.contract-avatar {
    display: flex;
    justify-content: center;
    align-items: center;
    width: 36px;
    height: 36px;
    flex-shrink: 0;
    border-radius: 10px;
    background: #e0e7ff;
    color: #4f46e5;
    font-size: 18px;
}

/* Status badges */

.badge-expiring_soon {
    background: #fef3c7;
    color: #b45309;
}

.badge-upcoming {
    background: #dbeafe;
    color: #1d4ed8;
}

.days-warning {
    color: #d97706;
    font-weight: 600;
}

.days-expired {
    color: #dc2626;
    font-weight: 600;
}

.contract-empty {
    text-align: center;
    padding: 40px;
    color: #6b7280;
}

.contract-empty .empty-icon {
    font-size: 36px;
    margin-bottom: 12px;
}

/* Responsive design */

@media (max-width: 1100px) {

    .contract-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

}

@media (max-width: 768px) {

    .contract-stats {
        grid-template-columns: 1fr;
    }

    .contract-filters {
        flex-direction: column;
        align-items: stretch;
    }

    .contract-filters input,
    .contract-filters select {
        width: 100%;
        min-width: 0;
    }

}

</style>

<!-- PAGE TITLE -->

<div class="contracts-heading">
    <h2>Contract management</h2>
    <p>Manage, monitor and renew your partnership contracts.</p>
</div>

<!-- FLASH MESSAGE -->

<?php if (!empty($flash)): ?>

    <div class="alert <?= $flash['type'] === 'success'
        ? 'alert-success'
        : 'alert-error' ?>">

        <?= $escape($flash['message']) ?>

    </div>

<?php endif; ?>

<!-- STATISTICS -->

<div class="contract-stats">

    <div class="stat-card contract-stat">

        <div class="stat-icon">&#128196;</div>

        <div class="label">Total contracts</div>

        <div class="value accent">
            <?= count($allContracts) ?>
        </div>

    </div>

    <div class="stat-card contract-stat">

        <div class="stat-icon icon-green">&#10003;</div>

        <div class="label">Active contracts</div>

        <div class="value green">
            <?= $stats['active'] ?>
        </div>

    </div>

    <div class="stat-card contract-stat">

        <div class="stat-icon icon-orange">&#9203;</div>

        <div class="label">Expiring soon</div>

        <div class="value orange">
            <?= $stats['expiring_soon'] ?>
        </div>

    </div>

    <div class="stat-card contract-stat">

        <div class="stat-icon icon-red">&#10005;</div>

        <div class="label">Expired contracts</div>

        <div class="value red">
            <?= $stats['expired'] ?>
        </div>

    </div>

    <div class="stat-card contract-stat">

        <div class="stat-icon">&#8635;</div>

        <div class="label">Renewed contracts</div>

        <div class="value accent">
            <?= $stats['renewed'] ?>
        </div>

    </div>

    <div class="stat-card contract-stat">

        <div class="stat-icon icon-blue">&#128197;</div>

        <div class="label">Upcoming contracts</div>

        <div class="value accent">
            <?= $stats['upcoming'] ?>
        </div>

    </div>

</div>

<!-- CONTRACT LIST -->

<div class="card">

    <div class="card-head">

        <h2>
            Contracts (<?= count($allContracts) ?>)
        </h2>

        <a href="index.php?action=admin_contract_create"
           class="btn">
            + Add contract
        </a>

    </div>

    <!-- SEARCH AND FILTER -->

    <form method="GET"
          action="index.php"
          class="contract-filters">

        <input type="hidden"
               name="action"
               value="admin_contracts">

        <input type="text"
               name="search"
               aria-label="Search contracts"
               placeholder="Search contracts or partners..."
               value="<?= $escape($search) ?>">

        <select name="status"
                aria-label="Filter by status">

            <option value="all"
                <?= $statusFilter === 'all'
                    ? 'selected'
                    : '' ?>>
                All statuses
            </option>

            <?php foreach ($statusLabels as $key => $label): ?>

                <option value="<?= $escape($key) ?>"
                    <?= $statusFilter === $key
                        ? 'selected'
                        : '' ?>>

                    <?= $escape($label) ?>

                </option>

            <?php endforeach; ?>

        </select>

        <button type="submit" class="btn">
            Search
        </button>

        <a href="index.php?action=admin_contracts"
           class="btn btn-outline">
            Reset
        </a>

    </form>

    <p class="contract-results">

        Showing <?= count($filteredContracts) ?>
        of <?= count($allContracts) ?> contract(s)

    </p>

    <!-- TABLE -->

    <table class="contracts-table">

        <thead>

            <tr>
                <th>ID</th>
                <th>Partner</th>
                <th>Contract title</th>
                <th>Start date</th>
                <th>End date</th>
                <th>Status</th>
                <th>Days remaining</th>
                <th>Renewal date</th>
                <th>Actions</th>
            </tr>

        </thead>

        <tbody>

        <?php if (empty($filteredContracts)): ?>

            <tr>

                <td colspan="9" class="contract-empty">

                    <div class="empty-icon">&#128196;</div>

                    <strong>No contracts found</strong>

                    <p>
                        Add a contract or change your search filters.
                    </p>

                </td>

            </tr>

        <?php else: ?>

            <?php foreach ($filteredContracts as $contract): ?>

                <?php

                $status = $contract['display_status'];
                $days = (int) $contract['days_remaining'];
                $id = (int) $contract['id'];

                ?>

                <tr>

                    <td>
                        #<?= $id ?>
                    </td>

                    <td>
                        <?= $escape($contract['partner_name']) ?>
                    </td>

                    <td>

                        <div class="contract-name">

                            <div class="contract-avatar">
                                &#128196;
                            </div>

                            <?= $escape($contract['title']) ?>

                        </div>

                    </td>

                    <td>
                        <?= $escape($contract['start_date']) ?>
                    </td>

                    <td>
                        <?= $escape($contract['end_date']) ?>
                    </td>

                    <!-- STATUS -->

                    <td>

                        <span class="badge badge-<?= $escape($status) ?>">

                            <?= $escape(
                                $statusLabels[$status] ?? $status
                            ) ?>

                        </span>

                    </td>

                    <!-- DAYS REMAINING -->

                    <td>

                        <?php if ($days < 0): ?>

                            <span class="days-expired">

                                Expired <?= abs($days) ?> day(s) ago

                            </span>

                        <?php elseif ($days <= 30): ?>

                            <span class="days-warning">

                                <?= $days ?> day(s)

                            </span>

                        <?php else: ?>

                            <?= $days ?> day(s)

                        <?php endif; ?>

                    </td>

                    <!-- RENEWAL DATE -->

                    <td>

                        <?= !empty($contract['renewal_date'])
                            ? $escape($contract['renewal_date'])
                            : '-' ?>

                    </td>

                    <!-- ACTIONS -->

                    <td class="actions">

                        <a class="btn btn-sm btn-outline"
                           href="index.php?action=admin_contract_edit&id=<?= $id ?>">
                            Edit
                        </a>

                        <a class="btn btn-sm btn-success"
                           href="index.php?action=admin_contract_renew&id=<?= $id ?>">
                            Renew
                        </a>

                        <form method="POST"
                              action="index.php?action=admin_contract_delete"
                              class="inline"
                              data-confirm="Delete this contract permanently?">

                            <input type="hidden"
                                   name="csrf_token"
                                   value="<?= $escape($csrfToken) ?>">

                            <input type="hidden"
                                   name="id"
                                   value="<?= $id ?>">

                            <button type="submit"
                                    class="btn btn-sm btn-danger">
                                Delete
                            </button>

                        </form>

                    </td>

                </tr>

            <?php endforeach; ?>

        <?php endif; ?>

        </tbody>

    </table>

</div>

<script src="assets/confirm.js"></script>

<?php

$content = ob_get_clean();

$title = 'Contracts';

$activePage = 'contracts';

require __DIR__ . '/layout_admin.php';