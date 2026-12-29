/* Validation côté client (même règles que app/Core/Validator.php + contrôleurs).
   Utilisation : <form data-validate="commercant|produit|login"> */
(function () {
  const rules = {
    commercant: {
      nom_boutique: v => v.length < 3 || v.length > 100 ? 'Shop name must be between 3 and 100 characters.' : '',
      email: v => !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v) ? 'Email is not valid.' : '',
      telephone: v => !/^[2459]\d{7}$/.test(v) ? 'Phone must have 8 digits and start with 2, 4, 5 or 9.' : '',
      ville: v => v.length < 2 || v.length > 80 ? 'City must be between 2 and 80 characters.' : '',
      adresse: v => v.length < 5 || v.length > 255 ? 'Address must be between 5 and 255 characters.' : '',
      description: v => v.length > 1000 ? 'Description must not exceed 1000 characters.' : '',
    },
    produit: {
      id_commercant: v => !v ? 'Please choose a merchant.' : '',
      nom: v => v.length < 2 || v.length > 120 ? 'Product name must be between 2 and 120 characters.' : '',
      id_categorie: v => !v ? 'Please choose a category.' : '',
      prix: v => !(parseFloat(v.replace(',', '.')) >= 0.001) ? 'Price must be a positive number.' : '',
      prix_promo: (v, f) => {
        if (v === '') return (f.promo_debut && f.promo_debut.value) || (f.promo_fin && f.promo_fin.value) ? 'Enter a promo price to use promo dates.' : '';
        const p = parseFloat(v.replace(',', '.')), n = parseFloat((f.prix.value || '').replace(',', '.'));
        if (!(p >= 0.001)) return 'Promo price must be a positive number.';
        return n && p >= n ? 'Promo price must be lower than the regular price.' : '';
      },
      promo_debut: v => v && !/^\d{4}-\d{2}-\d{2}$/.test(v) ? 'Invalid date.' : '',
      promo_fin: (v, f) => {
        if (!v) return '';
        const d = f.promo_debut && f.promo_debut.value;
        return d && v < d ? 'The end date must be on or after the start date.' : '';
      },
      stock: v => !/^\d+$/.test(v) ? 'Stock must be an integer greater than or equal to 0.' : '',
      description: v => v.length > 1000 ? 'Description must not exceed 1000 characters.' : '',
      image: (v, f) => {
        const file = f.image && f.image.files[0];
        if (!file) return '';
        if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) return 'Accepted formats: JPG, PNG or WEBP.';
        return file.size > 2 * 1024 * 1024 ? 'The image must not exceed 2 MB.' : '';
      },
    },
    categorie: {
      nom: v => v.length < 2 || v.length > 60 ? 'Category name must be between 2 and 60 characters.' : '',
      description: v => v.length > 255 ? 'Description must not exceed 255 characters.' : '',
    },
    login: {
      login: v => v === '' ? 'Username or email is required.' : '',
      password: v => v === '' ? 'Password is required.' : '',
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
