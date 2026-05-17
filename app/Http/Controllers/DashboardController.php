<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    // Admin dashboard
    public function index()
    {
        return view('admin.dashboard');
    }

    // User dashboard
    public function userIndex()
    {
        return view('user.dashboard');
    }
}