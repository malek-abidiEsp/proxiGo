(function () {
    const form = document.getElementById("contractForm");
    if (!form) return;
    const partner = document.getElementById("partner_id");
    const title = document.getElementById("title");
    const start = document.getElementById("start_date");
    const end = document.getElementById("end_date");
    const status = document.getElementById("status");
    const renewal = document.getElementById("renewal_date");
    const fields = [partner, title, start, end, status, renewal];
    const isEdit = form.dataset.isEdit === "true";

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
