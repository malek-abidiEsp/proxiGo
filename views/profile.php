
<?php
ob_start();

$profilePicture = $user->getProfilePicture();
$pictureUrl = $profilePicture
    ? htmlspecialchars($profilePicture, ENT_QUOTES, 'UTF-8')
    : null;
?>

<div class="container wide" style="width: calc(100% - 60px); max-width: 1400px; margin: 55px auto; padding: 40px;">

    <div style="margin-bottom: 35px;">
        <p style="color: #40e0d0; font-weight: 600; margin-bottom: 10px;">PROXIGO ACCOUNT</p>
        <h1 style="font-size: 26px; margin-bottom: 10px;">My Profile</h1>
        <p style="color: #817e84; margin: 0;">
            Manage your personal information and password.
        </p>
    </div>

    <div style="padding: 25px; margin-bottom: 25px; background: #151326; border: 1px solid #292342; border-radius: 14px;">
        <h2 style="font-size: 20px; margin-top: 0;">
            Welcome, <?= htmlspecialchars($user->getUsername(), ENT_QUOTES, 'UTF-8') ?>!
        </h2>
        <span class="badge <?= $user->getRoleId() === 1 ? 'badge-admin' : 'badge-user' ?>">
            Role: <?= $user->getRoleId() === 1 ? 'Admin' : 'User' ?>
        </span>
    </div>

    <?php if (!empty($flash)): ?>
        <div class="alert <?= $flash['type'] === 'success' ? 'alert-success' : 'alert-error' ?>">
            <?= htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error" role="alert">
            <?php foreach ($errors as $error): ?>
                <div><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div style="padding: 28px; margin-bottom: 25px; background: #0b0c17; border: 1px solid #202128; border-radius: 14px;">
        <h2 style="font-size: 20px; margin-top: 0;">Profile Picture</h2>
        <p style="color: #817e84;">Upload a picture to personalize your account.</p>

        <div style="display: flex; align-items: center; gap: 25px; flex-wrap: wrap; margin-bottom: 22px;">
            <?php if ($pictureUrl): ?>
                <img
                    src="<?= $pictureUrl ?>"
                    alt="Profile picture"
                    style="width: 110px; height: 110px; border-radius: 50%; object-fit: cover; border: 3px solid #40e0d0;"
                >
            <?php else: ?>
                <div style="width: 110px; height: 110px; border-radius: 50%; background: #292342; border: 3px solid #40e0d0; display: flex; align-items: center; justify-content: center; font-size: 38px; color: #40e0d0;">
                    <?= strtoupper(substr($user->getUsername(), 0, 1)) ?>
                </div>
            <?php endif; ?>

            <div>
                <p style="color: #e5e5e5; font-weight: 600; margin-bottom: 7px;">
                    <?= htmlspecialchars($user->getUsername(), ENT_QUOTES, 'UTF-8') ?>
                </p>
                <p style="color: #817e84; font-size: 13px; margin: 0;">
                    JPG, PNG or WEBP · Maximum size: 2 MB
                </p>
            </div>
        </div>

        <form method="POST" action="index.php?action=upload_profile_picture" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

            <label for="profile_picture">Choose a picture</label>
            <input
                type="file"
                id="profile_picture"
                name="profile_picture"
                accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                required
            >

            <button type="submit" style="width: 100%; margin-top: 15px;">
                Upload Picture
            </button>
        </form>
    </div>

    <div style="padding: 28px; margin-bottom: 25px; background: #0b0c17; border: 1px solid #202128; border-radius: 14px;">
        <h2 style="font-size: 20px; margin-top: 0; margin-bottom: 22px;">Personal Information</h2>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
            <div>
                <p style="color: #817e84; margin-bottom: 7px;">Account ID</p>
                <p style="color: #40e0d0; font-weight: 600;"><?= $user->getId() ?></p>
            </div>

            <div>
                <p style="color: #817e84; margin-bottom: 7px;">Username</p>
                <p style="color: #e5e5e5; font-weight: 600;"><?= htmlspecialchars($user->getUsername(), ENT_QUOTES, 'UTF-8') ?></p>
            </div>

            <div>
                <p style="color: #817e84; margin-bottom: 7px;">Email address</p>
                <p style="color: #e5e5e5; font-weight: 600;"><?= htmlspecialchars($user->getEmail(), ENT_QUOTES, 'UTF-8') ?></p>
            </div>

            <div>
                <p style="color: #817e84; margin-bottom: 7px;">Member since</p>
                <p style="color: #e5e5e5; font-weight: 600;"><?= htmlspecialchars($user->getCreatedAt(), ENT_QUOTES, 'UTF-8') ?></p>
            </div>
        </div>
    </div>

    <div style="padding: 28px; margin-bottom: 25px; background: #0b0c17; border: 1px solid #202128; border-radius: 14px;">
        <h2 style="font-size: 20px; margin-top: 0;">Edit Personal Information</h2>
        <p style="color: #817e84;">Update your username and email address.</p>

        <form method="POST" action="index.php?action=profile">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

            <label for="username">Username</label>
            <input type="text" id="username" name="username"
                   value="<?= htmlspecialchars($user->getUsername(), ENT_QUOTES, 'UTF-8') ?>"
                   required>

            <label for="email">Email address</label>
            <input type="email" id="email" name="email"
                   value="<?= htmlspecialchars($user->getEmail(), ENT_QUOTES, 'UTF-8') ?>"
                   required>

            <button type="submit" style="width: 100%;">Save Changes</button>
        </form>
    </div>

    <div style="padding: 28px; background: #0b0c17; border: 1px solid #202128; border-radius: 14px;">
        <h2 style="font-size: 20px; margin-top: 0;">Change Password</h2>
        <p style="color: #817e84;">Choose a new password to keep your account secure.</p>

        <form method="POST" action="index.php?action=change_password">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

            <label for="current_password">Current password</label>
            <input type="password" id="current_password" name="current_password"
                   autocomplete="current-password" required>

            <label for="new_password">New password</label>
            <input type="password" id="new_password" name="new_password"
                   minlength="8" autocomplete="new-password" required>

            <label for="confirm_password">Confirm new password</label>
            <input type="password" id="confirm_password" name="confirm_password"
                   minlength="8" autocomplete="new-password" required>

            <button type="submit" style="width: 100%;">Update Password</button>
        </form>
    </div>

</div>

<?php
$content = ob_get_clean();
$title = 'My Profile - ProxiGo';
require __DIR__ . '/layout.php';
