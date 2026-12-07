(function () {

    const form = document.getElementById("partnerForm");

    if (!form) return;

    const name = document.getElementById("name");
    const email = document.getElementById("email");
    const phone = document.getElementById("phone");
    const address = document.getElementById("address");
    const status = document.getElementById("status");

    const fields = [name, email, phone, address, status];

    // Clear previous errors
    function clearError(field) {
        field.classList.remove("invalid");
        field.removeAttribute("aria-invalid");

        document.getElementById(
            field.id + "Error"
        ).textContent = "";
    }

    // Validate form
    form.addEventListener("submit", function (event) {

        let valid = true;

        fields.forEach(clearError);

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
        const phonePattern = /^\+?[0-9 ()-]+$/;
        const phoneDigits = phone.value.replace(/\D/g, "");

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

        // Prevent invalid submission
        if (!valid) {

            event.preventDefault();

            const firstInvalid =
                form.querySelector(".invalid");

            if (firstInvalid) {
                firstInvalid.focus();
            }
        }
    });

    // Remove errors when editing fields
    fields.forEach(function (field) {

        field.setAttribute(
            "aria-describedby",
            field.id + "Error"
        );

        field.addEventListener("input", function () {
            clearError(field);
        });

        field.addEventListener("change", function () {
            clearError(field);
        });
    });

    // Enable custom JavaScript validation
    form.noValidate = true;

})();