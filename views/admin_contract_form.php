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
    background: #20243a;
    color: #b5a3ff;
    border-radius: 14px;
    font-size: 28px;
}

.contract-form-heading h2 {
    font-size: 24px;
    color: #f5f7ff;
    margin: 0 0 6px;
}

.contract-form-heading p {
    font-size: 14px;
    color: #a5a0b5;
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
    border-bottom: 1px solid #292d40;
}

.contract-form-section h3 {
    margin: 0 0 6px;
    font-size: 17px;
    color: #f5f7ff;
}

.contract-form-section p {
    margin: 0;
    font-size: 13px;
    color: #a5a0b5;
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
    color: #d8def5;
}

.contract-field input,
.contract-field select {
    width: 100%;
    min-height: 44px;
    padding: 11px 14px;
    border: 1px solid #292d40;
    border-radius: 8px;
    font-size: 14px;
    font-family: inherit;
    background: #0b0f1e;
    color: #f5f7ff;
    transition: border-color .15s, box-shadow .15s;
}

.contract-field input:focus,
.contract-field select:focus {
    outline: none;
    border-color: #937aff;
    box-shadow: 0 0 0 3px rgba(147,122,255,0.12);
}

.contract-field input::placeholder {
    color: #9298af;
}

.required-mark {
    color: #ff7777;
}

.field-help {
    font-size: 12px;
    color: #a5a0b5;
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
    border: 1px solid #41366b;
    background: #18142a;
    color: #c9beff;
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
    border-top: 1px solid #292d40;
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

/* Field validation */
.contract-field .error-message {
    color: #ff7777;
    font-size: 13px;
    margin: 0;
}
.contract-form-card .contract-field input.invalid,
.contract-form-card .contract-field select.invalid {
    border-color: #ff7777 !important;
    box-shadow: 0 0 0 3px rgba(255,119,119,.10);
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

    <form id="contractForm" method="POST"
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
                            data-status="<?= $escape($partner->getStatus()) ?>"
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

                <span id="partner_idError" class="error-message" aria-live="polite"></span>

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

                <span id="titleError" class="error-message" aria-live="polite"></span>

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

                <span id="start_dateError" class="error-message" aria-live="polite"></span>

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
                    Must be after the start date.
                </p>

                <span id="end_dateError" class="error-message" aria-live="polite"></span>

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

                <span id="statusError" class="error-message" aria-live="polite"></span>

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

                <span id="renewal_dateError" class="error-message" aria-live="polite"></span>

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

<script>
(function () {
    const form = document.getElementById("contractForm");
    const partner = document.getElementById("partner_id");
    const title = document.getElementById("title");
    const start = document.getElementById("start_date");
    const end = document.getElementById("end_date");
    const status = document.getElementById("status");
    const renewal = document.getElementById("renewal_date");
    const fields = [partner, title, start, end, status, renewal];
    const isEdit = <?= $isEdit ? 'true' : 'false' ?>;

    function clearError(field) {
        field.classList.remove("invalid");
        field.removeAttribute("aria-invalid");
        document.getElementById(field.id + "Error").textContent = "";
    }

    form.addEventListener("submit", function (event) {
        let valid = true;
        fields.forEach(clearError);

        function showError(field, message) {
            document.getElementById(field.id + "Error").textContent = message;
            field.classList.add("invalid");
            field.setAttribute("aria-invalid", "true");
            valid = false;
        }

        const now = new Date();
        const today = now.getFullYear() + "-" +
            String(now.getMonth() + 1).padStart(2, "0") + "-" +
            String(now.getDate()).padStart(2, "0");

        if (!partner.value || Number(partner.value) <= 0) {
            showError(partner, "Please select a business partner.");
        } else if ((!isEdit || end.value >= today) &&
                   partner.options[partner.selectedIndex].dataset.status !== "active") {
            showError(partner, "Please select an active partner.");
        }

        if (title.value.trim().length < 2 || title.value.trim().length > 150) {
            showError(title, "Contract title must be between 2 and 150 characters.");
        }

        if (!start.value || !start.validity.valid) {
            showError(start, "Please enter a valid start date.");
        }

        if (!end.value || !end.validity.valid) {
            showError(end, "Please enter a valid end date.");
        } else if (start.value && end.value <= start.value) {
            showError(end, "End date must be after start date.");
        }

        if (!["active", "expired", "renewed"].includes(status.value)) {
            showError(status, "Please select a valid status.");
        } else if (status.value === "expired" && end.value >= today) {
            showError(status, "A contract with a current or future end date cannot be expired.");
        }

        if (renewal.validity.badInput || (renewal.value && !renewal.validity.valid)) {
            showError(renewal, "Invalid renewal date.");
        } else if (renewal.value && (renewal.value > today ||
                   (end.value && renewal.value > end.value))) {
            showError(renewal, "Renewal date must not be in the future or after the end date.");
        }

        if (!valid) {
            event.preventDefault();
            form.querySelector(".invalid").focus();
        }
    });

    fields.forEach(function (field) {
        field.setAttribute("aria-describedby", field.id + "Error");
        field.addEventListener("input", function () { clearError(field); });
        field.addEventListener("change", function () { clearError(field); });
    });

    // Keep browser validation as fallback if JavaScript is unavailable.
    form.noValidate = true;
})();
</script>

<?php

$content = ob_get_clean();

$title = $isEdit
    ? 'Edit Contract'
    : 'Add Contract';

$activePage = 'contracts';

require __DIR__ . '/layout_admin.php';
