
const themeToggle = document.getElementById("themeToggle");

themeToggle.addEventListener("click", function () {

    const currentTheme = document.documentElement.getAttribute("data-theme");

    if (currentTheme === "dark") {
        document.documentElement.setAttribute("data-theme", "light");
        themeToggle.textContent = "Dark Mode";
    } else {
        document.documentElement.setAttribute("data-theme", "dark");
        themeToggle.textContent = "Light Mode";
    }

});
