<?php
ob_start();
$escape = static function ($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};
?>
<style>
.partners-public .intro { color: #a5a0b5; margin-bottom: 24px; }
.partners-public .partner-search { display: flex; flex-direction: row; align-items: end; gap: 12px; flex-wrap: wrap; margin-bottom: 28px; }
.partners-public .partner-search div { flex: 1 1 220px; }
.partners-public .partner-search button { width: auto; margin: 0; }
.partners-public .partner-search a { color: #40e0d0; padding: 14px 8px; }
.partners-public .partner-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 240px), 1fr)); gap: 20px; }
.partners-public .partner-card { background: #111528; border: 1px solid #292d40; border-radius: 14px; padding: 24px; overflow-wrap: anywhere; }
.partners-public .partner-icon { font-size: 28px; margin-bottom: 12px; }
.partners-public .partner-card h2 { color: #40e0d0; font-size: 19px; margin: 0 0 12px; }
.partners-public .partner-card p { color: #d8def5; margin: 16px 0 0; }
</style>
<main class="container wide partners-public">
    <h1>Our Partners</h1>
    <p class="intro">Discover the businesses collaborating with ProxiGo.</p>
    <form method="GET" action="index.php" class="partner-search">
        <input type="hidden" name="action" value="user_partners">
        <div>
            <label for="search">Search by partner name</label>
            <input type="search" id="search" name="search" value="<?= $escape($search) ?>" placeholder="Search partners..." maxlength="100">
        </div>
        <button type="submit">Search</button>
        <a href="index.php?action=user_partners">Reset</a>
    </form>
    <?php if (empty($partners)): ?>
        <p class="intro">No active partners found.</p>
    <?php else: ?>
        <div class="partner-grid">
            <?php foreach ($partners as $partner): ?>
                <article class="partner-card">
                    <div class="partner-icon" aria-hidden="true">&#129309;</div>
                    <h2><?= $escape($partner->getName()) ?></h2>
                    <span class="badge badge-active">Active partner</span>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>
<?php
$content = ob_get_clean();
$title = 'Our Partners - ProxiGo';
require __DIR__ . '/layout.php';
