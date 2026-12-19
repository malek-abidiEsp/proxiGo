<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ProxiGo — Back Office</title>
  <link rel="icon" href="assets/images/favicon.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter+Tight:wght@400;500;700&family=Urbanist:wght@600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/CSS/automark.css">
  <link rel="stylesheet" href="assets/CSS/proxigo-responsive.css">
  <link rel="stylesheet" href="assets/CSS/commerce.css">
</head>
<body class="pg">
  <div class="pg-admin">
    <aside class="pg-sidebar">
      <img src="assets/images/ProxiGo.png" alt="ProxiGo">
      <nav>
        <a class="<?= ($active ?? '') === 'commercants' ? 'active' : '' ?>" href="<?= e(url('back', 'commercant')) ?>">🏪 Commerçants</a>
        <a class="<?= ($active ?? '') === 'produits' ? 'active' : '' ?>" href="<?= e(url('back', 'produit')) ?>">📦 Produits</a>
        <a href="<?= e(url('front', 'boutique')) ?>">🌐 Voir le Front Office</a>
      </nav>
      <div class="foot">
        Connecté : <b><?= e($_SESSION['user']['username'] ?? '') ?></b><br>
        <a href="<?= e(url('front', 'auth', 'logout')) ?>">Déconnexion</a>
      </div>
    </aside>
    <section class="pg-main">
      <?php if ($flash): ?><div class="pg-alert <?= e($flash['type']) ?>"><?= e($flash['msg']) ?></div><?php endif; ?>
      <?= $content ?>
    </section>
  </div>
  <script src="assets/js/validation.js"></script>
</body>
</html>
