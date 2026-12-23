<?php
ob_start();
?>
<?php
$sortLink = function (string $col, string $label) use ($sort, $dir): string {
    $next  = ($sort === $col && $dir === 'ASC') ? 'desc' : 'asc';
    $arrow = $sort === $col ? ($dir === 'ASC' ? ' ▲' : ' ▼') : '';
    return '<a class="sort-link" href="index.php?action=admin_reclamations&sort=' . $col . '&dir=' . $next . '">'
         . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . $arrow . '</a>';
};
?>

<?php if (!empty($flash)): ?>
    <div class="alert <?= $flash['type'] === 'success' ? 'alert-success' : 'alert-error' ?>">
        <?= htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') ?>
    </div>
<?php endif; ?>

<div class="users-page-header">
    <div>
        <span class="users-page-tag">PROXIGO ADMIN</span>
        <h2>Manage Complaints</h2>
        <p>Read complaints, answer them and close them.</p>
    </div>
</div>

<div class="card users-management-card">
    <div class="card-head">
        <div>
            <h2>All Complaints</h2>
            <p><?= count($rows) ?> complaints</p>
        </div>
    </div>

    <div class="users-table-wrapper">
        <table>
        <thead>
                <tr>
                    <th><?= $sortLink('id', 'ID') ?></th>
                    <th>User</th>
                    <th><?= $sortLink('sujet', 'Subject') ?></th>
                    <th>Description</th>
                    <th><?= $sortLink('statut', 'Status') ?></th>
                    <th>Answers</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($rows as $r): ?>
                <?php
                    $statut = $r->getStatut();
                    $statutClass = $statut === 'traitee' ? 'status-active' : ($statut === 'en cours' ? 'rec-progress' : 'rec-wait');
                ?>
                <tr>
                    <td>#<?= $r->getId() ?></td>
                    <td>#<?= $r->getUserId() ?></td>
                    <td class="user-name"><?= htmlspecialchars($r->getSujet(), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars(mb_strimwidth($r->getDescription(), 0, 80, '...'), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><span class="status-badge <?= $statutClass ?>"><?= htmlspecialchars($statut, ENT_QUOTES, 'UTF-8') ?></span></td>

                    <!-- Toutes les réponses dans UNE seule case -->
                    <td class="answers-col">
                        <?php if (empty($r->getReponses())): ?>
                            —
                        <?php else: ?>
                            <?php foreach ($r->getReponses() as $i => $rep): ?>
                                <div class="answer-item">
                                    <small class="answer-date">#<?= $i + 1 ?> · <?= htmlspecialchars($rep->getDateReponse(), ENT_QUOTES, 'UTF-8') ?></small>

                                    <?php if ($statut !== 'traitee'): ?>
                                        <form method="POST" action="index.php?action=admin_reponse_update" class="inline answer-form js-answer" novalidate>
                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                            <input type="hidden" name="id_reponse" value="<?= $rep->getId() ?>">
                                            <input type="text" name="message" value="<?= htmlspecialchars($rep->getMessage(), ENT_QUOTES, 'UTF-8') ?>" class="answer-input">
                                            <button type="submit" class="btn btn-sm btn-outline">Edit</button>
                                            <small class="js-answer-error" style="color:#ff7373"></small>
                                        </form>
                                        <form method="POST" action="index.php?action=admin_reponse_delete" class="inline" data-confirm="Delete this answer?">
                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                            <input type="hidden" name="id_reponse" value="<?= $rep->getId() ?>">
                                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                        </form>
                                    <?php else: ?>
                                        <p style="margin: 4px 0;"><?= nl2br(htmlspecialchars($rep->getMessage(), ENT_QUOTES, 'UTF-8')) ?></p>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </td>

                    <td class="actions-col">
                        <?php if ($statut !== 'traitee'): ?>
                            <form method="POST" action="index.php?action=admin_reclamation_answer" class="inline answer-form js-answer" novalidate>
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                <input type="hidden" name="id" value="<?= $r->getId() ?>">
                                <input type="text" name="message" placeholder="New answer" class="answer-input">
                                <button type="submit" class="btn btn-sm btn-outline">Answer</button>
                                <small class="js-answer-error" style="color:#ff7373"></small>
                            </form>

                            <form method="POST" action="index.php?action=admin_reclamation_close" class="inline" data-confirm="Close this complaint?">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                <input type="hidden" name="id" value="<?= $r->getId() ?>">
                                <button type="submit" class="btn btn-sm btn-unblock">Close</button>
                            </form>

                            <form method="POST" action="index.php?action=admin_reclamation_delete" class="inline" data-confirm="Delete this complaint permanently?">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                <input type="hidden" name="id" value="<?= $r->getId() ?>">
                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        <?php else: ?>
                            <span style="color: #817e84; font-size: 12px;">Closed</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<style>
.users-page-header { display: flex; justify-content: space-between; align-items: center; gap: 20px; margin-bottom: 25px; }
.users-page-tag { color: #40e0d0; font-size: 12px; font-weight: 700; letter-spacing: 2px; }
.users-page-header h2 { color: #dad4de; font-size: 27px; margin: 9px 0 6px; }
.users-page-header p, .card-head p { color: #9692a5; font-size: 14px; margin: 0; }
.users-management-card { padding: 24px; }
.card-head { margin-bottom: 22px; }
.card-head h2 { color: #dad4de; font-size: 20px; margin: 0 0 7px; }
.users-table-wrapper { width: 100%; overflow-x: auto; }
.users-table-wrapper table { width: 100%; border-collapse: collapse; min-width: 950px; }
.users-table-wrapper th { color: #9692a5; font-size: 12px; text-transform: uppercase; letter-spacing: 0.6px; text-align: left; padding: 15px 12px; border-bottom: 1px solid rgba(147, 122, 255, 0.2); }
.users-table-wrapper td { color: #c5c0d0; font-size: 13px; padding: 16px 12px; border-bottom: 1px solid rgba(147, 122, 255, 0.1); vertical-align: top; }
.users-table-wrapper tbody tr:hover { background: rgba(147, 122, 255, 0.06); }
.user-name { color: #40e0d0 !important; font-weight: 600; }
.status-badge { display: inline-block; padding: 5px 10px; border-radius: 20px; font-size: 11px; font-weight: 700; }
.status-active { color: #40e0a0; background: rgba(64, 224, 160, 0.12); }
.rec-wait { color: #ffc766; background: rgba(255, 199, 102, 0.12); }
.rec-progress { color: #937aff; background: rgba(147, 122, 255, 0.14); }
.actions-col { display: flex; flex-direction: column; gap: 8px; min-width: 260px; }
.actions-col form { margin: 0; display: flex; gap: 8px; }
.answer-input { flex: 1; padding: 7px 10px; background: #151326; color: #e5e5e5; border: 1px solid #292342; border-radius: 8px; font-size: 12px; }
.btn-unblock { background: rgba(64, 224, 160, 0.12) !important; color: #40e0a0 !important; border: 1px solid rgba(64, 224, 160, 0.3) !important; }
.sort-link { color: #9692a5; text-decoration: none; }
.sort-link:hover { color: #40e0d0; }
.answers-col { min-width: 280px; }
.answer-item { padding: 8px 0; border-bottom: 1px dashed rgba(147, 122, 255, 0.2); }
.answer-item:last-child { border-bottom: none; }
.answer-date { display: block; color: #817e84; margin-bottom: 4px; }
.answer-item form { margin: 0 0 6px; display: flex; gap: 8px; }
.sort-link { color: #9692a5; text-decoration: none; }
.sort-link:hover { color: #40e0d0; }
.answers-col { min-width: 280px; }
.answer-item { padding: 8px 0; border-bottom: 1px dashed rgba(147, 122, 255, 0.2); }
.answer-item:last-child { border-bottom: none; }
.answer-date { display: block; color: #817e84; margin-bottom: 4px; }
.answer-item form { margin: 0 0 6px; display: flex; gap: 8px; }
</style>

<script src="assets/confirm.js"></script>
<script src="assets/admin-reclamation.js"></script>

<?php
$content = ob_get_clean();
$title = 'Manage Complaints - ProxiGo';
$activePage = 'reclamations';
require __DIR__ . '/layout_admin.php';