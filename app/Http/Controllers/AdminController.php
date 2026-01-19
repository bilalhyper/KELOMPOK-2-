<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.dashboard');
    }

    public function units()
    {
        return view('admin.units');
    }

    public function trips()
    {
        return view('admin.trips');
    }

    public function orders()
    {
        return view('admin.orders');
    }

    public function reports()
    {
        return view('admin.reports');
    }
}
