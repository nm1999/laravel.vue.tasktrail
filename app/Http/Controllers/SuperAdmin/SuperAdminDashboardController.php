<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Workspace;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class SuperAdminDashboardController extends Controller
{
    public function index()
    {
        return Inertia::render('SuperAdmin/Dashboard', [
            'user' => Auth::user(),
            'stats' => [
                'total_accounts' => Workspace::count(),
                'active_accounts' => Workspace::where('is_active', true)->count(),
                'total_users' => User::count(),
            ],
            'recent_accounts' => Workspace::with('owner')
                ->latest()
                ->take(8)
                ->get(),
        ]);
    }

    public function logout()
    {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect('/');
    }
}
