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
    <title>Manage Facilities</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

<!-- Header -->
<nav class="bg-gray-600 p-4 text-white flex justify-between items-center">
    <div>
        <h1 class="text-lg font-semibold">Facilities Management</h1>
        <a href="/homepage" class="text-sm text-gray-200 hover:text-white">← Back to Dashboard</a>
    </div>
    <a href="/logout"
       class="bg-red-600 text-white px-4 py-1 rounded hover:bg-red-700">
        Logout
    </a>
</nav>

<!-- Content -->
<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">Facilities List</h2>
        <a href="/facilities/create"
           class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            + Add Facility
        </a>
    </div>

    <?php if (session('success')): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            <?= session('success') ?>
        </div>
    <?php endif; ?>

    <div class="bg-white rounded shadow overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-200">
                <tr>
                    <th class="px-6 py-3 text-left">Name</th>
                    <th class="px-6 py-3 text-left">Location</th>
                    <th class="px-6 py-3 text-left">Type</th>
                    <th class="px-6 py-3 text-left">Capacity</th>
                    <th class="px-6 py-3 text-left">Available Hours</th>
                    <th class="px-6 py-3 text-left">Available</th>
                    <th class="px-6 py-3 text-left">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($facilities as $facility): ?>
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-6 py-3"><?= htmlspecialchars($facility->name) ?></td>
                        <td class="px-6 py-3"><?= htmlspecialchars($facility->location) ?></td>
                        <td class="px-6 py-3"><?= htmlspecialchars($facility->type) ?></td>
                        <td class="px-6 py-3"><?= $facility->capacity ?></td>
                        <td class="px-6 py-3"><?= $facility->available_hours ?> hrs</td>
                        <td class="px-6 py-3">
                            <span class="<?= $facility->is_available ? 'text-green-600' : 'text-red-600' ?>">
                                <?= $facility->is_available ? 'Yes' : 'No' ?>
                            </span>
                        </td>
                        <td class="px-6 py-3 space-x-2">
                            <a href="/facilities/<?= $facility->id ?>/edit"
                               class="bg-blue-500 text-white px-3 py-1 rounded text-sm hover:bg-blue-600">
                                Edit
                            </a>
                            <form method="POST" action="/facilities/<?= $facility->id ?>" style="display:inline;">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit"
                                        class="bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600"
                                        onclick="return confirm('Delete this facility?')">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php if (count($facilities) === 0): ?>
        <div class="bg-gray-100 rounded p-6 text-center text-gray-600">
            <p>No facilities found. <a href="/facilities/create" class="text-blue-600 hover:underline">Create one now</a></p>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
