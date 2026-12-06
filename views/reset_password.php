
<?php
ob_start();

$validTokenFormat = preg_match('/^[a-f0-9]{64}$/', $token);
?>

<div class="container" style="max-width: 460px; margin: 75px auto; padding: 42px;">
    <div style="text-align: center; margin-bottom: 32px;">
        <h2 style="color: #40e0d0; font-size: 32px; font-weight: 700; margin-bottom: 12px;">ProxiGo</h2>
        <h1 style="margin-bottom: 10px; font-size: 28px;">Reset Password</h1>
        <p style="color: #817e84; margin: 0;">Choose a new password for your account.</p>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <?php foreach ($errors as $error): ?>
                <div><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if (!$validTokenFormat): ?>
        <div class="alert alert-error">
            This password reset link is invalid or has expired.
        </div>
        <div class="switch-link">
            <a href="index.php?action=forgot_password">Request a new reset link</a>
        </div>
    <?php else: ?>
        <form method="POST" action="index.php?action=reset_password&amp;token=<?= urlencode($token) ?>">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

            <label for="password">New password</label>
            <input
                type="password"
                id="password"
                name="password"
                autocomplete="new-password"
                placeholder="Enter your new password"
                minlength="8"
                required
                style="width: 100%; box-sizing: border-box;"
            >

            <label for="password_confirm" style="margin-top: 16px;">Confirm new password</label>
            <input
                type="password"
                id="password_confirm"
                name="password_confirm"
                autocomplete="new-password"
                placeholder="Confirm your new password"
                minlength="8"
                required
                style="width: 100%; box-sizing: border-box;"
            >

            <button type="submit" style="width: 100%; margin-top: 22px;">
                Reset Password
            </button>
        </form>
    <?php endif; ?>

    <div class="switch-link" style="margin-top: 24px;">
        <a href="index.php?action=login">Back to Login</a>
    </div>
</div>

<?php
$content = ob_get_clean();
$title = 'Reset Password - ProxiGo';
require __DIR__ . '/layout.php';
