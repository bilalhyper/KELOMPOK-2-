<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // Simple logic for demonstration or actual auth logic
        // For now, let's just redirect to admin dashboard
        return redirect('/admin/dashboard');
    }
}
