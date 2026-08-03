<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Models\Property;
use App\Models\User;

class ReportController extends Controller
{
    public function index()
    {
        $summary = [
            'users' => User::count(),
            'agents' => User::where('role', 'agent')->count(),
            'customers' => User::where('role', 'user')->count(),
            'properties' => Property::count(),
            'approved_properties' => Property::where('status', 'approved')->count(),
            'pending_properties' => Property::where('status', 'pending')->count(),
            'rejected_properties' => Property::where('status', 'rejected')->count(),
            'inquiries' => class_exists(Inquiry::class) ? Inquiry::count() : 0,
        ];

        $propertiesByCity = Property::selectRaw('location, COUNT(*) as total')
            ->whereNotNull('location')
            ->where('location', '!=', '')
            ->groupBy('location')
            ->orderByDesc('total')
            ->take(5)
            ->get();

        $topAgents = User::where('role', 'agent')
            ->withCount('properties')
            ->orderByDesc('properties_count')
            ->take(5)
            ->get();

        return view('Backend.report.index', compact('summary', 'propertiesByCity', 'topAgents'));
    }
}
