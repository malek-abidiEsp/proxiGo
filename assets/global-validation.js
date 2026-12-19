document.addEventListener("DOMContentLoaded", function () {
    const style = document.createElement("style");
    style.textContent = `
        .global-error-message {
            display: block;
            color: #e53935;
            font-size: 13px;
            margin-top: 5px;
        }
        .global-invalid {
            border-color: #e53935 !important;
        }
    `;
    document.head.appendChild(style);

    document.querySelectorAll("form").forEach(function (form) {
if (
    form.hasAttribute("novalidate") &&
    !form.querySelector("#username, #role_id")
) return;
        const fields = Array.from(form.querySelectorAll(
            "input[required], select[required], textarea[required], input[minlength], input[type=email]"
        )).filter(field => field.type !== "hidden");

        if (!fields.length) return;

        form.setAttribute("novalidate", "");

        function clearError(field) {
            field.classList.remove("global-invalid");
            const error = field.parentElement.querySelector(
                '.global-error-message[data-for="' + field.name + '"]'
            );
            if (error) error.remove();
        }

        function showError(field, message) {
            clearError(field);
            field.classList.add("global-invalid");

            const error = document.createElement("span");
            error.className = "global-error-message";
            error.dataset.for = field.name;
            error.textContent = message;
            field.insertAdjacentElement("afterend", error);
        }

        fields.forEach(function (field) {
            field.addEventListener("input", () => clearError(field));
            field.addEventListener("change", () => clearError(field));
        });

        form.addEventListener("submit", function (event) {
            let valid = true;

            fields.forEach(function (field) {
                clearError(field);
                const value = field.value.trim();

                if (field.required && !value) {
    showError(field, "This field is required.");
    valid = false;
} else if (
    field.name === "confirm_password" &&
    value !== form.querySelector('[name="new_password"]')?.value
) {
    showError(field, "Passwords do not match.");
    valid = false;
} else if (
    field.name === "password_confirm" &&
    value !== form.querySelector('[name="password"]')?.value
) {
    showError(field, "Passwords do not match.");
    valid = false;
} else if (field.type === "email" && value && !field.validity.valid) {
                    showError(field, "Please enter a valid email address.");
                    valid = false;
                } else if (field.minLength > 0 && value.length < field.minLength) {
                    showError(field, "Minimum " + field.minLength + " characters required.");
                    valid = false;
                }
            });

            if (!valid) {
                event.preventDefault();
            }
        });
    });
});
