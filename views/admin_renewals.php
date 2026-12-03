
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
    color: #111827;
    margin: 0 0 8px;
}

.renewals-heading p {
    color: #6b7280;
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
    background: #e0e7ff;
    color: #4f46e5;
    border-radius: 10px;
    font-size: 22px;
}

.renewals-icon.red {
    background: #fee2e2;
    color: #dc2626;
}

.renewals-icon.orange {
    background: #fef3c7;
    color: #d97706;
}

.renewals-icon.green {
    background: #dcfce7;
    color: #16a34a;
}

.renewals-stats .value.red {
    color: #dc2626;
}

.renewals-stats .value.orange {
    color: #d97706;
}

.renewals-stats .value.green {
    color: #16a34a;
}

.renewals-notice {
    padding: 16px;
    margin-bottom: 24px;
    background: #eef2ff;
    border: 1px solid #e0e7ff;
    border-radius: 10px;
    color: #4f46e5;
    font-size: 13px;
    line-height: 1.6;
}

.renewals-card {
    margin-bottom: 24px;
}

.renewals-description {
    color: #6b7280;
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
    background: #f9fafb;
}

.renewals-contract-title {
    color: #111827;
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
    background: #fee2e2;
    color: #dc2626;
}

.renewals-badge.expiring_soon {
    background: #fef3c7;
    color: #b45309;
}

.renewals-badge.renewed {
    background: #e0e7ff;
    color: #4f46e5;
}

.renewals-empty {
    padding: 30px;
    text-align: center;
    color: #6b7280;
}

.renewals-empty-icon {
    font-size: 30px;
    color: #16a34a;
    margin-bottom: 10px;
}

.renewals-days {
    font-weight: 600;
}

.renewals-days.red {
    color: #dc2626;
}

.renewals-days.orange {
    color: #d97706;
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
