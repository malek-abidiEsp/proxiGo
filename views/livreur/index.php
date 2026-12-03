
<?php
$csrfToken = $authController->getCsrfToken();
$flash = $flash ?? null;
ob_start();
?>

<style>
    .livreur-page {
        width: 100%;
        max-width: 1400px;
        margin: auto;
        padding: clamp(16px, 3vw, 36px);
    }

    .livreur-card {
        background: #0b0c17;
        border: 1px solid rgba(255,255,255,.10);
        border-radius: 20px;
        padding: 25px;
    }

    .livreur-table {
        width: 100%;
        border-collapse: collapse;
        color: #dad4de;
    }

    .livreur-table th {
        color: #40e0d0;
        font-size: 13px;
        text-align: left;
        padding: 15px 12px;
        border-bottom: 1px solid rgba(255,255,255,.12);
    }

    .livreur-table td {
        padding: 15px 12px;
        border-bottom: 1px solid rgba(255,255,255,.08);
        font-size: 14px;
    }

    .livreur-table tr:hover {
        background: rgba(255,255,255,.035);
    }

    .livreur-primary-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 12px 22px;
        min-height: 45px;
        border-radius: 11px;
        background: #40e0d0;
        color: #03010e !important;
        font-weight: 700;
        transition: .2s;
    }

    .livreur-primary-btn:hover {
        background: #937aff;
        color: white !important;
    }

    .livreur-edit {
        color: #40e0d0 !important;
        font-weight: 600;
    }

    .livreur-delete {
        color: #ff7373;
        background: transparent;
        border: none;
        cursor: pointer;
        font-weight: 600;
    }

    .livreur-delete:hover,
    .livreur-edit:hover {
        opacity: .7;
    }

    .livreur-alert {
        padding: 14px 18px;
        border-radius: 10px;
        margin-bottom: 20px;
    }

    .livreur-success {
        background: rgba(64,224,208,.12);
        color: #40e0d0;
        border: 1px solid rgba(64,224,208,.25);
    }

    .livreur-error {
        background: rgba(255,90,90,.12);
        color: #ff8585;
        border: 1px solid rgba(255,90,90,.25);
    }

    .livreur-status {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .livreur-available {
        color: #40e0d0;
        background: rgba(64,224,208,.12);
    }

    .livreur-unavailable {
        color: #ff8585;
        background: rgba(255,90,90,.12);
    }

    .livreur-table-wrapper {
        overflow-x: auto;
    }

    @media (max-width: 600px) {
        .livreur-page { padding: 14px; }
        .livreur-card { padding: 15px; }
    }
</style>

<div class="livreur-page">

    <div class="flex flex-wrap justify-between items-center gap-4 mb-8">
        <div>
            <p class="text-sm text-[#40e0d0] font-semibold mb-2">
                ADMINISTRATION
            </p>
            <h1 class="text-2xl font-bold text-white">
                Delivery Persons
            </h1>
            <p class="text-sm text-[#9b95aa] mt-2">
                Manage ProxiGo delivery persons.
            </p>
        </div>

        <a href="Livreur.php?action=add" class="livreur-primary-btn">
            + Add Delivery Person
        </a>
    </div>

    <?php if ($flash): ?>
        <div class="livreur-alert <?= $flash['type'] === 'success' ? 'livreur-success' : 'livreur-error' ?>">
            <?= htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <div class="livreur-card">
        <div class="livreur-table-wrapper">
            <table class="livreur-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Full Name</th>
                        <th>Phone</th>
                        <th>Zone</th>
                        <th>Vehicle</th>
                        <th>Availability</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (empty($livreurs)): ?>
                        <tr>
                            <td colspan="8" class="text-center py-8 text-[#9b95aa]">
                                No delivery persons found.
                            </td>
                        </tr>
                    <?php else: ?>

                        <?php foreach ($livreurs as $livreur): ?>
                            <tr>
                                <td><?= (int) $livreur['id'] ?></td>

                                <td>
                                    <?= htmlspecialchars($livreur['username'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($livreur['nom'], ENT_QUOTES, 'UTF-8') ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($livreur['telephone'], ENT_QUOTES, 'UTF-8') ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($livreur['zone'], ENT_QUOTES, 'UTF-8') ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($livreur['vehicule'] ?? '-', ENT_QUOTES, 'UTF-8') ?>
                                </td>

                                <td>
    <?php if ((int) $livreur['disponibilite'] === 1): ?>
        <span class="livreur-status livreur-available">Available</span>
    <?php else: ?>
        <span class="livreur-status livreur-unavailable">Unavailable</span>
    <?php endif; ?>

    <form method="POST" action="Livreur.php?action=availability" class="mt-2">
        <input type="hidden" name="csrf_token"
            value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

        <input type="hidden" name="id" value="<?= (int) $livreur['id'] ?>">

        <input type="hidden" name="disponibilite"
            value="<?= (int) $livreur['disponibilite'] === 1 ? 0 : 1 ?>">

        <button type="submit" class="livreur-edit">
            <?= (int) $livreur['disponibilite'] === 1
                ? 'Set Unavailable'
                : 'Set Available' ?>
        </button>
    </form>
</td>
                                <td>
                                    <div class="flex flex-wrap gap-3 items-center">
                                        <a class="livreur-edit"
                                           href="Livreur.php?action=edit&id=<?= (int) $livreur['id'] ?>">
                                            Edit
                                        </a>

                                        <form method="POST"
                                              action="Livreur.php?action=delete"
                                              onsubmit="return confirm('Are you sure you want to delete this delivery person?');">

                                            <input type="hidden" name="csrf_token"
                                                value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

                                            <input type="hidden" name="id"
                                                value="<?= (int) $livreur['id'] ?>">

                                            <button type="submit" class="livreur-delete">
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
$title = 'Delivery Persons';
$activePage = 'livreurs';
require __DIR__ . '/../layout_admin.php';
?>
