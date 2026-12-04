
<<<<<<<   << HEAD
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
=======
const services = ["Web Design", "Web Development", "Programming"];

const [first, second] = services;
const { length } = services;

console.log(`First: ${first}, Second: ${second}`);

const display = (items) => {
    document.getElementById("services-list").innerHTML =
        items.map(item => `<article class="card">${item}</article>`).join("");

    document.getElementById("count").textContent =
        `Total Services: ${items.reduce((sum) => sum + 1, 0)}`;
};

document.getElementById("search").addEventListener("input", ({ target }) => {
    const filtered = services.filter(item =>
        item.toLowerCase().includes(target.value.toLowerCase())
    );
    display(filtered);
});

display(services);
>>>>>>> origin/main
