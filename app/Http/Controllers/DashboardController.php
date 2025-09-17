<?php

namespace App\Http\Controllers;

use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        // Send values as separate variables
        return view('pages.admin.dashboard', [
            'totalUsers'   => User::count(),
            // 'adminCount'   => User::role('admin')->count(),
            'teacherCount' => User::role('teacher')->count(),
            'studentCount' => User::role('student')->count(),
            
            
        ]);
    }
}