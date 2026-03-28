<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Models\Property;
use App\Models\Favorite;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class PropertyController extends Controller
{
    public function index(Request $request)
    {
        $query = Property::with('agent')->where('status', 'approved');

        if ($request->filled('location')) {
            $query->where(function($q) use ($request) {
                $q->where('city', 'like', '%' . $request->location . '%')
                  ->orWhere('address', 'like', '%' . $request->location . '%')
                  ->orWhere('name', 'like', '%' . $request->location . '%');
            });
        }

        if ($request->filled('property_type')) {
            $query->where('type', 'like', '%' . $request->property_type . '%');
        }

        if ($request->filled('beds')) {
            $query->where('beds', '>=', $request->beds);
        }

        if ($request->filled('sqft')) {
            $query->whereRaw('CAST(REPLACE(sqft, ",", "") AS UNSIGNED) >= ?', [$request->sqft]);
        }

        if ($request->filled('min_price')) {
             $query->whereRaw('CAST(REPLACE(REPLACE(price, "$", ""), ",", "") AS UNSIGNED) >= ?', [$request->min_price]);
        }
        
        if ($request->filled('max_price')) {
             $query->whereRaw('CAST(REPLACE(REPLACE(price, "$", ""), ",", "") AS UNSIGNED) <= ?', [$request->max_price]);
        }

        if ($request->filled('price')) {
            // Price from home page might be like 200-500
            $prices = explode('-', $request->price);
            if(count($prices) == 2) {
                $min = $prices[0];
                $max = $prices[1];
                $query->whereRaw('CAST(REPLACE(REPLACE(price, "$", ""), ",", "") AS UNSIGNED) >= ?', [$min]);
                $query->whereRaw('CAST(REPLACE(REPLACE(price, "$", ""), ",", "") AS UNSIGNED) <= ?', [$max]);
            }
        }

        $properties = $query->paginate(6)->withQueryString();

        return view('Frontend.properties.index', compact('properties'));
    }

    public function detail(Property $property)
    {
        abort_unless($property->status === 'approved', 404);

        $isFavorited = auth()->check() && auth()->user()->role === 'user'
            ? Favorite::where('user_id', auth()->id())->where('property_id', $property->id)->exists()
            : false;

        $similarProperties = Property::with('agent')
            ->where('status', 'approved')
            ->where('id', '!=', $property->id)
            ->where(function ($query) use ($property) {
                $query->where('city', $property->city)
                    ->orWhere('category', $property->category);
            })
            ->take(3)
            ->get();

        return view('Frontend.properties.project_detail', compact('property', 'isFavorited', 'similarProperties'));
    }

    public function submitInquiry(Request $request, Property $property)
    {
        abort_unless($property->status === 'approved', 404);
        abort_unless($property->agent_id, 404);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:255'],
            'message' => ['required', 'string'],
        ]);

        $inquiry = Inquiry::create([
            'property_id' => $property->id,
            'agent_id' => $property->agent_id,
            'customer_name' => $data['name'],
            'customer_email' => $data['email'],
            'customer_phone' => $data['phone'] ?? null,
            'message' => $data['message'],
            'status' => 'pending',
        ]);

        $agent = $property->agent;

        try {
            if ($agent && $agent->email) {
                Mail::raw(
                    "New inquiry for {$property->name} from {$inquiry->customer_name} ({$inquiry->customer_email}).",
                    function ($message) use ($agent, $property) {
                        $message->to($agent->email)
                            ->subject("New property inquiry: {$property->name}");
                    }
                );
            } else {
                Log::info('Inquiry created without agent email notification target.', [
                    'inquiry_id' => $inquiry->id,
                    'property_id' => $property->id,
                    'agent_id' => $property->agent_id,
                ]);
            }

            $inquiry->update([
                'notified_at' => now(),
            ]);
        } catch (\Throwable $exception) {
            Log::warning('Agent notification fallback triggered for inquiry.', [
                'inquiry_id' => $inquiry->id,
                'agent_id' => $property->agent_id,
                'error' => $exception->getMessage(),
            ]);

            $inquiry->update([
                'notified_at' => now(),
            ]);
        }

        return back()->with('success', 'Your inquiry has been sent to the listing agent.');
    }
}
