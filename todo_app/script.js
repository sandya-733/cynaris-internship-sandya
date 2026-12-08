
const form = document.querySelector("#todo-form");
const input = document.querySelector("#todo-input");
const todoList = document.querySelector("#todo-list");

// Save tasks in localStorage
const saveTasks = () => {
    const tasks = [];

    todoList.querySelectorAll("li").forEach(item => {
        tasks.push({
            text: item.querySelector(".task-text").textContent,
            completed: item.classList.contains("completed")
        });
    });

    localStorage.setItem("todos", JSON.stringify(tasks));
};

// Create a new task
const addTask = (text, completed = false) => {
    const li = document.createElement("li");

    const span = document.createElement("span");
    span.classList.add("task-text");
    span.textContent = text;

    const completeBtn = document.createElement("button");
    completeBtn.textContent = completed ? "Undo" : "Complete";
    completeBtn.dataset.action = "complete";

    const deleteBtn = document.createElement("button");
    deleteBtn.textContent = "Delete";
    deleteBtn.classList.add("delete-btn");
    deleteBtn.dataset.action = "delete";

    if (completed) {
        li.classList.add("completed");
    }

    li.appendChild(span);
    li.appendChild(completeBtn);
    li.appendChild(deleteBtn);

    todoList.appendChild(li);
};

// Add task
form.addEventListener("submit", event => {
    event.preventDefault();

    const task = input.value.trim();

    if (task !== "") {
        addTask(task);
        saveTasks();
        input.value = "";
    }
});

// Complete, undo or delete tasks
todoList.addEventListener("click", event => {
    const button = event.target.closest("button");

    if (!button) return;

    const li = button.parentElement;

    if (button.dataset.action === "complete") {
        li.classList.toggle("completed");

        button.textContent = li.classList.contains("completed")
            ? "Undo"
            : "Complete";
    }

    if (button.dataset.action === "delete") {
        todoList.removeChild(li);
    }

    saveTasks();
});

// Load saved tasks
const loadTasks = () => {
    const savedTasks = JSON.parse(localStorage.getItem("todos") || "[]");

    savedTasks.forEach(task => {
        addTask(task.text, task.completed);
    });
};

loadTasks();
