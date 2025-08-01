<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    public function index()
    {
        return view('admin.dashboard'); // Pastikan view ini ada di resources/views/admin/dashboard.blade.php
    }
}
