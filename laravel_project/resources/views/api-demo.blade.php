<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel API Integration</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 min-h-screen p-6">

    <div class="max-w-3xl mx-auto bg-white p-6 rounded-lg shadow">
        <h1 class="text-2xl font-bold mb-6">Laravel API Integration</h1>

        <h2 class="text-lg font-semibold mb-3">API Login</h2>

        <input id="email" type="email" placeholder="Email"
            class="border p-2 w-full mb-2 rounded">

        <input id="password" type="password" placeholder="Password"
            class="border p-2 w-full mb-2 rounded">

        <button onclick="login()"
            class="bg-blue-600 text-white px-4 py-2 rounded">
            Login
        </button>

        <button onclick="logout()"
            class="bg-gray-600 text-white px-4 py-2 rounded">
            Logout
        </button>

        <p id="message" class="my-4 text-sm"></p>

        <hr class="my-5">

        <h2 class="text-lg font-semibold mb-3">Manage Posts</h2>

        <input id="title" type="text" placeholder="Post title"
            class="border p-2 w-full mb-2 rounded">

        <textarea id="body" placeholder="Post content"
            class="border p-2 w-full mb-3 rounded"></textarea>

        <button onclick="savePost()"
            class="bg-green-600 text-white px-4 py-2 rounded">
            Save Post
        </button>

        <button onclick="loadPosts()"
            class="bg-blue-600 text-white px-4 py-2 rounded">
            Load Posts
        </button>

        <div id="posts" class="mt-6 space-y-4"></div>
    </div>

    <script>
        let token = localStorage.getItem('api_token') || '';
        let editingId = null;

        function showMessage(message) {
            document.getElementById('message').textContent = message;
        }

        async function login() {
            try {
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

                if (!response.ok) {
                    throw new Error(data.message || 'Login failed');
                }

                token = data.token;
                localStorage.setItem('api_token', token);
                showMessage('Login successful!');
                loadPosts();
            } catch (error) {
                showMessage(error.message);
            }
        }

        async function logout() {
            if (!token) {
                showMessage('Please log in first.');
                return;
            }

            try {
                const response = await fetch('/api/logout', {
                    method: 'POST',
                    headers: {
                        'Authorization': `Bearer ${token}`,
                        'Accept': 'application/json'
                    }
                });

                const data = await response.json();

                if (!response.ok) {
                    throw new Error(data.message || 'Logout failed');
                }

                token = '';
                localStorage.removeItem('api_token');
                showMessage(data.message);
            } catch (error) {
                showMessage(error.message);
            }
        }

        async function loadPosts() {
            try {
                const response = await fetch('/api/posts', {
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                const data = await response.json();

                if (!response.ok) {
                    throw new Error(data.message || 'Unable to load posts');
                }

                const container = document.getElementById('posts');
                container.innerHTML = '';

                data.data.forEach(post => {
                    const card = document.createElement('div');
                    card.className = 'border p-4 rounded';

                    const heading = document.createElement('h3');
                    heading.className = 'font-bold';
                    heading.textContent = post.title;

                    const paragraph = document.createElement('p');
                    paragraph.textContent = post.body;

                    const editButton = document.createElement('button');
                    editButton.className = 'bg-yellow-500 text-white px-3 py-1 rounded mt-3 mr-2';
                    editButton.textContent = 'Edit';
                    editButton.onclick = () => editPost(post);

                    const deleteButton = document.createElement('button');
                    deleteButton.className = 'bg-red-600 text-white px-3 py-1 rounded mt-3';
                    deleteButton.textContent = 'Delete';
                    deleteButton.onclick = () => deletePost(post.id);

                    card.append(heading, paragraph, editButton, deleteButton);
                    container.appendChild(card);
                });
            } catch (error) {
                showMessage(error.message);
            }
        }

        async function savePost() {
            if (!token) {
                showMessage('Please log in before creating or updating posts.');
                return;
            }

            const title = document.getElementById('title').value;
            const body = document.getElementById('body').value;

            try {
                const response = await fetch(
                    editingId ? `/api/posts/${editingId}` : '/api/posts', {
                        method: editingId ? 'PUT' : 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'Authorization': `Bearer ${token}`
                        },
                        body: JSON.stringify({
                            title,
                            body
                        })
                    }
                );

                const data = await response.json();

                if (!response.ok) {
                    throw new Error(data.message || 'Unable to save post');
                }

                showMessage(data.message || 'Post saved successfully.');
                document.getElementById('title').value = '';
                document.getElementById('body').value = '';
                editingId = null;
                loadPosts();
            } catch (error) {
                showMessage(error.message);
            }
        }

        function editPost(post) {
            editingId = post.id;
            document.getElementById('title').value = post.title;
            document.getElementById('body').value = post.body;
        }

        async function deletePost(id) {
            if (!token) {
                showMessage('Please log in before deleting posts.');
                return;
            }

            if (!confirm('Are you sure you want to delete this post?')) {
                return;
            }

            try {
                const response = await fetch(`/api/posts/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'Authorization': `Bearer ${token}`,
                        'Accept': 'application/json'
                    }
                });

                const data = await response.json();

                if (!response.ok) {
                    throw new Error(data.message || 'Unable to delete post');
                }

                showMessage(data.message);
                loadPosts();
            } catch (error) {
                showMessage(error.message);
            }
        }

        loadPosts();
    </script>

</body>

</html>