
<?php

ob_start();

$escape = static function ($value): string {
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
};

// Partnership statistics

$totalPartners = count($allPartners);
$totalContracts = count($allContracts);

$activePartners = 0;
$partnersWithContracts = 0;
$totalAlerts = 0;

// Group contracts by partner

$contractsByPartner = [];

foreach ($allContracts as $contract) {

    $partnerId = (int) $contract['partner_id'];

    $contractsByPartner[$partnerId][] = $contract;

    if (
        in_array(
            $contract['display_status'],
            ['expired', 'expiring_soon'],
            true
        )
    ) {
        $totalAlerts++;
    }
}

foreach ($allPartners as $partner) {

    if ($partner->getStatus() === 'active') {
        $activePartners++;
    }

    if (!empty($contractsByPartner[$partner->getId()])) {
        $partnersWithContracts++;
    }
}

?>

<style>

/* PAGE HEADING */

.tracking-heading {
    margin-bottom: 25px;
}

.tracking-heading h2 {
    font-size: 24px;
    color: #f5f7ff;
    font-weight: 700;
    margin: 0 0 8px;
}

.tracking-heading p {
    color: #a5a0b5;
    font-size: 14px;
    margin: 0;
}

/* STATISTICS */

.tracking-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 20px;
    margin-bottom: 28px;
}

.tracking-stat {
    position: relative;
    padding: 24px 75px 24px 24px;
    min-height: 125px;
}

.tracking-icon {
    position: absolute;
    right: 16px;
    top: 18px;
    width: 45px;
    height: 45px;

    display: flex;
    align-items: center;
    justify-content: center;

    background: #20243a;
    color: #b5a3ff;

    border-radius: 12px;
    font-size: 21px;
}

.tracking-icon.green {
    background: #153322;
    color: #79d99b;
}

.tracking-icon.orange {
    background: #362819;
    color: #f3c96b;
}

.tracking-stats .value.orange {
    color: #f3c96b;
}

.tracking-stats .value.green {
    color: #79d99b;
}

.tracking-stats .value.accent {
    color: #40e0d0;
}

.tracking-stats .label {
    color: #a5a0b5;
}

/* DESCRIPTION */

.tracking-description {
    color: #a5a0b5;
    font-size: 14px;
    margin-bottom: 22px;
    line-height: 1.6;
}

/* INFORMATION BOX */

.tracking-notice {
    padding: 16px 20px;
    margin-bottom: 24px;

    background: rgba(147, 122, 255, 0.08);
    border: 1px solid rgba(147, 122, 255, 0.25);

    border-radius: 12px;
    color: #c9beff;

    font-size: 13px;
    line-height: 1.7;
}

/* TABLE */

.tracking-table-wrapper {
    width: 100%;
    overflow-x: auto;
}

.tracking-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 900px;
}

.tracking-table th {
    color: #a5a0b5;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    padding: 15px 12px;
    white-space: nowrap;
}

.tracking-table td {
    padding: 16px 12px;
    color: #e5e5e5;
    border-bottom: 1px solid #202128;
    vertical-align: middle;
}

.tracking-table tbody tr {
    transition: background .2s ease;
}

.tracking-table tbody tr:hover {
    background: #151a31;
}

.tracking-table tbody tr:last-child td {
    border-bottom: none;
}

.tracking-table .tracking-partner {
    font-weight: 600;
    color: #40e0d0;
}

/* COUNT BADGES */

.tracking-count {
    display: inline-block;
    min-width: 34px;
    text-align: center;
    padding: 6px 11px;

    background: #20243a;
    color: #e5e5e5;

    border: 1px solid #30354d;
    border-radius: 8px;

    font-size: 13px;
    font-weight: 600;
}

.tracking-count.green {
    background: #153322;
    color: #79d99b;
    border-color: #245638;
}

.tracking-count.orange {
    background: #362819;
    color: #f3c96b;
    border-color: #594123;
}

.tracking-count.red {
    background: #351818;
    color: #ff7777;
    border-color: #572525;
}

.tracking-count.purple {
    background: #252044;
    color: #b5a3ff;
    border-color: #41366b;
}

.tracking-count.blue {
    background: #172b42;
    color: #8ab4ff;
    border-color: #29496b;
}

/* PARTNER STATUS */

.tracking-table .badge-active {
    background: #153322;
    color: #79d99b;
    border: 1px solid #245638;
}

.tracking-table .badge-inactive {
    background: #351818;
    color: #ff7777;
    border: 1px solid #572525;
}

/* BUTTONS */

.tracking-table .btn-outline {
    background: transparent;
    color: #40e0d0;
    border: 1px solid #40e0d0;
    border-radius: 8px;
    white-space: nowrap;
}

.tracking-table .btn-outline:hover {
    background: rgba(64, 224, 208, 0.1);
}

/* EMPTY TABLE */

.tracking-table .tracking-empty {
    text-align: center;
    padding: 35px;
    color: #a5a0b5;
}

/* RESPONSIVE DESIGN */

@media (max-width: 1100px) {

    .tracking-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

}

@media (max-width: 768px) {

    .tracking-stats {
        grid-template-columns: 1fr;
        gap: 14px;
    }

    .tracking-heading h2 {
        font-size: 22px;
    }

    .tracking-notice {
        padding: 14px;
    }

}

</style>

<!-- PAGE HEADING -->

<div class="tracking-heading">

    <h2>Partnership tracking</h2>

    <p>
        Monitor your business partnerships and contract activity.
    </p>

</div>

<!-- STATISTICS -->

<div class="tracking-stats">

    <div class="stat-card tracking-stat">

        <div class="tracking-icon">
            &#129309;
        </div>

        <div class="label">Total partners</div>

        <div class="value accent">
            <?= $totalPartners ?>
        </div>

    </div>

    <div class="stat-card tracking-stat">

        <div class="tracking-icon green">
            &#10003;
        </div>

        <div class="label">Active partners</div>

        <div class="value green">
            <?= $activePartners ?>
        </div>

    </div>

    <div class="stat-card tracking-stat">

        <div class="tracking-icon">
            &#128196;
        </div>

        <div class="label">Total contracts</div>

        <div class="value accent">
            <?= $totalContracts ?>
        </div>

    </div>

    <div class="stat-card tracking-stat">

        <div class="tracking-icon orange">
            &#9888;
        </div>

        <div class="label">Contract alerts</div>

        <div class="value orange">
            <?= $totalAlerts ?>
        </div>

    </div>

</div>

<!-- INFORMATION -->

<div class="tracking-notice">

    &#8505;

    <?= $partnersWithContracts ?> of <?= $totalPartners ?>
    partner(s) have associated contracts.

    Contract alerts include expired contracts and contracts
    expiring within the next 30 days.

</div>

<!-- PARTNERSHIP TRACKING TABLE -->

<div class="card">

    <div class="card-head">

        <h2>Partnership overview</h2>

        <a href="index.php?action=admin_partners"
           class="btn btn-outline">

            View partners

        </a>

    </div>

    <p class="tracking-description">

        Monitor contract activity and expiration alerts
        for each business partner.

    </p>

    <div class="tracking-table-wrapper">

    <table class="tracking-table">

        <thead>

            <tr>
                <th>Partner</th>
                <th>Status</th>
                <th>Total contracts</th>
                <th>Active</th>
                <th>Expiring soon</th>
                <th>Expired</th>
                <th>Renewed</th>
                <th>Upcoming</th>
                <th>Actions</th>
            </tr>

        </thead>

        <tbody>

        <?php if (empty($allPartners)): ?>

            <tr>

                <td colspan="9" class="tracking-empty">

                    No partnerships found.

                </td>

            </tr>

        <?php else: ?>

            <?php foreach ($allPartners as $partner): ?>

                <?php

                $partnerContracts =
                    $contractsByPartner[$partner->getId()] ?? [];

                $counts = [
                    'active' => 0,
                    'expiring_soon' => 0,
                    'expired' => 0,
                    'renewed' => 0,
                    'upcoming' => 0
                ];

                foreach ($partnerContracts as $contract) {

                    $status = $contract['display_status'];

                    if (isset($counts[$status])) {
                        $counts[$status]++;
                    }
                }

                ?>

                <tr>

                    <td class="tracking-partner">

                        <?= $escape($partner->getName()) ?>

                    </td>

                    <td>

                        <span class="badge <?= $partner->getStatus() === 'active'
                            ? 'badge-active'
                            : 'badge-inactive' ?>">

                            <?= $escape(
                                ucfirst($partner->getStatus())
                            ) ?>

                        </span>

                    </td>

                    <td>

                        <span class="tracking-count purple">
                            <?= count($partnerContracts) ?>
                        </span>

                    </td>

                    <td>

                        <span class="tracking-count green">
                            <?= $counts['active'] ?>
                        </span>

                    </td>

                    <td>

                        <span class="tracking-count orange">
                            <?= $counts['expiring_soon'] ?>
                        </span>

                    </td>

                    <td>

                        <span class="tracking-count red">
                            <?= $counts['expired'] ?>
                        </span>

                    </td>

                    <td>

                        <span class="tracking-count purple">
                            <?= $counts['renewed'] ?>
                        </span>

                    </td>

                    <td>

                        <span class="tracking-count blue">
                            <?= $counts['upcoming'] ?>
                        </span>

                    </td>

                    <td class="actions">

                        <a class="btn btn-sm btn-outline"
                           href="index.php?action=admin_contracts&amp;search=<?= rawurlencode($partner->getName()) ?>">

                            View contracts

                        </a>

                    </td>

                </tr>

            <?php endforeach; ?>

        <?php endif; ?>

        </tbody>

    </table>

    </div>

</div>

<?php

$content = ob_get_clean();

$title = 'Partnership Tracking';

$activePage = 'partnership_tracking';

require __DIR__ . '/layout_admin.php';
