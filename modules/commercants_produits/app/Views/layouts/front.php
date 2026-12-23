<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ProxiGo — Vos commerçants de proximité</title>
  <link rel="icon" href="<?= e(asset('images/favicon.png')) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter+Tight:wght@400;500;700&family=Urbanist:wght@600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(asset('CSS/automark.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('CSS/proxigo-responsive.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('CSS/commerce.css')) ?>">
</head>
<body class="pg">
  <header class="pg-topnav">
    <a href="<?= e(url('front', 'boutique')) ?>"><img src="<?= e(asset('images/ProxiGo.png')) ?>" alt="ProxiGo"></a>
    <nav class="links">
      <a href="<?= e(url('front', 'boutique')) ?>">Catalogue</a>
      <a href="<?= e(url('front', 'maboutique')) ?>">Ma boutique</a>
      <?php if (is_logged()): ?>
        <?php if (is_admin()): ?><a href="<?= e(url('back', 'commercant')) ?>">Back Office</a><?php endif; ?>
        <span><?= e(current_username()) ?></span>
        <a class="pg-btn sm outline" href="<?= e(logout_url()) ?>">Déconnexion</a>
      <?php else: ?>
        <a class="pg-btn sm" href="<?= e(login_url()) ?>">Connexion</a>
      <?php endif; ?>
    </nav>
  </header>
  <main class="pg-wrap">
    <?php if ($flash): ?><div class="pg-alert <?= e($flash['type']) ?>"><?= e($flash['msg']) ?></div><?php endif; ?>
    <?= $content ?>
  </main>
  <script src="<?= e(asset('js/validation.js')) ?>"></script>
</body>
</html>
