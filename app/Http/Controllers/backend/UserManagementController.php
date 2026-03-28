<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserManagementController extends Controller
{
    public function index(Request $request)
    {
        $role = $request->query('role');

        $users = User::query()
            ->when($role, fn ($query) => $query->where('role', $role))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $summary = [
            'all' => User::count(),
            'staff' => User::whereIn('role', ['super-admin', 'admin'])->count(),
            'agents' => User::where('role', 'agent')->count(),
            'customers' => User::where('role', 'user')->count(),
        ];

        return view('Backend.user.index', compact('users', 'summary', 'role'));
    }
}
