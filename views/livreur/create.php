
<?php
ob_start();
?>

<style>
    .role-form-page {
        width: 100%;
        max-width: 1000px;
        margin: 0 auto;
        padding: clamp(16px, 3vw, 36px);
    }

    .role-form-card {
        width: 100%;
        padding: clamp(22px, 3vw, 36px);
        background: #0b0c17;
        border: 1px solid rgba(255,255,255,.10);
        border-radius: 20px;
    }

    .role-form-card label {
        display: block;
        color: #dad4de;
        margin-bottom: 10px;
        font-size: 14px;
        font-weight: 500;
    }

    .role-form-card input,
    .role-form-card select {
        display: block;
        width: 100%;
        min-height: 54px;
        padding: 14px 18px;
        color: #ffffff !important;
        background-color: #171827 !important;
        border: 1px solid rgba(147,122,255,.35) !important;
        border-radius: 12px;
        outline: none;
        font-size: 15px;
    }

    .role-form-card input:focus,
    .role-form-card select:focus {
        border-color: #40e0d0 !important;
        box-shadow: 0 0 0 3px rgba(64,224,208,.10);
    }

    .role-form-card input::placeholder {
        color: #888397 !important;
        opacity: 1;
    }

    .role-primary-btn,
    .role-cancel-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 48px;
        padding: 12px 26px;
        border-radius: 11px;
        font-weight: 700;
        transition: .2s;
    }

    .role-primary-btn {
        background: #40e0d0;
        color: #03010e !important;
    }

    .role-primary-btn:hover {
        background: #937aff;
        color: #ffffff !important;
    }

    .role-cancel-btn {
        border: 1px solid rgba(255,255,255,.15);
        color: #dad4de !important;
    }

    .role-cancel-btn:hover {
        background: rgba(255,255,255,.07);
        border-color: #937aff;
    }

    @media (max-width: 600px) {
        .role-form-page { padding: 14px; }
        .role-form-card { padding: 20px; }
        .role-form-actions { flex-direction: column; }
        .role-form-actions a,
        .role-form-actions button { width: 100%; }
    }
</style>

<div class="role-form-page">
    <div class="mb-8">
        <p class="text-sm text-[#40e0d0] font-semibold mb-2">ADMINISTRATION</p>
        <h1 class="text-2xl font-bold text-white">Add New Delivery Person</h1>
        <p class="text-sm text-[#9b95aa] mt-2">
            Create a new delivery person for ProxiGo.
        </p>
    </div>

    <div class="role-form-card">
        <form method="POST" action="Livreur.php?action=save" class="space-y-7">

            <input type="hidden" name="csrf_token"
                value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

            <div>
                <label for="user_id">User account</label>
                <select id="user_id" name="user_id" required>
                    <option value="">Select a user</option>
                    <?php foreach ($users as $u): ?>
                        <option value="<?= (int) $u['id'] ?>">
                            <?= htmlspecialchars($u['username'], ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label for="nom">Full name</label>
                <input type="text" id="nom" name="nom"
                    placeholder="Enter full name" required maxlength="100">
            </div>

            <div>
                <label for="telephone">Phone number</label>
                <input type="text" id="telephone" name="telephone"
                    placeholder="8 digits" required maxlength="8"
                    pattern="[0-9]{8}">
            </div>

            <div>
                <label for="zone">Delivery zone</label>
                <input type="text" id="zone" name="zone"
                    placeholder="Enter delivery zone" required maxlength="100">
            </div>

            <div>
                <label for="vehicule">Vehicle</label>
                <input type="text" id="vehicule" name="vehicule"
                    placeholder="Example: Motorcycle, Car, Bicycle"
                    maxlength="50">
            </div>

            <div class="role-form-actions flex flex-wrap gap-3">
                <button type="submit" class="role-primary-btn">
                    Add Delivery Person
                </button>

                <a href="Livreur.php" class="role-cancel-btn">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php
$content = ob_get_clean();
$title = 'Add Delivery Person';
$activePage = 'livreurs';
require __DIR__ . '/../layout_admin.php';
?>
