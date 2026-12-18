
document.addEventListener("DOMContentLoaded", function () {

    const toggle = document.getElementById("darkModeToggle");

    if (!toggle) return;

    const savedTheme = localStorage.getItem("ds-electronics-theme");

    if (savedTheme === "dark") {
        document.body.classList.add("dark-mode");
    }

    function updateButton() {
        const isDark = document.body.classList.contains("dark-mode");

        toggle.textContent = isDark
            ? "☀️ Light Mode"
            : "🌙 Dark Mode";
    }

    updateButton();

    toggle.addEventListener("click", function () {

        document.body.classList.toggle("dark-mode");

        const isDark = document.body.classList.contains("dark-mode");

        localStorage.setItem(
            "ds-electronics-theme",
            isDark ? "dark" : "light"
        );

        updateButton();

    });

});
