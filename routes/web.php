<?php

use Illuminate\Support\Facades\Route;
use App\Models\Facility;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// TEST ROUTE
Route::get('/test-login', function () {
    return view('test_login');
});

// PUBLIC ROUTES
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::post('/', function () {
    $login_type = request()->input('login_type', 'admin');
    $email = trim(request()->input('email', ''));
    $password = request()->input('password', '');

    \Log::debug('Login attempt', ['login_type' => $login_type, 'email' => $email]);

    // Validate inputs
    if (empty($email) || empty($password)) {
        return back()->withErrors(['email' => 'Email and password are required']);
    }

    // Admin login
    if ($login_type === 'admin') {
        if (!str_ends_with($email, '@admin')) {
            return back()->withErrors(['email' => 'Admin email must end with @admin']);
        }
        
        if ($email === "admin@admin" && $password === "admin123") {
            session([
                'admin' => true,
                'user_id' => 1,
                'role' => 'admin',
                'user_name' => 'Admin',
            ]);
            \Log::debug('Admin login successful');
            return redirect('/homepage');
        }
        
        return back()->withErrors(['email' => 'Invalid admin credentials']);
    }
    
    // User login
    else if ($login_type === 'user') {
        if (!str_ends_with($email, '@user')) {
            return back()->withErrors(['email' => 'User email must end with @user']);
        }

        \Log::debug('Searching for user', ['email' => $email]);

        // Find user in database
        $user = User::where('email', $email)->first();
        
        if (!$user) {
            \Log::debug('User not found', ['email' => $email]);
            return back()->withErrors(['email' => 'User not found']);
        }
        
        \Log::debug('User found', ['id' => $user->id]);
        
        // Check password
        if (!\Illuminate\Support\Facades\Hash::check($password, $user->password)) {
            \Log::debug('Password mismatch');
            return back()->withErrors(['password' => 'Invalid password']);
        }

        if (!$user->is_active) {
            return back()->withErrors(['email' => 'Your account is inactive']);
        }

        // Login successful
        \Log::debug('User login successful', ['id' => $user->id]);
        session([
            'user_id' => $user->id,
            'user_name' => $user->name,
            'role' => 'user',
        ]);

        return redirect('/user-dashboard');
    }

    return back()->withErrors(['email' => 'Invalid login type']);
});

Route::get('/register', function () {
    return view('register');
})->name('register');

Route::post('/register', function () {
    $validated = request()->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users',
        'password' => 'required|min:6',
        'password_confirm' => 'required|same:password',
    ], [
        'email.unique' => 'This email is already registered',
        'email.email' => 'Please enter a valid email address',
        'password_confirm.same' => 'Passwords do not match',
        'password.min' => 'Password must be at least 6 characters',
    ]);

    // Check if email ends with @user
    if (!str_ends_with($validated['email'], '@user')) {
        return back()->withErrors(['email' => 'Email must end with @user (e.g., john@user)']);
    }

    // Check if email ends with @admin (prevent admin registration)
    if (str_ends_with($validated['email'], '@admin')) {
        return back()->withErrors(['email' => 'Admin emails cannot be registered this way']);
    }

    $user = User::create([
        'name' => $validated['name'],
        'email' => $validated['email'],
        'password' => Hash::make($validated['password']),
        'role' => 'user',
    ]);

    // Auto-login the new user
    session([
        'user_id' => $user->id,
        'user_name' => $user->name,
        'role' => 'user',
    ]);

    return redirect('/user-dashboard')->with('success', 'Welcome! You are now registered and logged in.');
});

// ADMIN ROUTES
Route::middleware('auth.admin')->group(function () {
    Route::get('/homepage', function () {
        return view('homepage');
    })->name('homepage');

    // Facilities CRUD
    Route::get('/facilities', function () {
        $facilities = Facility::all();
        return view('facilities.index', ['facilities' => $facilities]);
    })->name('facilities.index');

    Route::get('/facilities/create', function () {
        return view('facilities.create');
    })->name('facilities.create');

    Route::post('/facilities', function () {
        Facility::create(request()->validate([
            'name' => 'required|string',
            'description' => 'nullable|string',
            'location' => 'required|string',
            'capacity' => 'required|integer',
            'type' => 'required|string',
            'available_hours' => 'required|integer',
            'is_available' => 'nullable|boolean',
        ]));
        return redirect()->route('facilities.index')->with('success', 'Facility created successfully!');
    })->name('facilities.store');

    Route::get('/facilities/{id}/edit', function ($id) {
        $facility = Facility::findOrFail($id);
        return view('facilities.edit', ['facility' => $facility]);
    })->name('facilities.edit');

    Route::put('/facilities/{id}', function ($id) {
        $facility = Facility::findOrFail($id);
        $facility->update(request()->validate([
            'name' => 'required|string',
            'description' => 'nullable|string',
            'location' => 'required|string',
            'capacity' => 'required|integer',
            'type' => 'required|string',
            'available_hours' => 'required|integer',
            'is_available' => 'nullable|boolean',
        ]));
        return redirect()->route('facilities.index')->with('success', 'Facility updated successfully!');
    })->name('facilities.update');

    Route::delete('/facilities/{id}', function ($id) {
        Facility::findOrFail($id)->delete();
        return redirect()->route('facilities.index')->with('success', 'Facility deleted successfully!');
    })->name('facilities.destroy');
});

// USER ROUTES
Route::middleware('auth.user')->group(function () {
    Route::get('/user-dashboard', function () {
        \Log::debug('User dashboard accessed', ['user_id' => session('user_id')]);
        return view('user_dashboard');
    })->name('user.dashboard');
});

// API ROUTES - Get facilities (for users)
Route::get('/api/facilities', function () {
    $facilities = Facility::where('is_available', true)->get();
    return response()->json($facilities);
});

// DEBUG ROUTE
Route::get('/debug-session', function () {
    return view('debug_session');
});

// LOGOUT
Route::get('/logout', function () {
    session()->flush();
    return redirect('/');
})->name('logout');


