document.addEventListener("DOMContentLoaded", function () {
  document.querySelectorAll("form.js-answer").forEach(function (form) {
    form.addEventListener("submit", function (e) {
      const input = form.querySelector('input[name="message"]');
      const err = form.querySelector(".js-answer-error");
      const value = input.value.trim();
      let msg = "";

      if (value.length < 3) {
        msg = "Min. 3 caractères.";
      } else if (value.length > 500) {
        msg = "Max. 500 caractères.";
      }

      if (err) err.textContent = msg;
      if (msg) e.preventDefault();
    });
  });
});
