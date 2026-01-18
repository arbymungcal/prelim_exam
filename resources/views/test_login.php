<?php
use App\Models\User;

// Check if we're testing
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $testEmail = request()->input('test_email');
    $testPassword = request()->input('test_password');
    
    if ($testEmail && $testPassword) {
        echo '<div class="bg-yellow-100 border border-yellow-500 text-yellow-900 p-4 rounded mb-4">';
        echo '<h3 class="font-bold mb-3">Login Test Results:</h3>';
        
        // Check if user exists
        $user = User::where('email', $testEmail)->first();
        echo '<p><strong>User exists:</strong> ' . ($user ? 'YES' : 'NO') . '</p>';
        
        if ($user) {
            echo '<p><strong>User ID:</strong> ' . $user->id . '</p>';
            echo '<p><strong>User Name:</strong> ' . $user->name . '</p>';
            echo '<p><strong>User Role:</strong> ' . $user->role . '</p>';
            echo '<p><strong>User Active:</strong> ' . ($user->is_active ? 'YES' : 'NO') . '</p>';
            echo '<p><strong>Password Hash:</strong> ' . substr($user->password, 0, 20) . '...</p>';
            
            // Check password
            $passwordMatch = \Illuminate\Support\Facades\Hash::check($testPassword, $user->password);
            echo '<p><strong>Password Match:</strong> ' . ($passwordMatch ? 'YES' : 'NO') . '</p>';
        }
        
        echo '</div>';
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Test Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="max-w-md mx-auto mt-10 bg-white p-8 rounded-lg shadow">
        <h1 class="text-2xl font-bold mb-6">Test User Login</h1>
        
        <form method="POST" class="space-y-4">
            <?php echo csrf_field(); ?>
            
            <div>
                <label class="block text-sm font-semibold mb-2">Email</label>
                <input type="email" name="test_email" placeholder="john@user" class="w-full border px-4 py-2 rounded">
            </div>
            
            <div>
                <label class="block text-sm font-semibold mb-2">Password</label>
                <input type="password" name="test_password" placeholder="password" class="w-full border px-4 py-2 rounded">
            </div>
            
            <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded font-semibold hover:bg-blue-700">
                Test Login
            </button>
        </form>
        
        <div class="mt-6 border-t pt-6">
            <h2 class="font-bold mb-3">All Users in Database:</h2>
            <table class="w-full text-sm border-collapse">
                <tr class="border-b">
                    <th class="text-left p-2">ID</th>
                    <th class="text-left p-2">Email</th>
                    <th class="text-left p-2">Active</th>
                </tr>
                <?php foreach (User::all() as $u): ?>
                    <tr class="border-b">
                        <td class="p-2"><?= $u->id ?></td>
                        <td class="p-2"><?= $u->email ?></td>
                        <td class="p-2"><?= $u->is_active ? '✓' : '✗' ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </div>
</body>
</html>
