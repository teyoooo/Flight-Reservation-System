<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;


class AuthManager extends Controller
{
    public function login()
    {
        return view('login');
    }

    public function registration()
    {
        return view('registration');
    }

    public function loginPost(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            if ($user->role === 'admin') {
                return redirect()->route('admin.index'); // Redirect to admin dashboard
            }
            return redirect()->intended(route('user.userpanel')); // Redirect to default route for non-admin users
        }

       
        //        return redirect()->route('user.userpanel'); // Redirect to admin dashboard
  


        return redirect()->route('login')->with("error", "Login failed. Please check your credentials.");
    }

    public function registrationPost(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed', // 'confirmed' rule ensures password_confirmation matches password
        ]);
    
        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ];
    
        $user = User::create($data);
    
        if (!$user) {
            return redirect()->route('registration')->with("error", "Registration failed. Please try again.");
        }
        else
        return Redirect::route('login')->with('success', 'Registration successful! Please log in.');


    }

    public function storeuser(Request $request)
    {
        // Validate the request data
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            // Add validation rules for other fields as needed
        ]);
    
        // Create a new user
        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = bcrypt($request->password); // Remember to hash the password
        // Set other fields as needed
        $user->save();
    
        // Redirect back to the admin user view with a success message
        return redirect()->route('admin.userview')->with('success', 'User created successfully');
    }
    
    
    public function userView()
    {
        $users = User::all(); // Retrieve all users from the database
        return view('admin.userview', compact('users'));
    }

    public function logout()
    {
        Session::flush();
        Auth::logout();
        return redirect()->route('login');
    }
    
}
