<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $userCount = $this->getUserCount();
        return view('admin.footer', compact('userCount'));
    }

    private function getUserCount()
    {
        return User::where('role', 'user')->count();
    }

    public function showAddFlightForm()
    {
        return view('admin.addflight');
    }
}
?>