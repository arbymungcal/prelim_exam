<?php
session_start();

// Check current session
$session_data = [];
if (isset($_SESSION['user_id'])) {
    $session_data['user_id'] = $_SESSION['user_id'];
}
if (isset($_SESSION['role'])) {
    $session_data['role'] = $_SESSION['role'];
}
if (isset($_SESSION['user_name'])) {
    $session_data['user_name'] = $_SESSION['user_name'];
}
if (isset($_SESSION['admin'])) {
    $session_data['admin'] = $_SESSION['admin'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Debug - Session Info</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="p-6">
<div class="max-w-2xl mx-auto">
    <h1 class="text-3xl font-bold mb-6">Debug - Session Information</h1>
    
    <div class="bg-blue-50 border border-blue-200 rounded p-4 mb-6">
        <h2 class="font-semibold text-lg mb-3">Current Session Data</h2>
        <?php if (empty($session_data)): ?>
            <p class="text-gray-600">No session data found</p>
        <?php else: ?>
            <ul class="space-y-2">
                <?php foreach ($session_data as $key => $value): ?>
                    <li><strong><?= htmlspecialchars($key) ?>:</strong> <?= htmlspecialchars(var_export($value, true)) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>

    <div class="space-y-2">
        <a href="/" class="inline-block px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
            Back to Login
        </a>
        <a href="/user-dashboard" class="inline-block px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
            Try User Dashboard
        </a>
    </div>
</div>
</body>
</html>
