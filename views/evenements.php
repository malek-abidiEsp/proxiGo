
<?php
$events = $events ?? [];
?>

<style>
.events-page {
    width: min(92%, 1200px);
    margin: 55px auto;
}
.events-header {
    margin-bottom: 35px;
}
.events-header h1 {
    color: #fff;
    font-size: 34px;
    margin-bottom: 10px;
}
.events-header p {
    color: #9993a8;
}
.events-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 24px;
}
.event-card {
    overflow: hidden;
    background: #0b0c17;
    border: 1px solid #252238;
    border-radius: 14px;
    transition: transform .2s, border-color .2s;
}
.event-card:hover {
    transform: translateY(-4px);
    border-color: #937aff;
}
.event-image {
    width: 100%;
    height: 190px;
    object-fit: cover;
    background: #171426;
}
.event-image-placeholder {
    height: 190px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #937aff;
    background: #171426;
    font-size: 42px;
}
.event-info {
    padding: 20px;
}
.event-category {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 20px;
    background: #252044;
    color: #b5a3ff;
    font-size: 12px;
}
.event-info h2 {
    color: #fff;
    font-size: 20px;
    margin: 14px 0;
}
.event-info p {
    color: #aaa4b5;
    font-size: 14px;
    margin: 9px 0;
}
.event-capacity {
    color: #79d99b !important;
}
.event-actions {
    display: flex;
    gap: 10px;
    margin-top: 20px;
}
.event-actions a,
.event-actions button,
.event-actions span {
    flex: 1;
    text-align: center;
    padding: 10px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    box-sizing: border-box;
}
.event-actions a {
    text-decoration: none;
}
.event-actions form {
    flex: 1;
    margin: 0;
}
.event-actions button {
    width: 100%;
    border: 0;
    cursor: pointer;
}
.event-details {
    color: #dad4de;
    border: 1px solid #39334f;
}
.event-register {
    color: #fff;
    background: #937aff;
}
.event-register:hover {
    background: #4d36d0;
}
.events-empty {
    padding: 45px 20px;
    text-align: center;
    color: #aaa4b5;
    background: #0b0c17;
    border: 1px solid #252238;
    border-radius: 14px;
}
@media(max-width: 600px) {
    .events-header h1 {
        font-size: 27px;
    }
}
</style>

<div class="events-page">
    <div class="events-header">
        <h1>Discover Events</h1>
        <p>Explore events and join the experiences that interest you.</p>
 
        <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
    <a href="index.php?action=event_create"
       style="display:inline-block; margin-top:15px; padding:10px 18px; background:#937aff; color:white; text-decoration:none; border-radius:8px;">
        + Create Event
    </a>
<?php endif; ?>
    </div>

    <?php if (empty($events)): ?>
        <div class="events-empty">
            <h2>No events available</h2>
            <p>There are currently no published events. Come back later!</p>
        </div>
    <?php else: ?>
        <div class="events-grid">
            <?php foreach ($events as $event): ?>
                <?php
                $capacity = (int) $event['capacite_max'];
                $participants = (int) $event['nombre_participants'];
                $remaining = max(0, $capacity - $participants);
                ?>

                <article class="event-card">
                    <?php if (!empty($event['image'])): ?>
                        <img
                            class="event-image"
                            src="<?= htmlspecialchars($event['image'], ENT_QUOTES, 'UTF-8') ?>"
                            alt="<?= htmlspecialchars($event['titre'], ENT_QUOTES, 'UTF-8') ?>"
                        >
                    <?php else: ?>
                        <div class="event-image-placeholder">✦</div>
                    <?php endif; ?>

                    <div class="event-info">
                        <span class="event-category">
                            <?= htmlspecialchars($event['categorie'], ENT_QUOTES, 'UTF-8') ?>
                        </span>

                        <h2>
                            <?= htmlspecialchars($event['titre'], ENT_QUOTES, 'UTF-8') ?>
                        </h2>

                        <p>
                            Date:
                            <?= htmlspecialchars($event['date_debut'], ENT_QUOTES, 'UTF-8') ?>
                        </p>

                        <p>
                            Location:
                            <?= htmlspecialchars($event['lieu'], ENT_QUOTES, 'UTF-8') ?>
                            <?php if (!empty($event['ville'])): ?>
                                - <?= htmlspecialchars($event['ville'], ENT_QUOTES, 'UTF-8') ?>
                            <?php endif; ?>
                        </p>

                        <p class="event-capacity">
                            <?= $remaining ?> places available
                        </p>

                        <div class="event-actions">
                            <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
    <div style="margin-bottom:10px;">
        <a href="index.php?action=event_edit&id=<?= (int) $event['id'] ?>"
           style="color:#b5a3ff; text-decoration:none; font-weight:600;">
            Edit Event
        </a>
    </div>
<?php endif; ?>
                            <a
                                class="event-details"
                                href="index.php?action=event_details&id=<?= (int) $event['id'] ?>"
                            >
                                Voir détails
                            </a>

                            <?php if (!empty($_SESSION['user_id']) && $remaining > 0): ?>
                                <form method="POST" action="index.php?action=participate">
                                    <input
                                        type="hidden"
                                        name="csrf_token"
                                        value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
                                    >
                                    <input
                                        type="hidden"
                                        name="id_evenement"
                                        value="<?= (int) $event['id'] ?>"
                                    >
                                    <button class="event-register" type="submit">
                                        Participer
                                    </button>
                                </form>
                            <?php elseif (empty($_SESSION['user_id'])): ?>
                                <a class="event-register" href="index.php?action=login">
                                    Login to join
                                </a>
                            <?php else: ?>
                                <span class="event-register">Complet</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
