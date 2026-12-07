
// 1. Arrow function with default parameter
const greet = (name = "Guest") => {
    return `Welcome, ${name}!`;
};

// 2. Arrow function to add numbers
const addNumbers = (a, b) => a + b;

// 3. Rest operator
const calculateTotal = (...numbers) => {
    return numbers.reduce((total, num) => total + num, 0);
};

// 4. Function with default parameter
const createUser = (name, role = "Visitor") => {
    return { name, role };
};

// 5. Spread operator
const updateUser = (user, updates) => {
    return { ...user, ...updates };
};

// 6. Array map method
const getPostTitles = (posts) => {
    return posts.map(post => post.title);
};

// 7. Filter with default parameter
const filterPosts = (posts, limit = 5) => {
    return posts.slice(0, limit);
};

// 8. Display API results on webpage
const displayPosts = (posts) => {
    const container = document.getElementById("post-list");
    container.innerHTML = "";

    const titles = getPostTitles(posts);

    posts.forEach((post, index) => {
        const card = document.createElement("div");
        card.className = "feature-card";

        const heading = document.createElement("h3");
        heading.textContent = titles[index];

        const description = document.createElement("p");
        description.textContent = post.body;

        card.append(heading, description);
        container.appendChild(card);
    });
};

// 9. Promise-based API call using then() and catch()
const loadPostsWithPromise = () => {
    const status = document.getElementById("post-status");
    status.textContent = "Loading posts...";

    fetch("https://jsonplaceholder.typicode.com/posts?_limit=5")
        .then(response => {
            if (!response.ok) {
                throw new Error("Failed to fetch posts");
            }
            return response.json();
        })
        .then(posts => {
            displayPosts(filterPosts(posts));
            status.textContent = "Posts loaded successfully!";
        })
        .catch(error => {
            status.textContent = "Error: " + error.message;
        });
};

// 10. Async/await with try/catch
const loadPostsAsync = async () => {
    const status = document.getElementById("post-status");
    status.textContent = "Loading posts...";

    try {
        const response = await fetch(
            "https://jsonplaceholder.typicode.com/posts?_limit=5"
        );

        if (!response.ok) {
            throw new Error("Failed to fetch posts");
        }

        const posts = await response.json();

        displayPosts(filterPosts(posts));
        status.textContent = "Posts loaded successfully!";
    } catch (error) {
        status.textContent = "Error: " + error.message;
    }
};

// Button event listeners
document.getElementById("promise-btn")
    .addEventListener("click", loadPostsWithPromise);

document.getElementById("async-btn")
    .addEventListener("click", loadPostsAsync);

// Test the first five functions
console.log(greet("NOVA"));
console.log(addNumbers(10, 20));
console.log(calculateTotal(10, 20, 30));
console.log(createUser("Alex"));
console.log(updateUser({ name: "Alex", role: "User" }, { role: "Admin" }));
console.log(getPostTitles([{ title: "Post 1" }, { title: "Post 2" }]));