
<?php

ob_start();

$isEdit = isset($editPartner) && $editPartner !== null;

$values = [
    'name' => $isEdit ? $editPartner->getName() : '',
    'email' => $isEdit ? $editPartner->getEmail() : '',
    'phone' => $isEdit ? $editPartner->getPhone() : '',
    'address' => $isEdit ? $editPartner->getAddress() : '',
    'status' => $isEdit ? $editPartner->getStatus() : 'active'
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
    ? 'index.php?action=admin_partner_edit&id=' . $editPartner->getId()
    : 'index.php?action=admin_partner_create';

?>

<style>

.partner-form-heading {
    display: flex;
    align-items: center;
    gap: 16px;
    margin-bottom: 25px;
}

.partner-form-heading .heading-icon {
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

.partner-form-heading h2 {
    font-size: 24px;
    color: #f5f7ff;
    margin: 0 0 6px;
}

.partner-form-heading p {
    font-size: 14px;
    color: #a5a0b5;
    margin: 0;
}

.partner-form-card {
    max-width: 950px;
    padding: 30px;
}

.partner-form-section {
    margin-bottom: 24px;
    padding-bottom: 16px;
    border-bottom: 1px solid #292d40;
}

.partner-form-section h3 {
    margin: 0 0 6px;
    font-size: 17px;
    color: #f5f7ff;
}

.partner-form-section p {
    margin: 0;
    font-size: 13px;
    color: #a5a0b5;
}

.partner-form-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 22px;
}

.partner-field {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.partner-field.full-width {
    grid-column: 1 / -1;
}

.partner-field label {
    font-size: 14px;
    font-weight: 600;
    color: #d8def5;
}

.partner-field input,
.partner-field select {
    width: 100%;
    min-height: 44px;
    padding: 12px 14px;
    border: 1px solid #292d40;
    border-radius: 10px;
    font-size: 14px;
    font-family: inherit;
    background: #0b0f1e;
    color: #f5f7ff;
    color-scheme: dark;
    transition: border-color .15s, box-shadow .15s;
}

.partner-field input:focus,
.partner-field select:focus {
    outline: none;
    border-color: #937aff;
    box-shadow: 0 0 0 3px rgba(147,122,255,0.12);
}

.partner-field input::placeholder {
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

/* Validation errors */

.partner-form-card .alert ul {
    margin: 8px 0 0;
    padding-left: 20px;
}

.partner-form-card .alert li {
    margin: 5px 0;
}

.partner-field .error-message {
    color: #ff7777;
    font-size: 13px;
    margin: 0;
}

.partner-field input.invalid,
.partner-field select.invalid {
    border-color: #ff7777 !important;
    box-shadow: 0 0 0 3px rgba(255,119,119,0.10);
}

/* Information */

.partner-form-info {
    padding: 14px 16px;
    margin-top: 24px;
    border: 1px solid #41366b;
    background: #18142a;
    color: #c9beff;
    border-radius: 10px;
    font-size: 13px;
    line-height: 1.6;
}

/* Buttons */

.partner-form-actions {
    display: flex;
    justify-content: flex-end;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: 26px;
    padding-top: 22px;
    border-top: 1px solid #292d40;
}

.partner-form-actions .btn {
    padding: 11px 20px;
}

.partner-form-actions button {
    background: #40e0d0;
    color: #03010e;
    border: 1px solid #40e0d0;
    font-weight: 700;
}

.partner-form-actions button:hover {
    background: #32c5b6;
}

/* Responsive */

@media (max-width: 768px) {

    .partner-form-grid {
        grid-template-columns: 1fr;
    }

    .partner-form-card {
        padding: 20px;
    }

    .partner-form-heading h2 {
        font-size: 20px;
    }

    .partner-form-actions .btn {
        flex: 1;
        text-align: center;
    }
}

</style>

<!-- PAGE HEADING -->

<div class="partner-form-heading">

    <div class="heading-icon">
        &#129309;
    </div>

    <div>

        <h2>
            <?= $isEdit ? 'Edit partner' : 'Add partner' ?>
        </h2>

        <p>
            <?= $isEdit
                ? 'Update your business partner information.'
                : 'Register a new business partner.' ?>
        </p>

    </div>

</div>

<!-- FORM CARD -->

<div class="card partner-form-card">

    <div class="partner-form-section">

        <h3>Partner information</h3>

        <p>Fill in the partner details below.</p>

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

    <!-- PARTNER FORM -->

    <form id="partnerForm"
          method="POST"
          action="<?= $escape($formAction) ?>">

        <input type="hidden"
               name="csrf_token"
               value="<?= $escape($csrfToken) ?>">

        <div class="partner-form-grid">

            <!-- PARTNER NAME -->

            <div class="partner-field full-width">

                <label for="name">
                    Partner name
                    <span class="required-mark">*</span>
                </label>

                <input type="text"
                       id="name"
                       name="name"
                       placeholder="Enter partner name"
                       required
                       minlength="2"
                       maxlength="100"
                       value="<?= $escape($values['name']) ?>">

                <p class="field-help">
                    Enter a name between 2 and 100 characters.
                </p>

                <span id="nameError"
                      class="error-message"
                      aria-live="polite"></span>

            </div>

            <!-- EMAIL -->

            <div class="partner-field">

                <label for="email">
                    Email address
                </label>

                <input type="email"
                       id="email"
                       name="email"
                       placeholder="contact@example.com"
                       maxlength="150"
                       value="<?= $escape($values['email']) ?>">

                <span id="emailError"
                      class="error-message"
                      aria-live="polite"></span>

            </div>

            <!-- PHONE -->

            <div class="partner-field">

                <label for="phone">
                    Phone number
                </label>

                <input type="tel"
                       id="phone"
                       name="phone"
                       placeholder="+216 XX XXX XXX"
                       maxlength="30"
                       value="<?= $escape($values['phone']) ?>">

                <span id="phoneError"
                      class="error-message"
                      aria-live="polite"></span>

            </div>

            <!-- ADDRESS -->

            <div class="partner-field full-width">

                <label for="address">
                    Address
                </label>

                <input type="text"
                       id="address"
                       name="address"
                       placeholder="Enter partner address"
                       maxlength="255"
                       value="<?= $escape($values['address']) ?>">

                <span id="addressError"
                      class="error-message"
                      aria-live="polite"></span>

            </div>

            <!-- STATUS -->

            <div class="partner-field full-width">

                <label for="status">
                    Partnership status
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

                    <option value="inactive"
                        <?= $values['status'] === 'inactive'
                            ? 'selected'
                            : '' ?>>
                        Inactive
                    </option>

                </select>

                <p class="field-help">
                    Define the current status of the partnership.
                </p>

                <span id="statusError"
                      class="error-message"
                      aria-live="polite"></span>

            </div>

        </div>

        <!-- INFORMATION -->

        <div class="partner-form-info">

            &#8505; Fields marked with an asterisk (*)
            are required. You can update partner information
            at any time.

        </div>

        <!-- BUTTONS -->

        <div class="partner-form-actions">

            <a href="index.php?action=admin_partners"
               class="btn btn-outline">
                Cancel
            </a>

            <button type="submit" class="btn">

                &#10003;

                <?= $isEdit
                    ? 'Update partner'
                    : 'Create partner' ?>

            </button>

        </div>

    </form>

</div>

<!-- JAVASCRIPT VALIDATION -->

<script>

const form = document.getElementById("partnerForm");

// Use custom validation when JavaScript is available
form.noValidate = true;

form.addEventListener("submit", function(event) {

    let valid = true;

    let name = document.getElementById("name");
    let email = document.getElementById("email");
    let phone = document.getElementById("phone");
    let address = document.getElementById("address");
    let status = document.getElementById("status");

    // Reset previous errors

    let fields = [name, email, phone, address, status];

    fields.forEach(function(field) {
        field.classList.remove("invalid");
        field.removeAttribute("aria-invalid");

        document.getElementById(
            field.id + "Error"
        ).textContent = "";
    });

    function showError(field, message) {

        document.getElementById(
            field.id + "Error"
        ).textContent = message;

        field.classList.add("invalid");
        field.setAttribute("aria-invalid", "true");

        valid = false;
    }

    // Partner name

    if (name.value.trim().length < 2 ||
        name.value.trim().length > 100) {

        showError(
            name,
            "Partner name must be between 2 and 100 characters."
        );
    }

    // Email

    if (email.value.trim() !== "" &&
        (!email.validity.valid ||
         email.value.trim().length > 150)) {

        showError(
            email,
            "Please enter a valid email address."
        );
    }

    // Phone number

    let phonePattern = /^\+?[0-9 ()-]+$/;

    let phoneDigits = phone.value.replace(/\D/g, "");

    if (phone.value.trim() !== "" &&
        (!phonePattern.test(phone.value.trim()) ||
         phoneDigits.length < 8 ||
         phoneDigits.length > 15 ||
         phone.value.trim().length > 30)) {

        showError(
            phone,
            "Please enter a valid phone number."
        );
    }

    // Address

    if (address.value.trim().length > 255) {

        showError(
            address,
            "Address must not exceed 255 characters."
        );
    }

    // Status

    if (status.value !== "active" &&
        status.value !== "inactive") {

        showError(
            status,
            "Please select a valid status."
        );
    }

    // Prevent submission if data is invalid

    if (!valid) {

        event.preventDefault();

        let firstInvalid = form.querySelector(".invalid");

        if (firstInvalid) {
            firstInvalid.focus();
        }
    }

});

// Remove error when the user edits a field

form.querySelectorAll("input:not([type='hidden']), select")
    .forEach(function(field) {

        field.addEventListener("input", function() {

            field.classList.remove("invalid");
            field.removeAttribute("aria-invalid");

            document.getElementById(
                field.id + "Error"
            ).textContent = "";

        });

    });

</script>

<?php

$content = ob_get_clean();

$title = $isEdit ? 'Edit Partner' : 'Add Partner';

$activePage = 'partners';

require __DIR__ . '/layout_admin.php';
