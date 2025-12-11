<?php include('config/db.php'); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - GoCampus</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        /* Gradient Button */
        .btn-gradient {
            background: linear-gradient(to right, #6a11cb, #2575fc);
        }
        .btn-gradient:hover {
            opacity: 0.9;
        }

        /* Animated card */
        .card {
            animation: fadeIn 0.8s ease-in-out;
        }
        @keyframes fadeIn {
            0% { opacity: 0; transform: translateY(10px); }
            100% { opacity: 1; transform: translateY(0); }
        }
    </style>

    <script>
        function toggleAuthForm(type) {
            const loginTab = document.getElementById("login-tab");
            const signupTab = document.getElementById("signup-tab");
            const loginForm = document.getElementById("login-form-container");
            const signupForm = document.getElementById("signup-form-container");

            if (type === "login") {
                loginTab.classList.add("bg-white", "text-primary-blue");
                signupTab.classList.remove("bg-white", "text-primary-blue");

                loginForm.classList.remove("hidden");
                signupForm.classList.add("hidden");
            } else {
                signupTab.classList.add("bg-white", "text-primary-blue");
                loginTab.classList.remove("bg-white", "text-primary-blue");

                signupForm.classList.remove("hidden");
                loginForm.classList.add("hidden");
            }
        }
    </script>

</head>

<body class="bg-gradient-to-tr from-purple-500 to-blue-400 min-h-screen flex items-center justify-center">

<!-- LOGIN BOX -->
<div class="w-full max-w-md bg-white p-8 rounded-2xl shadow-2xl card">

    <!-- TAB BUTTONS -->
    <div class="flex bg-gray-200 p-1 rounded-xl mb-6">
        <button id="login-tab" onclick="toggleAuthForm('login')" class="flex-1 py-2 text-sm font-semibold text-white bg-purple-600 rounded-xl">
            Login
        </button>

        <button id="signup-tab" onclick="toggleAuthForm('signup')"
            class="flex-1 py-2 text-sm font-semibold text-gray-600 rounded-xl hover:bg-white transition">
            Sign Up
        </button>
    </div>

    <!-- LOGIN FORM -->
    <div id="login-form-container">
        <h2 class="text-2xl font-bold text-gray-800 text-center mb-3">Welcome Back 👋</h2>
        <p class="text-sm text-gray-500 text-center mb-6">Login to your GoCampus account</p>

        <form class="space-y-6" method="POST" action="backend/login_process.php">

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">University Email</label>
                <input type="email" name="email" placeholder="student@university.edu"
                       class="w-full p-3 border border-gray-300 rounded-lg focus:ring-purple-500 focus:border-purple-500"
                       required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input type="password" name="password" placeholder="••••••••"
                       class="w-full p-3 border border-gray-300 rounded-lg focus:ring-purple-500 focus:border-purple-500"
                       required>
            </div>

            <button type="submit"
                    class="w-full py-3 mt-4 text-white font-semibold rounded-xl btn-gradient">
                Login
            </button>

            <p class="text-center text-sm text-gray-500 mt-4">Or sign in using</p>

            <div class="flex justify-center space-x-4 mt-2">
                <i class="fab fa-facebook text-xl text-gray-600 hover:text-blue-600 cursor-pointer"></i>
                <i class="fab fa-twitter text-xl text-gray-600 hover:text-blue-400 cursor-pointer"></i>
                <i class="fab fa-google text-xl text-gray-600 hover:text-red-600 cursor-pointer"></i>
            </div>

        </form>
    </div>

    <!-- SIGNUP FORM -->
    <div id="signup-form-container" class="hidden">
        <h2 class="text-2xl font-bold text-gray-800 text-center mb-3">Create an Account 🎓</h2>
        <p class="text-sm text-gray-500 text-center mb-6">Sign up to continue with GoCampus</p>

        <form class="space-y-6" method="POST" action="backend/signup_process.php">

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                <input type="text" name="full_name" placeholder="John Doe"
                       class="w-full p-3 border border-gray-300 rounded-lg focus:ring-purple-500 focus:border-purple-500"
                       required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Student ID</label>
                <input type="text" name="student_id" placeholder="STU123456"
                       class="w-full p-3 border border-gray-300 rounded-lg focus:ring-purple-500 focus:border-purple-500"
                       required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">University Email</label>
                <input type="email" name="email" placeholder="student@university.edu"
                       class="w-full p-3 border border-gray-300 rounded-lg focus:ring-purple-500 focus:border-purple-500"
                       required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input type="password" name="password" placeholder="••••••••"
                       class="w-full p-3 border border-gray-300 rounded-lg focus:ring-purple-500 focus:border-purple-500"
                       required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
                <input type="password" placeholder="••••••••"
                       class="w-full p-3 border border-gray-300 rounded-lg focus:ring-purple-500 focus:border-purple-500"
                       required>
            </div>

            <button type="submit"
                    class="w-full py-3 mt-2 text-white font-semibold rounded-xl btn-gradient">
                Sign Up
            </button>

        </form>
    </div>

</div>

</body>
</html>
