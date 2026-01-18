<?php
session_start();

$error = "";
$email = "";
$login_type = isset($_POST['login_type']) ? $_POST['login_type'] : 'admin';
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Campus Facility Reservation System</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Figtree', sans-serif; }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">

<!-- Navigation -->
<nav class="bg-white shadow">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-red-600">Campus Facility Reservation</h1>
            <p class="text-xs text-gray-500">System</p>
        </div>
        <div class="space-x-2">
            <button onclick="openLoginModal()"
                    class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 font-semibold">
                 Login
            </button>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="flex-grow flex items-center justify-center">
    <div class="text-center max-w-3xl px-6">
        <h2 class="text-5xl font-bold text-gray-900 mb-4">
            Reserve Campus Facilities with Ease
        </h2>
        <p class="text-gray-600 text-lg mb-8">
            A simple and reliable platform designed to manage reservations
            for classrooms, laboratories, auditoriums, and other campus
            facilities efficiently.
        </p>
        <div class="space-x-4"> 
            <a href="/register"
               class="px-6 py-3 bg-gray-300 text-gray-900 rounded-lg font-semibold hover:bg-gray-400">
                 Register
            </a>
        </div>
    </div>
</section>

<!-- LOGIN MODAL -->
<div id="loginModal"
     class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">

    <div class="bg-white w-full max-w-md rounded-lg shadow-2xl p-8 relative">

        <!-- Close Button -->
        <button onclick="closeLoginModal()"
                class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 text-2xl">
            ✕
        </button>

        <!-- Tabs -->
        <div class="flex gap-2 mb-6 border-b border-gray-200">
            <button onclick="switchLoginTab('admin')" id="admin-tab"
                    class="flex-1 py-2 px-4 font-semibold text-red-600 border-b-2 border-red-600">
                Admin
            </button>
            <button onclick="switchLoginTab('user')" id="user-tab"
                    class="flex-1 py-2 px-4 font-semibold text-gray-600 border-b-2 border-transparent hover:text-gray-900">
                User
            </button>
        </div>

        <!-- Admin Login Tab -->
        <div id="admin-login-form" class="block">
            <h3 class="text-3xl font-bold text-center text-red-600 mb-2">
                Admin Login
            </h3>
            <p class="text-center text-gray-600 text-sm mb-6">Enter your credentials to access the dashboard</p>

        <!-- Error Message -->
        <?php if (session('errors')): ?>
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded mb-4">
                <?php foreach (session('errors')->all() as $error): ?>
                    <p><?= htmlspecialchars($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="login_type" value="admin">
            
            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Email Address</label>
                <input type="email" name="email" required value="<?= htmlspecialchars($email) ?>"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent"
                       placeholder="admin@admin">
            </div>

            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
                <input type="password" name="password" required
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent"
                       placeholder="••••••••">
            </div>

            <button type="submit"
                    class="w-full bg-red-600 text-white py-3 rounded-lg font-semibold hover:bg-red-700 transition duration-200">
                Login
            </button>
        </form>

        <!-- Demo Credentials -->
        <div class="mt-6 pt-6 border-t border-gray-200">
            <p class="text-xs text-gray-600 text-center font-semibold mb-3">ADMIN DEMO CREDENTIALS</p>
            <div class="bg-gray-50 p-3 rounded text-xs text-gray-600 space-y-1">
                <p><strong>Email:</strong> admin@admin</p>
                <p><strong>Password:</strong> admin123</p>
            </div>
        </div>
        </div>

        <!-- User Login Tab -->
        <div id="user-login-form" class="hidden">
            <h3 class="text-3xl font-bold text-center text-blue-600 mb-2">User Login</h3>
            <p class="text-center text-gray-600 text-sm mb-6">Enter your credentials to view facilities</p>

            <!-- Error Message -->
            <?php if (session('errors')): ?>
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded mb-4">
                    <?php foreach (session('errors')->all() as $error): ?>
                        <p><?= htmlspecialchars($error) ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="login_type" value="user">
                
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Email Address</label>
                    <input type="email" name="email" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="john@user">
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
                    <input type="password" name="password" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="••••••••">
                </div>

                <button type="submit"
                        class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition duration-200">
                    Login as User
                </button>
            </form>

            <p class="text-center text-gray-600 text-sm mt-6">
                Don't have an account?
                <a href="/register" class="text-blue-600 hover:underline font-semibold" onclick="closeLoginModal()">
                    Register here
                </a>
            </p>
        </div>
    </div>
</div>

  <!-- Features -->
    <section id="features" class="bg-white py-16">
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
            <div class="p-6 hover:shadow-lg rounded-lg transition">
                <div class="text-4xl mb-4">📅</div>
                <h3 class="text-lg font-semibold text-gray-900">
                    Easy Reservation
                </h3>
                <p class="mt-2 text-gray-600">
                    Quickly request and manage facility reservations anytime, anywhere.
                </p>
            </div>

            <div class="p-6 hover:shadow-lg rounded-lg transition">
                <div class="text-4xl mb-4">⏰</div>
                <h3 class="text-lg font-semibold text-gray-900">
                    Real-Time Availability
                </h3>
                <p class="mt-2 text-gray-600">
                    Check real-time availability and avoid double bookings instantly.
                </p>
            </div>

            <div class="p-6 hover:shadow-lg rounded-lg transition">
                <div class="text-4xl mb-4">📊</div>
                <h3 class="text-lg font-semibold text-gray-900">
                    Detailed Reports
                </h3>
                <p class="mt-2 text-gray-600">
                    Track and manage all reservations with comprehensive reports.
                </p>
            </div>
        </div>
    </section>


<!-- Footer -->
<footer class="bg-gray-800 text-white py-8 mt-12">
    <div class="max-w-7xl mx-auto px-6 text-center">
        <p class="text-gray-400">
            © 2024 Campus Facility Reservation System. All rights reserved.
        </p>
    </div>
</footer>

<!-- MODAL SCRIPT -->
<script>
    function openLoginModal() {
        document.getElementById('loginModal').classList.remove('hidden');
        document.getElementById('loginModal').classList.add('flex');
    }

    function closeLoginModal() {
        document.getElementById('loginModal').classList.add('hidden');
        document.getElementById('loginModal').classList.remove('flex');
    }

    function switchLoginTab(tab) {
        if (tab === 'admin') {
            document.getElementById('admin-login-form').classList.remove('hidden');
            document.getElementById('user-login-form').classList.add('hidden');
            document.getElementById('admin-tab').classList.add('text-red-600', 'border-red-600');
            document.getElementById('admin-tab').classList.remove('text-gray-600', 'border-transparent');
            document.getElementById('user-tab').classList.add('text-gray-600', 'border-transparent');
            document.getElementById('user-tab').classList.remove('text-blue-600', 'border-blue-600');
        } else {
            document.getElementById('admin-login-form').classList.add('hidden');
            document.getElementById('user-login-form').classList.remove('hidden');
            document.getElementById('user-tab').classList.add('text-blue-600', 'border-blue-600');
            document.getElementById('user-tab').classList.remove('text-gray-600', 'border-transparent');
            document.getElementById('admin-tab').classList.add('text-gray-600', 'border-transparent');
            document.getElementById('admin-tab').classList.remove('text-red-600', 'border-red-600');
        }
    }

    // Close modal when clicking outside
    document.getElementById('loginModal')?.addEventListener('click', function (e) {
        if (e.target === this) {
            closeLoginModal();
        }
    });
</script>

</body>
</html>
