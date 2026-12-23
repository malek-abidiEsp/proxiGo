<?php
ob_start();
$isEdit = isset($rec);
?>

<div class="container wide" style="max-width: 800px; margin: 55px auto; padding: 40px;">
    <p style="color: #40e0d0; font-weight: 700; letter-spacing: 2px; font-size: 12px; margin-bottom: 10px;">PROXIGO SUPPORT</p>
    <h1 style="font-size: 30px; margin-bottom: 8px;">
        <?= $isEdit ? 'Edit complaint' : 'New complaint' ?>
    </h1>
    <p style="color: #817e84; margin: 0 0 28px;">Tell us what went wrong and we will get back to you.</p>

    <?php if (!empty($errors['statut'])): ?>
        <div class="alert alert-error"><?= htmlspecialchars($errors['statut'], ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <div style="padding: 28px; background: #0b0c17; border: 1px solid #202128; border-radius: 14px;">
        <form id="formRec" method="POST" action="<?= htmlspecialchars($formAction, ENT_QUOTES, 'UTF-8') ?>" novalidate>
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

            <label class="rec-label" for="sujet">Subject</label>
            <input class="rec-input" type="text" id="sujet" name="sujet"
                   value="<?= htmlspecialchars($old['sujet'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            <div class="rec-error" id="e_sujet"><?= htmlspecialchars($errors['sujet'] ?? '', ENT_QUOTES, 'UTF-8') ?></div>

            <label class="rec-label" for="type">Type</label>
            <select class="rec-input" id="type" name="type">
                <option value="">-- choose --</option>
                <?php foreach (['service', 'produit', 'livraison', 'autre'] as $t): ?>
                    <option value="<?= $t ?>" <?= ($old['type'] ?? '') === $t ? 'selected' : '' ?>><?= ucfirst($t) ?></option>
                <?php endforeach; ?>
            </select>
            <div class="rec-error" id="e_type"><?= htmlspecialchars($errors['type'] ?? '', ENT_QUOTES, 'UTF-8') ?></div>

            <label class="rec-label" for="description">Description</label>
            <textarea class="rec-input" id="description" name="description" rows="6"><?= htmlspecialchars($old['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
            <div class="rec-error" id="e_description"><?= htmlspecialchars($errors['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></div>

            <div style="display: flex; gap: 12px; margin-top: 24px;">
                <button type="submit" class="btn" style="background: #937aff; color: #fff; border: none; padding: 12px 22px; border-radius: 8px; font-weight: 600; cursor: pointer;">
                    <?= $isEdit ? 'Save changes' : 'Send complaint' ?>
                </button>
                <a href="index.php?action=reclamations" style="padding: 12px 22px; color: #40e0d0; border: 1px solid #40e0d0; border-radius: 8px; text-decoration: none; font-weight: 600;">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<style>
.rec-label { display: block; color: #817e84; margin: 18px 0 7px; font-size: 14px; }
.rec-input {
    width: 100%; box-sizing: border-box; padding: 12px 14px;
    background: #151326; color: #e5e5e5;
    border: 1px solid #292342; border-radius: 8px; font-size: 14px; font-family: inherit;
}
.rec-input:focus { outline: none; border-color: #937aff; }
.rec-error { color: #ff7373; font-size: 13px; min-height: 18px; margin-top: 5px; }
</style>

<script src="assets/reclamation.js"></script>

<?php
$content = ob_get_clean();
$title = ($isEdit ? 'Edit Complaint' : 'New Complaint') . ' - ProxiGo';
require __DIR__ . '/layout_user.php';