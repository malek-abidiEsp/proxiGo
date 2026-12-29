
<?php
/**
 * views/point_retrait/edit.php
 * Formulaire de modification d'un point de retrait
 */

$horairesValue = trim($pointRetrait['horaires'] ?? '');
$openingTime = '';
$closingTime = '';
$selectedDays = [];
if (preg_match('/^(.*?)\s+(\d{1,2})h(\d{2})\s*-\s*(\d{1,2})h(\d{2})$/i', $horairesValue, $timeParts)) {
    $storedDays = trim($timeParts[1]);
    $openingTime = sprintf('%02d:%02d', (int)$timeParts[2], (int)$timeParts[3]);
    $closingTime = sprintf('%02d:%02d', (int)$timeParts[4], (int)$timeParts[5]);
    $weekDays = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
    if (preg_match('/^(Monday|Tuesday|Wednesday|Thursday|Friday|Saturday|Sunday)\s*-\s*(Monday|Tuesday|Wednesday|Thursday|Friday|Saturday|Sunday)$/i', $storedDays, $range)) {
        $start = array_search(ucfirst(strtolower($range[1])), $weekDays, true);
        $end = array_search(ucfirst(strtolower($range[2])), $weekDays, true);
        if ($start !== false && $end !== false && $start <= $end) {
            $selectedDays = array_slice($weekDays, $start, $end - $start + 1);
        }
    } else {
        $selectedDays = array_map('trim', explode(',', $storedDays));
        $selectedDays = array_values(array_intersect($weekDays, $selectedDays));
    }
}
ob_start();
?>

<style>
.point-form-page {
    width: 100%;
    max-width: 1000px;
    margin: auto;
    padding: clamp(16px, 3vw, 36px);
}

.point-form-card {
    background: #0b0c17;
    border: 1px solid rgba(255,255,255,.10);
    border-radius: 20px;
    padding: 30px;
}

.point-form-group {
    margin-bottom: 22px;
}

.point-form-group label {
    display: block;
    color: #dad4de;
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 9px;
}

.point-form-group input,
.point-form-group textarea {
    width: 100%;
    padding: 13px 15px;
    background: #171827;
    color: white;
    border: 1px solid rgba(147,122,255,.35);
    border-radius: 10px;
    outline: none;
}
.working-days-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(130px,1fr));gap:10px}
.working-day-option{display:flex!important;align-items:center;gap:9px;padding:12px;background:#171827;border:1px solid rgba(147,122,255,.35);border-radius:10px;cursor:pointer}
.working-day-option input{width:17px;height:17px;accent-color:#40e0d0}
.working-day-option span{color:#dad4de;font-size:13px}

.point-form-group input:focus,
.point-form-group textarea:focus {
    border-color: #40e0d0;
}

.point-form-group textarea {
    min-height: 110px;
    resize: vertical;
}
.working-days-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(130px,1fr));gap:10px}
.working-day-option{display:flex!important;align-items:center;gap:9px;padding:12px;background:#171827;border:1px solid rgba(147,122,255,.35);border-radius:10px;cursor:pointer}
.working-day-option input{width:17px;height:17px;accent-color:#40e0d0}
.working-day-option span{color:#dad4de;font-size:13px}

.point-primary-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 12px 22px;
    min-height: 45px;
    border-radius: 11px;
    background: #40e0d0;
    color: #03010e !important;
    font-weight: 700;
    border: none;
    cursor: pointer;
    text-decoration: none;
    transition: .2s;
}

.point-primary-btn:hover {
    background: #937aff;
    color: white !important;
}

.point-cancel-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 12px 22px;
    min-height: 45px;
    border-radius: 11px;
    border: 1px solid rgba(255,255,255,.2);
    color: #dad4de !important;
    text-decoration: none;
}
.point-picker-section{margin:24px 0}
.point-picker-section p{color:#aaa;font-size:13px;margin-bottom:12px}
#point-picker-map{width:100%;height:350px;border-radius:12px;border:1px solid rgba(255,255,255,.12);z-index:1}
.point-coordinates{display:flex;gap:12px;flex-wrap:wrap;margin-top:12px;color:#40e0d0;font-size:13px}
.time-selects{display:grid;grid-template-columns:1fr 1fr;gap:12px}.time-selects select{width:100%;padding:13px 15px;background:#171827;color:white;border:1px solid rgba(147,122,255,.35);border-radius:10px;outline:none;font-size:14px}.time-selects select:focus{border-color:#40e0d0}.point-form-group select option{background:#171827;color:white}
.point-form-group .working-day-option{display:flex!important;align-items:center;gap:9px;cursor:pointer;pointer-events:auto}.point-form-group .working-day-option input[type="checkbox"]{appearance:auto!important;-webkit-appearance:checkbox!important;display:inline-block!important;position:relative;z-index:2;flex:0 0 18px;width:18px!important;height:18px!important;min-width:18px;padding:0!important;margin:0!important;cursor:pointer;pointer-events:auto;accent-color:#40e0d0}.point-form-group .working-day-option span{cursor:pointer;pointer-events:auto}
</style>

<div class="point-form-page">

    <div class="mb-8">
        <p class="text-sm font-semibold tracking-widest mb-2"
           style="color:#40e0d0;">ADMINISTRATION</p>

        <h1 class="text-3xl font-bold text-white mb-2">
            Edit Pickup Point
        </h1>

        <p class="text-sm" style="color:#aaa;">
            Update the pickup location information.
        </p>
    </div>

    <div class="point-form-card">

        <form method="POST" action="PointRetrait.php?action=update">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars($csrfToken) ?>"
            >

            <input
                type="hidden"
                name="id"
                value="<?= (int)$pointRetrait['id'] ?>"
            >

            <div class="point-form-group">
                <label for="nom">Pickup Point Name</label>

                <input
                    type="text"
                    id="nom"
                    name="nom"
                    maxlength="100"
                    value="<?= htmlspecialchars($pointRetrait['nom']) ?>"
                    required
                >
            </div>

            <div class="point-form-group">
                <label for="adresse">Address</label>

                <textarea
                    id="adresse"
                    name="adresse"
                    maxlength="255"
                    required
                ><?= htmlspecialchars($pointRetrait['adresse']) ?></textarea>
            </div>

            <div class="point-form-group">
    <label>Working Days</label>
    <div class="working-days-grid">
        <?php foreach (['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'] as $day): ?>
            <label class="working-day-option">
                <input type="checkbox" name="working_days[]" value="<?= $day ?>" <?= in_array($day, $selectedDays, true) ? 'checked' : '' ?>>
                <span><?= $day ?></span>
            </label>
        <?php endforeach; ?>
    </div>
</div>
<div class="point-form-group">
    <label>Opening Time</label>
    <div class="time-selects">
        <select name="opening_hour" required><option value="">Hour</option><?php for ($h = 0; $h <= 23; $h++): ?><option value="<?= sprintf('%02d', $h) ?>" <?= substr($openingTime, 0, 2) === sprintf('%02d', $h) ? 'selected' : '' ?>><?= sprintf('%02d', $h) ?></option><?php endfor; ?></select>
        <select name="opening_minute" required><option value="">Minutes</option><?php for ($m = 0; $m <= 59; $m++): ?><option value="<?= sprintf('%02d', $m) ?>" <?= substr($openingTime, 3, 2) === sprintf('%02d', $m) ? 'selected' : '' ?>><?= sprintf('%02d', $m) ?></option><?php endfor; ?></select>
    </div>
</div>
<div class="point-form-group">
    <label>Closing Time</label>
    <div class="time-selects">
        <select name="closing_hour" required><option value="">Hour</option><?php for ($h = 0; $h <= 23; $h++): ?><option value="<?= sprintf('%02d', $h) ?>" <?= substr($closingTime, 0, 2) === sprintf('%02d', $h) ? 'selected' : '' ?>><?= sprintf('%02d', $h) ?></option><?php endfor; ?></select>
        <select name="closing_minute" required><option value="">Minutes</option><?php for ($m = 0; $m <= 59; $m++): ?><option value="<?= sprintf('%02d', $m) ?>" <?= substr($closingTime, 3, 2) === sprintf('%02d', $m) ? 'selected' : '' ?>><?= sprintf('%02d', $m) ?></option><?php endfor; ?></select>
    </div>
</div>

            <div class="point-picker-section">
                <label>Choose Pickup Point Location on Tunisia Map</label>
                <p>Click on the map to select or update the exact location.</p>
                <div id="point-picker-map"
                     data-latitude="<?= htmlspecialchars((string)($pointRetrait['latitude'] ?? '')) ?>"
                     data-longitude="<?= htmlspecialchars((string)($pointRetrait['longitude'] ?? '')) ?>"></div>
                <div class="point-coordinates">
                    <span>Latitude: <strong id="selected-latitude"><?= htmlspecialchars((string)($pointRetrait['latitude'] ?? 'Not selected')) ?></strong></span>
                    <span>Longitude: <strong id="selected-longitude"><?= htmlspecialchars((string)($pointRetrait['longitude'] ?? 'Not selected')) ?></strong></span>
                </div>
                <input type="hidden" name="latitude" id="latitude" value="<?= htmlspecialchars((string)($pointRetrait['latitude'] ?? '')) ?>">
                <input type="hidden" name="longitude" id="longitude" value="<?= htmlspecialchars((string)($pointRetrait['longitude'] ?? '')) ?>">
            </div>
            <div class="flex flex-wrap gap-3 mt-8">

                <button type="submit" class="point-primary-btn">
                    Update Pickup Point
                </button>

                <a href="PointRetrait.php" class="point-cancel-btn">
                    Cancel
                </a>

            </div>

        </form>

    </div>

</div>

<?php
$content = ob_get_clean();
$title = 'Edit Pickup Point';
$activePage = 'point_retrait';

require __DIR__ . '/../layout_admin.php';




