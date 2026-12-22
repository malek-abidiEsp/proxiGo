document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("formRec");
  if (!form) return;

  form.addEventListener("submit", function (e) {
    let ok = true;
    const show = (id, msg) => {
      document.getElementById("e_" + id).textContent = msg;
      if (msg) ok = false;
    };

    const sujet = document.getElementById("sujet").value.trim();
    const type = document.getElementById("type").value;
    const desc = document.getElementById("description").value.trim();

    show(
      "sujet",
      sujet.length < 5 ? "Le sujet doit contenir au moins 5 caractères." : ""
    );
    show("type", type === "" ? "Choisissez un type." : "");
    show(
      "description",
      desc.length < 20
        ? "La description doit contenir au moins 20 caractères."
        : ""
    );

    if (!ok) e.preventDefault();
  });
});
