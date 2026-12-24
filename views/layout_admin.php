<?php

$activePage = $activePage ?? 'dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($title ?? 'ProxiGo Admin', ENT_QUOTES, 'UTF-8') ?></title>

<link rel="stylesheet" href="assets/CSS/automark.css">
<link rel="stylesheet" href="assets/CSS/automark-theme.css">

<style>
:root {
    --admin-bg: #030817;
    --admin-panel: rgba(16, 29, 53, .72);
    --admin-panel-hover: rgba(27, 46, 76, .88);
    --admin-border: rgba(148, 179, 211, .14);
    --admin-text: #e6edf8;
    --admin-muted: #91a3bd;
    --admin-cyan: #45e6dc;
    --admin-purple: #937aff;
    --admin-red: #ff657d;
    --admin-green: #45dfb0;
    --admin-radius: 17px;
}

* {
    box-sizing: border-box;
}

html {
    min-height: 100%;
    background: var(--admin-bg);
}

body {
    min-height: 100vh;
    margin: 0;
    color: var(--admin-text);
    font-family: 'Inter Tight', 'Segoe UI', sans-serif;
    background:
        radial-gradient(ellipse at 15% 5%, rgba(48, 95, 155, .22), transparent 38%),
        radial-gradient(ellipse at 85% 90%, rgba(85, 54, 170, .16), transparent 40%),
        linear-gradient(135deg, #050b19, #071326 55%, #080b1b);
}

.admin-wrapper {
    display: flex;
    min-height: 100vh;
}

.sidebar {
    width: 255px;
    min-width: 255px;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    padding: 25px 15px 18px;
    background: rgba(5, 13, 29, .88);
    border-right: 1px solid var(--admin-border);
    backdrop-filter: blur(22px);
    -webkit-backdrop-filter: blur(22px);
}

.sidebar .brand {
    min-height: 65px;
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 0 12px 22px;
    margin-bottom: 25px;
    border-bottom: 1px solid var(--admin-border);
    color: #fff;
    font-size: 21px;
    font-weight: 800;
    letter-spacing: -.5px;
}

.sidebar .brand img {
    width: 43px;
    height: 43px;
    object-fit: contain;
}

.sidebar .brand .brand-text {
    display: flex;
    flex-direction: column;
    gap: 3px;
}

.sidebar .brand small {
    color: var(--admin-muted);
    font-size: 9px;
    font-weight: 600;
    letter-spacing: 2px;
    text-transform: uppercase;
}

.sidebar nav {
    display: flex;
    flex-direction: column;
    gap: 7px;
}

.sidebar nav a {
    display: flex;
    align-items: center;
    gap: 13px;
    min-height: 45px;
    padding: 11px 14px;
    border: 1px solid transparent;
    border-radius: 11px;
    color: var(--admin-muted);
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    transition: .2s ease;
}

.sidebar nav a .icon {
    width: 21px;
    text-align: center;
    font-size: 16px;
}

.sidebar nav a:hover {
    color: #fff;
    background: rgba(69, 230, 220, .07);
    border-color: rgba(69, 230, 220, .12);
    transform: translateX(2px);
}

.sidebar nav a.active {
    color: var(--admin-cyan);
    background: linear-gradient(100deg, rgba(69, 230, 220, .13), rgba(69, 230, 220, .035));
    border-color: rgba(69, 230, 220, .19);
    box-shadow: inset 3px 0 0 var(--admin-cyan);
}

.sidebar-footer {
    margin-top: auto;
    padding: 20px 12px 0;
    border-top: 1px solid var(--admin-border);
}

.sidebar-footer .who {
    color: #fff;
    font-size: 14px;
    font-weight: 700;
    margin-bottom: 5px;
}

.sidebar-footer .role-tag {
    color: var(--admin-cyan);
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 1.5px;
    text-transform: uppercase;
}

.sidebar-footer a.logout {
    display: inline-block;
    margin-top: 17px;
    color: var(--admin-muted);
    font-size: 12px;
    text-decoration: none;
    transition: .2s;
}

.sidebar-footer a.logout:hover {
    color: var(--admin-red);
}

.main {
    flex: 1;
    min-width: 0;
    display: flex;
    flex-direction: column;
}

.topbar {
    min-height: 76px;
    padding: 18px 34px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    background: rgba(9, 19, 37, .58);
    border-bottom: 1px solid var(--admin-border);
    backdrop-filter: blur(18px);
}

.topbar h1 {
    margin: 0;
    color: #f4f7ff;
    font-size: 21px;
    font-weight: 750;
    letter-spacing: -.4px;
}

.topbar .env-tag {
    padding: 7px 13px;
    color: var(--admin-cyan);
    background: rgba(69, 230, 220, .09);
    border: 1px solid rgba(69, 230, 220, .2);
    border-radius: 30px;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.4px;
}

.content {
    width: 100%;
    padding: 30px 34px;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
    gap: 17px;
    margin-bottom: 25px;
}

.stat-card,
.card,
.form-card {
    color: var(--admin-text);
    background: linear-gradient(135deg, rgba(22, 39, 67, .78), rgba(12, 24, 45, .76));
    border: 1px solid var(--admin-border);
    border-radius: var(--admin-radius);
    box-shadow: 0 12px 35px rgba(0, 0, 0, .13);
    backdrop-filter: blur(16px);
}

.stat-card {
    min-height: 112px;
    padding: 21px;
    transition: .2s ease;
}

.stat-card:hover {
    border-color: rgba(69, 230, 220, .28);
    transform: translateY(-2px);
}

.stat-card .label {
    color: var(--admin-muted);
    font-size: 11px;
    font-weight: 600;
}

.stat-card .value {
    margin-top: 10px;
    color: #fff;
    font-size: 27px;
    font-weight: 800;
}

.stat-card .value.accent {
    color: var(--admin-cyan);
}

.stat-card .value.red {
    color: var(--admin-red);
}

.card,
.form-card {
    padding: 24px;
    margin-bottom: 22px;
}

.card h2 {
    margin: 0 0 17px;
    color: #f4f7ff;
    font-size: 17px;
    font-weight: 750;
}

.card-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 17px;
}

.card-head h2 {
    margin: 0;
}

table {
    width: 100%;
    border-collapse: collapse;
    color: var(--admin-text);
}

th,
td {
    padding: 14px 12px;
    border-bottom: 1px solid rgba(148, 179, 211, .11);
    text-align: left;
    font-size: 12px;
}

th {
    color: #91a3bd;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: .8px;
    text-transform: uppercase;
}

td {
    color: #d9e3f2;
}

tbody tr {
    transition: .18s ease;
}

tbody tr:hover {
    background: rgba(69, 230, 220, .035);
}

tr:last-child td {
    border-bottom: none;
}

.badge {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 750;
}

.badge-admin {
    color: #ff9eae;
    background: rgba(255, 101, 125, .13);
}

.badge-user {
    color: #8ecaff;
    background: rgba(87, 164, 255, .13);
}

.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 10px 16px;
    color: #06131e;
    background: var(--admin-cyan);
    border: 1px solid var(--admin-cyan);
    border-radius: 9px;
    font-size: 12px;
    font-weight: 800;
    text-decoration: none;
    cursor: pointer;
    transition: .2s ease;
}

.btn:hover {
    color: #06131e;
    background: #83fff3;
    border-color: #83fff3;
    transform: translateY(-1px);
}

.btn-sm {
    padding: 7px 11px;
    font-size: 11px;
}

.btn-outline {
    color: var(--admin-text);
    background: rgba(255, 255, 255, .035);
    border-color: var(--admin-border);
}

.btn-outline:hover {
    color: var(--admin-cyan);
    background: rgba(69, 230, 220, .08);
    border-color: rgba(69, 230, 220, .3);
}

.btn-danger {
    color: #fff;
    background: #d94d69;
    border-color: #d94d69;
}

.btn-danger:hover {
    color: #fff;
    background: #f05b78;
    border-color: #f05b78;
}

.actions {
    white-space: nowrap;
}

form.inline {
    display: inline;
}

.alert {
    padding: 13px 16px;
    margin-bottom: 18px;
    border-radius: 10px;
    font-size: 13px;
}

.alert-error {
    color: #ff9eae;
    background: rgba(255, 101, 125, .1);
    border: 1px solid rgba(255, 101, 125, .23);
}

.alert-success {
    color: #73eac1;
    background: rgba(69, 223, 176, .09);
    border: 1px solid rgba(69, 223, 176, .2);
}

.form-card {
    max-width: 650px;
}

.form-card label {
    display: block;
    margin: 15px 0 7px;
    color: var(--admin-muted);
    font-size: 12px;
    font-weight: 650;
}

.form-card input[type=text],
.form-card input[type=email],
.form-card input[type=password],
.form-card input[type=number],
.form-card input[type=tel],
.form-card input[type=date],
.form-card textarea,
.form-card select,
.content input[type=text],
.content input[type=email],
.content input[type=password],
.content input[type=number],
.content input[type=tel],
.content input[type=date],
.content textarea,
.content select {
    width: 100%;
    padding: 11px 13px;
    color: #edf5ff;
    background: rgba(3, 10, 24, .65);
    border: 1px solid rgba(148, 179, 211, .2);
    border-radius: 9px;
    outline: none;
    font: inherit;
    font-size: 13px;
}

.form-card input:focus,
.form-card select:focus,
.form-card textarea:focus,
.content input:focus,
.content select:focus,
.content textarea:focus {
    border-color: var(--admin-cyan);
    box-shadow: 0 0 0 3px rgba(69, 230, 220, .08);
}

select option {
    color: #edf5ff;
    background: #101d35;
}

.form-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 22px;
}

.content a:not(.btn) {
    transition: color .2s;
}

.content ::placeholder {
    color: #71839e;
}

.content img {
    max-width: 100%;
}

@media (max-width: 850px) {
    .sidebar {
        width: 215px;
        min-width: 215px;
    }

    .content {
        padding: 22px 18px;
    }

    .topbar {
        padding: 16px 20px;
    }
}

@media (max-width: 650px) {
    .admin-wrapper {
        flex-direction: column;
    }

    .sidebar {
        width: 100%;
        min-width: 0;
        min-height: auto;
        padding: 12px;
    }

    .sidebar .brand {
        min-height: 50px;
        margin-bottom: 10px;
        padding-bottom: 12px;
    }

    .sidebar nav {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 5px;
    }

    .sidebar nav a {
        padding: 9px;
        font-size: 11px;
    }

    .sidebar-footer {
        margin-top: 12px;
    }

    .content {
        padding: 17px 12px;
        overflow-x: auto;
    }

    .topbar {
        min-height: 62px;
        padding: 13px 15px;
    }

    .topbar h1 {
        font-size: 17px;
    }

    .card {
        overflow-x: auto;
        padding: 16px;
    }

    table {
        min-width: 600px;
    }
}

/* Partnership module compatibility with the shared dark theme */
.partnership-content .card { overflow-x: auto; }
.partnership-content .stat-card .value.green { color: var(--admin-green); }
.partnership-content .badge-active { background: #153322; color: #79d99b; }
.partnership-content .badge-inactive,
.partnership-content .badge-expired { background: #351818; color: #ff9eae; }
.partnership-content .badge-renewed { background: #252044; color: #b5a3ff; }
.partnership-content .badge-upcoming { background: #182039; color: #bcd3ff; }
.partnership-content .badge-expiring-soon,
.partnership-content .badge-expiring_soon { background: #3a2d15; color: #fcd38a; }
.partnership-content .btn-success { background: var(--admin-green); border-color: var(--admin-green); color: #06131e; }
.partnership-content .btn-success:hover { background: #73eac1; border-color: #73eac1; }
.partnership-content .partner-form-heading h2,
.partnership-content .contract-form-heading h2,
.partnership-content .renew-heading h2,
.partnership-content .tracking-heading h2,
.partnership-content .partner-form-section h3,
.partnership-content .contract-form-section h3,
.partnership-content .renew-section h3,
.partnership-content .renew-summary .summary-title,
.partnership-content .tracking-partner,
.partnership-content .partner-name { color: var(--admin-text); }
.partnership-content .partner-form-heading p,
.partnership-content .contract-form-heading p,
.partnership-content .renew-heading p,
.partnership-content .tracking-heading p,
.partnership-content .field-help,
.partnership-content .tracking-description { color: var(--admin-muted); }
.partnership-content .partner-field label,
.partnership-content .contract-field label,
.partnership-content .renew-field label { color: var(--admin-text); }
.partnership-content .partner-field input:not([type=hidden]),
.partnership-content .contract-field input:not([type=hidden]),
.partnership-content .renew-field input,
.partnership-content .partner-field select,
.partnership-content .contract-field select {
    background: #0b1425;
    color: var(--admin-text);
    border-color: var(--admin-border);
    color-scheme: dark;
}
.partnership-content .renew-summary,
.partnership-content .partner-filters,
.partnership-content .contract-filters,
.partnership-content .filters-bar { background: #101d35; border-color: var(--admin-border); }
.partnership-content .partner-form-info,
.partnership-content .contract-form-info,
.partnership-content .tracking-notice,
.partnership-content .renew-info { background: #182039; color: #bcd3ff; border-color: var(--admin-border); }
.partnership-content .partner-form-actions,
.partnership-content .contract-form-actions,
.partnership-content .renew-actions { border-color: var(--admin-border); }
.partnership-content .tracking-table tbody tr:hover { background: rgba(69,230,220,.035); }


/* Partnership module - Dark theme fix */
.partnership-content select {
    background: #0b1425 !important;
    color: #e6edf8 !important;
    border: 1px solid #292d40 !important;
    color-scheme: dark;
}

.partnership-content select option {
    background: #101d35;
    color: #e6edf8;
}

.partnership-content table tbody tr {
    background: transparent !important;
}

.partnership-content table tbody tr td {
    background: transparent !important;
}

.partnership-content table tbody tr:hover {
    background: #1a2941 !important;
}

.partnership-content table tbody tr:hover td {
    background: transparent !important;
}

.partnership-content .btn-outline {
    color: #e6edf8 !important;
    border-color: #34435c !important;
}

</style>
</head>

<body>
<div class="admin-wrapper">

    <aside class="sidebar">
        <div class="brand">
            <img src="assets/images/ProxiGo.png" alt="ProxiGo">
            <div class="brand-text">
                ProxiGo
                <small>Administration</small>
            </div>
        </div>

        <nav>
            <a href="index.php?action=admin" class="<?= $activePage === 'dashboard' ? 'active' : '' ?>">
                <span class="icon">&#9632;</span> Dashboard
            </a>

            <a href="index.php?action=admin_users" class="<?= $activePage === 'users' ? 'active' : '' ?>">
                <span class="icon">&#128101;</span> Users
            </a>

            <a href="index.php?action=participants" class="<?= $activePage === 'participants' ? 'active' : '' ?>">
    <span class="icon">&#128101;</span> Participants
</a>
<a href="index.php?action=events">
    <span class="icon">&#128197;</span> Events
</a>

            <a href="index.php?action=activity_logs" class="<?= $activePage === 'activity_logs' ? 'active' : '' ?>">
                <span class="icon">&#128337;</span> Activity Logs
            </a>

            <a href="index.php?action=notifications" class="<?= $activePage === 'notifications' ? 'active' : '' ?>">
                <span class="icon">&#128276;</span> Notifications
            </a>

            <a href="index.php?action=admin_reclamations" class="<?= $activePage === 'reclamations' ? 'active' : '' ?>">
                <span class="icon">&#9993;</span> Complaints
            </a>
            
            <a href="Role.php" class="<?= $activePage === 'roles' ? 'active' : '' ?>">
                <span class="icon">&#9881;</span> Roles
            </a>

            <a href="Livreur.php" class="<?= $activePage === 'livreurs' ? 'active' : '' ?>">
                <span class="icon">&#128666;</span> Delivery Persons
            </a>

            <a href="PointRetrait.php" class="<?= $activePage === 'point_retrait' ? 'active' : '' ?>">
                <span class="icon">&#128205;</span> Pickup Points
            </a>
                <a href="modules/commercants_produits/index.php?area=back">
                <span class="icon">&#127978;</span> Merchants &amp; Products
            </a>

            <a href="index.php?action=admin_partners"
               class="<?= $activePage === 'partners' ? 'active' : '' ?>">

                <span class="icon">&#129309;</span>
                Partners

            </a>

            <a href="index.php?action=admin_contracts"
               class="<?= $activePage === 'contracts' ? 'active' : '' ?>">

                <span class="icon">&#128196;</span>
                Contracts

            </a>

            <a href="index.php?action=admin_partnership_tracking"
               class="<?= in_array($activePage, ['partnership_tracking', 'tracking'], true) ? 'active' : '' ?>">

                <span class="icon">&#128202;</span>
                Partnership tracking

            </a>

            <a href="index.php?action=admin_renewals"
               class="<?= $activePage === 'renewals' ? 'active' : '' ?>">

                <span class="icon">&#8635;</span>
                Renewals

            </a>

            <a href="index.php?action=dashboard">
                <span class="icon">&#8617;</span> Back to frontoffice
            </a>
        </nav>

        <div class="sidebar-footer">
            <div class="who"><?= htmlspecialchars($user->getUsername(), ENT_QUOTES, 'UTF-8') ?></div>
            <div class="role-tag">Administrator</div>
            <a class="logout" href="index.php?action=logout">Log out</a>
        </div>
    </aside>

    <div class="main">
        <div class="topbar">
            <h1><?= htmlspecialchars($title ?? 'Admin Panel', ENT_QUOTES, 'UTF-8') ?></h1>
            <span class="env-tag">PROXIGO BACKOFFICE</span>
        </div>

        <div class="content<?= in_array($activePage, ['partners', 'contracts', 'partnership_tracking', 'tracking', 'renewals'], true) ? ' partnership-content' : '' ?>">
            <?= $content ?>
        </div>
    </div>

</div>
<script src="assets/global-validation.js" defer></script>
</body>
</html>

