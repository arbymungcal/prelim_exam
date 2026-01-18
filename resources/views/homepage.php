<?php
session_start();

/* PROTECT PAGE */
if (!isset($_SESSION['admin'])) {
    header("Location: /");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

<!-- Header -->
<nav class="bg-gray-600 p-4 text-white flex justify-between">
    <h1 class="text-lg font-semibold">Admin Dashboard</h1>
    <a href="/logout"
       class="bg-red-600 text-white px-4 py-1 rounded hover:bg-red-700">
        Logout
    </a>
</nav>

<!-- Content -->
<div class="p-6">
    <h2 class="text-2xl font-bold mb-4">Welcome, Admin</h2>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white p-4 rounded shadow hover:shadow-lg cursor-pointer">
            <h3 class="font-semibold">Facility Requests</h3>
            <p class="text-sm text-gray-600">Manage reservation requests</p>
        </div>

        <a href="/facilities" class="bg-white p-4 rounded shadow hover:shadow-lg">
            <h3 class="font-semibold">Facilities</h3>
            <p class="text-sm text-gray-600">Add / Edit campus facilities</p>
        </a>

    </div>
</div>

</body>
</html>
