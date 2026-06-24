<?php
// login.php
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.tailwindcss.com" rel="stylesheet">
    <style>
        body {
            background-image: linear-gradient(to bottom, #2f343a, #2f343a);
            background-size: 100% 300px;
            background-position: 0% 100%;
            transition: background-position 1s;
        }
        
        .glassmorphic {
            background: linear-gradient(90deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.1));
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        
        .glassmorphic::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.1));
            backdrop-filter: blur(20px);
            border-radius: 20px;
            z-index: -1;
        }
        
        .gradient {
            background: linear-gradient(90deg, #2f343a, #2f343a);
            padding: 20px;
            border-radius: 20px;
        }
    </style>
</head>
<body class="bg-gray-900">
    <div class="max-w-md mx-auto p-4 mt-20 glassmorphic">
        <div class="text-center mb-4">
            <h1 class="text-3xl font-bold text-emerald-600">Login</h1>
        </div>
        <form id="login-form">
            <div class="mb-4">
                <label for="username" class="block text-sm font-medium text-gray-300">Username</label>
                <input type="text" id="username" name="username" class="block w-full p-2 mt-1 text-gray-700 bg-gray-100 rounded-lg border border-gray-300 focus:ring-emerald-600 focus:border-emerald-600" pattern="[A-Za-z\u0600-\u06FF0-9\s]+" required>
                <div id="username-error" class="text-red-500 hidden"></div>
            </div>
            <div class="mb-4">
                <label for="password" class="block text-sm font-medium text-gray-300">Password</label>
                <input type="password" id="password" name="password" class="block w-full p-2 mt-1 text-gray-700 bg-gray-100 rounded-lg border border-gray-300 focus:ring-emerald-600 focus:border-emerald-600" required>
                <div id="password-error" class="text-red-500 hidden"></div>
            </div>
            <button type="submit" class="w-full p-2 mt-4 text-lg font-bold text-white bg-teal-500 hover:bg-teal-700 rounded-lg">Login</button>
        </form>
        <div class="text-center mt-4">
            <p class="text-sm text-gray-300">Don't have an account? <a href="register.php" class="text-emerald-600 hover:text-teal-500">Register</a></p>
        </div>
    </div>

    <script>
        const form = document.getElementById('login-form');
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;
            const response = await fetch('../backend/auth.php?action=login', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ username, password })
            });
            const data = await response.json();
            if (data.success) {
                window.location.href = 'dashboard.php';
            } else {
                document.getElementById('username-error').textContent = data.username_error;
                document.getElementById('password-error').textContent = data.password_error;
                document.getElementById('username-error').classList.remove('hidden');
                document.getElementById('password-error').classList.remove('hidden');
                setTimeout(() => {
                    document.getElementById('username-error').classList.add('hidden');
                    document.getElementById('password-error').classList.add('hidden');
                }, 3000);
            }
        });
    </script>
</body>
</html>