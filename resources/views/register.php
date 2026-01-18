<?php
session_start();

$error = "";
$success = "";
$name = "";
$email = "";

if (isset($_POST['register'])) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';

    // Validation
    $errors = [];
    if (empty($name)) {
        $errors[] = "Name is required";
    } elseif (strlen($name) < 2) {
        $errors[] = "Name must be at least 2 characters";
    }
    
    if (empty($email)) {
        $errors[] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address";
    } elseif (!str_ends_with($email, '@user')) {
        $errors[] = "Email must end with @user (e.g., john@user)";
    }
    
    if (empty($password)) {
        $errors[] = "Password is required";
    } elseif (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters";
    }
    
    if ($password !== $password_confirm) {
        $errors[] = "Passwords do not match";
    }

    if (!empty($errors)) {
        $error = implode("<br>", $errors);
    } else {
        // TODO: Database registration will be processed here
        $success = "Registration will be processed via backend";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register - Campus Facility Reservation System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Figtree', sans-serif; }
    </style>
</head>
<body class="bg-gradient-to-br from-red-50 to-blue-50 min-h-screen flex items-center justify-center">

<!-- Registration Container -->
<div class="w-full max-w-md">
    <div class="bg-white rounded-lg shadow-lg p-8">
        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-red-600">Campus Facility</h1>
            <p class="text-gray-600 text-sm mt-1">Reservation System</p>
        </div>

        <!-- Form Title -->
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Create Account</h2>

        <!-- Error Message -->
        <?php if ($error): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <p><?= $error ?></p>
            </div>
        <?php endif; ?>

        <!-- Success Message -->
        <?php if ($success): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                <p><?= htmlspecialchars($success) ?></p>
            </div>
        <?php endif; ?>

        <!-- Server Validation Errors (from Laravel) -->
        <?php if (session('errors')): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <?php foreach (session('errors')->all() as $error): ?>
                    <p>• <?= htmlspecialchars($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Registration Form -->
        <form method="POST" class="space-y-4">
            <?php echo csrf_field(); ?>

            <!-- Full Name -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                <input type="text" name="name" required value="<?= htmlspecialchars($name) ?>"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent"
                       placeholder="John Doe">
            </div>

            <!-- Email -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                <input type="email" name="email" required value="<?= htmlspecialchars($email) ?>"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent"
                       placeholder="john@user">
                <p class="text-xs text-gray-500 mt-1">Must end with @user (e.g., john@user)</p>
            </div>

            <!-- Password -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                <input type="password" name="password" required minlength="6"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent"
                       placeholder="••••••••">
                <p class="text-xs text-gray-500 mt-1">Minimum 6 characters</p>
            </div>

            <!-- Confirm Password -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Confirm Password</label>
                <input type="password" name="password_confirm" required minlength="6"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent"
                       placeholder="••••••••">
            </div>

            <!-- Submit Button -->
            <button type="submit" name="register"
                    class="w-full bg-red-600 text-white py-2 rounded-lg font-semibold hover:bg-red-700 transition duration-200 mt-6">
                Create Account
            </button>
        </form>

        <!-- Login Link -->
        <div class="text-center mt-6">
            <p class="text-gray-600 text-sm">
                Already have an account?
                <a href="/" class="text-red-600 hover:underline font-semibold">
                    Login here
                </a>
            </p>
        </div>

        <!-- Features -->
        <div class="mt-8 pt-6 border-t border-gray-200">
            <p class="text-xs text-gray-600 text-center font-semibold mb-3">WHY REGISTER?</p>
            <ul class="space-y-2 text-xs text-gray-600">
                <li class="flex items-start">
                    <span class="text-red-600 mr-2">✓</span>
                    <span>Easy facility reservations</span>
                </li>
                <li class="flex items-start">
                    <span class="text-red-600 mr-2">✓</span>
                    <span>Track your bookings</span>
                </li>
                <li class="flex items-start">
                    <span class="text-red-600 mr-2">✓</span>
                    <span>Real-time availability</span>
                </li>
            </ul>
        </div>
    </div>
</div>

</body>
</html>
