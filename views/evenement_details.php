<?php
$weatherDescription = '';
$weatherIcon = '';

if (!empty($weather)) {
    $weatherCode = (int) ($weather['weather_code'] ?? -1);

    [$weatherIcon, $weatherDescription] = match ($weatherCode) {
        0 => ['☀️', 'Clear sky'],
        1, 2 => ['🌤️', 'Mainly clear / Partly cloudy'],
        3 => ['☁️', 'Overcast'],
        45, 48 => ['🌫️', 'Fog'],
        51, 53, 55 => ['🌦️', 'Drizzle'],
        61, 63, 65 => ['🌧️', 'Rain'],
        71, 73, 75 => ['❄️', 'Snow'],
        80, 81, 82 => ['🌧️', 'Rain showers'],
        95, 96, 99 => ['⛈️', 'Thunderstorm'],
        default => ['🌡️', 'Weather information']
    };
}
$event = $event ?? null;
$participants = (int) ($event['nombre_participants'] ?? 0);
$capacity = (int) ($event['capacite_max'] ?? 0);
$remaining = max(0, $capacity - $participants);
$userRegistration = $userRegistration ?? null;
?>

<style>
.event-weather-heading {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 15px;
}

.event-weather-icon {
    font-size: 35px;
}

.event-weather-description {
    color: #40e0d0 !important;
    font-size: 16px;
    font-weight: 600;
}
.event-details-page {
    width: min(92%, 900px);
    margin: 50px auto;
}
.event-details-card {
    overflow: hidden;
    background: #0b0c17;
    border: 1px solid #252238;
    border-radius: 14px;
}
.event-details-image {
    width: 100%;
    max-height: 380px;
    object-fit: cover;
}
.event-details-content {
    padding: 30px;
}
.event-details-content h1 {
    color: #fff;
    margin: 15px 0;
}
.event-details-content p {
    color: #aaa4b5;
    line-height: 1.7;
}
.event-details-category {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 20px;
    background: #252044;
    color: #b5a3ff;
    font-size: 13px;
}
.event-details-info {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
    margin: 25px 0;
}
.event-details-info div {
    padding: 15px;
    background: #171426;
    border-radius: 8px;
    color: #dad4de;
}
.event-details-actions {
    display: flex;
    gap: 12px;
    margin-top: 25px;
    flex-wrap: wrap;
    align-items: center;
}
.event-details-actions a,
.event-details-actions button {
    padding: 12px 20px;
    border: 0;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    cursor: pointer;
}
.event-details-actions form {
    margin: 0;
}
.event-details-back {
    color: #dad4de;
    border: 1px solid #39334f !important;
    background: transparent;
}
.event-details-register {
    color: white;
    background: #937aff;
}
.event-details-register:hover {
    background: #4d36d0;
}
.event-details-cancel {
    color: white;
    background: #a83d55;
}
.event-details-cancel:hover {
    background: #812b40;
}
.event-details-full {
    color: #ff9999;
}
.event-details-registered {
    color: #40e0d0;
    font-weight: 600;
}
.event-weather {
    margin: 25px 0;
    padding: 20px;
    background: #171426;
    border: 1px solid #39334f;
    border-radius: 10px;
}

.event-weather h2 {
    color: #40e0d0;
    margin: 0 0 15px;
    font-size: 20px;
}

.event-weather p {
    margin: 8px 0;
}

.event-weather-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
    gap: 12px;
}

.event-weather-item {
    padding: 12px;
    background: #0b0c17;
    border-radius: 8px;
    color: #dad4de;
}

.event-weather-item strong {
    display: block;
    color: #937aff;
    margin-bottom: 6px;
}

.event-qr {
    margin: 25px 0;
    padding: 20px;
    background: #171426;
    border: 1px solid #39334f;
    border-radius: 10px;
    text-align: center;
}

.event-qr h2 {
    color: #40e0d0;
    margin-bottom: 12px;
}

.event-qr img {
    display: block;
    width: 200px;
    max-width: 100%;
    margin: 15px auto;
    padding: 10px;
    background: white;
    border-radius: 8px;
}

.event-qr p {
    color: #aaa4b5;
}

.event-qr a {
    display: inline-block;
    margin-top: 10px;
    padding: 10px 18px;
    background: #937aff;
    color: white;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
}

@media(max-width: 600px) {
    .event-details-content {
        padding: 20px;
    }
}
</style>

<div class="event-details-page">
    <article class="event-details-card">
        <?php if (!empty($event['image'])): ?>
            <img
                class="event-details-image"
                src="<?= htmlspecialchars($event['image'], ENT_QUOTES, 'UTF-8') ?>"
                alt="<?= htmlspecialchars($event['titre'], ENT_QUOTES, 'UTF-8') ?>"
            >
        <?php endif; ?>

        <div class="event-details-content">
            <span class="event-details-category">
                <?= htmlspecialchars($event['categorie'], ENT_QUOTES, 'UTF-8') ?>
            </span>

            <h1><?= htmlspecialchars($event['titre'], ENT_QUOTES, 'UTF-8') ?></h1>

            <p>
                <?= nl2br(htmlspecialchars($event['description'] ?? 'No description available.', ENT_QUOTES, 'UTF-8')) ?>
            </p>

            <div class="event-details-info">
                <div>
                    <strong>Start:</strong><br>
                    <?= htmlspecialchars($event['date_debut'], ENT_QUOTES, 'UTF-8') ?>
                </div>

                <div>
                    <strong>End:</strong><br>
                    <?= htmlspecialchars($event['date_fin'], ENT_QUOTES, 'UTF-8') ?>
                </div>

                <div>
                    <strong>Location:</strong><br>
                    <?= htmlspecialchars($event['lieu'], ENT_QUOTES, 'UTF-8') ?>
                    <?= !empty($event['ville']) ? ' - ' . htmlspecialchars($event['ville'], ENT_QUOTES, 'UTF-8') : '' ?>
                </div>

                <div>
                    <strong>Organizer:</strong><br>
                    <?= htmlspecialchars($event['nom_createur'] ?? 'Unknown', ENT_QUOTES, 'UTF-8') ?>
                </div>

                <div>
                    <strong>Capacity:</strong><br>
                    <?= $participants ?> / <?= $capacity ?>
                </div>

                <div>
                    <strong>Available places:</strong><br>
                    <?= $remaining ?>
                </div>
            </div>

            <div class="event-details-actions">
                <a class="event-details-back" href="index.php?action=events">
                    Back to events
                </a>

                <?php if ($userRegistration): ?>
                    <span class="event-details-registered">
                        You are registered
                    </span>

                    <form method="POST" action="index.php?action=cancel_participation">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                        <input type="hidden" name="id_evenement" value="<?= (int) $event['id'] ?>">
                        <button class="event-details-cancel" type="submit">
                            Cancel Participation
                        </button>
                    </form>
                <?php elseif ($remaining > 0 && !empty($_SESSION['user_id'])): ?>
                    <form method="POST" action="index.php?action=participate">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                        <input type="hidden" name="id_evenement" value="<?= (int) $event['id'] ?>">
                        <button class="event-details-register" type="submit">
                            Participate
                        </button>
                    </form>
                <?php elseif ($remaining <= 0): ?>
                    <span class="event-details-full">Event is full</span>
                <?php else: ?>
                    <a class="event-details-register" href="index.php?action=login">
                        Login to participate
                    </a>
                <?php endif; ?>
            </div>
            <div class="event-weather">
    <h2>Event Weather</h2>
<div class="event-weather-heading">
    <span class="event-weather-icon">
        <?= htmlspecialchars($weatherIcon, ENT_QUOTES, 'UTF-8') ?>
    </span>
    <p class="event-weather-description">
        <?= htmlspecialchars($weatherDescription, ENT_QUOTES, 'UTF-8') ?>
    </p>
</div>
    <?php if (!empty($weather)): ?>
        <p>
            Forecast for
            <strong><?= htmlspecialchars($weather['city'], ENT_QUOTES, 'UTF-8') ?></strong>
        </p>

        <div class="event-weather-grid">
            <div class="event-weather-item">
                <strong>Maximum temperature</strong>
                <?= htmlspecialchars((string) $weather['temperature_max'], ENT_QUOTES, 'UTF-8') ?> °C
            </div>

            <div class="event-weather-item">
                <strong>Minimum temperature</strong>
                <?= htmlspecialchars((string) $weather['temperature_min'], ENT_QUOTES, 'UTF-8') ?> °C
            </div>

            <div class="event-weather-item">
                <strong>Rain probability</strong>
                <?= htmlspecialchars((string) ($weather['precipitation_probability'] ?? 'N/A'), ENT_QUOTES, 'UTF-8') ?>%
            </div>
        </div>
    <?php else: ?>
        <p>Weather forecast is not available for this event date or location.</p>
    <?php endif; ?>
    <?php if (!empty($qrCode)): ?>
    <div class="event-qr">
        <h2>Event QR Code</h2>
        <p>Scan this code to open the event details.</p>

        <img
            src="<?= htmlspecialchars($qrCode, ENT_QUOTES, 'UTF-8') ?>"
            alt="QR Code for <?= htmlspecialchars($event['titre'], ENT_QUOTES, 'UTF-8') ?>"
        >

        <br>

        <a
            href="<?= htmlspecialchars($qrCode, ENT_QUOTES, 'UTF-8') ?>"
            download="ProxiGo_Event_<?= (int) $event['id'] ?>_QR.png"
        >
            Download QR Code
        </a>
    </div>
<?php endif; ?>
</div>
        </div>
    </article>
</div>
