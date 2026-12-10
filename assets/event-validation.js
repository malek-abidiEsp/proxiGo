document.addEventListener('DOMContentLoaded', function () {
    const form = document.querySelector('.event-form');

    if (!form) return;

    const startDate = document.getElementById('date_debut');
    const endDate = document.getElementById('date_fin');
    const capacity = document.getElementById('capacite_max');
    const title = document.getElementById('titre');
    const location = document.getElementById('lieu');
    const image = document.getElementById('image');

    form.addEventListener('submit', function (e) {
        const start = new Date(startDate.value);
        const end = new Date(endDate.value);
        const capacityValue = Number(capacity.value);

        if (!title.value.trim() || !location.value.trim()) {
            e.preventDefault();
            alert('Title and location cannot contain only spaces.');
            return;
        }

        if (!startDate.value || !endDate.value || end <= start) {
            e.preventDefault();
            alert('The end date must be later than the start date.');
            return;
        }

        if (!Number.isInteger(capacityValue) || capacityValue < 1 || capacityValue > 100000) {
            e.preventDefault();
            alert('Capacity must be an integer between 1 and 100000.');
            return;
        }

        if (image && image.files.length > 0) {
            const file = image.files[0];
            const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];

            if (!allowedTypes.includes(file.type)) {
                e.preventDefault();
                alert('Only JPG, PNG and WEBP images are allowed.');
                return;
            }

            if (file.size > 5 * 1024 * 1024) {
                e.preventDefault();
                alert('Image size must not exceed 5 MB.');
            }
        }
    });
});
