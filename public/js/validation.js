document.getElementById('produitForm').addEventListener('submit', function (e) {
    let ok = true;

    function check(id, condition, message) {
        const el = document.getElementById('err-' + id);
        if (condition) {
            el.textContent = '';
        } else {
            el.textContent = message;
            ok = false;
        }
    }

    const nom = document.getElementById('nom').value.trim();
    const prix = document.getElementById('prix').value.trim();
    const stock = document.getElementById('stock').value.trim();
    const boutique = document.getElementById('id_boutique').value;
    const desc = document.getElementById('description').value;

    check('nom', nom.length >= 3 && nom.length <= 100, 'Le nom doit contenir entre 3 et 100 caractères.');
    check('prix', prix !== '' && !isNaN(prix) && parseFloat(prix) > 0 && parseFloat(prix) <= 100000,
        'Le prix doit être un nombre entre 0 et 100000.');
    check('stock', /^\d+$/.test(stock) && parseInt(stock) <= 10000,
        'Le stock doit être un entier entre 0 et 10000.');
    check('id_boutique', boutique !== '', 'Veuillez choisir une boutique.');
    check('description', desc.length <= 1000, 'La description est trop longue.');

    if (!ok) e.preventDefault();
});