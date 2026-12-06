
<?php
ob_start();

$totalAdmins = count(array_filter($allUsers, fn($u) => $u->getRoleId() === 1));
$totalRegular = count(array_filter($allUsers, fn($u) => $u->getRoleId() === 2));
$totalBlocked = count(array_filter($allUsers, fn($u) => $u->isBanned()));
?>
<?php if (!empty($flash)): ?>
    <div class="alert <?= $flash['type'] === 'success' ? 'alert-success' : 'alert-error' ?>">
        <?= htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') ?>
    </div>
<?php endif; ?>

<div class="users-page-header">
    <div>
        <span class="users-page-tag">PROXIGO ADMIN</span>
        <h2>Manage Users</h2>
        <p>View, edit and manage all platform accounts.</p>
    </div>

    <a href="index.php?action=admin_user_create" class="btn add-user-btn">
        + Add User
    </a>
</div>

<div class="users-summary">
    <div class="summary-card">
        <span class="summary-icon">👥</span>
        <span class="summary-label">Total Accounts</span>
        <strong><?= count($allUsers) ?></strong>
    </div>

    <div class="summary-card">
        <span class="summary-icon">👤</span>
        <span class="summary-label">Your Account</span>
        <strong class="account-name"><?= htmlspecialchars($user->getUsername(), ENT_QUOTES, 'UTF-8') ?></strong>
    </div>

    <div class="summary-card">
        <span class="summary-icon">🚫</span>
        <span class="summary-label">Blocked Accounts</span>
        <strong><?= $totalBlocked ?></strong>
    </div>

    <div class="summary-card">
        <span class="summary-icon">🛡️</span>
        <span class="summary-label">Administrators</span>
        <strong><?= $totalAdmins ?></strong>
    </div>

    <div class="summary-card">
        <span class="summary-icon">👨‍💻</span>
        <span class="summary-label">Regular Users</span>
        <strong><?= $totalRegular ?></strong>
    </div>
</div>

<div class="card users-filter-card">
    <form method="GET" action="index.php" class="users-filter-form">
        <input type="hidden" name="action" value="admin_users">

        <label for="role-filter">Filter by Role</label>

        <select name="role" id="role-filter">
            <option value="all" <?= $filterRole === 'all' ? 'selected' : '' ?>>All Users</option>
            <option value="admin" <?= $filterRole === 'admin' ? 'selected' : '' ?>>Administrators</option>
            <option value="user" <?= $filterRole === 'user' ? 'selected' : '' ?>>Regular Users</option>
        </select>

        <button type="submit" class="btn add-user-btn">Apply Filter</button>
    </form>
</div>

<div class="card users-management-card">
    <div class="card-head">
        <div>
            <h2>All Users</h2>
            <p><?= count($filteredUsers) ?> registered accounts</p>
        </div>
    </div>

    <div class="users-table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Created At</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
            <?php if (empty($filteredUsers)): ?>
                <tr>
                    <td colspan="7" class="empty-users">No users found for this role.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($filteredUsers as $u): ?>
                    <?php $roleName = $u->getRoleId() === 1 ? 'admin' : 'user'; ?>

                    <tr>
                        <td>#<?= $u->getId() ?></td>

                        <td class="user-name">
                            <?= htmlspecialchars($u->getUsername(), ENT_QUOTES, 'UTF-8') ?>

                            <?php if ($u->getId() === $user->getId()): ?>
                                <span class="you-label">You</span>
                            <?php endif; ?>
                        </td>

                        <td><?= htmlspecialchars($u->getEmail(), ENT_QUOTES, 'UTF-8') ?></td>

                        <td>
                            <span class="badge <?= $roleName === 'admin' ? 'badge-admin' : 'badge-user' ?>">
                                <?= htmlspecialchars($roleName, ENT_QUOTES, 'UTF-8') ?>
                            </span>
                        </td>

                        <td>
                            <span class="status-badge <?= $u->isBanned() ? 'status-blocked' : 'status-active' ?>">
                                <?= $u->isBanned() ? 'Blocked' : 'Active' ?>
                            </span>
                        </td>

                        <td><?= htmlspecialchars($u->getCreatedAt(), ENT_QUOTES, 'UTF-8') ?></td>

                        <td class="actions">
                            <a class="btn btn-sm btn-outline" href="index.php?action=admin_user_edit&id=<?= $u->getId() ?>">
                                Edit
                            </a>

                            <?php if ($u->getId() !== $user->getId() && $u->getRoleId() !== 1): ?>

                                <form method="POST" action="index.php?action=admin_user_toggle_ban" class="inline"
                                      data-confirm="<?= $u->isBanned() ? 'Unblock this user?' : 'Block this user?' ?>">

                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                    <input type="hidden" name="id" value="<?= $u->getId() ?>">

                                    <button type="submit" class="btn btn-sm <?= $u->isBanned() ? 'btn-unblock' : 'btn-block' ?>">
                                        <?= $u->isBanned() ? 'Unblock' : 'Block' ?>
                                    </button>
                                </form>

                                <form method="POST" action="index.php?action=admin_user_delete" class="inline"
                                      data-confirm="Delete this user permanently?">

                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                    <input type="hidden" name="id" value="<?= $u->getId() ?>">

                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>

                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>


<style>
.users-page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    margin-bottom: 25px;
}

.users-page-tag {
    color: #40e0d0;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 2px;
}

.users-page-header h2 {
    color: #dad4de;
    font-size: 27px;
    margin: 9px 0 6px;
}

.users-page-header p,
.card-head p {
    color: #9692a5;
    font-size: 14px;
    margin: 0;
}

.add-user-btn {
    background: #40e0d0 !important;
    color: #03010e !important;
    border: none !important;
    font-weight: 700;
    white-space: nowrap;
}

.add-user-btn:hover {
    background: #31cbbb !important;
}

.users-summary {
    display: grid;
    grid-template-columns: repeat(5, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 25px;
}

.summary-card {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    background: #0b0c17;
    border: 1px solid rgba(147, 122, 255, 0.18);
    border-radius: 12px;
    padding: 20px 17px;
    min-width: 0;
    transition: transform 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease;
}

.summary-card:hover {
    transform: translateY(-6px);
    border-color: #40e0d0;
    box-shadow: 0 8px 25px rgba(64, 224, 208, 0.12);
}

.summary-icon {
    font-size: 25px;
    margin-bottom: 12px;
}

.summary-label {
    color: #9692a5;
    font-size: 12px;
    margin-bottom: 10px;
}

.summary-card strong {
    color: #40e0d0;
    font-size: 23px;
    overflow-wrap: anywhere;
}

.summary-card .account-name {
    font-size: 16px;
}

.users-management-card {
    padding: 24px;
}

.card-head {
    margin-bottom: 22px;
}

.card-head h2 {
    color: #dad4de;
    font-size: 20px;
    margin: 0 0 7px;
}

.users-table-wrapper {
    width: 100%;
    overflow-x: auto;
}

.users-table-wrapper table {
    width: 100%;
    border-collapse: collapse;
    min-width: 850px;
}

.users-table-wrapper th {
    color: #9692a5;
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    text-align: left;
    padding: 15px 12px;
    border-bottom: 1px solid rgba(147, 122, 255, 0.2);
}

.users-table-wrapper td {
    color: #c5c0d0;
    font-size: 13px;
    padding: 16px 12px;
    border-bottom: 1px solid rgba(147, 122, 255, 0.1);
}

.users-table-wrapper tbody tr:hover {
    background: rgba(147, 122, 255, 0.06);
}

.user-name {
    color: #40e0d0 !important;
    font-weight: 600;
}

.you-label {
    display: inline-block;
    color: #40e0d0;
    background: rgba(64, 224, 208, 0.1);
    border-radius: 10px;
    padding: 3px 8px;
    font-size: 10px;
    margin-left: 5px;
}

.status-badge {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
}

.status-active {
    color: #40e0a0;
    background: rgba(64, 224, 160, 0.12);
}

.status-blocked {
    color: #ff7373;
    background: rgba(255, 90, 90, 0.12);
}

.users-table-wrapper .actions {
    display: flex;
    align-items: center;
    gap: 8px;
    white-space: nowrap;
}

.users-table-wrapper .actions form {
    margin: 0;
}

.users-table-wrapper .btn-sm {
    padding: 7px 12px;
    font-size: 12px;
}

.btn-block {
    background: rgba(255, 90, 90, 0.14) !important;
    color: #ff7373 !important;
    border: 1px solid rgba(255, 90, 90, 0.3) !important;
}

.btn-unblock {
    background: rgba(64, 224, 160, 0.12) !important;
    color: #40e0a0 !important;
    border: 1px solid rgba(64, 224, 160, 0.3) !important;
}

.users-filter-card {
    padding: 18px 22px;
    margin-bottom: 25px;
}

.users-filter-form {
    display: flex;
    align-items: center;
    gap: 15px;
}

.users-filter-form label {
    color: #9692a5;
    font-size: 14px;
    font-weight: 600;
}

.users-filter-form select {
    background: #0b0c17;
    color: #40e0d0;
    border: 1px solid rgba(147, 122, 255, 0.3);
    border-radius: 8px;
    padding: 10px 14px;
    min-width: 190px;
}

.empty-users {
    text-align: center;
    color: #9692a5 !important;
    padding: 30px !important;
}

@media (max-width: 1100px) {
    .users-summary {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }
}

@media (max-width: 650px) {
    .users-page-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .users-summary {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .users-management-card {
        padding: 16px;
    }

    .users-filter-form {
        align-items: flex-start;
        flex-direction: column;
    }

    .users-filter-form select {
        width: 100%;
    }
}
</style>

<script src="assets/confirm.js"></script>
<?php
$content = ob_get_clean();
$title = 'Users';
$activePage = 'users';
require __DIR__ . '/layout_admin.php';
