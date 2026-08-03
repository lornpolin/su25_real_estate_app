<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Property;
use App\Models\PropertyImage;
use App\Models\User;

class PropertyController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $status = request('status');

        $query = Property::with('agent');

        if (!in_array($user->role, ['admin', 'super-admin'])) {
            $query->where('agent_id', $user->id);
        }

        if ($status) {
            $query->where('status', $status);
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
        $agents = User::where('role', 'agent')->get();
        return view('Backend.property.add_property', compact('agents'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'type' => 'required|string',
            'bedrooms' => 'nullable|integer|min:0',
            'bathrooms' => 'nullable|integer|min:0',
            'area' => 'nullable|string',
            'location' => 'nullable|string',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'video_link' => 'nullable|url|max:255',
            'images' => 'nullable|array|max:5',
            'images.*' => 'nullable|image|mimes:jpeg,jpg,png|max:5120',
        ]);

        $data = $request->only([
            'title', 'description', 'price', 'type', 'bedrooms', 'bathrooms',
            'area', 'location', 'latitude', 'longitude', 'video_link'
        ]);

        $data['agent_id'] = auth()->id();
        $data['status'] = in_array(auth()->user()->role, ['admin', 'super-admin']) ? 'approved' : 'pending';

        $property = Property::create($data);

        // Handle multiple image uploads
        if ($request->hasFile('images')) {
            $sortOrder = 0;
            foreach ($request->file('images') as $file) {
                if ($file && $file->isValid()) {
                    $filename = time() . '_' . $sortOrder . '_' . $file->getClientOriginalName();
                    $file->move(public_path('uploads/property'), $filename);
                    $imagePath = 'uploads/property/' . $filename;

                    PropertyImage::create([
                        'property_id' => $property->id,
                        'image_path' => $imagePath,
                        'sort_order' => $sortOrder,
                    ]);

                    if ($sortOrder === 0) {
                        $property->update(['photo' => $imagePath]);
                    }
                    $sortOrder++;
                }
            }
        }

        return redirect()->route('admin.property.index')->with('success', 'Property created successfully.');
    }

    public function edit($id)
    {
        $property = Property::with('images')->findOrFail($id);
        $agents = User::where('role', 'agent')->get();

        if (!in_array(auth()->user()->role, ['admin', 'super-admin']) && $property->agent_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }
        return view('Backend.property.edit_property', compact('property', 'agents'));
    }

    public function update(Request $request, $id)
    {
        $property = Property::with('images')->findOrFail($id);

        if (!in_array(auth()->user()->role, ['admin', 'super-admin']) && $property->agent_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'type' => 'required|string',
            'bedrooms' => 'nullable|integer|min:0',
            'bathrooms' => 'nullable|integer|min:0',
            'area' => 'nullable|string',
            'location' => 'nullable|string',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'video_link' => 'nullable|url|max:255',
            'images' => 'nullable|array|max:5',
            'images.*' => 'nullable|image|mimes:jpeg,jpg,png|max:5120',
        ]);

        $data = $request->only([
            'title', 'description', 'price', 'type', 'bedrooms', 'bathrooms',
            'area', 'location', 'latitude', 'longitude', 'video_link'
        ]);

        $property->update($data);

        // Handle new image uploads (append)
        if ($request->hasFile('images')) {
            $maxSort = $property->images->max('sort_order') ?? -1;
            $sortOrder = $maxSort + 1;

            foreach ($request->file('images') as $file) {
                if ($file && $file->isValid()) {
                    $filename = time() . '_' . $sortOrder . '_' . $file->getClientOriginalName();
                    $file->move(public_path('uploads/property'), $filename);
                    $imagePath = 'uploads/property/' . $filename;

                    PropertyImage::create([
                        'property_id' => $property->id,
                        'image_path' => $imagePath,
                        'sort_order' => $sortOrder,
                    ]);
                    $sortOrder++;
                }
            }
        }

        // Refresh and update cover photo
        $property->load('images');
        $firstImage = $property->images->first();
        if ($firstImage) {
            $property->update(['photo' => $firstImage->image_path]);
        }

        return redirect()->route('admin.property.index')->with('success', 'Property updated successfully.');
    }

    /**
     * Delete a single property image (AJAX).
     */
    public function deleteImage($id)
    {
        $image = PropertyImage::findOrFail($id);
        $property = $image->property;

        if (!in_array(auth()->user()->role, ['admin', 'super-admin']) && $property->agent_id !== auth()->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $this->removeFile($image->image_path);

        $image->delete();

        $firstImage = $property->images()->orderBy('sort_order')->first();
        $property->update(['photo' => $firstImage ? $firstImage->image_path : null]);

        return response()->json(['success' => true, 'message' => 'Image deleted successfully']);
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

        $property->update(['status' => $request->status]);

        return redirect()->route('admin.listings.approvals')->with('success', 'Listing status updated successfully.');
    }

    public function destroy($id)
    {
        $property = Property::with('images')->findOrFail($id);

        if (!in_array(auth()->user()->role, ['admin', 'super-admin']) && $property->agent_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        foreach ($property->images as $image) {
            $this->removeFile($image->image_path);
        }

        if ($property->photo) {
            $this->removeFile($property->photo);
        }

        $property->delete();
        return redirect()->route('admin.property.index')->with('success', 'Property deleted successfully');
    }

    private function removeFile($path)
    {
        if (!$path) return;
        
        // Check and remove from public path
        $publicPath = public_path($path);
        if (\Illuminate\Support\Facades\File::exists($publicPath)) {
            \Illuminate\Support\Facades\File::delete($publicPath);
        }
        
        // Check and remove from storage path if applicable
        $storagePath = storage_path('app/public/' . str_replace('storage/', '', $path));
        if (\Illuminate\Support\Facades\File::exists($storagePath)) {
            \Illuminate\Support\Facades\File::delete($storagePath);
        }
    }
}
