document.getElementById('boutiqueForm').addEventListener('submit', function (e) {
    let ok = true;

    function check(id, condition, message) {
        const el = document.getElementById('err-' + id);
        el.textContent = condition ? '' : message;
        if (!condition) ok = false;
    }

    const nom = document.getElementById('nom').value.trim();
    const adresse = document.getElementById('adresse').value.trim();
    const tel = document.getElementById('telephone').value.trim();
    const horaires = document.getElementById('horaires').value.trim();

    check('nom', nom.length >= 3 && nom.length <= 100, 'Le nom doit contenir entre 3 et 100 caractères.');
    check('adresse', adresse.length >= 5, "L'adresse est trop courte.");
    check('telephone', /^[0-9]{8}$/.test(tel), 'Le téléphone doit contenir exactement 8 chiffres.');
    check('horaires', horaires === '' || /^\d{2}:\d{2}-\d{2}:\d{2}$/.test(horaires), 'Format attendu: 09:00-19:00');

    if (!ok) e.preventDefault();
});