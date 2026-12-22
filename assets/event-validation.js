
document.addEventListener('DOMContentLoaded', function () {
    const form = document.querySelector('.event-form');

    if (!form) return;

    const fields = {
        titre: document.getElementById('titre'),
        date_debut: document.getElementById('date_debut'),
        date_fin: document.getElementById('date_fin'),
        lieu: document.getElementById('lieu'),
        capacite_max: document.getElementById('capacite_max'),
        image: document.getElementById('image')
    };

    function showError(fieldName, message) {
        const error = form.querySelector(
            `[data-error-for="${fieldName}"]`
        );

        if (error) {
            error.textContent = message;
            error.style.color = '#e53935';
            error.style.display = 'block';
            error.style.marginTop = '5px';
        }
    }

    function clearErrors() {
        form.querySelectorAll('.field-error').forEach(error => {
            error.textContent = '';
        });
    }

    form.addEventListener('submit', function (e) {
        clearErrors();

        let hasError = false;

        if (!fields.titre.value.trim()) {
            showError('titre', 'Event title cannot be empty.');
            hasError = true;
        }

        if (!fields.lieu.value.trim()) {
            showError('lieu', 'Location cannot be empty.');
            hasError = true;
        }

        const start = new Date(fields.date_debut.value);
        const end = new Date(fields.date_fin.value);

        if (!fields.date_debut.value) {
            showError('date_debut', 'Please select a start date.');
            hasError = true;
        }

        if (!fields.date_fin.value) {
            showError('date_fin', 'Please select an end date.');
            hasError = true;
        } else if (
            fields.date_debut.value &&
            end <= start
        ) {
            showError('date_fin', 'End date must be later than start date.');
            hasError = true;
        }

        const capacity = Number(fields.capacite_max.value);

        if (
            !Number.isInteger(capacity) ||
            capacity < 1 ||
            capacity > 100000
        ) {
            showError(
                'capacite_max',
                'Capacity must be between 1 and 100000.'
            );
            hasError = true;
        }

        if (fields.image && fields.image.files.length > 0) {
            const file = fields.image.files[0];
            const allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/webp'
            ];

            if (!allowedTypes.includes(file.type)) {
                showError('image', 'Only JPG, PNG and WEBP images are allowed.');
                hasError = true;
            } else if (file.size > 5 * 1024 * 1024) {
                showError('image', 'Image size must not exceed 5 MB.');
                hasError = true;
            }
        }

        if (hasError) {
            e.preventDefault();
        }
    });
});
