
<?php

ob_start();

$escape = static function ($value): string {
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
};

// Renewal statistics

$expiredContracts = [];
$expiringContracts = [];
$renewedContracts = [];

foreach ($allContracts as $contract) {

    $status = $contract['display_status'];

    if ($status === 'expired') {
        $expiredContracts[] = $contract;
    }

    if ($status === 'expiring_soon') {
        $expiringContracts[] = $contract;
    }

    if (
        $contract['status'] === 'renewed' ||
        !empty($contract['renewal_date'])
    ) {
        $renewedContracts[] = $contract;
    }
}

$pendingContracts = array_merge(
    $expiredContracts,
    $expiringContracts
);

?>

<style>

.renewals-heading {
    margin-bottom: 25px;
}

.renewals-heading h2 {
    font-size: 24px;
    color: #f5f7ff;
    margin: 0 0 8px;
}

.renewals-heading p {
    color: #a5a0b5;
    font-size: 14px;
    margin: 0;
}

.renewals-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 20px;
    margin-bottom: 28px;
}

.renewals-stat {
    position: relative;
    padding-right: 60px;
}

.renewals-icon {
    position: absolute;
    top: 18px;
    right: 16px;
    width: 40px;
    height: 40px;
    display: flex;
    justify-content: center;
    align-items: center;
    background: #252044;
    color: #b5a3ff;
    border-radius: 10px;
    font-size: 22px;
}

.renewals-icon.red {
    background: #351818;
    color: #ff7777;
}

.renewals-icon.orange {
    background: #362819;
    color: #f3c96b;
}

.renewals-icon.green {
    background: #153322;
    color: #79d99b;
}

.renewals-stats .value.red {
    color: #ff7777;
}

.renewals-stats .value.orange {
    color: #f3c96b;
}

.renewals-stats .value.green {
    color: #79d99b;
}

.renewals-notice {
    padding: 16px;
    margin-bottom: 24px;
    background: #18142a;
    border: 1px solid #252044;
    border-radius: 10px;
    color: #b5a3ff;
    font-size: 13px;
    line-height: 1.6;
}

.renewals-card {
    margin-bottom: 24px;
}

.renewals-description {
    color: #a5a0b5;
    font-size: 13px;
    margin-bottom: 22px;
}

.renewals-table-wrapper {
    overflow-x: auto;
}

.renewals-table {
    width: 100%;
}

.renewals-table tbody tr:hover {
    background: #151a31;
}

.renewals-contract-title {
    color: #f5f7ff;
    font-weight: 600;
}

.renewals-badge {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    white-space: nowrap;
}

.renewals-badge.expired {
    background: #351818;
    color: #ff7777;
}

.renewals-badge.expiring_soon {
    background: #362819;
    color: #f3c96b;
}

.renewals-badge.renewed {
    background: #252044;
    color: #b5a3ff;
}

.renewals-empty {
    padding: 30px;
    text-align: center;
    color: #a5a0b5;
}

.renewals-empty-icon {
    font-size: 30px;
    color: #79d99b;
    margin-bottom: 10px;
}

.renewals-days {
    font-weight: 600;
}

.renewals-days.red {
    color: #ff7777;
}

.renewals-days.orange {
    color: #f3c96b;
}

@media (max-width: 1100px) {

    .renewals-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

}

@media (max-width: 768px) {

    .renewals-stats {
        grid-template-columns: 1fr;
    }

}


/* Dark theme refinements */
.renewals-table .renewals-contract-title { color: #40e0d0; }
.renewals-table { min-width: 780px; border-collapse: collapse; }
.renewals-table-wrapper { width: 100%; overflow-x: auto; }
.renewals-table th { white-space: nowrap; }
.renewals-table .btn-success { background: #153322; color: #79d99b; border: 1px solid #245638; white-space: nowrap; }
.renewals-table .btn-success:hover { background: #245638; color: #b7f7ca; }
.renewals-badge.expired { border: 1px solid #572525; }
.renewals-badge.expiring_soon { border: 1px solid #594123; }
.renewals-badge.renewed { border: 1px solid #41366b; }
.renewals-notice { border-color: #41366b; color: #c9beff; }
.renewals-stats .renewals-stat { padding-right: 65px; min-height: 125px; }
.renewals-card .card-head { flex-wrap: wrap; }
</style>

<!-- PAGE HEADING -->

<div class="renewals-heading">

    <h2>Contract renewals</h2>

    <p>
        Manage contract extensions and monitor upcoming
        renewal deadlines.
    </p>

</div>

<!-- STATISTICS -->

<div class="renewals-stats">

    <div class="stat-card renewals-stat">

        <div class="renewals-icon">&#8635;</div>

        <div class="label">Renewal candidates</div>

        <div class="value accent">

            <?= count($pendingContracts) ?>

        </div>

    </div>

    <div class="stat-card renewals-stat">

        <div class="renewals-icon red">&#10005;</div>

        <div class="label">Expired contracts</div>

        <div class="value red">

            <?= count($expiredContracts) ?>

        </div>

    </div>

    <div class="stat-card renewals-stat">

        <div class="renewals-icon orange">&#9888;</div>

        <div class="label">Expiring soon</div>

        <div class="value orange">

            <?= count($expiringContracts) ?>

        </div>

    </div>

    <div class="stat-card renewals-stat">

        <div class="renewals-icon green">&#10003;</div>

        <div class="label">Renewed contracts</div>

        <div class="value green">

            <?= count($renewedContracts) ?>

        </div>

    </div>

</div>

<!-- INFORMATION -->

<div class="renewals-notice">

    &#8505; Expired contracts and contracts expiring
    within the next 30 days are displayed as renewal
    candidates.

    Renew a contract to extend its duration.

</div>

<!-- CONTRACTS TO RENEW -->

<div class="card renewals-card">

    <div class="card-head">

        <h2>Contracts to renew</h2>

        <a href="index.php?action=admin_contracts"
           class="btn btn-outline">

            All contracts

        </a>

    </div>

    <p class="renewals-description">

        Review contracts requiring attention
        and extend their expiration dates.

    </p>

    <div class="renewals-table-wrapper">

        <table class="renewals-table">

            <thead>

                <tr>
                    <th>Contract</th>
                    <th>Partner</th>
                    <th>End date</th>
                    <th>Remaining days</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>

            </thead>

            <tbody>

            <?php if (empty($pendingContracts)): ?>

                <tr>

                    <td colspan="6" class="renewals-empty">

                        <div class="renewals-empty-icon">
                            &#10003;
                        </div>

                        No contracts currently require renewal.

                    </td>

                </tr>

            <?php else: ?>

                <?php foreach ($pendingContracts as $contract): ?>

                    <?php

                    $isExpired =
                        $contract['display_status'] === 'expired';

                    $days = (int) $contract['days_remaining'];

                    ?>

                    <tr>

                        <td class="renewals-contract-title">

                            <?= $escape($contract['title']) ?>

                        </td>

                        <td>

                            <?= $escape($contract['partner_name']) ?>

                        </td>

                        <td>

                            <?= $escape($contract['end_date']) ?>

                        </td>

                        <td>

                            <span class="renewals-days <?= $isExpired
                                ? 'red'
                                : 'orange' ?>">

                                <?= $isExpired
                                    ? abs($days) . ' days overdue'
                                    : $days . ' days left' ?>

                            </span>

                        </td>

                        <td>

                            <span class="renewals-badge <?= $isExpired
                                ? 'expired'
                                : 'expiring_soon' ?>">

                                <?= $isExpired
                                    ? 'Expired'
                                    : 'Expiring soon' ?>

                            </span>

                        </td>

                        <td>

                            <a class="btn btn-sm btn-success"
                               href="index.php?action=admin_contract_renew&amp;id=<?= (int) $contract['id'] ?>">

                                &#8635; Renew

                            </a>

                        </td>

                    </tr>

                <?php endforeach; ?>

            <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

<!-- RENEWED CONTRACTS -->

<div class="card renewals-card">

    <div class="card-head">

        <h2>Previously renewed contracts</h2>

    </div>

    <p class="renewals-description">

        View contracts marked as renewed or having
        a recorded renewal date.

    </p>

    <div class="renewals-table-wrapper">

        <table class="renewals-table">

            <thead>

                <tr>
                    <th>Contract</th>
                    <th>Partner</th>
                    <th>Last renewal date</th>
                    <th>Current end date</th>
                    <th>Actions</th>
                </tr>

            </thead>

            <tbody>

            <?php if (empty($renewedContracts)): ?>

                <tr>

                    <td colspan="5" class="renewals-empty">

                        No renewed contracts found.

                    </td>

                </tr>

            <?php else: ?>

                <?php foreach ($renewedContracts as $contract): ?>

                    <tr>

                        <td class="renewals-contract-title">

                            <?= $escape($contract['title']) ?>

                        </td>

                        <td>

                            <?= $escape($contract['partner_name']) ?>

                        </td>

                        <td>

                            <?= $escape(
                                $contract['renewal_date'] ?: 'Not recorded'
                            ) ?>

                        </td>

                        <td>

                            <?= $escape($contract['end_date']) ?>

                        </td>

                        <td>

                            <a class="btn btn-sm btn-outline"
                               href="index.php?action=admin_contract_edit&amp;id=<?= (int) $contract['id'] ?>">

                                View / Edit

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

$title = 'Contract Renewals';

$activePage = 'renewals';

require __DIR__ . '/layout_admin.php';
