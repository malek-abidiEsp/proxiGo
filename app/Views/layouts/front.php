<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ProxiGo — Vos commerçants de proximité</title>
  <link rel="icon" href="assets/images/favicon.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter+Tight:wght@400;500;700&family=Urbanist:wght@600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/CSS/automark.css">
  <link rel="stylesheet" href="assets/CSS/proxigo-responsive.css">
  <link rel="stylesheet" href="assets/CSS/commerce.css">
</head>
<body class="pg">
  <header class="pg-topnav">
    <a href="<?= e(url('front', 'boutique')) ?>"><img src="assets/images/ProxiGo.png" alt="ProxiGo"></a>
    <nav class="links">
      <a href="<?= e(url('front', 'boutique')) ?>">Catalogue</a>
      <?php if (!empty($_SESSION['user'])): ?>
        <?php if ((int)$_SESSION['user']['role_id'] === 1): ?><a href="<?= e(url('back', 'commercant')) ?>">Back Office</a><?php endif; ?>
        <span><?= e($_SESSION['user']['username']) ?></span>
        <a class="pg-btn sm outline" href="<?= e(url('front', 'auth', 'logout')) ?>">Déconnexion</a>
      <?php else: ?>
        <a class="pg-btn sm" href="<?= e(url('front', 'auth', 'login')) ?>">Connexion</a>
      <?php endif; ?>
    </nav>
  </header>
  <main class="pg-wrap">
    <?php if ($flash): ?><div class="pg-alert <?= e($flash['type']) ?>"><?= e($flash['msg']) ?></div><?php endif; ?>
    <?= $content ?>
  </main>
  <script src="assets/js/validation.js"></script>
</body>
</html>
