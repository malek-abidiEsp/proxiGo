
<?php

ob_start();

$currentEndDate = $renewContract->getEndDate();

$newEndDate = is_string($_POST['new_end_date'] ?? null)
    ? $_POST['new_end_date']
    : '';

$escape = static function ($value): string {
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
};

?>

<style>

/* Page heading */

.renew-heading {
    display: flex;
    align-items: center;
    gap: 16px;
    margin-bottom: 25px;
}

.renew-heading .heading-icon {
    width: 56px;
    height: 56px;
    flex-shrink: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    background: #e0e7ff;
    color: #4f46e5;
    border-radius: 14px;
    font-size: 30px;
}

.renew-heading h2 {
    font-size: 24px;
    color: #111827;
    margin: 0 0 6px;
}

.renew-heading p {
    font-size: 14px;
    color: #6b7280;
    margin: 0;
}

/* Form card */

.renew-form-card {
    max-width: 950px;
    padding: 30px;
}

.renew-section {
    margin-bottom: 24px;
    padding-bottom: 16px;
    border-bottom: 1px solid #e5e7eb;
}

.renew-section h3 {
    font-size: 17px;
    color: #111827;
    margin: 0 0 6px;
}

.renew-section p {
    font-size: 13px;
    color: #6b7280;
    margin: 0;
}

/* Contract summary */

.renew-summary {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 18px;
    background: #f9fafb;
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    margin-bottom: 26px;
}

.renew-summary-icon {
    width: 44px;
    height: 44px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #e0e7ff;
    color: #4f46e5;
    border-radius: 10px;
    font-size: 22px;
}

.renew-summary .summary-label {
    color: #6b7280;
    font-size: 12px;
    margin-bottom: 5px;
}

.renew-summary .summary-title {
    color: #111827;
    font-weight: 600;
    font-size: 16px;
    overflow-wrap: anywhere;
}

/* Form grid */

.renew-form-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 22px;
}

.renew-field {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.renew-field label {
    font-size: 14px;
    font-weight: 600;
    color: #374151;
}

.renew-field input {
    width: 100%;
    min-height: 44px;
    padding: 11px 14px;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    font-size: 14px;
    font-family: inherit;
    background: #ffffff;
    color: #111827;
    transition: border-color .15s, box-shadow .15s;
}

.renew-field input:focus {
    outline: none;
    border-color: #6366f1;
    box-shadow: 0 0 0 3px rgba(99,102,241,0.12);
}

.renew-field input[readonly] {
    background: #f3f4f6;
    color: #6b7280;
    cursor: default;
}

.required-mark {
    color: #dc2626;
}

.field-help {
    font-size: 12px;
    color: #6b7280;
    margin: 0;
    line-height: 1.5;
}

/* Renewal information */

.renew-info {
    padding: 18px;
    margin-top: 26px;
    background: #eef2ff;
    border: 1px solid #e0e7ff;
    border-radius: 10px;
    color: #4f46e5;
    font-size: 13px;
    line-height: 1.7;
}

.renew-info h4 {
    margin: 0 0 8px;
    font-size: 14px;
}

.renew-info ul {
    margin: 0;
    padding-left: 20px;
}

.renew-info li {
    margin: 4px 0;
}

/* Validation errors */

.renew-form-card .alert ul {
    margin: 8px 0 0;
    padding-left: 20px;
}

.renew-form-card .alert li {
    margin: 5px 0;
}

/* Buttons */

.renew-actions {
    display: flex;
    justify-content: flex-end;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: 26px;
    padding-top: 22px;
    border-top: 1px solid #e5e7eb;
}

.renew-actions .btn {
    padding: 11px 20px;
}

/* Responsive design */

@media (max-width: 768px) {

    .renew-form-grid {
        grid-template-columns: 1fr;
    }

    .renew-form-card {
        padding: 20px;
    }

    .renew-heading h2 {
        font-size: 20px;
    }

    .renew-actions .btn {
        flex: 1;
        text-align: center;
    }

}

</style>

<!-- PAGE HEADING -->

<div class="renew-heading">

    <div class="heading-icon">
        &#8635;
    </div>

    <div>

        <h2>Renew contract</h2>

        <p>
            Extend the duration of your partnership contract.
        </p>

    </div>

</div>

<!-- FORM CARD -->

<div class="card renew-form-card">

    <div class="renew-section">

        <h3>Renewal information</h3>

        <p>
            Review the current contract and select a new end date.
        </p>

    </div>

    <!-- VALIDATION ERRORS -->

    <?php if (!empty($errors)): ?>

        <div class="alert alert-error" role="alert">

            <strong>Please correct the following errors:</strong>

            <ul>

                <?php foreach ($errors as $error): ?>

                    <li><?= $escape($error) ?></li>

                <?php endforeach; ?>

            </ul>

        </div>

    <?php endif; ?>

    <!-- CONTRACT SUMMARY -->

    <div class="renew-summary">

        <div class="renew-summary-icon">
            &#128196;
        </div>

        <div>

            <div class="summary-label">

                Contract #<?= (int) $renewContract->getId() ?>

            </div>

            <div class="summary-title">

                <?= $escape($renewContract->getTitle()) ?>

            </div>

        </div>

    </div>

    <!-- RENEWAL FORM -->

    <form method="POST"
          action="index.php?action=admin_contract_renew&id=<?= (int) $renewContract->getId() ?>">

        <input type="hidden"
               name="csrf_token"
               value="<?= $escape($csrfToken) ?>">

        <div class="renew-form-grid">

            <!-- CURRENT END DATE -->

            <div class="renew-field">

                <label for="current_end_date">
                    Current end date
                </label>

                <input type="date"
                       id="current_end_date"
                       value="<?= $escape($currentEndDate) ?>"
                       readonly>

                <p class="field-help">
                    The current expiration date of this contract.
                </p>

            </div>

            <!-- NEW END DATE -->

            <div class="renew-field">

                <label for="new_end_date">

                    New end date

                    <span class="required-mark">*</span>

                </label>

                <input type="date"
                       id="new_end_date"
                       name="new_end_date"
                       value="<?= $escape($newEndDate) ?>"
                       required>

                <p class="field-help">

                    Must be in the future and after
                    the current end date.

                </p>

            </div>

        </div>

        <!-- RENEWAL INFORMATION -->

        <div class="renew-info">

            <h4>&#8505; What happens after renewal?</h4>

            <ul>

                <li>
                    The contract end date will be updated.
                </li>

                <li>
                    The stored contract status will become Renewed.
                </li>

                <li>
                    Today's date will be recorded as the renewal date.
                </li>

                <li>
                    The remaining days will be recalculated automatically.
                </li>

                <li>
                    The associated partner and contract title
                    will remain unchanged.
                </li>

            </ul>

        </div>

        <!-- BUTTONS -->

        <div class="renew-actions">

            <a href="index.php?action=admin_contracts"
               class="btn btn-outline">

                Cancel

            </a>

            <button type="submit"
                    class="btn btn-success">

                &#8635; Renew contract

            </button>

        </div>

    </form>

</div>

<?php

$content = ob_get_clean();

$title = 'Renew Contract';

$activePage = 'contracts';

require __DIR__ . '/layout_admin.php';
