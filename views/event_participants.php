<?php
$participants = $participants ?? [];
$event = $event ?? [];
?>

<style>
.event-participants-page {
    width: min(94%, 1100px);
    margin: 45px auto;
}
.event-participants-header {
    margin-bottom: 25px;
}
.event-participants-header h1 {
    color: #fff;
    margin-bottom: 10px;
}
.event-participants-header p {
    color: #aaa4b5;
}
.participants-table-container {
    overflow-x: auto;
    background: #0b0c17;
    border: 1px solid #252238;
    border-radius: 14px;
    padding: 20px;
}
.participants-table {
    width: 100%;
    border-collapse: collapse;
    color: #eee;
}
.participants-table th,
.participants-table td {
    padding: 14px 12px;
    text-align: left;
    border-bottom: 1px solid #252238;
}
.participants-table th {
    color: #40e0d0;
    font-size: 13px;
}
.participants-table td {
    color: #c9c4d3;
    font-size: 14px;
}
.participant-status {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 20px;
    background: #252044;
    color: #b5a3ff;
    font-size: 12px;
}
.participant-presence {
    color: #40e0d0;
    font-weight: 600;
}
.participants-empty {
    padding: 35px;
    text-align: center;
    color: #aaa4b5;
}
.participants-back {
    display: inline-block;
    margin-top: 20px;
    padding: 10px 17px;
    border-radius: 8px;
    background: #937aff;
    color: #fff;
    text-decoration: none;
}
.participants-back:hover {
    background: #4d36d0;
}
.participant-actions {
    min-width: 190px;
}

.participant-actions {
    min-width: 210px;
}

.participant-actions form {
    display: flex;
    flex-direction: column;
    gap: 8px;
    margin-bottom: 10px;
}

.participant-actions select {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #302b49;
    border-radius: 9px;
    background: #111020;
    color: #eeeaf8;
    font-size: 13px;
    outline: none;
    transition: border-color 0.2s, box-shadow 0.2s;
}

.participant-actions select:focus {
    border-color: #40e0d0;
    box-shadow: 0 0 0 3px rgba(64, 224, 208, 0.12);
}

.participant-save,
.participant-delete {
    width: 100%;
    padding: 10px 14px;
    border: 1px solid transparent;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
}

.participant-save {
    background: rgba(64, 224, 208, 0.12);
    border-color: rgba(64, 224, 208, 0.35);
    color: #40e0d0;
}

.participant-save:hover {
    background: #40e0d0;
    color: #03010e;
    box-shadow: 0 4px 14px rgba(64, 224, 208, 0.18);
}

.participant-delete {
    background: rgba(255, 77, 109, 0.09);
    border-color: rgba(255, 77, 109, 0.3);
    color: #ff6b81;
}

.participant-delete:hover {
    background: #ff4d6d;
    color: #fff;
    box-shadow: 0 4px 14px rgba(255, 77, 109, 0.18);
}

.participant-save:active,
.participant-delete:active {
    transform: scale(0.98);
}

</style>

<div class="event-participants-page">
    <div class="event-participants-header">
        <h1>Event Participants</h1>
        <p>
            <?= htmlspecialchars($event['titre'] ?? '', ENT_QUOTES, 'UTF-8') ?>
        </p>
        <p>Total registrations: <?= count($participants) ?></p>
    </div>

    <div class="participants-table-container">
        <?php if (empty($participants)): ?>
            <div class="participants-empty">
                <h2>No participants yet</h2>
                <p>Registrations for this event will appear here.</p>
            </div>
        <?php else: ?>
            <table class="participants-table">
                <thead>
                    <tr>
                        <th>Participant</th>
                        <th>Email</th>
                        <th>Registration date</th>
                        <th>Status</th>
                        <th>Attendance</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($participants as $participant): ?>
                        <tr>
                            <td>
                                <?= htmlspecialchars($participant['username'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($participant['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                            </td>
                            <td>
                                <?= !empty($participant['date_inscription'])
                                    ? htmlspecialchars(date('d/m/Y H:i', strtotime($participant['date_inscription'])), ENT_QUOTES, 'UTF-8')
                                    : '-' ?>
                            </td>
                            <td>
                                <span class="participant-status">
                                    <?= ($participant['statut'] ?? '') === 'confirmee' ? 'Confirmed' : 'Cancelled' ?>
                                </span>
                            </td>
                            <td class="participant-presence">
                                <?= (int) ($participant['presence'] ?? 0) === 1 ? 'Present' : 'Absent' ?>
                            </td>
                            <td class="participant-actions">
                                <form method="POST" action="index.php?action=participant_update">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                    <input type="hidden" name="id_participant" value="<?= (int) $participant['id'] ?>">

                                    <select name="statut" required>
                                        <option value="confirmee" <?= ($participant['statut'] ?? '') === 'confirmee' ? 'selected' : '' ?>>Confirmed</option>
                                        <option value="annulee" <?= ($participant['statut'] ?? '') === 'annulee' ? 'selected' : '' ?>>Cancelled</option>
                                    </select>

                                    <select name="presence" required>
                                        <option value="0" <?= (int) ($participant['presence'] ?? 0) === 0 ? 'selected' : '' ?>>Absent</option>
                                        <option value="1" <?= (int) ($participant['presence'] ?? 0) === 1 ? 'selected' : '' ?>>Present</option>
                                    </select>

                                    <button type="submit" class="participant-save">Save</button>
                                </form>

                                <form method="POST" action="index.php?action=participant_delete" data-confirm="Are you sure you want to delete this participant?">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                    <input type="hidden" name="id_participant" value="<?= (int) $participant['id'] ?>">
                                    <button type="submit" class="participant-delete">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

    <a class="participants-back" href="index.php?action=my_events">
        Back to My Events
    </a>
</div>

<script src="assets/confirm.js"></script>
