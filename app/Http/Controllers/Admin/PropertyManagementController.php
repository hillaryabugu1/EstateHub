<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PropertyManagementController extends Controller
{
    // Display all properties
    public function index()
    {
        $properties = Property::with('user')
            ->latest()
            ->paginate(10);

        $pendingCount = Property::where('status', 'pending')->count();

        $approvedCount = Property::where('status', 'approved')->count();

        $rejectedCount = Property::where('status', 'rejected')->count();

        return view('admin.properties.index', compact(
            'properties',
            'pendingCount',
            'approvedCount',
            'rejectedCount'
        ));
    }

    // Display pending properties
    public function pending()
    {
        $properties = Property::with('user')
            ->where('status', 'pending')
            ->latest()
            ->paginate(10);

        return view('admin.properties.pending', compact('properties'));
    }

    // Display approved properties
    public function approved()
    {
        $properties = Property::with('user')
            ->where('status', 'approved')
            ->latest()
            ->paginate(10);

        return view('admin.properties.approved', compact('properties'));
    }

    // Display rejected properties
    public function rejected()
    {
        $properties = Property::with('user')
            ->where('status', 'rejected')
            ->latest()
            ->paginate(10);

        return view('admin.properties.rejected', compact('properties'));
    }

    // Approve a property
    public function approve(Property $property)
    {
        $property->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'rejection_reason' => null,
        ]);

        return back()->with('success', 'Property approved successfully.');
    }

    // Reject a property
    public function reject(Request $request, Property $property)
    {
        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:2000'],
        ]);

        $property->update([
            'status' => 'rejected',
            'approved_by' => null,
            'approved_at' => null,
            'rejection_reason' => $validated['rejection_reason'],
        ]);

        return back()->with('success', 'Property rejected successfully.');
    }

    // Show property edit form
    public function edit(Property $property)
    {
        return view('admin.properties.edit', compact('property'));
    }

    // Update property details
    public function update(Request $request, Property $property)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'property_type' => ['required', 'string', 'max:100'],
            'listing_type' => ['nullable', 'string', 'max:100'],
            'price' => ['required', 'numeric', 'min:0'],
            'description' => ['required', 'string'],
            'location' => ['required', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'phone_number' => ['required', 'string', 'max:20'],
            'bedrooms' => ['nullable', 'integer', 'min:0'],
            'bathrooms' => ['nullable', 'integer', 'min:0'],
            'toilets' => ['nullable', 'integer', 'min:0'],
            'land_size' => ['nullable', 'integer', 'min:0'],
            'land_size_unit' => ['nullable', 'string', 'max:50'],
        ]);

        $property->update($validated);

        return redirect()
            ->route('admin.properties.index')
            ->with('success', 'Property updated successfully.');
    }

    // Delete property and its images
    public function destroy(Property $property)
    {
        $files = $property->images()
            ->pluck('image_path')
            ->toArray();

        if ($property->thumbnail) {
            $files[] = $property->thumbnail;
        }

        DB::transaction(function () use ($property) {
            $property->delete();
        });

        Storage::disk('public')->delete($files);

        return redirect()
            ->route('admin.properties.index')
            ->with('success', 'Property deleted successfully.');
    }
}