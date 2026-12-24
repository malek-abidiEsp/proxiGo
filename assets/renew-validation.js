(function () {

    const form = document.getElementById("renewForm");
    if (!form) return;

    const currentDate =
        document.getElementById("current_end_date");

    const newDate =
        document.getElementById("new_end_date");

    const error =
        document.getElementById("newDateError");

    const today = form.dataset.today;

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
