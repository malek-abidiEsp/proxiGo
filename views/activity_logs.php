<?php
ob_start();

$totalActivities = count($activityLogs);
$actionTypes = array_unique(array_column($activityLogs, 'action'));
sort($actionTypes);

$search = trim($_GET['search'] ?? '');
$filterAction = $_GET['filter_action'] ?? 'all';

$filteredLogs = array_filter($activityLogs, function ($log) use ($search, $filterAction) {
    $matchesSearch = $search === ''
        || stripos((string) ($log['target_username'] ?? ''), $search) !== false
        || stripos((string) ($log['actor_username'] ?? ''), $search) !== false
        || stripos((string) ($log['action'] ?? ''), $search) !== false
        || stripos((string) ($log['description'] ?? ''), $search) !== false;

    $matchesAction = $filterAction === 'all'
        || $log['action'] === $filterAction;

    return $matchesSearch && $matchesAction;
});

$actionLabels = [
    'login' => 'Login',
    'logout' => 'Logout',
    'login_failed' => 'Failed Login',
    'login_blocked' => 'Blocked Login',
    'register' => 'Registration',
    'profile_updated' => 'Profile Updated',
    'password_changed' => 'Password Changed',
    'user_blocked' => 'User Blocked',
    'user_unblocked' => 'User Unblocked',
    'profile_picture_updated' => 'Picture Updated',
    'user_created' => 'User Created',
    'user_updated' => 'User Updated',
    'role_changed' => 'Role Changed',
    'password_reset_by_admin' => 'Password Reset',
    'user_deleted' => 'User Deleted'
];

$actionClass = function ($action) {
    if (in_array($action, ['login', 'register', 'user_created', 'user_unblocked'], true)) {
        return 'activity-success';
    }

    if (in_array($action, ['login_failed', 'login_blocked', 'user_blocked', 'user_deleted'], true)) {
        return 'activity-danger';
    }

    if (in_array($action, ['logout'], true)) {
        return 'activity-neutral';
    }

    return 'activity-info';
};
?>

<div class="activity-page-header">
    <div>
        <span class="activity-page-tag">PROXIGO ADMIN</span>
        <h2>User Activity Logs</h2>
        <p>Monitor and track all important account activities.</p>
    </div>

    <a href="index.php?action=admin_users" class="btn activity-back-btn">
        Back to Users
    </a>
</div>

<div class="activity-summary">
    <div class="activity-summary-card">
        <span class="activity-summary-icon">◷</span>
        <span class="activity-summary-label">Total Activities</span>
        <strong><?= $totalActivities ?></strong>
    </div>

    <div class="activity-summary-card">
        <span class="activity-summary-icon">↻</span>
        <span class="activity-summary-label">Login Activities</span>
        <strong>
            <?= count(array_filter($activityLogs, fn($log) => in_array($log['action'], ['login', 'logout'], true))) ?>
        </strong>
    </div>

    <div class="activity-summary-card">
        <span class="activity-summary-icon">!</span>
        <span class="activity-summary-label">Security Events</span>
        <strong>
            <?= count(array_filter($activityLogs, fn($log) => in_array($log['action'], ['login_failed', 'login_blocked', 'user_blocked'], true))) ?>
        </strong>
    </div>
</div>

<div class="card activity-filter-card">
    <form method="GET" action="index.php" class="activity-filter-form">
        <input type="hidden" name="action" value="activity_logs">

        <div class="activity-search">
            <label for="activity-search">Search Activities</label>
            <input
                type="text"
                id="activity-search"
                name="search"
                placeholder="Username, action or description..."
                value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>"
            >
        </div>

        <div class="activity-action-filter">
            <label for="activity-filter">Filter by Action</label>
            <select name="filter_action" id="activity-filter">
                <option value="all">All Activities</option>
                <?php foreach ($actionTypes as $type): ?>
                    <option value="<?= htmlspecialchars($type, ENT_QUOTES, 'UTF-8') ?>"
                        <?= $filterAction === $type ? 'selected' : '' ?>>
                        <?= htmlspecialchars($actionLabels[$type] ?? ucwords(str_replace('_', ' ', $type)), ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <button type="submit" class="btn activity-search-btn">Apply Filters</button>
        <a href="index.php?action=activity_logs" class="activity-reset-btn">Reset</a>
    </form>
</div>

<div class="card activity-table-card">
    <div class="activity-card-head">
        <div>
            <h2>Activity History</h2>
            <p><?= count($filteredLogs) ?> activities displayed</p>
        </div>
        <span class="activity-limit">Last 200 records</span>
    </div>

    <div class="activity-table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>User</th>
                    <th>Performed By</th>
                    <th>Action</th>
                    <th>Description</th>
                    <th>IP Address</th>
                    <th>Date</th>
                </tr>
            </thead>

            <tbody>
                <?php if (empty($filteredLogs)): ?>
                    <tr>
                        <td colspan="7" class="activity-empty">
                            No activities found.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($filteredLogs as $log): ?>
                        <tr>
                            <td>#<?= (int) $log['id'] ?></td>

                            <td class="activity-user">
                                <?= htmlspecialchars($log['target_username'] ?? 'Deleted User', ENT_QUOTES, 'UTF-8') ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($log['actor_username'] ?? 'System / Deleted User', ENT_QUOTES, 'UTF-8') ?>
                            </td>

                            <td>
                                <span class="activity-badge <?= $actionClass($log['action']) ?>">
                                    <?= htmlspecialchars($actionLabels[$log['action']] ?? ucwords(str_replace('_', ' ', $log['action'])), ENT_QUOTES, 'UTF-8') ?>
                                </span>
                            </td>

                            <td class="activity-description">
                                <?= htmlspecialchars($log['description'] ?? '-', ENT_QUOTES, 'UTF-8') ?>
                            </td>

                            <td class="activity-ip">
                                <?= htmlspecialchars($log['ip_address'] ?? '-', ENT_QUOTES, 'UTF-8') ?>
                            </td>

                            <td class="activity-date">
                                <?= htmlspecialchars($log['created_at'], ENT_QUOTES, 'UTF-8') ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<style>
.activity-page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    margin-bottom: 25px;
}

.activity-page-tag {
    color: #40e0d0;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 2px;
}

.activity-page-header h2 {
    color: #dad4de;
    font-size: 27px;
    margin: 9px 0 6px;
}

.activity-page-header p,
.activity-card-head p {
    color: #9692a5;
    font-size: 14px;
    margin: 0;
}

.activity-back-btn {
    background: rgba(64, 224, 208, 0.12) !important;
    color: #40e0d0 !important;
    border: 1px solid rgba(64, 224, 208, 0.3) !important;
    font-weight: 700;
    white-space: nowrap;
}

.activity-summary {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 25px;
}

.activity-summary-card {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    background: #0b0c17;
    border: 1px solid rgba(147, 122, 255, 0.18);
    border-radius: 12px;
    padding: 20px;
    transition: transform 0.3s ease, border-color 0.3s ease;
}

.activity-summary-card:hover {
    transform: translateY(-5px);
    border-color: #40e0d0;
}

.activity-summary-icon {
    color: #40e0d0;
    font-size: 25px;
    margin-bottom: 12px;
}

.activity-summary-label {
    color: #9692a5;
    font-size: 12px;
    margin-bottom: 10px;
}

.activity-summary-card strong {
    color: #40e0d0;
    font-size: 25px;
}

.activity-filter-card {
    padding: 20px 22px;
    margin-bottom: 25px;
}

.activity-filter-form {
    display: flex;
    align-items: flex-end;
    gap: 15px;
    flex-wrap: wrap;
}

.activity-search,
.activity-action-filter {
    display: flex;
    flex-direction: column;
    gap: 8px;
    flex: 1;
    min-width: 200px;
}

.activity-filter-form label {
    color: #9692a5;
    font-size: 13px;
    font-weight: 600;
}

.activity-filter-form input,
.activity-filter-form select {
    background: #0b0c17;
    color: #dad4de;
    border: 1px solid rgba(147, 122, 255, 0.3);
    border-radius: 8px;
    padding: 11px 13px;
    width: 100%;
    outline: none;
}

.activity-filter-form input:focus,
.activity-filter-form select:focus {
    border-color: #40e0d0;
}

.activity-search-btn {
    background: #40e0d0 !important;
    color: #03010e !important;
    border: none !important;
    font-weight: 700;
    padding: 11px 18px;
}

.activity-reset-btn {
    color: #9692a5;
    text-decoration: none;
    padding: 11px 5px;
    font-size: 13px;
}

.activity-reset-btn:hover {
    color: #40e0d0;
}

.activity-table-card {
    padding: 24px;
}

.activity-card-head {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 22px;
}

.activity-card-head h2 {
    color: #dad4de;
    font-size: 20px;
    margin: 0 0 7px;
}

.activity-limit {
    color: #40e0d0;
    background: rgba(64, 224, 208, 0.1);
    border: 1px solid rgba(64, 224, 208, 0.2);
    border-radius: 20px;
    padding: 7px 12px;
    font-size: 11px;
    white-space: nowrap;
}

.activity-table-wrapper {
    width: 100%;
    overflow-x: auto;
}

.activity-table-wrapper table {
    width: 100%;
    border-collapse: collapse;
    min-width: 1050px;
}

.activity-table-wrapper th {
    color: #9692a5;
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    text-align: left;
    padding: 15px 12px;
    border-bottom: 1px solid rgba(147, 122, 255, 0.2);
}

.activity-table-wrapper td {
    color: #c5c0d0;
    font-size: 12px;
    padding: 15px 12px;
    border-bottom: 1px solid rgba(147, 122, 255, 0.1);
    vertical-align: top;
}

.activity-table-wrapper tbody tr:hover {
    background: rgba(147, 122, 255, 0.06);
}

.activity-user {
    color: #40e0d0 !important;
    font-weight: 600;
}

.activity-badge {
    display: inline-block;
    padding: 5px 9px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

.activity-success {
    color: #40e0a0;
    background: rgba(64, 224, 160, 0.12);
}

.activity-danger {
    color: #ff7373;
    background: rgba(255, 90, 90, 0.12);
}

.activity-neutral {
    color: #aaa4bd;
    background: rgba(170, 164, 189, 0.12);
}

.activity-info {
    color: #40e0d0;
    background: rgba(64, 224, 208, 0.12);
}

.activity-description {
    min-width: 220px;
    max-width: 350px;
    overflow-wrap: anywhere;
}

.activity-ip,
.activity-date {
    white-space: nowrap;
    font-size: 11px !important;
}

.activity-empty {
    text-align: center;
    color: #9692a5 !important;
    padding: 35px !important;
}

@media (max-width: 700px) {
    .activity-page-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .activity-summary {
        grid-template-columns: 1fr;
    }

    .activity-filter-form {
        align-items: stretch;
        flex-direction: column;
    }

    .activity-search,
    .activity-action-filter {
        width: 100%;
    }

    .activity-table-card {
        padding: 16px;
    }

    .activity-card-head {
        align-items: flex-start;
        flex-direction: column;
    }
}
</style>

<?php
$content = ob_get_clean();
$title = 'Activity Logs - ProxiGo';
$activePage = 'activity_logs';
require __DIR__ . '/layout_admin.php';