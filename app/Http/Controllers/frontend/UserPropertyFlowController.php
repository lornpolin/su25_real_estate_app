<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Favorite;
use App\Models\Inquiry;
use App\Models\Order;
use App\Models\Property;
use Illuminate\Http\Request;

class UserPropertyFlowController extends Controller
{
    public function toggleFavorite(Property $property)
    {
        abort_unless(auth()->check() && auth()->user()->role === 'user', 403);

        $favorite = Favorite::where('user_id', auth()->id())
            ->where('property_id', $property->id)
            ->first();

        if ($favorite) {
            $favorite->delete();

            return back()->with('success', 'Property removed from favorites.');
        }

        Favorite::create([
            'user_id' => auth()->id(),
            'property_id' => $property->id,
        ]);

        return back()->with('success', 'Property saved to favorites.');
    }

    public function scheduleViewing(Request $request, Property $property)
    {
        abort_unless(auth()->check() && auth()->user()->role === 'user', 403);
        abort_unless($property->agent_id, 404);

        $data = $request->validate([
            'desired_viewing_at' => ['required', 'date'],
            'message' => ['required', 'string'],
        ]);

        Inquiry::create([
            'property_id' => $property->id,
            'agent_id' => $property->agent_id,
            'customer_name' => auth()->user()->name,
            'customer_email' => auth()->user()->email,
            'customer_phone' => auth()->user()->phone,
            'message' => $data['message'],
            'type' => 'viewing',
            'desired_viewing_at' => $data['desired_viewing_at'],
            'status' => 'pending',
            'notified_at' => now(),
        ]);

        return back()->with('success', 'Viewing request submitted successfully.');
    }

    public function submitOrder(Request $request, Property $property)
    {
        abort_unless(auth()->check() && auth()->user()->role === 'user', 403);

        $data = $request->validate([
            'type' => ['required', 'in:purchase,rent'],
            'notes' => ['nullable', 'string'],
        ]);

        Order::create([
            'user_id' => auth()->id(),
            'property_id' => $property->id,
            'agent_id' => $property->agent_id,
            'type' => $data['type'],
            'amount' => $property->price,
            'status' => 'pending',
            'notes' => $data['notes'] ?? null,
        ]);

        return back()->with('success', ucfirst($data['type']) . ' request submitted successfully.');
    }

    public function favorites()
    {
        abort_unless(auth()->check() && auth()->user()->role === 'user', 403);

        $favorites = Favorite::with('property.agent')
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(9);

        return view('Frontend.properties.favorites', compact('favorites'));
    }
}
