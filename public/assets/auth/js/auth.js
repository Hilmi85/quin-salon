(function () {
    "use strict";

    window.addEventListener("pageshow", function (event) {
        if (event.persisted) {
            window.location.reload();
        }
    });

    document.addEventListener("click", function (event) {
        var button = event.target.closest("[data-toggle-password]");

        if (!button) {
            return;
        }

        var input = document.getElementById(button.getAttribute("data-toggle-password"));

        if (!input) {
            return;
        }

        var icon = button.querySelector("i");
        var isVisible = input.type === "password";

        input.type = isVisible ? "text" : "password";
        button.setAttribute("aria-pressed", String(isVisible));
        button.setAttribute("aria-label", isVisible ? "Sembunyikan password" : "Tampilkan password");

        if (icon) {
            icon.classList.toggle("bi-eye", !isVisible);
            icon.classList.toggle("bi-eye-slash", isVisible);
        }
    });
})();
