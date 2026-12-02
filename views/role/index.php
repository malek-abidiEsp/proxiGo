
<?php
$csrfToken = $authController->getCsrfToken();
$flash = $flash ?? null;
ob_start();
?>

<style>
    .roles-page {
        width: 100%;
        max-width: 1500px;
        margin: 0 auto;
        padding: clamp(16px, 3vw, 36px);
    }

    .roles-card {
        width: 100%;
        padding: clamp(20px, 3vw, 34px);
        border: 1px solid rgba(255,255,255,.1);
        border-radius: 20px;
        background: #0b0c17;
    }

    .roles-table {
        width: 100%;
        border-collapse: collapse;
    }

    .roles-table th,
    .roles-table td {
        padding: 18px 16px;
    }

    .roles-actions {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 10px;
    }

    .roles-actions a,
    .roles-actions button {
        white-space: nowrap;
    }

    .roles-flash {
        padding: 16px 20px;
        margin-bottom: 24px;
        border-radius: 12px;
        font-size: 14px;
        line-height: 1.6;
    }

    .roles-flash.success {
        color: #40e0d0;
        background: rgba(64,224,208,.10);
        border: 1px solid rgba(64,224,208,.25);
    }

    .roles-flash.error {
        color: #f87171;
        background: rgba(248,113,113,.10);
        border: 1px solid rgba(248,113,113,.25);
    }

    @media (max-width: 768px) {
        .roles-page {
            padding: 16px;
        }

        .roles-header {
            flex-direction: column;
            align-items: stretch !important;
        }

        .roles-add {
            width: 100%;
            text-align: center;
        }

        .roles-card {
            padding: 18px;
            border-radius: 16px;
        }

        .roles-table th,
        .roles-table td {
            padding: 13px 10px;
        }

        .roles-actions {
            flex-direction: column;
            align-items: stretch;
        }

        .roles-actions a,
        .roles-actions button {
            width: 100%;
            text-align: center;
        }
    }

    @media (max-width: 480px) {
        .roles-page {
            padding: 12px;
        }

        .roles-card {
            padding: 14px;
        }

        .roles-table th,
        .roles-table td {
            padding: 11px 8px;
            font-size: 12px;
        }
    }
</style>

<div class="roles-page">

    <?php if (!empty($flash) && is_array($flash)): ?>
        <?php
            $flashType = ($flash['type'] ?? '') === 'success' ? 'success' : 'error';
            $flashMessage = $flash['message'] ?? '';
        ?>

        <?php if ($flashMessage !== ''): ?>
            <div class="roles-flash <?= $flashType ?>" role="alert">
                <?= htmlspecialchars($flashMessage, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <div class="roles-header flex flex-wrap items-center justify-between gap-5 mb-8">
        <div>
            <p class="mb-2 text-sm font-semibold text-[#40e0d0]">ADMINISTRATION</p>
            <h1 class="text-2xl font-bold text-white">Roles Management</h1>
            <p class="mt-2 text-sm text-[#9b95aa]">
                Manage the roles available in ProxiGo.
            </p>
        </div>

        <a
            href="Role.php?action=add"
            class="roles-add rounded-xl bg-[#40e0d0] px-6 py-3 font-semibold text-[#03010e] hover:opacity-90"
        >
            + Add New Role
        </a>
    </div>

    <div class="roles-card">
        <div class="mb-7">
            <h2 class="text-lg font-semibold text-white">All Roles</h2>
            <p class="mt-2 text-sm text-[#9b95aa]">
                <?= count($roles) ?> role(s) found
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="roles-table text-left">
                <thead>
                    <tr class="border-b border-white/10 text-sm text-[#9b95aa]">
                        <th class="font-medium">ID</th>
                        <th class="font-medium">Role Name</th>
                        <th class="text-right font-medium">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (empty($roles)): ?>
                        <tr>
                            <td colspan="3" class="py-12 text-center text-[#9b95aa]">
                                No roles found.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($roles as $role): ?>
                            <tr class="border-b border-white/5 last:border-0 hover:bg-white/[0.02]">
                                <td class="text-sm text-[#9b95aa]">
                                    <?= (int) $role['id'] ?>
                                </td>

                                <td>
                                    <span class="inline-block rounded-lg border border-[#937aff]/20 bg-[#937aff]/10 px-3 py-2 text-sm font-medium text-[#b9a8ff]">
                                        <?= htmlspecialchars($role['name'], ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                </td>

                                <td>
                                    <div class="roles-actions">
                                        <a
                                            href="Role.php?action=edit&id=<?= (int) $role['id'] ?>"
                                            class="rounded-lg border border-[#937aff]/30 px-4 py-2 text-sm text-[#b9a8ff] hover:bg-[#937aff]/10"
                                        >
                                            Edit
                                        </a>

                                        <form
                                            method="POST"
                                            action="Role.php?action=delete"
                                            onsubmit="return confirm('Are you sure you want to delete this role?')"
                                        >
                                            <input
                                                type="hidden"
                                                name="csrf_token"
                                                value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
                                            >

                                            <input
                                                type="hidden"
                                                name="id"
                                                value="<?= (int) $role['id'] ?>"
                                            >

                                            <button
                                                type="submit"
                                                class="rounded-lg border border-red-500/20 px-4 py-2 text-sm text-red-400 hover:bg-red-500/10"
                                            >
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
$title = 'Roles Management';
$activePage = 'roles';
require __DIR__ . '/../layout_admin.php';
?>
