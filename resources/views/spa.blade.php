<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>API Blog</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50">
    <div id="app">
        <!-- Loading state -->
        <div class="min-h-screen flex items-center justify-center" id="loading">
            <div class="text-xl">Loading...</div>
        </div>

        <!-- Login/Register Forms (hidden by default) -->
        <div id="auth" class="hidden">
            <!-- Login Form -->
            <div id="login-form" class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
                <div class="max-w-md w-full space-y-8">
                    <div>
                        <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">Sign in</h2>
                        <button onclick="showRegister()" class="text-sm text-indigo-600 hover:text-indigo-500">Create account</button>
                    </div>
                    
                    <form onsubmit="login(event)" class="mt-8 space-y-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Email</label>
                            <input type="email" id="login-email" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Password</label>
                            <input type="password" id="login-password" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        </div>
                        <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700">
                            Sign in
                        </button>
                    </form>
                    <div id="login-error" class="mt-4 text-red-600 hidden"></div>
                </div>
            </div>

            <!-- Register Form -->
            <div id="register-form" class="hidden min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
                <div class="max-w-md w-full space-y-8">
                    <div>
                        <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">Create account</h2>
                        <button onclick="showLogin()" class="text-sm text-indigo-600 hover:text-indigo-500">Sign in</button>
                    </div>
                    
                    <form onsubmit="register(event)" class="mt-8 space-y-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Name</label>
                            <input type="text" id="register-name" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Email</label>
                            <input type="email" id="register-email" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Password</label>
                            <input type="password" id="register-password" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Confirm Password</label>
                            <input type="password" id="register-password-confirm" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        </div>
                        <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700">
                            Sign up
                        </button>
                    </form>
                    <div id="register-error" class="mt-4 text-red-600 hidden"></div>
                </div>
            </div>
        </div>

        <!-- Dashboard (hidden by default) -->
        <div id="dashboard" class="hidden">
            <!-- Navigation -->
            <nav class="bg-white shadow-sm border-b">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex justify-between h-16">
                        <div class="flex items-center">
                            <h1 class="text-xl font-bold text-gray-900">My Blog</h1>
                        </div>
                        <div class="flex items-center space-x-4">
                            <span id="user-name" class="text-sm text-gray-700"></span>
                            <button onclick="logout()" class="text-sm text-gray-500 hover:text-gray-700">Logout</button>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Main Content -->
            <div class="min-h-screen bg-gray-50 py-8">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="mb-8">
                        <div class="flex justify-between items-center">
                            <h2 class="text-3xl font-bold text-gray-900">Posts</h2>
                            <button onclick="showCreateForm()" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700">
                                Create Post
                            </button>
                        </div>
                    </div>

                    <!-- Posts List -->
                    <div id="posts-list" class="bg-white shadow overflow-hidden sm:rounded-md">
                        <div class="p-6 text-center text-gray-500">Loading posts...</div>
                    </div>
                </div>
            </div>

            <!-- Create Post Modal/Form -->
            <div id="create-post-form" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full">
                <div class="relative min-h-screen flex items-center justify-center">
                    <div class="bg-white rounded-lg overflow-hidden shadow-xl max-w-3xl w-full mx-4">
                        <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                            <div class="flex justify-between items-center mb-4">
                                <h3 class="text-lg font-medium text-gray-900">Create New Post</h3>
                                <button onclick="hideCreateForm()" class="text-gray-400 hover:text-gray-500">✕</button>
                            </div>
                            <form onsubmit="createPost(event)" class="space-y-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Title</label>
                                    <input type="text" id="post-title" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Content</label>
                                    <textarea id="post-content" rows="8" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"></textarea>
                                </div>
                                <div class="flex justify-end space-x-3">
                                    <button type="button" onclick="hideCreateForm()" class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50">Cancel</button>
                                    <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700">Create Post</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let authToken = localStorage.getItem('authToken');
        let currentUser = null;

        // Check authentication on load
        window.onload = function() {
            if (authToken) {
                loadDashboard();
            } else {
                showLogin();
            }
        };

        // Auth functions
        async function login(event) {
            event.preventDefault();
            const email = document.getElementById('login-email').value;
            const password = document.getElementById('login-password').value;
            
            try {
                const response = await fetch('/api/login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ email, password })
                });
                
                const data = await response.json();
                
                if (response.ok) {
                    localStorage.setItem('authToken', data.token);
                    authToken = data.token;
                    currentUser = data.user;
                    loadDashboard();
                } else {
                    document.getElementById('login-error').textContent = data.message || 'Login failed';
                    document.getElementById('login-error').classList.remove('hidden');
                }
            } catch (error) {
                document.getElementById('login-error').textContent = 'Login failed';
                document.getElementById('login-error').classList.remove('hidden');
            }
        }

        async function register(event) {
            event.preventDefault();
            const name = document.getElementById('register-name').value;
            const email = document.getElementById('register-email').value;
            const password = document.getElementById('register-password').value;
            const password_confirmation = document.getElementById('register-password-confirm').value;
            
            try {
                const response = await fetch('/api/register', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ name, email, password, password_confirmation })
                });
                
                const data = await response.json();
                
                if (response.ok) {
                    localStorage.setItem('authToken', data.token);
                    authToken = data.token;
                    currentUser = data.user;
                    loadDashboard();
                } else {
                    document.getElementById('register-error').textContent = data.message || 'Registration failed';
                    document.getElementById('register-error').classList.remove('hidden');
                }
            } catch (error) {
                document.getElementById('register-error').textContent = 'Registration failed';
                document.getElementById('register-error').classList.remove('hidden');
            }
        }

        function logout() {
            localStorage.removeItem('authToken');
            authToken = null;
            currentUser = null;
            showLogin();
        }

        // UI functions
        function showLogin() {
            hideAll();
            document.getElementById('auth').classList.remove('hidden');
            document.getElementById('login-form').classList.remove('hidden');
        }

        function showRegister() {
            hideAll();
            document.getElementById('auth').classList.remove('hidden');
            document.getElementById('register-form').classList.remove('hidden');
        }

        function hideAll() {
            document.getElementById('loading').classList.add('hidden');
            document.getElementById('auth').classList.add('hidden');
            document.getElementById('dashboard').classList.add('hidden');
            document.getElementById('create-post-form').classList.add('hidden');
        }

        // Dashboard functions
        async function loadDashboard() {
            hideAll();
            document.getElementById('dashboard').classList.remove('hidden');
            document.getElementById('user-name').textContent = currentUser?.name || 'User';
            await loadPosts();
        }

        async function loadPosts() {
            try {
                const response = await fetch('/api/posts', {
                    headers: {
                        'Authorization': `Bearer ${authToken}`,
                        'Accept': 'application/json'
                    }
                });
                
                const data = await response.json();
                
                if (response.ok) {
                    displayPosts(data.data);
                } else {
                    document.getElementById('posts-list').innerHTML = '<div class="p-6 text-center text-red-600">Failed to load posts</div>';
                }
            } catch (error) {
                document.getElementById('posts-list').innerHTML = '<div class="p-6 text-center text-red-600">Failed to load posts</div>';
            }
        }

        function displayPosts(posts) {
            if (posts.length === 0) {
                document.getElementById('posts-list').innerHTML = '<div class="p-6 text-center text-gray-500">No posts found</div>';
                return;
            }

            let html = '<ul class="divide-y divide-gray-200">';
            posts.forEach(post => {
                html += `
                    <li class="p-6">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <h3 class="text-lg font-medium text-gray-900">${post.title}</h3>
                                <p class="mt-2 text-sm text-gray-600">${post.content.substring(0, 150)}...</p>
                                <div class="mt-3 flex items-center text-sm text-gray-500">
                                    <span>By ${post.user.name}</span>
                                    <span class="mx-2">•</span>
                                    <span>${new Date(post.created_at).toLocaleDateString()}</span>
                                </div>
                            </div>
                            <div class="ml-4 flex-shrink-0">
                                ${post.user_id === currentUser?.id ? `
                                    <button onclick="deletePost(${post.id})" class="text-red-600 hover:text-red-900 text-sm font-medium">Delete</button>
                                ` : ''}
                            </div>
                        </div>
                    </li>
                `;
            });
            html += '</ul>';
            document.getElementById('posts-list').innerHTML = html;
        }

        function showCreateForm() {
            document.getElementById('create-post-form').classList.remove('hidden');
        }

        function hideCreateForm() {
            document.getElementById('create-post-form').classList.add('hidden');
            document.getElementById('post-title').value = '';
            document.getElementById('post-content').value = '';
        }

        async function createPost(event) {
            event.preventDefault();
            const title = document.getElementById('post-title').value;
            const content = document.getElementById('post-content').value;
            
            try {
                const response = await fetch('/api/posts', {
                    method: 'POST',
                    headers: {
                        'Authorization': `Bearer ${authToken}`,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ title, content })
                });
                
                if (response.ok) {
                    hideCreateForm();
                    await loadPosts();
                } else {
                    const data = await response.json();
                    alert('Failed to create post: ' + (data.message || 'Unknown error'));
                }
            } catch (error) {
                alert('Failed to create post');
            }
        }

        async function deletePost(postId) {
            if (!confirm('Are you sure you want to delete this post?')) {
                return;
            }
            
            try {
                const response = await fetch(`/api/posts/${postId}`, {
                    method: 'DELETE',
                    headers: {
                        'Authorization': `Bearer ${authToken}`,
                        'Accept': 'application/json'
                    }
                });
                
                if (response.ok) {
                    await loadPosts();
                } else {
                    alert('Failed to delete post');
                }
            } catch (error) {
                alert('Failed to delete post');
            }
        }
    </script>
</body>
</html>
