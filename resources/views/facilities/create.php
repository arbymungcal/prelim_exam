<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: /");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Facility</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

<!-- Header -->
<nav class="bg-gray-600 p-4 text-white flex justify-between items-center">
    <div>
        <h1 class="text-lg font-semibold">Add Facility</h1>
        <a href="/facilities" class="text-sm text-gray-200 hover:text-white">← Back to Facilities</a>
    </div>
    <a href="/logout"
       class="bg-red-600 text-white px-4 py-1 rounded hover:bg-red-700">
        Logout
    </a>
</nav>

<!-- Content -->
<div class="p-6 max-w-2xl mx-auto">
    <div class="bg-white rounded shadow p-6">
        <form method="POST" action="/facilities">
            <?php echo csrf_field(); ?>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">Facility Name *</label>
                <input type="text" name="name" required
                       class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">Description</label>
                <textarea name="description" rows="3"
                          class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium mb-2">Location *</label>
                    <input type="text" name="location" required
                           class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Type *</label>
                    <select name="type" required
                            class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Select Type</option>
                        <option value="Classroom">Classroom</option>
                        <option value="Laboratory">Laboratory</option>
                        <option value="Auditorium">Auditorium</option>
                        <option value="Conference Room">Conference Room</option>
                        <option value="Gym">Gym</option>
                        <option value="Library">Library</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium mb-2">Capacity *</label>
                    <input type="number" name="capacity" required min="1"
                           class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Available Hours *</label>
                    <input type="number" name="available_hours" required min="1"
                           class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <div class="mb-6">
                <label class="flex items-center">
                    <input type="checkbox" name="is_available" value="1" checked
                           class="mr-2 w-4 h-4">
                    <span class="text-sm font-medium">Available for Reservation</span>
                </label>
            </div>

            <div class="flex gap-2">
                <button type="submit"
                        class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                    Create Facility
                </button>
                <a href="/facilities"
                   class="bg-gray-500 text-white px-6 py-2 rounded hover:bg-gray-600">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

</body>
</html>
