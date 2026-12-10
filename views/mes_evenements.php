<?php
$events = $events ?? [];
$isAdmin = ($_SESSION['role'] ?? '') === 'admin';
$csrfToken = $csrfToken ?? '';

$statusLabels = [
    'brouillon' => 'Draft - Waiting for approval',
    'publie' => 'Published',
    'annule' => 'Cancelled',
    'termine' => 'Finished'
];
?>

<style>
.my-events-page {
    width: min(92%, 1200px);
    margin: 55px auto;
}
.my-events-header {
    margin-bottom: 30px;
}
.my-events-header h1 {
    color: #fff;
    margin-bottom: 10px;
}
.my-events-header p {
    color: #9993a8;
}
.my-events-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 24px;
}
.my-event-card {
    padding: 22px;
    background: #0b0c17;
    border: 1px solid #252238;
    border-radius: 14px;
}
.my-event-card h2 {
    color: #fff;
    font-size: 20px;
    margin: 15px 0;
}
.my-event-card p {
    color: #aaa4b5;
    margin: 10px 0;
}
.my-event-status {
    display: inline-block;
    padding: 6px 11px;
    border-radius: 20px;
    background: #252044;
    color: #b5a3ff;
    font-size: 12px;
}
.my-event-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 20px;
}
.my-event-actions a,
.my-event-actions button {
    width: 100%;
    min-height: 38px;
    padding: 10px;
    text-align: center;
    text-decoration: none;
    border: 0;
    border-radius: 8px;
    color: #fff;
    background: #937aff;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
}
.my-event-actions form {
    flex: 1 1 calc(50% - 10px);
    margin: 0;
}
.my-event-actions a {
    flex: 1 1 100%;
}
.my-event-actions button:hover,
.my-event-actions a:hover {
    background: #4d36d0;
}
.my-event-actions .delete-button {
    background: #8f303f;
}
.my-event-actions .delete-button:hover {
    background: #b52d43;
}
.my-events-empty {
    padding: 45px 20px;
    text-align: center;
    color: #aaa4b5;
    background: #0b0c17;
    border: 1px solid #252238;
    border-radius: 14px;
}
.my-events-create {
    display: inline-block;
    margin-top: 20px;
    padding: 11px 18px;
    background: #937aff;
    color: #fff;
    text-decoration: none;
    border-radius: 8px;
    font-weight: 600;
}
</style>

<div class="my-events-page">
    <div class="my-events-header">
        <h1><?= $isAdmin ? 'Manage Events' : 'My Events' ?></h1>
        <p>
            <?= $isAdmin ? 'Manage all events on ProxiGo.' : 'Manage and follow the events you have created.' ?>
        </p>
        <a class="my-events-create" href="index.php?action=event_create">
            Create an event
        </a>
    </div>

    <?php if (empty($events)): ?>
        <div class="my-events-empty">
            <h2>You haven't created any events yet</h2>
            <p>Your events will appear here once you create them.</p>
        </div>
    <?php else: ?>
        <div class="my-events-grid">
            <?php foreach ($events as $event): ?>
                <?php
                $status = $event['statut'] ?? 'brouillon';
                $participants = (int) ($event['nombre_participants'] ?? 0);
                ?>

                <article class="my-event-card">
                    <span class="my-event-status">
                        <?= htmlspecialchars($statusLabels[$status] ?? $status, ENT_QUOTES, 'UTF-8') ?>
                    </span>

                    <h2>
                        <?= htmlspecialchars($event['titre'], ENT_QUOTES, 'UTF-8') ?>
                    </h2>

                    <p>
                        <strong>Date:</strong>
                        <?= htmlspecialchars($event['date_debut'], ENT_QUOTES, 'UTF-8') ?>
                    </p>

                    <p>
                        <strong>Location:</strong>
                        <?= htmlspecialchars($event['lieu'], ENT_QUOTES, 'UTF-8') ?>
                        <?= !empty($event['ville']) ? ' - ' . htmlspecialchars($event['ville'], ENT_QUOTES, 'UTF-8') : '' ?>
                    </p>

                    <p>
                        <strong>Participants:</strong>
                        <?= $participants ?> / <?= (int) $event['capacite_max'] ?>
                    </p>

                    <div class="my-event-actions">
                        <a href="index.php?action=event_details&id=<?= (int) $event['id'] ?>">
                            View details
                        </a>
                        <a href="index.php?action=event_participants&id=<?= (int) $event['id'] ?>">
    Manage Participants
</a>

                        <a href="index.php?action=event_edit&id=<?= (int) $event['id'] ?>">
                            Edit
                        </a>

                        <?php if ($isAdmin && $status === 'brouillon'): ?>
                            <form method="POST" action="index.php?action=publish_event">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                <input type="hidden" name="id_evenement" value="<?= (int) $event['id'] ?>">
                                <button type="submit">Publish</button>
                            </form>
                        <?php endif; ?>

                        <form
                            method="POST"
                            action="index.php?action=event_delete"
                            onsubmit="return confirm('Are you sure you want to delete this event? This action cannot be undone.');"
                        >
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                            <input type="hidden" name="id_evenement" value="<?= (int) $event['id'] ?>">
                            <button type="submit" class="delete-button">Delete</button>
                        </form>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
