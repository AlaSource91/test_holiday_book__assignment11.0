<?php

use App\Http\Controllers\ProfileController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Test route to verify seeded users
Route::get('/test-users', function () {
    $users = User::all();
    $admins = User::where('role', 'admin')->get();
    $regularUsers = User::where('role', 'user')->get();
    
    return response()->json([
        'total_users' => $users->count(),
        'admins_count' => $admins->count(),
        'users_count' => $regularUsers->count(),
        'all_users' => $users->map(function($user) {
            return [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ];
        }),
    ]);
});

Route::get('/home', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Redirect old dashboard URL to home
Route::get('/dashboard', function () {
    return redirect()->route('dashboard');
})->middleware(['auth', 'verified']);

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin Routes - Protected by role middleware
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');
    
    // Add more admin routes here
    // Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
});

// User Routes - Protected by role middleware
Route::middleware(['auth', 'role:user,admin'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', function () {
        return view('user.dashboard');
    })->name('dashboard');
    
    // Add more user routes here
});

// Blog Routes - Public can view, authenticated users can create
use App\Http\Controllers\BlogPostController;

Route::get('/blog', [BlogPostController::class, 'index'])->name('blog.index');

Route::middleware(['auth'])->group(function () {
    Route::get('/blog/create', [BlogPostController::class, 'create'])->name('blog.create');
    Route::post('/blog', [BlogPostController::class, 'store'])->name('blog.store');
    Route::get('/blog/{post}/edit', [BlogPostController::class, 'edit'])->name('blog.edit');
    Route::put('/blog/{post}', [BlogPostController::class, 'update'])->name('blog.update');
    Route::delete('/blog/{post}', [BlogPostController::class, 'destroy'])->name('blog.destroy');
    Route::get('/my-posts', [BlogPostController::class, 'myPosts'])->name('blog.my-posts');
    Route::patch('/blog/{post}/status', [BlogPostController::class, 'updateStatus'])->name('blog.update-status');
});

Route::get('/blog/{post}', [BlogPostController::class, 'show'])->name('blog.show');

require __DIR__.'/auth.php';
