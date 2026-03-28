<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->role === 'agent') {
            $stats = [
                'properties' => Property::where('agent_id', $user->id)->count(),
                'pending_properties' => Property::where('agent_id', $user->id)->where('status', 'pending')->count(),
                'approved_properties' => Property::where('agent_id', $user->id)->where('status', 'approved')->count(),
            ];

            return view('Backend.dashboard.index', compact('stats'));
        }

        $stats = [
            'users' => User::count(),
            'agents' => User::where('role', 'agent')->count(),
            'customers' => User::where('role', 'user')->count(),
            'properties' => Property::count(),
            'pending_properties' => Property::where('status', 'pending')->count(),
            'approved_properties' => Property::where('status', 'approved')->count(),
            'rejected_properties' => Property::where('status', 'rejected')->count(),
        ];

        $recentUsers = User::latest()->take(6)->get();
        $pendingListings = Property::with('agent')->where('status', 'pending')->latest()->take(6)->get();
        $recentProperties = Property::with('agent')->latest()->take(6)->get();

        return view('Backend.dashboard.index', compact('stats', 'recentUsers', 'pendingListings', 'recentProperties'));
    }
}
