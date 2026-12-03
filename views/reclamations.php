<?php
ob_start();
?>

<div class="container wide" style="max-width: 1000px; margin: 55px auto; padding: 40px;">
    <?php if (!empty($flash)): ?>
        <div class="alert <?= $flash['type'] === 'success' ? 'alert-success' : 'alert-error' ?>">
            <?= htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <div style="display: flex; justify-content: space-between; align-items: center; gap: 20px; margin-bottom: 30px; flex-wrap: wrap;">
        <div>
            <p style="color: #40e0d0; font-weight: 700; letter-spacing: 2px; font-size: 12px; margin-bottom: 10px;">PROXIGO SUPPORT</p>
            <h1 style="font-size: 30px; margin: 0 0 8px;">My complaints</h1>
            <p style="color: #817e84; margin: 0;">Follow your complaints and read our answers.</p>
        </div>
        <a href="index.php?action=reclamation_create" class="btn" style="background: #40e0d0; color: #03010e; padding: 12px 22px; border-radius: 8px; text-decoration: none; font-weight: 700;">
            + New complaint
        </a>
    </div>

    <?php if (empty($list)): ?>
        <div style="padding: 28px; background: #0b0c17; border: 1px solid #202128; border-radius: 14px; color: #817e84;">
            You have no complaints yet.
        </div>
    <?php endif; ?>

    <?php foreach ($list as $r): ?>
        <?php
            $statut = $r['statut'];
            $statutClass = $statut === 'traitee' ? 'rec-done' : ($statut === 'en cours' ? 'rec-progress' : 'rec-wait');
        ?>
        <div style="padding: 24px; background: #151326; border: 1px solid #292342; border-radius: 14px; margin-bottom: 18px;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; flex-wrap: wrap;">
                <h2 style="margin: 0 0 8px; font-size: 20px; color: #dad4de;">
                    <?= htmlspecialchars($r['sujet'], ENT_QUOTES, 'UTF-8') ?>
                    <small style="color: #937aff; font-size: 13px;">(<?= htmlspecialchars($r['type'], ENT_QUOTES, 'UTF-8') ?>)</small>
                </h2>
                <span class="rec-badge <?= $statutClass ?>"><?= htmlspecialchars($statut, ENT_QUOTES, 'UTF-8') ?></span>
            </div>

            <p style="color: #c5c0d0; margin: 0 0 10px;"><?= nl2br(htmlspecialchars($r['description'], ENT_QUOTES, 'UTF-8')) ?></p>
            <p style="color: #817e84; font-size: 13px; margin: 0 0 14px;"><?= htmlspecialchars($r['date_creation'], ENT_QUOTES, 'UTF-8') ?></p>

            <?php foreach ($reclamationController->getReponses((int) $r['id']) as $rep): ?>
                <div style="background: rgba(64, 224, 208, 0.08); border-left: 3px solid #40e0d0; padding: 12px 14px; border-radius: 8px; margin-bottom: 10px;">
                    <strong style="color: #40e0d0; font-size: 13px;">Answer (<?= htmlspecialchars($rep['date_reponse'], ENT_QUOTES, 'UTF-8') ?>)</strong><br>
                    <span style="color: #e5e5e5;"><?= nl2br(htmlspecialchars($rep['message'], ENT_QUOTES, 'UTF-8')) ?></span>
                </div>
            <?php endforeach; ?>

            <div style="display: flex; gap: 10px; margin-top: 14px; align-items: center;">
                <?php if ($statut === 'en attente'): ?>
                    <a class="btn btn-sm btn-outline" href="index.php?action=reclamation_edit&id=<?= (int) $r['id'] ?>">Edit</a>
                <?php endif; ?>

                <?php if ($statut !== 'traitee'): ?>
                    <form method="POST" action="index.php?action=reclamation_delete" class="inline"
                          data-confirm="Delete this complaint?" style="margin: 0;">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                        <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<style>
.rec-badge { display: inline-block; padding: 5px 12px; border-radius: 20px; font-size: 11px; font-weight: 700; }
.rec-wait { color: #ffc766; background: rgba(255, 199, 102, 0.12); }
.rec-progress { color: #937aff; background: rgba(147, 122, 255, 0.14); }
.rec-done { color: #40e0a0; background: rgba(64, 224, 160, 0.12); }
</style>

<script src="assets/confirm.js"></script>

<?php
$content = ob_get_clean();
$title = 'My Complaints - ProxiGo';
require __DIR__ . '/layout.php';