<?php
require_once __DIR__ . '/_helpers.php';
$v = fn(string $k, string $d = '') => h($old[$k] ?? $d);
ob_start();
require __DIR__ . '/_orders_css.php';
?>
<style>#checkout-form{font-size:14px}#checkout-page h1{font-size:28px!important;line-height:1.2}#checkout-form h3{font-size:17px}#checkout-form .ord-card{padding:20px}#checkout-form .ord-field input,#checkout-form .ord-field textarea,#checkout-form .ord-field select{font-size:14px}#checkout-form .ord-field label{font-size:14px}#checkout-form p[style*="font-size:20px"]{font-size:16px!important}</style>
<div class="ord-wrap" id="checkout-page">
    <p class="ord-tag">PROXIGO</p>
    <h1 style="margin:0 0 20px">Checkout</h1>

    <?php foreach (['panier', 'stock', 'serveur'] as $k): if (!empty($errors[$k])): ?>
        <div class="ord-alert err"><?= h($errors[$k]) ?></div>
    <?php endif; endforeach; ?>

    <form method="POST" action="index.php?action=checkout" id="checkout-form" novalidate>
        <input type="hidden" name="csrf_token" value="<?= h($csrfToken) ?>">
        <div class="ord-grid">
            <div>
                <div class="ord-card">
                    <h3 style="margin-top:0">Delivery</h3>
                    <div class="ord-field">
                        <label for="adresse">Delivery address</label>
                        <textarea id="adresse" name="adresse" rows="3" maxlength="255"><?= $v('adresse') ?></textarea>
                        <?php if (!empty($errors['adresse'])): ?><div class="err"><?= h($errors['adresse']) ?></div><?php endif; ?>
                    </div>
                    <div class="ord-field">
                        <label for="telephone">Phone</label>
                        <input id="telephone" name="telephone" value="<?= $v('telephone') ?>" placeholder="20 123 456">
                        <?php if (!empty($errors['telephone'])): ?><div class="err"><?= h($errors['telephone']) ?></div><?php endif; ?>
                    </div>
                </div>

                <div class="ord-card">
                    <h3 style="margin-top:0">Payment</h3>
                    <div class="ord-field">
                        <label for="methode">Méthode</label>
                        <select id="methode" name="methode">
                            <option value="carte" <?= ($old['methode'] ?? 'carte') === 'carte' ? 'selected' : '' ?>>Card payment (test simulation)</option>
                            <option value="livraison" <?= ($old['methode'] ?? '') === 'livraison' ? 'selected' : '' ?>>Cash on delivery</option>
                        </select>
                        <?php if (!empty($errors['methode'])): ?><div class="err"><?= h($errors['methode']) ?></div><?php endif; ?>
                    </div>

                    <p id="online-note" style="color:#817e84;font-size:13px;margin:0">Test simulation: no real payment will be processed and no banking information will be requested.</p>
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
                <button class="ord-btn" type="submit" style="width:100%">Place order</button>
            </div>
        </div>
    </form>
</div>
<?php
$content = ob_get_clean();
$title = 'Checkout - ProxiGo';


