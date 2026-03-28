<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Property;

class PropertyController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $status = request('status');

        $query = Property::with('agent');

        if (in_array($user->role, ['admin', 'super-admin'])) {
            if ($status) {
                $query->where('status', $status);
            }
        } else {
            $query->where('agent_id', $user->id);
        }

        $properties = $query->latest()->paginate(9)->withQueryString();
        $summary = [
            'all' => in_array($user->role, ['admin', 'super-admin'])
                ? Property::count()
                : Property::where('agent_id', $user->id)->count(),
            'approved' => in_array($user->role, ['admin', 'super-admin'])
                ? Property::where('status', 'approved')->count()
                : Property::where('agent_id', $user->id)->where('status', 'approved')->count(),
            'pending' => in_array($user->role, ['admin', 'super-admin'])
                ? Property::where('status', 'pending')->count()
                : Property::where('agent_id', $user->id)->where('status', 'pending')->count(),
            'rejected' => in_array($user->role, ['admin', 'super-admin'])
                ? Property::where('status', 'rejected')->count()
                : Property::where('agent_id', $user->id)->where('status', 'rejected')->count(),
        ];

        return view('Backend.property.index', compact('properties', 'summary', 'status'));
    }

    public function create()
    {
        return view('Backend.property.add_property');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'category' => 'required',
            'price' => 'required',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->only([
            'name', 'category', 'price', 'type', 'beds', 'baths', 'sqft', 'floor', 'address', 'zip_code', 'city', 'country'
        ]);

        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/property'), $filename);
            $data['photo'] = 'uploads/property/' . $filename;
        }

        $data['agent_id'] = auth()->id();
        $data['status'] = in_array(auth()->user()->role, ['admin', 'super-admin']) ? 'approved' : 'pending';

        Property::create($data);

        return redirect()->route('admin.property.index')->with('success', 'Property created successfully');
    }

    public function edit($id)
    {
        $property = Property::findOrFail($id);

        if (!in_array(auth()->user()->role, ['admin', 'super-admin']) && $property->agent_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }
        return view('Backend.property.edit_property', compact('property'));
    }

    public function update(Request $request, $id)
    {
        $property = Property::findOrFail($id);
        
        if (!in_array(auth()->user()->role, ['admin', 'super-admin']) && $property->agent_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }
        $request->validate([
            'name' => 'required',
            'category' => 'required',
            'price' => 'required',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->only([
            'name', 'category', 'price', 'type', 'beds', 'baths', 'sqft', 'floor', 'address', 'zip_code', 'city', 'country'
        ]);

        if ($request->hasFile('photo')) {
            // Delete old photo
            if ($property->photo && file_exists(public_path($property->photo))) {
                unlink(public_path($property->photo));
            }

            $file = $request->file('photo');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/property'), $filename);
            $data['photo'] = 'uploads/property/' . $filename;
        }

        $property->update($data);

        return redirect()->route('admin.property.index')->with('success', 'Property updated successfully');
    }

    public function approvals()
    {
        $properties = Property::with('agent')
            ->where('status', 'pending')
            ->latest()
            ->paginate(10);

        return view('Backend.property.approvals', compact('properties'));
    }

    public function updateStatus(Request $request, Property $property)
    {
        $request->validate([
            'status' => ['required', 'in:approved,rejected,pending'],
        ]);

        $property->update([
            'status' => $request->status,
        ]);

        return redirect()->route('admin.listings.approvals')->with('success', 'Listing status updated successfully.');
    }

    public function destroy($id)
    {
        $property = Property::findOrFail($id);

        if (!in_array(auth()->user()->role, ['admin', 'super-admin']) && $property->agent_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }
        $property->delete();
        return redirect()->route('admin.property.index')->with('success', 'Property deleted successfully');
    }
}
