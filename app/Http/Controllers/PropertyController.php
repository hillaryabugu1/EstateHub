<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PropertyController extends Controller
{
    // Display all approved properties
    public function index()
    {
        $properties = Property::where('status', 'approved')
            ->latest()
            ->paginate(12);

        return view('properties.index', compact('properties'));
    }

    // Display properties belonging to the logged-in user
    public function myProperties(Request $request)
    {
        $properties = $request->user()
            ->properties()
            ->latest()
            ->paginate(10);

        return view('properties.my-properties', compact('properties'));
    }

    // Show property creation form
    public function create()
    {
        Gate::authorize('create', Property::class);

        return view('properties.create');
    }

    // Save a new property
    public function store(Request $request)
    {
        Gate::authorize('create', Property::class);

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
            'thumbnail' => ['nullable', 'image', 'max:5120'],
            'images' => ['nullable', 'array'],
            'images.*' => ['image', 'max:5120'],
        ]);

        $uploadedFiles = [];

        try {
            $property = DB::transaction(function () use (
                $request,
                $validated,
                &$uploadedFiles
            ) {
                $thumbnailPath = null;

                if ($request->hasFile('thumbnail')) {
                    $thumbnailPath = $request->file('thumbnail')
                        ->store('properties/thumbnails', 'public');

                    $uploadedFiles[] = $thumbnailPath;
                }

                $property = Property::create([
                    'user_id' => $request->user()->getKey(),
                    'title' => $validated['title'],
                    'slug' => Str::slug($validated['title']) . '-' . Str::uuid(),
                    'property_type' => $validated['property_type'],
                    'listing_type' => $validated['listing_type'] ?? null,
                    'price' => $validated['price'],
                    'description' => $validated['description'],
                    'location' => $validated['location'],
                    'city' => $validated['city'] ?? null,
                    'state' => $validated['state'] ?? null,
                    'phone_number' => $validated['phone_number'],
                    'bedrooms' => $validated['bedrooms'] ?? null,
                    'bathrooms' => $validated['bathrooms'] ?? null,
                    'toilets' => $validated['toilets'] ?? null,
                    'land_size' => $validated['land_size'] ?? null,
                    'land_size_unit' => $validated['land_size_unit'] ?? null,
                    'thumbnail' => $thumbnailPath,
                    'status' => 'pending',
                ]);

                if ($request->hasFile('images')) {
                    foreach ($request->file('images') as $image) {
                        $imagePath = $image->store(
                            'properties/images',
                            'public'
                        );

                        $uploadedFiles[] = $imagePath;

                        $property->images()->create([
                            'image_path' => $imagePath,
                            'is_thumbnail' => false,
                        ]);
                    }
                }

                return $property;
            });

            return redirect()
                ->route('properties.my-properties')
                ->with('success', 'Property submitted successfully. Awaiting approval.');

        } catch (\Throwable $e) {
            Storage::disk('public')->delete($uploadedFiles);

            throw $e;
        }
    }

    // Display a single property
    public function show(Property $property)
    {
        // Approved properties remain publicly accessible.
        // Other properties require authorization.
        if ($property->status !== 'approved') {
            Gate::authorize('view', $property);
        }

        return view('properties.show', compact('property'));
    }

    // Show property editing form
    public function edit(Property $property)
    {
        Gate::authorize('update', $property);

        return view('properties.edit', compact('property'));
    }

    // Update an existing property
    public function update(Request $request, Property $property)
    {
        Gate::authorize('update', $property);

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
            'thumbnail' => ['nullable', 'image', 'max:5120'],
            'images' => ['nullable', 'array'],
            'images.*' => ['image', 'max:5120'],
        ]);

        $uploadedFiles = [];
        $oldThumbnail = $property->thumbnail;

        try {
            DB::transaction(function () use (
                $request,
                $validated,
                $property,
                &$uploadedFiles
            ) {
                $data = collect($validated)->except([
                    'thumbnail',
                    'images',
                ])->toArray();

                if ($request->hasFile('thumbnail')) {
                    $thumbnailPath = $request->file('thumbnail')
                        ->store('properties/thumbnails', 'public');

                    $uploadedFiles[] = $thumbnailPath;

                    $data['thumbnail'] = $thumbnailPath;
                }

                // Updated properties must be reviewed again
                $data['status'] = 'pending';

                $property->update($data);

                if ($request->hasFile('images')) {
                    foreach ($request->file('images') as $image) {
                        $imagePath = $image->store(
                            'properties/images',
                            'public'
                        );

                        $uploadedFiles[] = $imagePath;

                        $property->images()->create([
                            'image_path' => $imagePath,
                            'is_thumbnail' => false,
                        ]);
                    }
                }
            });

            if ($request->hasFile('thumbnail') && $oldThumbnail) {
                Storage::disk('public')->delete($oldThumbnail);
            }

            return redirect()
                ->route('properties.my-properties')
                ->with('success', 'Property updated successfully. Awaiting approval.');

        } catch (\Throwable $e) {
            Storage::disk('public')->delete($uploadedFiles);

            throw $e;
        }
    }

    // Delete a property
    public function destroy(Request $request, Property $property)
    {
        Gate::authorize('delete', $property);

        DB::transaction(function () use ($property) {
            $property->delete();
        });

        return redirect()
            ->route('properties.my-properties')
            ->with('success', 'Property deleted successfully.');
    }
}