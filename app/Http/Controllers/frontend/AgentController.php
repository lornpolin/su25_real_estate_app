<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Models\Property;
use App\Models\User;
use Illuminate\Http\Request;

class AgentController extends Controller
{
    public function index()
    {
        $agents = User::query()
            ->where('role', 'agent')
            ->where('status', 'active')
            ->withCount([
                'properties' => fn ($query) => $query->where('status', 'approved'),
            ])
            ->latest()
            ->paginate(8);

        return view('Frontend.agents.index', compact('agents'));
    }

    public function show(User $agent)
    {
        abort_unless($agent->role === 'agent' && $agent->status === 'active', 404);

        $agent->loadCount([
            'properties' => fn ($query) => $query->where('status', 'approved'),
        ]);

        $properties = $agent->properties()
            ->where('status', 'approved')
            ->latest()
            ->take(6)
            ->get();

        $recentInquiries = $agent->inquiries()
            ->latest()
            ->take(3)
            ->get();

        return view('Frontend.agents.agent_detail', compact('agent', 'properties', 'recentInquiries'));
    }

    public function contact(Request $request, User $agent)
    {
        abort_unless($agent->role === 'agent' && $agent->status === 'active', 404);

        $propertyIds = Property::where('agent_id', $agent->id)
            ->where('status', 'approved')
            ->pluck('id');

        $data = $request->validate([
            'property_id' => ['required', 'integer'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'message' => ['required', 'string'],
        ]);

        abort_unless($propertyIds->contains($data['property_id']), 422);

        Inquiry::create([
            'property_id' => $data['property_id'],
            'agent_id' => $agent->id,
            'customer_name' => $data['name'],
            'customer_email' => $data['email'],
            'customer_phone' => $data['phone'] ?? null,
            'message' => $data['message'],
            'type' => 'contact',
            'status' => 'pending',
            'notified_at' => now(),
        ]);

        return back()->with('success', 'Your message has been sent to the agent.');
    }
}
