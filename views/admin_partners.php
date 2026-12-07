<?php

ob_start();

// Search and filter
$search = trim((string) ($_GET['search'] ?? ''));
$statusFilter = $_GET['status'] ?? 'all';

if (!in_array($statusFilter, ['all', 'active', 'inactive'], true)) {
    $statusFilter = 'all';
}

// Statistics
$totalPartners = count($allPartners);
$activePartners = 0;
$inactivePartners = 0;

foreach ($allPartners as $partner) {
    if ($partner->getStatus() === 'active') {
        $activePartners++;
    } else {
        $inactivePartners++;
    }
}

// Filter partners
$filteredPartners = array_filter(
    $allPartners,
    function ($partner) use ($search, $statusFilter) {

        $matchesSearch = $search === ''
            || stripos($partner->getName(), $search) !== false
            || stripos($partner->getEmail(), $search) !== false
            || stripos($partner->getPhone(), $search) !== false
            || stripos($partner->getAddress(), $search) !== false;

        $matchesStatus = $statusFilter === 'all'
            || $partner->getStatus() === $statusFilter;

        return $matchesSearch && $matchesStatus;
    }
);

?>

<style>

.partners-heading {
    margin-bottom: 25px;
}

.partners-heading h2 {
    font-size: 24px;
    margin: 0 0 8px;
    color: #e5e5e5;
}

.partners-heading p {
    color: #a5a0b5;
    font-size: 14px;
    margin: 0;
}

/* Statistics */

.partner-stat {
    position: relative;
    overflow: hidden;
}

.partner-stat .stat-icon {
    position: absolute;
    right: 20px;
    top: 20px;
    font-size: 24px;
    background: #252044;
    padding: 10px;
    border-radius: 12px;
}

.partner-stat.active-stat .stat-icon {
    background: #153322;
}

.partner-stat.inactive-stat .stat-icon {
    background: #351818;
}

/* Search and filters */

.partner-filters {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    margin: 20px 0;
    padding: 16px;
    background: #11121f;
    border: 1px solid #29283a;
    border-radius: 10px;
}

.partner-filters input,
.partner-filters select {
    padding: 10px 12px;
    border: 1px solid #29283a;
    border-radius: 8px;
    background: #040404;
    font-size: 14px;
    color: #e5e5e5;
}

.partner-filters input {
    flex: 1;
    min-width: 180px;
}

.partner-filters input:focus,
.partner-filters select:focus {
    outline: none;
    border-color: #937aff;
    box-shadow: 0 0 0 3px rgba(147,122,255,0.15);
}

/* Partner table */

.partners-table tbody tr:hover {
    background: #11121f;
}

.partner-name {
    display: flex;
    align-items: center;
    gap: 10px;
    font-weight: 600;
}

.partner-avatar {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    flex-shrink: 0;
    border-radius: 10px;
    background: #252044;
    color: #b5a3ff;
    font-weight: 700;
    font-size: 16px;
}

.partner-status-active {
    background: #153322;
    color: #79d99b;
}

.partner-status-inactive {
    background: #351818;
    color: #ff7777;
}

.partner-empty {
    text-align: center;
    padding: 40px;
    color: #a5a0b5;
}

.partner-empty .empty-icon {
    font-size: 36px;
    margin-bottom: 12px;
}

.partner-results {
    font-size: 13px;
    color: #a5a0b5;
    margin: 12px 0;
}

@media (max-width: 768px) {

    .partner-filters {
        flex-direction: column;
        align-items: stretch;
    }

    .partner-filters input,
    .partner-filters select {
        width: 100%;
        min-width: 0;
    }

}


/* ProxiGo dark theme: page-specific overrides */
.partners-heading h2 { color: #e5e5e5; }
.partner-stat .label { color: #a5a0b5; padding-right: 48px; }
.partner-stat .stat-icon { color: #40e0d0; background: rgba(64,224,208,.10); }
.partner-stat.active-stat .stat-icon { color: #79d99b; background: #153322; }
.partner-stat.inactive-stat .stat-icon { color: #ff7777; background: #351818; }
.partner-filters { background: #11121f; }
.partner-filters input, .partner-filters select { color-scheme: dark; color: #e5e5e5; }
.partner-filters input::placeholder { color: #a5a0b5; }
.partner-filters select option { background: #11121f; color: #e5e5e5; }
.partner-filters .btn-outline, .partners-table .btn-outline { background: transparent; color: #40e0d0; border: 1px solid #40e0d0; }
.partner-filters .btn-outline:hover, .partners-table .btn-outline:hover { background: rgba(64,224,208,.10); color: #40e0d0; }
.partner-filters .btn:not(.btn-outline), .card-head .btn { background: #40e0d0; border-color: #40e0d0; color: #03010e; }
.partner-filters .btn:not(.btn-outline):hover, .card-head .btn:hover { background: #70efe2; }
.partners-table .partner-status-active { background: #153322; color: #79d99b; }
.partners-table .partner-status-inactive { background: #351818; color: #ff7777; }
.partners-table th { color: #a5a0b5; }
.partners-table .partner-name { color: #e5e5e5; }
</style>

<!-- PAGE TITLE -->

<div class="partners-heading">
    <h2>Partner management</h2>
    <p>Manage and monitor your business partnerships.</p>
</div>

<!-- FLASH MESSAGE -->

<?php if (!empty($flash)): ?>

    <div class="alert <?= $flash['type'] === 'success'
        ? 'alert-success'
        : 'alert-error' ?>">

        <?= htmlspecialchars(
            $flash['message'],
            ENT_QUOTES,
            'UTF-8'
        ) ?>

    </div>

<?php endif; ?>

<!-- STATISTICS -->

<div class="stats-grid">

    <div class="stat-card partner-stat">

        <div class="stat-icon">&#129309;</div>

        <div class="label">Total partners</div>

        <div class="value accent">
            <?= $totalPartners ?>
        </div>

    </div>

    <div class="stat-card partner-stat active-stat">

        <div class="stat-icon">&#10003;</div>

        <div class="label">Active partners</div>

        <div class="value green">
            <?= $activePartners ?>
        </div>

    </div>

    <div class="stat-card partner-stat inactive-stat">

        <div class="stat-icon">&#10005;</div>

        <div class="label">Inactive partners</div>

        <div class="value red">
            <?= $inactivePartners ?>
        </div>

    </div>

</div>

<!-- PARTNERS LIST -->

<div class="card">

    <div class="card-head">

        <h2>Partners (<?= $totalPartners ?>)</h2>

        <a href="index.php?action=admin_partner_create"
           class="btn">
            + Add partner
        </a>

    </div>

    <!-- SEARCH AND FILTER -->

    <form method="GET"
          action="index.php"
          class="partner-filters">

        <input type="hidden"
               name="action"
               value="admin_partners">

        <input type="text"
               name="search"
               aria-label="Search partners"
               placeholder="Search partners..."
               value="<?= htmlspecialchars(
                   $search,
                   ENT_QUOTES,
                   'UTF-8'
               ) ?>">

        <select name="status" aria-label="Filter by status">

            <option value="all"
                <?= $statusFilter === 'all' ? 'selected' : '' ?>>
                All statuses
            </option>

            <option value="active"
                <?= $statusFilter === 'active' ? 'selected' : '' ?>>
                Active
            </option>

            <option value="inactive"
                <?= $statusFilter === 'inactive' ? 'selected' : '' ?>>
                Inactive
            </option>

        </select>

        <button type="submit" class="btn">
            Search
        </button>

        <a href="index.php?action=admin_partners"
           class="btn btn-outline">
            Reset
        </a>

    </form>

    <p class="partner-results">
        Showing <?= count($filteredPartners) ?>
        of <?= $totalPartners ?> partner(s)
    </p>

    <!-- TABLE -->

    <table class="partners-table">

        <thead>

            <tr>
                <th>ID</th>
                <th>Partner name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Status</th>
                <th>Created at</th>
                <th>Actions</th>
            </tr>

        </thead>

        <tbody>

        <?php if (empty($filteredPartners)): ?>

            <tr>

                <td colspan="8" class="partner-empty">

                    <div class="empty-icon">&#129309;</div>

                    <strong>No partners found</strong>

                    <p>Add a partner or change your search filters.</p>

                </td>

            </tr>

        <?php else: ?>

            <?php foreach ($filteredPartners as $partner): ?>

                <tr>

                    <td>
                        #<?= $partner->getId() ?>
                    </td>

                    <!-- PARTNER NAME -->

                    <td>

                        <div class="partner-name">

                            <div class="partner-avatar">

                                <?= htmlspecialchars(
                                    mb_strtoupper(
                                        mb_substr(
                                            $partner->getName(),
                                            0,
                                            1,
                                            'UTF-8'
                                        ),
                                        'UTF-8'
                                    ),
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>

                            </div>

                            <?= htmlspecialchars(
                                $partner->getName(),
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>

                        </div>

                    </td>

                    <td>
                        <?= htmlspecialchars(
                            $partner->getEmail(),
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars(
                            $partner->getPhone(),
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars(
                            $partner->getAddress(),
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </td>

                    <!-- STATUS -->

                    <td>

                        <span class="badge <?= $partner->getStatus() === 'active'
                            ? 'partner-status-active'
                            : 'partner-status-inactive' ?>">

                            <?= $partner->getStatus() === 'active'
                                ? 'Active'
                                : 'Inactive' ?>

                        </span>

                    </td>

                    <td>
                        <?= htmlspecialchars(
                            $partner->getCreatedAt(),
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </td>

                    <!-- ACTIONS -->

                    <td class="actions">

                        <a class="btn btn-sm btn-outline"
                           href="index.php?action=admin_partner_edit&id=<?= $partner->getId() ?>">
                            Edit
                        </a>

                        <form method="POST"
                              action="index.php?action=admin_partner_delete"
                              class="inline"
                              data-confirm="Delete this partner and all associated contracts permanently?">

                            <input type="hidden"
                                   name="csrf_token"
                                   value="<?= htmlspecialchars(
                                       $csrfToken,
                                       ENT_QUOTES,
                                       'UTF-8'
                                   ) ?>">

                            <input type="hidden"
                                   name="id"
                                   value="<?= $partner->getId() ?>">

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

$title = 'Partners';

$activePage = 'partners';

require __DIR__ . '/layout_admin.php';
