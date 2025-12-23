<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function index()
    {
        $usersCount = User::count();
        $adminsCount = User::where('role', 'admin')->count();
        $regularUsersCount = User::where('role', 'user')->count();

        return view('admin.dashboard', compact('usersCount', 'adminsCount', 'regularUsersCount'));
    }

    /**
     * Display a listing of all users.
     */
    public function users()
    {
        $users = User::latest()->paginate(10);
        
        return view('admin.users.index', compact('users'));
    }
}
