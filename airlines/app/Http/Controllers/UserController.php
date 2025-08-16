<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{

    public function editUser($id)
    {
        $user = User::findOrFail($id);
        return view('admin.edituser', compact('user'));
    }

    public function index()
    {
        // Retrieve all users except those with the role "admin"
        $users = User::where('role', '!=', 'admin')->get();

        // Pass users data to the view
        return view('user.index', compact('users'));
    }
    
    public function update(Request $request, $id)
    {
        // Validate the request data
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $id,
            // Add validation rules for other fields as needed
        ]);

        // Find the user by ID
        $user = User::findOrFail($id);

        // Update the user's details
        $user->name = $request->name;
        $user->email = $request->email;
        // Update other fields as needed

        // Save the updated user
        $user->save();

        // Redirect back to the user view with a success message
        return redirect()->route('admin.userview')->with('success', 'User updated successfully');
    }
}
