<div class="pg-form" style="margin:40px auto">
  <h1>Log in</h1>
  <?php if ($error): ?><div class="pg-alert error"><?= e($error) ?></div><?php endif; ?>
  <form method="post" data-validate="login">
    <?= csrf() ?>
    <div class="field"><label for="login">Email or username</label><input type="text" id="login" name="login" value="<?= e($_POST['login'] ?? '') ?>"><div class="err"></div></div>
    <div class="field"><label for="password">Password</label><input type="password" id="password" name="password"><div class="err"></div></div>
    <button class="pg-btn" type="submit">Log in</button>
  </form>
</div>
