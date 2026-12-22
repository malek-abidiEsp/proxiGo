
<?php
/**
 * views/point_retrait/edit.php
 * Formulaire de modification d'un point de retrait
 */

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

.point-form-group input:focus,
.point-form-group textarea:focus {
    border-color: #40e0d0;
}

.point-form-group textarea {
    min-height: 110px;
    resize: vertical;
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
                <label for="horaires">Opening Hours</label>

                <input
                    type="text"
                    id="horaires"
                    name="horaires"
                    maxlength="100"
                    value="<?= htmlspecialchars($pointRetrait['horaires']) ?>"
                    required
                >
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
