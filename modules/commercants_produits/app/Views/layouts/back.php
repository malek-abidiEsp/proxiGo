<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ProxiGo — Back Office</title>
  <link rel="icon" href="<?= e(asset('images/favicon.png')) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter+Tight:wght@400;500;700&family=Urbanist:wght@600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(asset('CSS/automark.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('CSS/proxigo-responsive.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('CSS/commerce.css')) ?>">
</head>
<body class="pg">
  <div class="pg-admin">
    <aside class="pg-sidebar">
      <img src="<?= e(asset('images/ProxiGo.png')) ?>" alt="ProxiGo">
      <nav>
        <a class="<?= ($active ?? '') === 'dashboard' ? 'active' : '' ?>" href="<?= e(url('back', 'dashboard')) ?>">📊 Dashboard</a>
        <a class="<?= ($active ?? '') === 'commercants' ? 'active' : '' ?>" href="<?= e(url('back', 'commercant')) ?>">🏪 Merchants</a>
        <a class="<?= ($active ?? '') === 'produits' ? 'active' : '' ?>" href="<?= e(url('back', 'produit')) ?>">📦 Products</a>
        <a class="<?= ($active ?? '') === 'categories' ? 'active' : '' ?>" href="<?= e(url('back', 'categorie')) ?>">🏷️ Categories</a>
        <a href="<?= e(url('front', 'boutique')) ?>">🌐 View Front Office</a>
        <?php if (PG_INTEGRATED): ?><a href="index.php?action=admin">⬅ Admin area</a><?php endif; ?>
      </nav>
      <div class="foot">
        Logged in: <b><?= e(current_username()) ?></b><br>
        <a href="<?= e(logout_url()) ?>">Log out</a>
      </div>
    </aside>
    <section class="pg-main">
      <?php if ($flash): ?><div class="pg-alert <?= e($flash['type']) ?>"><?= e($flash['msg']) ?></div><?php endif; ?>
      <?= $content ?>
    </section>
  </div>
  <script src="<?= e(asset('js/validation.js')) ?>"></script>
</body>
</html>
