<div class="pg-form" style="margin:40px auto">
  <h1>Connexion</h1>
  <?php if ($error): ?><div class="pg-alert error"><?= e($error) ?></div><?php endif; ?>
  <form method="post" data-validate="login">
    <?= csrf() ?>
    <div class="field"><label for="login">Email ou nom d'utilisateur</label><input type="text" id="login" name="login" value="<?= e($_POST['login'] ?? '') ?>"><div class="err"></div></div>
    <div class="field"><label for="password">Mot de passe</label><input type="password" id="password" name="password"><div class="err"></div></div>
    <button class="pg-btn" type="submit">Se connecter</button>
  </form>
</div>
