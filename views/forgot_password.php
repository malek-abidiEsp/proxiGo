
<?php
ob_start();
?>

<div class="container" style="max-width: 460px; margin: 75px auto; padding: 42px;">
    <div style="text-align: center; margin-bottom: 32px;">
        <h2 style="color: #40e0d0; font-size: 32px; font-weight: 700; margin-bottom: 12px;">ProxiGo</h2>
        <h1 style="margin-bottom: 10px; font-size: 28px;">Forgot Password?</h1>
        <p style="color: #817e84; margin: 0;">Enter your email to reset your password.</p>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <?php foreach ($errors as $error): ?>
                <div><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($successMessage)): ?>
        <div class="alert alert-success">
            <?= htmlspecialchars($successMessage, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($resetLink)): ?>
        <div style="background: rgba(64, 224, 208, 0.08); border: 1px solid #40e0d0; border-radius: 10px; padding: 16px; margin-top: 18px;">
            <p style="color: #40e0d0; font-weight: 600; margin-top: 0;">Development Reset Link</p>
            <p style="color: #817e84; font-size: 13px;">This link is displayed only for local testing. It expires in 30 minutes.</p>
            <a href="<?= htmlspecialchars($resetLink, ENT_QUOTES, 'UTF-8') ?>" style="color: #40e0d0; word-break: break-all;">
                <?= htmlspecialchars($resetLink, ENT_QUOTES, 'UTF-8') ?>
            </a>
        </div>
    <?php endif; ?>

    <form method="POST" action="index.php?action=forgot_password" style="margin-top: 24px;">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

        <label for="email">Email address</label>
        <input
            type="email"
            id="email"
            name="email"
            autocomplete="email"
            placeholder="Enter your email"
            required
            maxlength="150"
            style="width: 100%; box-sizing: border-box;"
        >

        <button type="submit" style="width: 100%; margin-top: 20px;">
            Generate Reset Link
        </button>
    </form>

    <div class="switch-link" style="margin-top: 24px;">
        <a href="index.php?action=login">Back to Login</a>
    </div>
</div>

<?php
$content = ob_get_clean();
$title = 'Forgot Password - ProxiGo';
require __DIR__ . '/layout.php';
