<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    public function index()
    {
        // Get all users except admins
        $users = User::where('role', '!=', 'admin')
            ->latest()
            ->paginate(10);

        return view('admin.users.index', compact('users'));
    }
    public function show(User $user)
    {
        return view('admin.users.show', compact('user'));
    }
    public function destroy(User $user)
    {
        $user->delete();

        if (auth()->id() == $user->id) {
            return back()->with('error', 'You cannot delete yourself');
        }

        return redirect()
            ->route('admin.users')
            ->with('success', 'User deleted successfully');
    }
}
