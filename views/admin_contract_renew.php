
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
    background: #20243a;
    color: #40e0d0;
    border-radius: 14px;
    font-size: 30px;
}

.renew-heading h2 {
    font-size: 24px;
    color: #f5f7ff;
    margin: 0 0 6px;
}

.renew-heading p {
    font-size: 14px;
    color: #a5a0b5;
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
    border-bottom: 1px solid #292d40;
}

.renew-section h3 {
    font-size: 17px;
    color: #f5f7ff;
    margin: 0 0 6px;
}

.renew-section p {
    font-size: 13px;
    color: #a5a0b5;
    margin: 0;
}

/* Contract summary */

.renew-summary {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 18px;
    background: #111528;
    border: 1px solid #292d40;
    border-radius: 12px;
    margin-bottom: 26px;
}

.renew-summary-icon {
    width: 44px;
    height: 44px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #20243a;
    color: #b5a3ff;
    border-radius: 10px;
    font-size: 22px;
}

.renew-summary .summary-label {
    color: #a5a0b5;
    font-size: 12px;
    margin-bottom: 5px;
}

.renew-summary .summary-title {
    color: #40e0d0;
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
    color: #d8def5;
}

.renew-field input {
    width: 100%;
    min-height: 44px;
    padding: 11px 14px;
    border: 1px solid #292d40;
    border-radius: 10px;
    font-size: 14px;
    font-family: inherit;
    background: #0b0f1e;
    color: #f5f7ff;
    color-scheme: dark;
    transition: border-color .15s, box-shadow .15s;
}

.renew-field input:focus {
    outline: none;
    border-color: #937aff;
    box-shadow: 0 0 0 3px rgba(147,122,255,0.12);
}

.renew-field input[readonly] {
    background: #20243a !important;
    color: #a5a0b5 !important;
    cursor: default;
}

.required-mark {
    color: #ff7777;
}

.field-help {
    font-size: 12px;
    color: #a5a0b5;
    margin: 0;
    line-height: 1.5;
}

/* Renewal information */

.renew-info {
    padding: 18px;
    margin-top: 26px;
    background: #18142a;
    border: 1px solid #41366b;
    border-radius: 10px;
    color: #c9beff;
    font-size: 13px;
    line-height: 1.7;
}

.renew-info h4 {
    margin: 0 0 8px;
    font-size: 14px;
    color: #c9beff;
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

.renew-field .error-message {
    color: #ff7777;
    font-size: 13px;
    margin: 0;
}

.renew-field input.invalid {
    border-color: #ff7777 !important;
    box-shadow: 0 0 0 3px rgba(255,119,119,0.10);
}

/* Buttons */

.renew-actions {
    display: flex;
    justify-content: flex-end;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: 26px;
    padding-top: 22px;
    border-top: 1px solid #292d40;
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

    <!-- PHP VALIDATION ERRORS -->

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

    <form id="renewForm"
          method="POST"
          action="index.php?action=admin_contract_renew&amp;id=<?= (int) $renewContract->getId() ?>">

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
                       aria-describedby="newDateError"
                       required>

                <p class="field-help">

                    Must be in the future and after
                    the current end date.

                </p>

                <span id="newDateError"
                      class="error-message"
                      aria-live="polite"></span>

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

<!-- JAVASCRIPT VALIDATION -->

<script>

(function () {

    const form = document.getElementById("renewForm");

    const currentDate =
        document.getElementById("current_end_date");

    const newDate =
        document.getElementById("new_end_date");

    const error =
        document.getElementById("newDateError");

    const today = <?= json_encode(date('Y-m-d')) ?>;

    form.noValidate = true;

    form.addEventListener("submit", function (event) {

        error.textContent = "";

        newDate.classList.remove("invalid");

        newDate.removeAttribute("aria-invalid");

        let message = "";

        // Required date

        if (newDate.value === "") {

            message = "Please select a new end date.";

        }

        // Date must be after current end date

        else if (newDate.value <= currentDate.value) {

            message =
                "New end date must be after the current end date.";

        }

        // Date must be in the future

        else if (newDate.value <= today) {

            message =
                "New end date must be in the future.";

        }

        // Prevent invalid submission

        if (message !== "") {

            event.preventDefault();

            error.textContent = message;

            newDate.classList.add("invalid");

            newDate.setAttribute("aria-invalid", "true");

            newDate.focus();

        }

    });

    newDate.addEventListener("input", function () {

        error.textContent = "";

        newDate.classList.remove("invalid");

        newDate.removeAttribute("aria-invalid");

    });

})();

</script>

<?php

$content = ob_get_clean();

$title = 'Renew Contract';

$activePage = 'contracts';

require __DIR__ . '/layout_admin.php';
