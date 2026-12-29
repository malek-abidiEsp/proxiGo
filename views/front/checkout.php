<?php
require_once __DIR__ . '/_helpers.php';
$v = fn(string $k, string $d = '') => h($old[$k] ?? $d);
ob_start();
require __DIR__ . '/_orders_css.php';
?>
<div class="ord-wrap">
    <p class="ord-tag">PROXIGO</p>
    <h1 style="margin:0 0 20px">Validation de la commande</h1>

    <?php foreach (['panier', 'stock', 'serveur'] as $k): if (!empty($errors[$k])): ?>
        <div class="ord-alert err"><?= h($errors[$k]) ?></div>
    <?php endif; endforeach; ?>

    <form method="POST" action="index.php?action=checkout" id="checkout-form" novalidate>
        <input type="hidden" name="csrf_token" value="<?= h($csrfToken) ?>">
        <div class="ord-grid">
            <div>
                <div class="ord-card">
                    <h3 style="margin-top:0">Livraison</h3>
                    <div class="ord-field">
                        <label for="adresse">Adresse de livraison</label>
                        <textarea id="adresse" name="adresse" rows="3" maxlength="255"><?= $v('adresse') ?></textarea>
                        <?php if (!empty($errors['adresse'])): ?><div class="err"><?= h($errors['adresse']) ?></div><?php endif; ?>
                    </div>
                    <div class="ord-field">
                        <label for="telephone">Téléphone</label>
                        <input id="telephone" name="telephone" value="<?= $v('telephone') ?>" placeholder="20 123 456">
                        <?php if (!empty($errors['telephone'])): ?><div class="err"><?= h($errors['telephone']) ?></div><?php endif; ?>
                    </div>
                </div>

                <div class="ord-card">
                    <h3 style="margin-top:0">Paiement</h3>
                    <div class="ord-field">
                        <label for="methode">Méthode</label>
                        <select id="methode" name="methode">
                            <option value="carte" <?= ($old['methode'] ?? 'carte') === 'carte' ? 'selected' : '' ?>>Paiement en ligne (service de paiement)</option>
                            <option value="livraison" <?= ($old['methode'] ?? '') === 'livraison' ? 'selected' : '' ?>>Paiement à la livraison</option>
                        </select>
                        <?php if (!empty($errors['methode'])): ?><div class="err"><?= h($errors['methode']) ?></div><?php endif; ?>
                    </div>

                    <p id="online-note" style="color:#817e84;font-size:13px;margin:0">Le paiement en ligne est pris en charge par un service de paiement externe : aucune donnée de carte n'est saisie ni stockée sur ProxiGo.</p>
                </div>
            </div>

            <div class="ord-card" style="align-self:start">
                <h3 style="margin-top:0">Récapitulatif</h3>
                <?php foreach ($cart['lignes'] as $l): ?>
                    <div style="display:flex;justify-content:space-between;margin-bottom:8px">
                        <span><?= h($l['nom']) ?> × <?= (int)$l['qte'] ?></span><span><?= money($l['sous_total']) ?></span>
                    </div>
                <?php endforeach; ?>
                <hr style="border-color:#292342">
                <p style="font-size:20px;display:flex;justify-content:space-between;margin:0 0 18px"><span>Total</span><strong style="color:#40e0d0"><?= money($cart['total']) ?></strong></p>
                <button class="ord-btn" type="submit" style="width:100%">Confirmer la commande</button>
            </div>
        </div>
    </form>
</div>
<script>
document.getElementById('checkout-form').addEventListener('submit', function (e) {
    var f = this, errs = [];
    if (f.adresse.value.trim().length < 10) errs.push("Adresse de livraison trop courte (10 caractères minimum).");
    if (!/^(\+216)?[2459]\d{7}$/.test(f.telephone.value.replace(/[\s.-]/g, ''))) errs.push("Numéro de téléphone tunisien invalide.");
    if (['carte', 'livraison'].indexOf(f.methode.value) === -1) errs.push("Méthode de paiement invalide.");
    if (errs.length) { e.preventDefault(); alert(errs.join("\n")); }
});
</script>
<?php
$content = ob_get_clean();
$title = 'Commande - ProxiGo';
require __DIR__ . '/../layout.php';
