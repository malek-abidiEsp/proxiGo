<?php
$participants = $participants ?? [];
$csrfToken = $csrfToken ?? '';
?>

<style>
.participants-filter-form {
    display: grid;
    grid-template-columns: 2fr 1fr 1fr auto auto;
    gap: 12px;
    align-items: end;
    padding: 18px;
    margin: 22px 0;
    background: rgba(18, 25, 45, 0.7);
    border: 1px solid rgba(147, 122, 255, 0.15);
    border-radius: 14px;
}

.participants-filter-form input,
.participants-filter-form select {
    width: 100%;
    min-width: 0;
    height: 46px;
    box-sizing: border-box;
    padding: 0 14px;
    border-radius: 10px;
    border: 1px solid #29354b;
    background: #0b1425;
    color: #fff;
    font-size: 13px;
}

.participants-filter-form button,
.participants-filter-form a {
    height: 46px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    white-space: nowrap;
}

@media (max-width: 850px) {
    .participants-filter-form {
        grid-template-columns: 1fr 1fr;
    }
}

@media (max-width: 500px) {
    .participants-filter-form {
        grid-template-columns: 1fr;
    }
}
.participants-page {
    width: 100%;
}

.participants-page .page-heading {
    margin-bottom: 22px;
}

.participants-page .page-heading h2 {
    margin: 0 0 8px;
    color: #f4f7ff;
    font-size: 22px;
}

.participants-page .page-heading p {
    margin: 0;
    color: #91a3bd;
    font-size: 13px;
}

.participants-table-wrapper {
    overflow-x: auto;
}

.participants-table {
    min-width: 950px;
}

.participant-name {
    color: #fff;
    font-weight: 700;
}

.participant-email {
    display: block;
    margin-top: 5px;
    color: #91a3bd;
    font-size: 11px;
}

.participant-event {
    color: #45e6dc;
    font-weight: 650;
}

.participant-form {
    display: flex;
    align-items: center;
    gap: 7px;
}

.participant-form select {
    min-width: 105px;
    padding: 8px;
    font-size: 11px;
}

.participant-actions {
    display: flex;
    align-items: center;
    gap: 7px;
}

.participant-empty {
    padding: 35px;
    text-align: center;
    color: #91a3bd;
}
</style>

<div class="participants-page">
    <div class="page-heading">
        <h2>Participants Management</h2>
        <p>Manage event registrations, participation status and attendance.</p>
    </div>

    <form method="GET" action="index.php" class="participants-filter-form">
    <input type="hidden" name="action" value="participants">

    <input
        type="text"
        name="search"
        placeholder="Search participant or event..."
        value="<?= htmlspecialchars($search ?? '', ENT_QUOTES, 'UTF-8') ?>"
    >

    <select name="status">
        <option value="">All Statuses</option>
        <option value="confirmee" <?= ($statusFilter ?? '') === 'confirmee' ? 'selected' : '' ?>>Confirmed</option>
        <option value="annulee" <?= ($statusFilter ?? '') === 'annulee' ? 'selected' : '' ?>>Cancelled</option>
    </select>

    <select name="attendance">
        <option value="">All Attendance</option>
        <option value="1" <?= ($attendanceFilter ?? '') === '1' ? 'selected' : '' ?>>Present</option>
        <option value="0" <?= ($attendanceFilter ?? '') === '0' ? 'selected' : '' ?>>Absent</option>
    </select>

    <button type="submit" class="btn">Filter</button>
    <a href="index.php?action=participants" class="btn btn-outline">Reset</a>
</form>
        <div class="stats-grid">
        <div class="stat-card">
            <div class="label">Total Registrations</div>
            <div class="value accent"><?= count($participants) ?></div>
        </div>

        <div class="stat-card">
            <div class="label">Confirmed</div>
            <div class="value">
                <?= count(array_filter($participants, fn($p) => $p['statut'] === 'confirmee')) ?>
            </div>
        </div>

        <div class="stat-card">
            <div class="label">Cancelled</div>
            <div class="value red">
                <?= count(array_filter($participants, fn($p) => $p['statut'] === 'annulee')) ?>
            </div>
        </div>

        <div class="stat-card">
            <div class="label">Present</div>
            <div class="value accent">
                <?= count(array_filter($participants, fn($p) => (int) $p['presence'] === 1)) ?>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-head">
            <h2>All Participants</h2>
        </div>

        <?php if (empty($participants)): ?>
            <div class="participant-empty">
                No participants registered yet.
            </div>
        <?php else: ?>
            <div class="participants-table-wrapper">
                <table class="participants-table">
                    <thead>
                        <tr>
                            <th>Participant</th>
                            <th>Event</th>
                            <th>Registration Date</th>
                            <th>Status</th>
                            <th>Attendance</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($participants as $participant): ?>
                            <tr>
                                <td>
                                    <span class="participant-name">
                                        <?= htmlspecialchars($participant['username'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                    <span class="participant-email">
                                        <?= htmlspecialchars($participant['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="participant-event">
                                        <?= htmlspecialchars($participant['titre_evenement'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                </td>

                                <td>
                                    <?= !empty($participant['date_inscription'])
                                        ? htmlspecialchars(date('d/m/Y H:i', strtotime($participant['date_inscription'])), ENT_QUOTES, 'UTF-8')
                                        : '-' ?>
                                </td>

                                <td>
                                    <span class="badge <?= $participant['statut'] === 'confirmee' ? 'badge-user' : 'badge-admin' ?>">
                                        <?= $participant['statut'] === 'confirmee' ? 'Confirmed' : 'Cancelled' ?>
                                    </span>
                                </td>

                                <td>
                                    <?= (int) $participant['presence'] === 1 ? 'Present' : 'Absent' ?>
                                </td>

                                <td>
                                    <div class="participant-actions">
                                        <form class="participant-form" method="POST" action="index.php?action=participant_update">
                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                            <input type="hidden" name="id_participant" value="<?= (int) $participant['id'] ?>">

                                            <select name="statut">
                                                <option value="confirmee" <?= $participant['statut'] === 'confirmee' ? 'selected' : '' ?>>Confirmed</option>
                                                <option value="annulee" <?= $participant['statut'] === 'annulee' ? 'selected' : '' ?>>Cancelled</option>
                                            </select>

                                            <select name="presence">
                                                <option value="0" <?= (int) $participant['presence'] === 0 ? 'selected' : '' ?>>Absent</option>
                                                <option value="1" <?= (int) $participant['presence'] === 1 ? 'selected' : '' ?>>Present</option>
                                            </select>

                                            <button type="submit" class="btn btn-sm">Save</button>
                                        </form>

<form method="POST" action="index.php?action=participant_delete" data-confirm="Are you sure you want to delete this registration?">                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                            <input type="hidden" name="id_participant" value="<?= (int) $participant['id'] ?>">
                                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
<script src="assets/confirm.js"></script>

