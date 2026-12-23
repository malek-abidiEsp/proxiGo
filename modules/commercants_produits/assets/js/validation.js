/* Validation côté client (même règles que app/Core/Validator.php + contrôleurs).
   Utilisation : <form data-validate="commercant|produit|login"> */
(function () {
  const rules = {
    commercant: {
      nom_boutique: v => v.length < 3 || v.length > 100 ? 'Le nom de la boutique doit contenir entre 3 et 100 caractères.' : '',
      email: v => !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v) ? "L'email n'est pas valide." : '',
      telephone: v => !/^[2459]\d{7}$/.test(v) ? 'Le téléphone doit contenir 8 chiffres et commencer par 2, 4, 5 ou 9.' : '',
      ville: v => v.length < 2 || v.length > 80 ? 'La ville doit contenir entre 2 et 80 caractères.' : '',
      adresse: v => v.length < 5 || v.length > 255 ? "L'adresse doit contenir entre 5 et 255 caractères." : '',
      description: v => v.length > 1000 ? 'La description ne doit pas dépasser 1000 caractères.' : '',
    },
    produit: {
      id_commercant: v => !v ? 'Veuillez choisir un commerçant.' : '',
      nom: v => v.length < 2 || v.length > 120 ? 'Le nom du produit doit contenir entre 2 et 120 caractères.' : '',
      id_categorie: v => !v ? 'Veuillez choisir une catégorie.' : '',
      prix: v => !(parseFloat(v.replace(',', '.')) >= 0.001) ? 'Le prix doit être un nombre positif.' : '',
      prix_promo: (v, f) => {
        if (v === '') return '';
        const p = parseFloat(v.replace(',', '.')), n = parseFloat((f.prix.value || '').replace(',', '.'));
        if (!(p >= 0.001)) return 'Le prix promo doit être un nombre positif.';
        return n && p >= n ? 'Le prix promo doit être inférieur au prix normal.' : '';
      },
      stock: v => !/^\d+$/.test(v) ? 'Le stock doit être un entier supérieur ou égal à 0.' : '',
      description: v => v.length > 1000 ? 'La description ne doit pas dépasser 1000 caractères.' : '',
      image: (v, f) => {
        const file = f.image && f.image.files[0];
        if (!file) return '';
        if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) return 'Format accepté : JPG, PNG ou WEBP.';
        return file.size > 2 * 1024 * 1024 ? "L'image ne doit pas dépasser 2 Mo." : '';
      },
    },
    categorie: {
      nom: v => v.length < 2 || v.length > 60 ? 'Le nom de la catégorie doit contenir entre 2 et 60 caractères.' : '',
      description: v => v.length > 255 ? 'La description ne doit pas dépasser 255 caractères.' : '',
    },
    login: {
      login: v => v === '' ? 'Identifiant obligatoire.' : '',
      password: v => v === '' ? 'Mot de passe obligatoire.' : '',
    },
  };

  function setError(input, msg) {
    const field = input.closest('.field');
    if (!field) return;
    let box = field.querySelector('.err');
    if (!box) { box = document.createElement('div'); box.className = 'err'; field.appendChild(box); }
    box.textContent = msg;
    field.classList.toggle('has-error', !!msg);
  }

  function check(form, rs, input) {
    const r = rs[input.name];
    if (!r) return true;
    const msg = r(input.value.trim(), form.elements);
    setError(input, msg);
    return !msg;
  }

  document.querySelectorAll('form[data-validate]').forEach(form => {
    const rs = rules[form.dataset.validate];
    if (!rs) return;
    form.setAttribute('novalidate', 'novalidate');
    Object.keys(rs).forEach(name => {
      const el = form.elements[name];
      if (!el) return;
      el.addEventListener('blur', () => check(form, rs, el));
      el.addEventListener('input', () => { if (el.closest('.field').classList.contains('has-error')) check(form, rs, el); });
      el.addEventListener('change', () => check(form, rs, el));
    });
    form.addEventListener('submit', e => {
      let ok = true, first = null;
      Object.keys(rs).forEach(name => {
        const el = form.elements[name];
        if (el && !check(form, rs, el)) { ok = false; first = first || el; }
      });
      if (!ok) { e.preventDefault(); first.focus(); }
    });
  });

  // Confirmation avant suppression : <form data-confirm="message">
  document.querySelectorAll('form[data-confirm]').forEach(f =>
    f.addEventListener('submit', e => { if (!confirm(f.dataset.confirm)) e.preventDefault(); }));
})();
