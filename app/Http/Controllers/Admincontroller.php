<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AdminController extends Controller
{
    // ✅ Show all users
    public function manageUsers()
    {
        $users = User::all();
        return view('items.admin', compact('users'));
    }

    // ✅ Change Role
    public function changeRole(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $user->role = $request->role;
        $user->save();

        return back()->with('success', 'User role updated!');
    }

    // ✅ Change Status (Active/Inactive)
    public function changeStatus(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $user->status = $request->status;
        $user->save();

        return back()->with('success', 'User status updated!');
    }
}
