<?php if (!$c): ?>
  <section class="pg-hero">
    <h1>Ouvrez votre boutique sur ProxiGo</h1>
    <p>Vous êtes commerçant ? Créez votre boutique : après validation par l'administrateur, vos produits seront visibles dans le catalogue.</p>
    <p><a class="pg-btn" href="<?= e(url('front', 'maboutique', 'create')) ?>">Créer ma boutique</a></p>
  </section>
<?php else: ?>
  <section class="pg-hero">
    <h1>🏪 <?= e($c['nom_boutique']) ?> <span class="pg-badge <?= e($c['statut']) ?>"><?= e(statut_label($c['statut'])) ?></span></h1>
    <p>
      <?php if ($c['statut'] === 'en_attente'): ?>Votre boutique est en attente de validation par l'administrateur.
      <?php elseif ($c['statut'] === 'valide'): ?>Votre boutique est visible dans le catalogue.
      <?php else: ?>Votre boutique est suspendue : contactez l'administrateur.<?php endif; ?>
    </p>
    <p class="hint"><?= e($c['adresse']) ?>, <?= e($c['ville']) ?> · <?= e($c['email']) ?> · <?= e($c['telephone']) ?></p>
    <p>
      <a class="pg-btn outline" href="<?= e(url('front', 'maboutique', 'edit')) ?>">Modifier mes informations</a>
      <?php if ($c['statut'] === 'valide'): ?>
        <a class="pg-btn" href="<?= e(url('front', 'boutique', 'commercant', ['id' => $c['id']])) ?>">Voir ma boutique</a>
      <?php endif; ?>
    </p>
  </section>

  <h2>Mes produits (<?= count($produits) ?>)</h2>
  <div class="pg-panel">
  <table>
    <thead><tr><th>Produit</th><th>Catégorie</th><th>Prix</th><th>Stock</th><th>Visible</th></tr></thead>
    <tbody>
    <?php if (!$produits): ?><tr><td colspan="5" class="pg-empty">Aucun produit pour le moment (l'administrateur les ajoute à votre boutique).</td></tr><?php endif; ?>
    <?php foreach ($produits as $p): ?>
      <tr>
        <td><?= e($p['nom']) ?></td><td><?= e($p['categorie'] ?? '') ?></td>
        <td><?= $p['prix_promo'] !== null ? '<b>' . e(dt($p['prix_promo'])) . '</b> <s class="hint">' . e(dt($p['prix'])) . '</s>' : e(dt($p['prix'])) ?></td>
        <td><?= (int)$p['stock'] ?></td>
        <td><span class="pg-badge <?= $p['actif'] ? 'ok' : 'ko' ?>"><?= $p['actif'] ? 'Oui' : 'Non' ?></span></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  </div>
<?php endif; ?>
