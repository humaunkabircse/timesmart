<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class DashboardController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:view dashboard', only: ['index']),
        ];
    }
    public function index()
    {
        $totalUsers = User::count();
        $totalAdmins = User::where('role', 'admin')->count();
        $totalStudents = User::where('role', 'student')->count();
        $activeUsers = User::where('status', 'active')->count();
        $inactiveUsers = User::where('status', 'inactive')->count();

        // Recent users (last 10)
        $recentUsers = User::latest()->take(10)->get();

        // Monthly user registrations (last 6 months)
        $monthlyRegistrations = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $count = User::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();
            $monthlyRegistrations[] = [
                'month' => $date->format('M Y'),
                'count' => $count
            ];
        }

        // User status distribution for pie chart
        $statusDistribution = [
            'active' => User::where('status', 'active')->count(),
            'inactive' => User::where('status', 'inactive')->count()
        ];

        // Role distribution for pie chart
        $roleDistribution = [
            'admin' => $totalAdmins,
            'student' => $totalStudents
        ];

        // Weekly user growth (last 7 days)
        $weeklyGrowth = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $count = User::whereDate('created_at', $date->toDateString())->count();
            $weeklyGrowth[] = [
                'day' => $date->format('D'),
                'count' => $count
            ];
        }

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalAdmins',
            'totalStudents',
            'activeUsers',
            'inactiveUsers',
            'recentUsers',
            'monthlyRegistrations',
            'statusDistribution',
            'roleDistribution',
            'weeklyGrowth'
        ));
    }
}
