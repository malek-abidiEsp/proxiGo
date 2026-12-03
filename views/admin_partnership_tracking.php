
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

.tracking-heading {
    margin-bottom: 25px;
}

.tracking-heading h2 {
    font-size: 24px;
    color: #111827;
    margin: 0 0 8px;
}

.tracking-heading p {
    color: #6b7280;
    font-size: 14px;
    margin: 0;
}

.tracking-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 20px;
    margin-bottom: 28px;
}

.tracking-stat {
    position: relative;
    padding-right: 65px;
}

.tracking-icon {
    position: absolute;
    right: 16px;
    top: 18px;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #e0e7ff;
    color: #4f46e5;
    border-radius: 10px;
    font-size: 21px;
}

.tracking-icon.green {
    background: #dcfce7;
    color: #16a34a;
}

.tracking-icon.orange {
    background: #fef3c7;
    color: #b45309;
}

.tracking-stats .value.orange {
    color: #d97706;
}

.tracking-description {
    color: #6b7280;
    font-size: 13px;
    margin-bottom: 22px;
}

.tracking-table tbody tr:hover {
    background: #f9fafb;
}

.tracking-partner {
    font-weight: 600;
    color: #111827;
}

.tracking-count {
    display: inline-block;
    min-width: 30px;
    text-align: center;
    padding: 5px 10px;
    background: #f3f4f6;
    border-radius: 8px;
    font-weight: 600;
}

.tracking-count.green {
    background: #dcfce7;
    color: #16a34a;
}

.tracking-count.orange {
    background: #fef3c7;
    color: #b45309;
}

.tracking-count.red {
    background: #fee2e2;
    color: #dc2626;
}

.tracking-count.purple {
    background: #e0e7ff;
    color: #4f46e5;
}

.tracking-notice {
    padding: 16px;
    margin-bottom: 24px;
    background: #eef2ff;
    border: 1px solid #e0e7ff;
    border-radius: 10px;
    color: #4f46e5;
    font-size: 13px;
    line-height: 1.6;
}

.tracking-empty {
    text-align: center;
    padding: 30px;
    color: #6b7280;
}

@media (max-width: 1100px) {

    .tracking-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

}

@media (max-width: 768px) {

    .tracking-stats {
        grid-template-columns: 1fr;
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

        <div class="tracking-icon">&#129309;</div>

        <div class="label">Total partners</div>

        <div class="value accent">
            <?= $totalPartners ?>
        </div>

    </div>

    <div class="stat-card tracking-stat">

        <div class="tracking-icon green">&#10003;</div>

        <div class="label">Active partners</div>

        <div class="value green">
            <?= $activePartners ?>
        </div>

    </div>

    <div class="stat-card tracking-stat">

        <div class="tracking-icon">&#128196;</div>

        <div class="label">Total contracts</div>

        <div class="value accent">
            <?= $totalContracts ?>
        </div>

    </div>

    <div class="stat-card tracking-stat">

        <div class="tracking-icon orange">&#9888;</div>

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

                        <span class="tracking-count">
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

<?php

$content = ob_get_clean();

$title = 'Partnership Tracking';

$activePage = 'partnership_tracking';

require __DIR__ . '/layout_admin.php';
