
<?php
/**
 * views/point_retrait/index.php
 * Liste des points de retrait
 */

$pointsRetrait = $pointsRetrait ?? [];
$flash = $flash ?? null;

ob_start();
?>

<style>
.point-page {
    width: 100%;
    max-width: 1400px;
    margin: auto;
    padding: clamp(16px, 3vw, 36px);
}

.point-card {
    background: #0b0c17;
    border: 1px solid rgba(255,255,255,.10);
    border-radius: 20px;
    padding: 25px;
}

.point-table-wrapper {
    overflow-x: auto;
}

.point-table {
    width: 100%;
    border-collapse: collapse;
    color: #dad4de;
}

.point-table th {
    color: #40e0d0;
    font-size: 13px;
    text-align: left;
    padding: 15px 12px;
    border-bottom: 1px solid rgba(255,255,255,.12);
}

.point-table td {
    padding: 15px 12px;
    border-bottom: 1px solid rgba(255,255,255,.08);
    font-size: 14px;
}

.point-table tr:hover {
    background: rgba(255,255,255,.035);
}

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
    text-decoration: none;
    transition: .2s;
}

.point-primary-btn:hover {
    background: #937aff;
    color: white !important;
}

.point-edit {
    color: #40e0d0 !important;
    font-weight: 600;
    text-decoration: none;
}

.point-delete {
    color: #ff7373;
    background: transparent;
    border: none;
    cursor: pointer;
    font-weight: 600;
}

.point-alert {
    padding: 14px 18px;
    border-radius: 10px;
    margin-bottom: 20px;
}

.point-success {
    background: rgba(64,224,208,.12);
    color: #40e0d0;
    border: 1px solid rgba(64,224,208,.25);
}

.point-error {
    background: rgba(255,90,90,.12);
    color: #ff8585;
    border: 1px solid rgba(255,90,90,.25);
}

.point-empty {
    text-align: center;
    color: #aaa;
    padding: 35px !important;
}
.point-map-section {
    margin-bottom: 24px;
}
.point-map-section h2 {
    color: #40e0d0;
    font-size: 19px;
    font-weight: 700;
    margin-bottom: 8px;
}
.point-map-section p {
    color: #aaa;
    font-size: 13px;
    margin-bottom: 14px;
}
#pickup-map {
    width: 100%;
    height: 360px;
    border-radius: 14px;
    border: 1px solid rgba(255,255,255,.12);
    z-index: 1;
}
</style>

<div class="point-page">

    <div class="flex flex-wrap justify-between items-center gap-4 mb-8">
        <div>
            <p class="text-sm font-semibold tracking-widest mb-2"
               style="color:#40e0d0;">ADMINISTRATION</p>

            <h1 class="text-3xl font-bold text-white mb-2">
                Pickup Points
            </h1>

            <p class="text-sm" style="color:#aaa;">
                Manage your pickup locations and opening hours.
            </p>
        </div>

        <a href="PointRetrait.php?action=add" class="point-primary-btn">
            + Add Pickup Point
        </a>
    </div>

    <?php if ($flash): ?>
        <div class="point-alert <?= $flash['type'] === 'success' ? 'point-success' : 'point-error' ?>">
            <?= htmlspecialchars($flash['message']) ?>
        </div>
    <?php endif; ?>

    <div class="point-card point-map-section">
        <h2>Pickup Points Map</h2>
        <p>All pickup points with saved coordinates in Tunisia are displayed here.</p>
        <div id="pickup-map" data-points="<?= htmlspecialchars(json_encode(array_map(static function ($point) { return ['nom' => $point['nom'], 'adresse' => $point['adresse'], 'latitude' => $point['latitude'] ?? null, 'longitude' => $point['longitude'] ?? null]; }, $pointsRetrait), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT), ENT_QUOTES, 'UTF-8') ?>" aria-label="Map showing pickup point locations in Tunisia"></div>
    </div>
    <div class="point-card">
        <div class="point-table-wrapper">
            <table class="point-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>NAME</th>
                        <th>ADDRESS</th>
                        <th>OPENING HOURS</th>
                        <th>ACTIONS</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (empty($pointsRetrait)): ?>
                        <tr>
                            <td colspan="5" class="point-empty">
                                No pickup points found.
                            </td>
                        </tr>
                    <?php else: ?>

                        <?php foreach ($pointsRetrait as $point): ?>
                            <tr>
                                <td><?= (int)$point['id'] ?></td>

                                <td>
                                    <?= htmlspecialchars($point['nom']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($point['adresse']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($point['horaires']) ?>
                                </td>

                                <td>
                                    <div class="flex items-center gap-4">
                                        <a
                                            href="PointRetrait.php?action=edit&id=<?= (int)$point['id'] ?>"
                                            class="point-edit"
                                        >
                                            Edit
                                        </a>

                                        <form
                                            method="POST"
                                            action="PointRetrait.php?action=delete"
                                            onsubmit="return confirm('Are you sure you want to delete this pickup point?');"
                                        >
                                            <input
                                                type="hidden"
                                                name="csrf_token"
                                                value="<?= htmlspecialchars($csrfToken) ?>"
                                            >

                                            <input
                                                type="hidden"
                                                name="id"
                                                value="<?= (int)$point['id'] ?>"
                                            >

                                            <button type="submit" class="point-delete">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<?php
$content = ob_get_clean();
$title = 'Pickup Points';
$activePage = 'point_retrait';

require __DIR__ . '/../layout_admin.php';

