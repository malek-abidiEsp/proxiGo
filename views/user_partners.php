<?php
ob_start();

$escape = static function ($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

// Automatic partner logo detection
$getPartnerLogo = static function (string $name): ?string {

    $logos = [
        'carrefour'        => 'carrefour.png',
        'monoprix'         => 'monoprix.png',
        'magasin general'  => 'mg.png',
        'magasin général'  => 'mg.png',
        'aziza'            => 'aziza.png',
        'decathlon'        => 'decathlon.png',
        'géant'            => 'geant.png',
        'geant'            => 'geant.png',
        'lidl'             => 'lidl.png',
        'auchan'           => 'auchan.png',
        'nike'             => 'nike.png',
        'adidas'           => 'adidas.png',
        'zara'             => 'zara.png',
        'samsung'          => 'samsung.png',
        'coca-cola'        => 'cocacola.png',
        'coca cola'        => 'cocacola.png',
        'amazon'           => 'amazon.png'
    ];

    foreach ($logos as $brand => $logo) {

        if (mb_stripos($name, $brand) !== false) {

            $path = 'assets/images/partners/' . $logo;

            if (is_file(__DIR__ . '/../' . $path)) {
                return $path;
            }
        }
    }

    return null;
};

?>

<style>

.partners-public .intro {
    color: #a5a0b5;
    margin-bottom: 24px;
}

/* Search */

.partners-public .partner-search {
    display: flex;
    flex-direction: row;
    align-items: end;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 28px;
}

.partners-public .partner-search div {
    flex: 1 1 220px;
}

.partners-public .partner-search button {
    width: auto;
    margin: 0;
}

.partners-public .partner-search a {
    color: #40e0d0;
    padding: 14px 8px;
}

/* Partner cards */

.partners-public .partner-grid {
    display: grid;
    grid-template-columns: repeat(
        auto-fit,
        minmax(min(100%, 240px), 1fr)
    );
    gap: 20px;
}

.partners-public .partner-card {
    background: #111528;
    border: 1px solid #292d40;
    border-radius: 14px;
    padding: 24px;
    overflow-wrap: anywhere;
    transition: all .25s ease;
}

.partners-public .partner-card:hover {
    transform: translateY(-5px);
    border-color: #40e0d0;
    box-shadow: 0 8px 25px rgba(64, 224, 208, .08);
}

/* Partner logos */

.partners-public .partner-logo {
    display: block;
    width: 120px;
    height: 80px;
    object-fit: contain;
    background: #ffffff;
    padding: 10px;
    border-radius: 12px;
    margin-bottom: 20px;
}

/* Default icon */

.partners-public .partner-icon {
    width: 120px;
    height: 80px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #1c2035;
    border-radius: 12px;
    font-size: 35px;
    margin-bottom: 20px;
}

.partners-public .partner-card h2 {
    color: #40e0d0;
    font-size: 19px;
    margin: 0 0 12px;
}

.partners-public .partner-card p {
    color: #d8def5;
    margin: 16px 0 0;
}

.partners-public .badge-active {
    display: inline-block;
    padding: 6px 12px;
    background: #153322;
    color: #79d99b;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
}

/* Responsive */

@media (max-width: 600px) {

    .partners-public .partner-search {
        flex-direction: column;
        align-items: stretch;
    }

    .partners-public .partner-search div {
        flex: auto;
    }

    .partners-public .partner-search button {
        width: 100%;
    }

    .partners-public .partner-search a {
        text-align: center;
    }
}

</style>

<main class="container wide partners-public">

    <h1>Our Partners</h1>

    <p class="intro">
        Discover the businesses collaborating with ProxiGo.
    </p>

    <!-- Search form -->

    <form method="GET"
          action="index.php"
          class="partner-search">

        <input type="hidden"
               name="action"
               value="user_partners">

        <div>

            <label for="search">
                Search by partner name
            </label>

            <input type="search"
                   id="search"
                   name="search"
                   value="<?= $escape($search ?? '') ?>"
                   placeholder="Search partners..."
                   maxlength="100">

        </div>

        <button type="submit">
            Search
        </button>

        <a href="index.php?action=user_partners">
            Reset
        </a>

    </form>

    <!-- Partner listing -->

    <?php if (empty($partners)): ?>

        <p class="intro">
            No active partners found.
        </p>

    <?php else: ?>

        <div class="partner-grid">

            <?php foreach ($partners as $partner): ?>

                <?php
                $logo = $getPartnerLogo($partner->getName());
                ?>

                <article class="partner-card">

                    <!-- Automatic logo -->

                    <?php if ($logo !== null): ?>

                        <img class="partner-logo"
                             src="<?= $escape($logo) ?>"
                             alt="<?= $escape($partner->getName()) ?>"
                             loading="lazy">

                    <?php else: ?>

                        <div class="partner-icon"
                             aria-hidden="true">

                            &#129309;

                        </div>

                    <?php endif; ?>

                    <!-- Partner name -->

                    <h2>
                        <?= $escape($partner->getName()) ?>
                    </h2>

                    <!-- Partner status -->

                    <span class="badge badge-active">
                        Active partner
                    </span>

                </article>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</main>

<?php

$content = ob_get_clean();

$title = 'Our Partners - ProxiGo';

require __DIR__ . '/layout.php';