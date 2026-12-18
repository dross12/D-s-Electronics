document.addEventListener("DOMContentLoaded", function () {

    const menuToggle = document.getElementById("menuToggle");
    const mainNav = document.getElementById("mainNav");

    if (menuToggle && mainNav) {

        menuToggle.addEventListener("click", function () {

            mainNav.classList.toggle("open");

        });

    }

});

// D'S ELECTRONICS - DARK MODE

document.addEventListener("DOMContentLoaded", function () {

    const toggle = document.getElementById("darkModeToggle");
    const body = document.body;

    // Load saved theme preference
    const savedTheme = localStorage.getItem("ds-electronics-theme");

    if (savedTheme === "dark") {
        body.classList.add("dark-mode");
    }

    function updateToggle() {
        if (!toggle) return;

        const darkMode = body.classList.contains("dark-mode");

        toggle.innerHTML = darkMode
            ? "Light Mode"
            : "Dark Mode";

        toggle.setAttribute(
            "aria-pressed",
            darkMode ? "true" : "false"
        );
    }

    updateToggle();

    if (toggle) {
        toggle.addEventListener("click", function () {

            body.classList.toggle("dark-mode");

            const darkMode = body.classList.contains("dark-mode");

            localStorage.setItem(
                "ds-electronics-theme",
                darkMode ? "dark" : "light"
            );

            updateToggle();
        });
    }

});