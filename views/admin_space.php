
<?php
ob_start();

$roleTotal = max(1, $totalAdmins + $totalRegular);
$activeTotal = max(1, $totalActive + $totalBlocked);

$adminPercentage = round(($totalAdmins / $roleTotal) * 100);
$regularPercentage = round(($totalRegular / $roleTotal) * 100);

$activePercentage = round(($totalActive / $activeTotal) * 100);
$blockedPercentage = round(($totalBlocked / $activeTotal) * 100);
?>
<div class="stats-grid">
    <div class="stat-card">
        <div class="label">Total accounts</div>
        <div class="value"><?= $totalUsers ?></div>
    </div>
    <div class="stat-card">
        <div class="label">Regular users</div>
        <div class="value accent"><?= $totalRegular ?></div>
    </div>
    <div class="stat-card">
        <div class="label">Administrators</div>
        <div class="value red"><?= $totalAdmins ?></div>
    </div>

    <div class="stat-card">
        <div class="label">Active Accounts</div>
        <div class="value"><?= $totalActive ?></div>
        <div class="stat-description">Accounts allowed to log in</div>
    </div>

    <div class="stat-card">
        <div class="label">Blocked Accounts</div>
        <div class="value red"><?= $totalBlocked ?></div>
        <div class="stat-description">Accounts currently blocked</div>
    </div>
</div>

<div class="analytics-section">
    <div class="analytics-heading">
        <div>
            <span class="dashboard-tag">PLATFORM INSIGHTS</span>
            <h2>User Analytics</h2>
            <p>Statistics and account activity overview</p>
        </div>
    </div>

    <div class="analytics-grid">
        <div class="analytics-card growth-card">
            <div class="analytics-card-heading">
                <div>
                    <h3>User Growth</h3>
                    <p>New registrations over the last 6 months</p>
                </div>
                <span class="analytics-icon">&#128200;</span>
            </div>

            <div class="growth-chart">
                <?php foreach ($userGrowth as $month): ?>
                    <?php
                    $barHeight = $maxMonthlyUsers > 0
                        ? max(5, ($month['total'] / $maxMonthlyUsers) * 100)
                        : 5;
                    ?>
                    <div class="growth-column">
                        <span class="growth-number"><?= $month['total'] ?></span>
                        <div class="growth-bar-wrapper">
                            <div class="growth-bar" style="height: <?= $barHeight ?>%;"></div>
                        </div>
                        <span class="growth-label"><?= htmlspecialchars($month['label'], ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="analytics-card">
            <div class="analytics-card-heading">
                <div>
                    <h3>Role Distribution</h3>
                    <p>Accounts grouped by role</p>
                </div>
                <span class="analytics-icon">&#128101;</span>
            </div>

            <div class="distribution-total">
                <?= $totalUsers ?>
                <span>Total accounts</span>
            </div>

            <div class="distribution-item">
                <div class="distribution-label">
                    <span><i class="legend-dot regular-dot"></i>Regular Users</span>
                    <strong><?= $totalRegular ?></strong>
                </div>
                <div class="progress-track">
                    <div class="progress-fill regular-fill" style="width: <?= $regularPercentage ?>%;"></div>
                </div>
            </div>

            <div class="distribution-item">
                <div class="distribution-label">
                    <span><i class="legend-dot admin-dot"></i>Administrators</span>
                    <strong><?= $totalAdmins ?></strong>
                </div>
                <div class="progress-track">
                    <div class="progress-fill admin-fill" style="width: <?= $adminPercentage ?>%;"></div>
                </div>
            </div>
        </div>

        <div class="analytics-card">
            <div class="analytics-card-heading">
                <div>
                    <h3>Account Status</h3>
                    <p>Current account availability</p>
                </div>
                <span class="analytics-icon">&#128274;</span>
            </div>

            <div class="distribution-total">
                <?= $totalActive + $totalBlocked ?>
                <span>Accounts monitored</span>
            </div>

            <div class="distribution-item">
                <div class="distribution-label">
                    <span><i class="legend-dot active-dot"></i>Active Accounts</span>
                    <strong><?= $totalActive ?></strong>
                </div>
                <div class="progress-track">
                    <div class="progress-fill active-fill" style="width: <?= $activePercentage ?>%;"></div>
                </div>
            </div>

            <div class="distribution-item">
                <div class="distribution-label">
                    <span><i class="legend-dot blocked-dot"></i>Blocked Accounts</span>
                    <strong><?= $totalBlocked ?></strong>
                </div>
                <div class="progress-track">
                    <div class="progress-fill blocked-fill" style="width: <?= $blockedPercentage ?>%;"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <h2>All users</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Email</th>
                <th>Role</th>
                <th>Created at</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($allUsers as $u): ?>
            <tr>
                <td><?= $u->getId() ?></td>
                <td><?= htmlspecialchars($u->getUsername(), ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($u->getEmail(), ENT_QUOTES, 'UTF-8') ?></td>
                <td>
                    <?php $roleName = $u->getRoleId() === 1 ? 'admin' : 'user'; ?>
                    <span class="badge <?= $roleName === 'admin' ? 'badge-admin' : 'badge-user' ?>">
                        <?= htmlspecialchars($roleName, ENT_QUOTES, 'UTF-8') ?>
                    </span>
                </td>
                <td><?= htmlspecialchars($u->getCreatedAt(), ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<style>
.dashboard-welcome {
    margin-bottom: 28px;
}

.dashboard-tag {
    color: #40e0d0;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 2px;
}

.dashboard-welcome h2,
.analytics-heading h2 {
    color: #dad4de;
    font-size: 27px;
    margin: 10px 0 6px;
}

.dashboard-welcome p,
.section-heading p,
.analytics-heading p {
    color: #9692a5;
    font-size: 14px;
    margin: 0;
}

.stats-grid {
    margin-bottom: 35px;
}

.stat-card {
    background: #0b0c17;
    border: 1px solid rgba(147, 122, 255, 0.15);
    border-radius: 14px;
    padding: 24px;
    transition: transform 0.2s, border-color 0.2s;
}

.stat-card:hover {
    transform: translateY(-4px);
    border-color: #40e0d0;
}

.stat-card .label {
    color: #9692a5;
    font-size: 14px;
}

.stat-card .value {
    color: #40e0d0;
    font-size: 32px;
    font-weight: 700;
    margin-top: 12px;
}

.stat-card .value.accent {
    color: #937aff;
}

.stat-card .value.red {
    color: #ff7185;
}

.stat-description {
    color: #777487;
    font-size: 12px;
    margin-top: 8px;
}

.analytics-section {
    margin-bottom: 35px;
}

.analytics-heading {
    margin-bottom: 20px;
}

.analytics-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 20px;
}

.analytics-card {
    background: #0b0c17;
    border: 1px solid rgba(147, 122, 255, 0.15);
    border-radius: 14px;
    padding: 24px;
    min-width: 0;
}

.growth-card {
    grid-column: 1 / -1;
}

.analytics-card-heading {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 15px;
    margin-bottom: 25px;
}

.analytics-card-heading h3 {
    color: #dad4de;
    font-size: 17px;
    margin: 0 0 7px;
}

.analytics-card-heading p {
    color: #777487;
    font-size: 12px;
    margin: 0;
}

.analytics-icon {
    font-size: 22px;
    color: #40e0d0;
}

.growth-chart {
    height: 220px;
    display: flex;
    align-items: flex-end;
    justify-content: space-around;
    gap: 15px;
    padding-top: 15px;
}

.growth-column {
    flex: 1;
    height: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: flex-end;
    gap: 8px;
    min-width: 0;
}

.growth-number {
    color: #40e0d0;
    font-size: 12px;
    font-weight: 700;
}

.growth-bar-wrapper {
    width: min(48px, 75%);
    flex: 1;
    display: flex;
    align-items: flex-end;
    justify-content: center;
    background: rgba(147, 122, 255, 0.07);
    border-radius: 8px 8px 0 0;
    overflow: hidden;
}

.growth-bar {
    width: 100%;
    min-height: 3px;
    background: linear-gradient(180deg, #40e0d0, #937aff);
    border-radius: 8px 8px 0 0;
    transition: height 0.3s;
}

.growth-label {
    color: #9692a5;
    font-size: 11px;
    white-space: nowrap;
}

.distribution-total {
    color: #40e0d0;
    font-size: 30px;
    font-weight: 700;
    margin-bottom: 28px;
}

.distribution-total span {
    display: block;
    color: #777487;
    font-size: 12px;
    font-weight: 400;
    margin-top: 4px;
}

.distribution-item {
    margin-bottom: 22px;
}

.distribution-label {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 10px;
    color: #c5c0d0;
    font-size: 13px;
}

.distribution-label strong {
    color: #dad4de;
}

.legend-dot {
    display: inline-block;
    width: 9px;
    height: 9px;
    border-radius: 50%;
    margin-right: 8px;
}

.regular-dot,
.regular-fill {
    background: #937aff;
}

.admin-dot,
.admin-fill {
    background: #ff7185;
}

.active-dot,
.active-fill {
    background: #40e0d0;
}

.blocked-dot,
.blocked-fill {
    background: #ff7185;
}

.progress-track {
    width: 100%;
    height: 8px;
    background: rgba(147, 122, 255, 0.12);
    border-radius: 20px;
    overflow: hidden;
}

.progress-fill {
    height: 100%;
    border-radius: 20px;
    transition: width 0.3s;
}

.users-table-card {
    padding: 24px;
}

.section-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 22px;
}

.section-heading h2 {
    color: #dad4de;
    font-size: 20px;
    margin: 0 0 7px;
}

.users-count {
    color: #40e0d0;
    background: rgba(64, 224, 208, 0.08);
    border: 1px solid rgba(64, 224, 208, 0.2);
    padding: 8px 13px;
    border-radius: 20px;
    font-size: 12px;
    white-space: nowrap;
}

.table-container {
    width: 100%;
    overflow-x: auto;
}

.table-container table {
    width: 100%;
    border-collapse: collapse;
}

.table-container th {
    color: #9692a5;
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 0.7px;
    text-align: left;
    padding: 15px 12px;
    border-bottom: 1px solid rgba(147, 122, 255, 0.2);
}

.table-container td {
    color: #c5c0d0;
    font-size: 13px;
    padding: 16px 12px;
    border-bottom: 1px solid rgba(147, 122, 255, 0.1);
}

.table-container tbody tr:hover {
    background: rgba(147, 122, 255, 0.06);
}

.username-cell {
    color: #40e0d0 !important;
    font-weight: 600;
}

@media (max-width: 800px) {
    .analytics-grid {
        grid-template-columns: 1fr;
    }

    .growth-card {
        grid-column: auto;
    }
}

@media (max-width: 600px) {
    .users-table-card,
    .analytics-card {
        padding: 16px;
    }

    .section-heading {
        align-items: flex-start;
        flex-direction: column;
    }

    .growth-chart {
        gap: 7px;
    }

    .growth-label {
        font-size: 9px;
    }
}
</style>

<?php
$content = ob_get_clean();
$title = 'Dashboard';
$activePage = 'dashboard';
require __DIR__ . '/layout_admin.php';
