
<!DOCTYPE html>
<html>
<head>
    <title>Task Management API</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 700px;
            margin: 40px auto;
            padding: 20px;
            background: #f4f4f4;
        }

        input, textarea, button {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            box-sizing: border-box;
        }

        button {
            background: #2563eb;
            color: white;
            border: none;
            cursor: pointer;
        }

        .task {
            background: white;
            padding: 15px;
            margin: 10px 0;
            border-radius: 5px;
        }

        .hidden {
            display: none;
        }
    </style>
</head>
<body>

    <h1>Task Management</h1>

    <div id="loginSection">
        <h2>Login</h2>
        <input type="email" id="email" placeholder="Email">
        <input type="password" id="password" placeholder="Password">
        <button onclick="login()">Login</button>
    </div>

    <div id="taskSection" class="hidden">
        <button onclick="logout()">Logout</button>

        <h2>Create Task</h2>
        <input type="text" id="title" placeholder="Task title">
        <textarea id="description" placeholder="Task description"></textarea>
        <button onclick="createTask()">Add Task</button>

        <h2>Tasks</h2>
        <button onclick="getTasks()">Load Tasks</button>
        <div id="taskList"></div>
    </div>

    <script>
        let token = localStorage.getItem('api_token') || '';

        function showTasks() {
            document.getElementById('loginSection').classList.add('hidden');
            document.getElementById('taskSection').classList.remove('hidden');
        }

        function showLogin() {
            document.getElementById('loginSection').classList.remove('hidden');
            document.getElementById('taskSection').classList.add('hidden');
        }

        async function login() {
            const response = await fetch('/api/login', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    email: document.getElementById('email').value,
                    password: document.getElementById('password').value
                })
            });

            const data = await response.json();

            if (response.ok) {
                token = data.token;
                localStorage.setItem('api_token', token);
                showTasks();
                alert('Login successful');
                getTasks();
            } else {
                alert(data.message || 'Login failed');
            }
        }

        async function getTasks() {
            const response = await fetch('/api/tasks', {
                headers: {
                    'Accept': 'application/json',
                    'Authorization': 'Bearer ' + token
                }
            });

            const data = await response.json();

            if (!response.ok) {
                alert(data.message || 'Unable to load tasks');
                return;
            }

            const list = document.getElementById('taskList');
            list.innerHTML = '';

            data.data.forEach(task => {
                const div = document.createElement('div');
                div.className = 'task';

                const title = document.createElement('h3');
                title.textContent = task.title;

                const description = document.createElement('p');
                description.textContent = task.description || '';

                const status = document.createElement('p');
                status.textContent = 'Status: ' + task.status;

                const updateButton = document.createElement('button');
                updateButton.textContent = 'Complete';
                updateButton.onclick = () => updateTask(task.id);

                const deleteButton = document.createElement('button');
                deleteButton.textContent = 'Delete';
                deleteButton.onclick = () => deleteTask(task.id);

                div.append(title, description, status, updateButton, deleteButton);
                list.appendChild(div);
            });
        }

        async function createTask() {
            const response = await fetch('/api/tasks', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'Authorization': 'Bearer ' + token
                },
                body: JSON.stringify({
                    title: document.getElementById('title').value,
                    description: document.getElementById('description').value,
                    status: 'pending'
                })
            });

            const data = await response.json();

            if (response.ok) {
                alert('Task created successfully');
                document.getElementById('title').value = '';
                document.getElementById('description').value = '';
                getTasks();
            } else {
                alert(data.message || 'Task creation failed');
            }
        }

        async function updateTask(id) {
            const response = await fetch('/api/tasks/' + id, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'Authorization': 'Bearer ' + token
                },
                body: JSON.stringify({
                    status: 'completed'
                })
            });

            if (response.ok) {
                alert('Task updated');
                getTasks();
            } else {
                alert('Update failed');
            }
        }

        async function deleteTask(id) {
            const response = await fetch('/api/tasks/' + id, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'Authorization': 'Bearer ' + token
                }
            });

            if (response.ok) {
                alert('Task deleted');
                getTasks();
            } else {
                alert('Delete failed');
            }
        }

        async function logout() {
            const response = await fetch('/api/logout', {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Authorization': 'Bearer ' + token
                }
            });

            if (response.ok) {
                token = '';
                localStorage.removeItem('api_token');
                document.getElementById('taskList').innerHTML = '';
                showLogin();
                alert('Logged out successfully');
            } else {
                alert('Logout failed');
            }
        }

        if (token) {
            showTasks();
            getTasks();
        }
    </script>

</body>
</html>
