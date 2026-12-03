<?php
/**
 * views/layout_admin.php
 * Dedicated BACKOFFICE layout (sidebar)
 */
$activePage = $activePage ?? 'dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($title ?? 'Admin Panel', ENT_QUOTES, 'UTF-8') ?></title>

<style>
:root {
    --sidebar-bg: #111827;
    --sidebar-bg-hover: #1f2937;
    --sidebar-text: #9ca3af;
    --accent: #6366f1;
    --accent-dark: #4f46e5;
    --bg: #f3f4f6;
    --card-bg: #ffffff;
    --border: #e5e7eb;
    --text: #111827;
    --text-light: #6b7280;
    --red: #dc2626;
    --green: #16a34a;
    --radius: 12px;
}

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: -apple-system, 'Segoe UI', Roboto, Arial, sans-serif;
    background: var(--bg);
    color: var(--text);
}

/* Layout */

.admin-wrapper {
    display: flex;
    min-height: 100vh;
}

/* Sidebar */

.sidebar {
    width: 240px;
    flex-shrink: 0;
    background: var(--sidebar-bg);
    color: var(--sidebar-text);
    display: flex;
    flex-direction: column;
    padding: 20px 0;
}

.sidebar .brand {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 0 24px 24px;
    color: #fff;
    font-weight: 700;
    font-size: 17px;
    border-bottom: 1px solid #1f2937;
    margin-bottom: 16px;
}

.sidebar .brand .dot {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: var(--accent);
    box-shadow: 0 0 0 4px rgba(99,102,241,0.2);
}

.sidebar nav a {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 11px 24px;
    color: var(--sidebar-text);
    text-decoration: none;
    font-size: 14px;
    border-left: 3px solid transparent;
    transition: all .15s;
}

.sidebar nav a:hover {
    background: var(--sidebar-bg-hover);
    color: #fff;
}

.sidebar nav a.active {
    background: var(--sidebar-bg-hover);
    color: #fff;
    border-left-color: var(--accent);
}

.sidebar nav a .icon {
    font-size: 16px;
    width: 18px;
    text-align: center;
}

.nav-section {
    padding: 20px 24px 8px;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 1px;
    text-transform: uppercase;
    color: #6b7280;
}

.sidebar-footer {
    margin-top: auto;
    padding: 16px 24px 0;
    border-top: 1px solid #1f2937;
}

.sidebar-footer .who {
    font-size: 13px;
    color: #fff;
    margin-bottom: 2px;
}

.sidebar-footer .role-tag {
    font-size: 11px;
    color: var(--accent);
    text-transform: uppercase;
    letter-spacing: .5px;
}

.sidebar-footer a.logout {
    display: inline-block;
    margin-top: 12px;
    font-size: 13px;
    color: var(--sidebar-text);
    text-decoration: none;
}

.sidebar-footer a.logout:hover {
    color: #fff;
}

/* Main content */

.main {
    flex: 1;
    min-width: 0;
    display: flex;
    flex-direction: column;
}

.topbar {
    background: var(--card-bg);
    border-bottom: 1px solid var(--border);
    padding: 16px 32px;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.topbar h1 {
    font-size: 18px;
    margin: 0;
}

.topbar .env-tag {
    font-size: 12px;
    font-weight: 600;
    color: var(--red);
    background: #fee2e2;
    padding: 4px 10px;
    border-radius: 20px;
}

.content {
    padding: 32px;
}

/* Dashboard */

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 28px;
}

.stat-card {
    background: var(--card-bg);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 20px;
}

.stat-card .label {
    font-size: 13px;
    color: var(--text-light);
}

.stat-card .value {
    font-size: 28px;
    font-weight: 700;
    margin-top: 6px;
}

.stat-card .value.accent {
    color: var(--accent);
}

.stat-card .value.red {
    color: var(--red);
}

.stat-card .value.green {
    color: var(--green);
}

/* Cards */

.card {
    background: var(--card-bg);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 24px;
    margin-bottom: 20px;
    overflow-x: auto;
}

.card h2 {
    font-size: 15px;
    margin: 0 0 16px;
}

.card-head {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin-bottom: 16px;
}

.card-head h2 {
    margin: 0;
}

/* Tables */

table {
    width: 100%;
    border-collapse: collapse;
}

th, td {
    text-align: left;
    padding: 12px 10px;
    border-bottom: 1px solid var(--border);
    font-size: 14px;
}

th {
    color: var(--text-light);
    font-weight: 600;
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: .4px;
}

tr:last-child td {
    border-bottom: none;
}

/* Badges */

.badge {
    display: inline-block;
    padding: 3px 10px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 600;
    background: #e0e7ff;
    color: var(--accent-dark);
}

.badge-admin,
.badge-expired {
    background: #fee2e2;
    color: var(--red);
}

.badge-user,
.badge-renewed {
    background: #e0e7ff;
    color: var(--accent-dark);
}

.badge-active {
    background: #dcfce7;
    color: var(--green);
}

.badge-inactive {
    background: #e5e7eb;
    color: var(--text-light);
}

/* Buttons */

.btn {
    display: inline-block;
    padding: 9px 16px;
    background: var(--accent);
    color: #fff;
    border: 1px solid var(--accent);
    border-radius: 8px;
    font-size: 14px;
    text-decoration: none;
    cursor: pointer;
}

.btn:hover {
    background: var(--accent-dark);
}

.btn-sm {
    padding: 5px 12px;
    font-size: 13px;
}

.btn-outline {
    background: #fff;
    color: var(--text);
    border-color: var(--border);
}

.btn-outline:hover {
    background: var(--bg);
}

.btn-danger {
    background: var(--red);
    border-color: var(--red);
}

.btn-danger:hover {
    background: #b91c1c;
}

.btn-success {
    background: var(--green);
    border-color: var(--green);
}

.btn-success:hover {
    background: #15803d;
}

.actions {
    white-space: nowrap;
}

form.inline {
    display: inline;
}

/* Alerts */

.alert {
    padding: 10px 14px;
    border-radius: 8px;
    font-size: 14px;
    margin-bottom: 18px;
}

.alert-error {
    background: #fee2e2;
    color: var(--red);
    border: 1px solid #fecaca;
}

.alert-success {
    background: #dcfce7;
    color: var(--green);
    border: 1px solid #bbf7d0;
}

/* Forms */

.form-card {
    max-width: 520px;
}

.form-card label,
.form-group label {
    display: block;
    font-size: 13px;
    color: var(--text-light);
    margin: 14px 0 6px;
    font-weight: 500;
}

.form-card input[type=text],
.form-card input[type=email],
.form-card input[type=password],
.form-card input[type=date],
.form-card select,
.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid var(--border);
    border-radius: 8px;
    font-size: 14px;
    background: #fff;
}

.form-group {
    max-width: 650px;
    margin-bottom: 16px;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    outline: none;
    border-color: var(--accent);
    box-shadow: 0 0 0 3px rgba(99,102,241,0.1);
}

.form-actions {
    margin-top: 22px;
    display: flex;
    gap: 10px;
}

form > .actions {
    margin-top: 22px;
}

/* Responsive */

@media (max-width: 768px) {
    .sidebar {
        width: 180px;
    }

    .sidebar nav a {
        padding: 11px 14px;
    }

    .content {
        padding: 16px;
    }

    .topbar {
        padding: 16px;
    }
}
</style>
</head>

<body>

<div class="admin-wrapper">

    <!-- SIDEBAR -->

    <aside class="sidebar">

        <div class="brand">
            <span class="dot"></span>
            ProxiGo Admin
        </div>

        <nav>

            <div class="nav-section">
                Administration
            </div>

            <!-- Dashboard -->

            <a href="index.php?action=admin"
               class="<?= $activePage === 'dashboard' ? 'active' : '' ?>">

                <span class="icon">&#9632;</span>
                Dashboard

            </a>

            <!-- Users -->

            <a href="index.php?action=admin_users"
               class="<?= $activePage === 'users' ? 'active' : '' ?>">

                <span class="icon">&#128101;</span>
                Users

            </a>

            <div class="nav-section">
                Partnership
            </div>

            <!-- Partners -->

            <a href="index.php?action=admin_partners"
               class="<?= $activePage === 'partners' ? 'active' : '' ?>">

                <span class="icon">&#129309;</span>
                Partners

            </a>

            <!-- Contracts -->

            <a href="index.php?action=admin_contracts"
               class="<?= $activePage === 'contracts' ? 'active' : '' ?>">

                <span class="icon">&#128196;</span>
                Contracts

            </a>

            <!-- Partnership tracking -->

            <a href="index.php?action=admin_partnership_tracking"
               class="<?= $activePage === 'partnership_tracking' ? 'active' : '' ?>">

                <span class="icon">&#128202;</span>
                Partnership tracking

            </a>

            <!-- Renewals -->

            <a href="index.php?action=admin_renewals"
               class="<?= $activePage === 'renewals' ? 'active' : '' ?>">

                <span class="icon">&#8635;</span>
                Renewals

            </a>

            <div class="nav-section">
                Navigation
            </div>

            <!-- Frontoffice -->

            <a href="index.php?action=dashboard">

                <span class="icon">&#8617;</span>
                Back to frontoffice

            </a>

        </nav>

        <!-- Sidebar footer -->

        <div class="sidebar-footer">

            <div class="who">
                <?= htmlspecialchars(
                    $user->getUsername(),
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>
            </div>

            <div class="role-tag">
                Administrator
            </div>

            <a class="logout" href="index.php?action=logout">
                Log out
            </a>

        </div>

    </aside>

    <!-- MAIN -->

    <div class="main">

        <div class="topbar">

            <h1>
                <?= htmlspecialchars(
                    $title ?? 'Admin Panel',
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>
            </h1>

            <span class="env-tag">
                BACKOFFICE
            </span>

        </div>

        <div class="content">

            <?= $content ?>

        </div>

    </div>

</div>

</body>
</html>