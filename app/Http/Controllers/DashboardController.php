<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Show dashboard
     */
    public function index()
    {
        $totalDepartments = Department::where('is_active', true)->count();
        $totalEmployees = Employee::where('is_active', true)->count();
        $totalUsers = User::where('is_active', true)->count();
        
        $recentEmployees = Employee::where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('dashboard.index', compact(
            'totalDepartments',
            'totalEmployees',
            'totalUsers',
            'recentEmployees'
        ));
    }
}
