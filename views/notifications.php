<?php
ob_start();
?>

<div class="container wide" style="max-width: 1000px; margin: 55px auto; padding: 30px 20px;">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px; margin-bottom: 35px;">
        <div>
            <p style="color: #40e0d0; font-weight: 600; margin-bottom: 10px;">PROXIGO ACCOUNT</p>
            <h1 style="font-size: 32px; margin: 0 0 10px;">Notifications</h1>
            <p style="color: #817e84; margin: 0;">Stay updated with your account activity.</p>
        </div>

        <div style="padding: 16px 22px; background: #151326; border: 1px solid #292342; border-radius: 12px;">
            <span style="color: #817e84;">Unread notifications</span>
            <strong style="display: block; color: #40e0d0; font-size: 26px; margin-top: 5px;">
                <?= (int) $unreadCount ?>
            </strong>
        </div>
    </div>

    <?php if ($unreadCount > 0): ?>
        <form method="POST" action="index.php?action=mark_all_notifications_read" style="margin-bottom: 22px; text-align: right;">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
            <button type="submit" style="padding: 11px 18px; background: #40e0d0; color: #10111b; border: none; border-radius: 8px; font-weight: 700; cursor: pointer;">
                Mark all as read
            </button>
        </form>
    <?php endif; ?>

    <?php if (empty($notifications)): ?>
        <div style="padding: 55px 25px; text-align: center; background: #151326; border: 1px solid #292342; border-radius: 14px;">
            <div style="font-size: 42px; margin-bottom: 15px;">??</div>
            <h2 style="margin: 0 0 10px;">No notifications yet</h2>
            <p style="color: #817e84; margin: 0;">You will see your account updates here.</p>
        </div>
    <?php else: ?>
        <div style="display: flex; flex-direction: column; gap: 14px;">
            <?php foreach ($notifications as $notification): ?>
                <?php
                    $isRead = (int) $notification['is_read'] === 1;
                    $type = $notification['type'] ?? 'info';
                    $typeColor = $type === 'warning' ? '#f0b45b' : ($type === 'success' ? '#40e0a0' : '#937aff');
                ?>

                <div style="padding: 22px; background: <?= $isRead ? '#10111b' : '#151326' ?>; border: 1px solid <?= $isRead ? '#252535' : '#40e0d0' ?>; border-radius: 13px; display: flex; justify-content: space-between; align-items: flex-start; gap: 20px; flex-wrap: wrap;">
                    <div style="flex: 1; min-width: 220px;">
                        <div style="display: flex; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 10px;">
                            <h3 style="margin: 0; font-size: 17px; color: #f1f0f5;">
                                <?= htmlspecialchars($notification['title'], ENT_QUOTES, 'UTF-8') ?>
                            </h3>

                            <span style="padding: 4px 9px; border-radius: 20px; font-size: 11px; font-weight: 700; color: <?= $typeColor ?>; background: <?= $typeColor ?>18;">
                                <?= htmlspecialchars(ucfirst($type), ENT_QUOTES, 'UTF-8') ?>
                            </span>

                            <?php if (!$isRead): ?>
                                <span style="padding: 4px 9px; border-radius: 20px; font-size: 11px; font-weight: 700; color: #40e0d0; background: #40e0d018;">
                                    NEW
                                </span>
                            <?php endif; ?>
                        </div>

                        <p style="color: #c3c0cc; line-height: 1.6; margin: 0 0 12px;">
                            <?= nl2br(htmlspecialchars($notification['message'], ENT_QUOTES, 'UTF-8')) ?>
                        </p>

                        <span style="color: #817e84; font-size: 12px;">
                            <?= htmlspecialchars($notification['created_at'], ENT_QUOTES, 'UTF-8') ?>
                        </span>
                    </div>

                    <?php if (!$isRead): ?>
                        <form method="POST" action="index.php?action=mark_notification_read">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                            <input type="hidden" name="notification_id" value="<?= (int) $notification['id'] ?>">
                            <button type="submit" style="padding: 9px 14px; background: transparent; color: #40e0d0; border: 1px solid #40e0d0; border-radius: 8px; cursor: pointer; font-weight: 600;">
                                Mark as read
                            </button>
                        </form>
                    <?php else: ?>
                        <span style="color: #817e84; font-size: 12px;">Read</span>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php
$content = ob_get_clean();
$title = 'Notifications - ProxiGo';

if ($user->getRoleId() === 1) {
    $activePage = 'notifications';
    require __DIR__ . '/layout_admin.php';
} else {
    require __DIR__ . '/layout.php';
}
