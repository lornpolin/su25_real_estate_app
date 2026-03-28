<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Property;

class FHomeController extends Controller
{
    public function index()
    {
        $baseQuery = Property::with('agent')->where('status', 'approved');

        $featuredProperties = Property::with('agent')
            ->latest()
            ->take(5)
            ->get();

        $rentProperties = (clone $baseQuery)
            ->where('type', 'Rent')
            ->latest()
            ->take(6)
            ->get();

        $buyProperties = (clone $baseQuery)
            ->where('type', 'Sale')
            ->latest()
            ->take(6)
            ->get();

        $sellProperties = (clone $baseQuery)
            ->where('type', 'Other')
            ->latest()
            ->take(6)
            ->get();

        return view('Frontend.home.index', compact('featuredProperties', 'rentProperties', 'buyProperties', 'sellProperties'));
    }
}
