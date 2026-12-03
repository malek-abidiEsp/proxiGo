
<?php

ob_start();

$isEdit = isset($editContract) && $editContract !== null;

// Default form values

$values = [
    'partner_id' => $isEdit ? $editContract->getPartnerId() : 0,
    'title' => $isEdit ? $editContract->getTitle() : '',
    'start_date' => $isEdit ? $editContract->getStartDate() : '',
    'end_date' => $isEdit ? $editContract->getEndDate() : '',
    'status' => $isEdit ? $editContract->getStatus() : 'active',
    'renewal_date' => $isEdit
        ? ($editContract->getRenewalDate() ?? '')
        : ''
];

// Keep submitted values when validation fails

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    foreach ($values as $key => $value) {

        if (isset($_POST[$key]) && is_string($_POST[$key])) {
            $values[$key] = $_POST[$key];
        }

    }

}

$escape = static function ($value): string {
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
};

$formAction = $isEdit
    ? 'index.php?action=admin_contract_edit&id=' . $editContract->getId()
    : 'index.php?action=admin_contract_create';

?>

<style>

/* Page heading */

.contract-form-heading {
    display: flex;
    align-items: center;
    gap: 16px;
    margin-bottom: 25px;
}

.contract-form-heading .heading-icon {
    width: 56px;
    height: 56px;
    flex-shrink: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    background: #e0e7ff;
    color: #4f46e5;
    border-radius: 14px;
    font-size: 28px;
}

.contract-form-heading h2 {
    font-size: 24px;
    color: #111827;
    margin: 0 0 6px;
}

.contract-form-heading p {
    font-size: 14px;
    color: #6b7280;
    margin: 0;
}

/* Form card */

.contract-form-card {
    max-width: 950px;
    padding: 30px;
}

.contract-form-section {
    margin-bottom: 24px;
    padding-bottom: 16px;
    border-bottom: 1px solid #e5e7eb;
}

.contract-form-section h3 {
    margin: 0 0 6px;
    font-size: 17px;
    color: #111827;
}

.contract-form-section p {
    margin: 0;
    font-size: 13px;
    color: #6b7280;
}

/* Form grid */

.contract-form-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 22px;
}

.contract-field {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.contract-field.full-width {
    grid-column: 1 / -1;
}

.contract-field label {
    font-size: 14px;
    font-weight: 600;
    color: #374151;
}

.contract-field input,
.contract-field select {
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

.contract-field input:focus,
.contract-field select:focus {
    outline: none;
    border-color: #6366f1;
    box-shadow: 0 0 0 3px rgba(99,102,241,0.12);
}

.contract-field input::placeholder {
    color: #9ca3af;
}

.required-mark {
    color: #dc2626;
}

.field-help {
    font-size: 12px;
    color: #6b7280;
    margin: 0;
}

/* Errors */

.contract-form-card .alert ul {
    margin: 8px 0 0;
    padding-left: 20px;
}

.contract-form-card .alert li {
    margin: 5px 0;
}

/* Information */

.contract-form-info {
    padding: 14px 16px;
    margin-top: 24px;
    border: 1px solid #e0e7ff;
    background: #eef2ff;
    color: #4f46e5;
    border-radius: 8px;
    font-size: 13px;
    line-height: 1.6;
}

/* Buttons */

.contract-form-actions {
    display: flex;
    justify-content: flex-end;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: 26px;
    padding-top: 22px;
    border-top: 1px solid #e5e7eb;
}

.contract-form-actions .btn {
    padding: 11px 20px;
}

.contract-form-actions button:disabled {
    opacity: .5;
    cursor: not-allowed;
}

/* Responsive design */

@media (max-width: 768px) {

    .contract-form-grid {
        grid-template-columns: 1fr;
    }

    .contract-form-card {
        padding: 20px;
    }

    .contract-form-heading h2 {
        font-size: 20px;
    }

    .contract-form-actions .btn {
        flex: 1;
        text-align: center;
    }

}

</style>

<!-- PAGE HEADING -->

<div class="contract-form-heading">

    <div class="heading-icon">
        &#128196;
    </div>

    <div>

        <h2>
            <?= $isEdit ? 'Edit contract' : 'Add contract' ?>
        </h2>

        <p>
            <?= $isEdit
                ? 'Update your partnership contract information.'
                : 'Create a new partnership contract.' ?>
        </p>

    </div>

</div>

<!-- FORM CARD -->

<div class="card contract-form-card">

    <div class="contract-form-section">

        <h3>Contract information</h3>

        <p>Fill in the contract details below.</p>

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

    <!-- NO PARTNERS AVAILABLE -->

    <?php if (empty($partners)): ?>

        <div class="alert alert-error">

            No partners available.
            Please create a partner before adding a contract.

            <br><br>

            <a href="index.php?action=admin_partner_create"
               class="btn">

                + Add partner

            </a>

        </div>

    <?php endif; ?>

    <!-- CONTRACT FORM -->

    <form method="POST"
          action="<?= $escape($formAction) ?>">

        <input type="hidden"
               name="csrf_token"
               value="<?= $escape($csrfToken) ?>">

        <div class="contract-form-grid">

            <!-- PARTNER -->

            <div class="contract-field full-width">

                <label for="partner_id">
                    Business partner
                    <span class="required-mark">*</span>
                </label>

                <select id="partner_id"
                        name="partner_id"
                        required>

                    <option value="">
                        -- Select partner --
                    </option>

                    <?php foreach ($partners as $partner): ?>

                        <option
                            value="<?= $partner->getId() ?>"
                            <?= (int) $values['partner_id'] === $partner->getId()
                                ? 'selected'
                                : '' ?>>

                            <?= $escape($partner->getName()) ?>

                        </option>

                    <?php endforeach; ?>

                </select>

                <p class="field-help">
                    Select the partner associated with this contract.
                </p>

            </div>

            <!-- CONTRACT TITLE -->

            <div class="contract-field full-width">

                <label for="title">
                    Contract title
                    <span class="required-mark">*</span>
                </label>

                <input type="text"
                       id="title"
                       name="title"
                       placeholder="Enter contract title"
                       minlength="2"
                       maxlength="150"
                       required
                       value="<?= $escape($values['title']) ?>">

                <p class="field-help">
                    Enter a title between 2 and 150 characters.
                </p>

            </div>

            <!-- START DATE -->

            <div class="contract-field">

                <label for="start_date">
                    Start date
                    <span class="required-mark">*</span>
                </label>

                <input type="date"
                       id="start_date"
                       name="start_date"
                       required
                       value="<?= $escape($values['start_date']) ?>">

                <p class="field-help">
                    Contract effective date.
                </p>

            </div>

            <!-- END DATE -->

            <div class="contract-field">

                <label for="end_date">
                    End date
                    <span class="required-mark">*</span>
                </label>

                <input type="date"
                       id="end_date"
                       name="end_date"
                       required
                       value="<?= $escape($values['end_date']) ?>">

                <p class="field-help">
                    Must not be before the start date.
                </p>

            </div>

            <!-- STATUS -->

            <div class="contract-field">

                <label for="status">
                    Contract status
                    <span class="required-mark">*</span>
                </label>

                <select id="status"
                        name="status"
                        required>

                    <option value="active"
                        <?= $values['status'] === 'active'
                            ? 'selected'
                            : '' ?>>

                        Active

                    </option>

                    <option value="expired"
                        <?= $values['status'] === 'expired'
                            ? 'selected'
                            : '' ?>>

                        Expired

                    </option>

                    <option value="renewed"
                        <?= $values['status'] === 'renewed'
                            ? 'selected'
                            : '' ?>>

                        Renewed

                    </option>

                </select>

                <p class="field-help">
                    The displayed status is also calculated
                    automatically from contract dates.
                </p>

            </div>

            <!-- RENEWAL DATE -->

            <div class="contract-field">

                <label for="renewal_date">
                    Renewal date
                </label>

                <input type="date"
                       id="renewal_date"
                       name="renewal_date"
                       value="<?= $escape($values['renewal_date']) ?>">

                <p class="field-help">
                    Optional. Leave empty for a new contract.
                </p>

            </div>

        </div>

        <!-- INFORMATION -->

        <div class="contract-form-info">

            &#8505; Fields marked with an asterisk (*)
            are required.

            <br>

            Contracts are automatically monitored.
            An expiration warning appears when
            30 days or fewer remain.

        </div>

        <!-- BUTTONS -->

        <div class="contract-form-actions">

            <a href="index.php?action=admin_contracts"
               class="btn btn-outline">

                Cancel

            </a>

            <button type="submit"
                    class="btn"
                    <?= empty($partners) ? 'disabled' : '' ?>>

                &#10003;

                <?= $isEdit
                    ? 'Update contract'
                    : 'Create contract' ?>

            </button>

        </div>

    </form>

</div>

<?php

$content = ob_get_clean();

$title = $isEdit
    ? 'Edit Contract'
    : 'Add Contract';

$activePage = 'contracts';

require __DIR__ . '/layout_admin.php';
