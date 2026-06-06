<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class PropertyController extends Controller
{
    public function index()
    {
        $properties = Property::where('seller_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('seller.properties.index', [
            'title' => 'My Properties',
            'properties' => $properties,
        ]);
    }

    public function create()
    {
        return view('seller.properties.create', [
            'title' => 'Add New Property',
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:5000',
            'type' => 'required|in:house,apartment,condo,land,commercial',
            'price' => 'required|numeric|min:0',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'zip_code' => 'required|string|max:20',
            'bedrooms' => 'nullable|integer|min:0',
            'bathrooms' => 'nullable|integer|min:0',
            'square_feet' => 'nullable|numeric|min:0',
            'year_built' => 'nullable|integer|min:1800|max:' . date('Y'),
            'amenities' => 'nullable|array',
            'amenities.*' => 'string|max:50',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_featured' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $imagePaths = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('properties/' . auth()->id(), 'public');
                $imagePaths[] = $path;
            }
        }

        $property = Property::create([
            'seller_id' => auth()->id(),
            'title' => $request->title,
            'description' => $request->description,
            'type' => $request->type,
            'status' => 'available',
            'price' => $request->price,
            'address' => $request->address,
            'city' => $request->city,
            'state' => $request->state,
            'zip_code' => $request->zip_code,
            'bedrooms' => $request->bedrooms,
            'bathrooms' => $request->bathrooms,
            'square_feet' => $request->square_feet,
            'year_built' => $request->year_built,
            'amenities' => $request->amenities,
            'images' => $imagePaths,
            'is_featured' => $request->boolean('is_featured'),
        ]);

        return redirect()->route('seller.properties.show', $property)
            ->with('success', 'Property created successfully!');
    }

    public function show(Property $property)
    {
        $this->authorizeProperty($property);

        $property->load('seller.sellerProfile');

        return view('seller.properties.show', [
            'title' => $property->title,
            'property' => $property,
        ]);
    }

    public function edit(Property $property)
    {
        $this->authorizeProperty($property);

        return view('seller.properties.edit', [
            'title' => 'Edit: ' . $property->title,
            'property' => $property,
        ]);
    }

    public function update(Request $request, Property $property)
    {
        $this->authorizeProperty($property);

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:5000',
            'type' => 'required|in:house,apartment,condo,land,commercial',
            'price' => 'required|numeric|min:0',
            'status' => 'required|in:available,sold,pending,rented',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'zip_code' => 'required|string|max:20',
            'bedrooms' => 'nullable|integer|min:0',
            'bathrooms' => 'nullable|integer|min:0',
            'square_feet' => 'nullable|numeric|min:0',
            'year_built' => 'nullable|integer|min:1800|max:' . date('Y'),
            'amenities' => 'nullable|array',
            'amenities.*' => 'string|max:50',
            'is_featured' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $property->update([
            'title' => $request->title,
            'description' => $request->description,
            'type' => $request->type,
            'status' => $request->status,
            'price' => $request->price,
            'address' => $request->address,
            'city' => $request->city,
            'state' => $request->state,
            'zip_code' => $request->zip_code,
            'bedrooms' => $request->bedrooms,
            'bathrooms' => $request->bathrooms,
            'square_feet' => $request->square_feet,
            'year_built' => $request->year_built,
            'amenities' => $request->amenities,
            'is_featured' => $request->boolean('is_featured'),
        ]);

        return redirect()->route('seller.properties.show', $property)
            ->with('success', 'Property updated successfully!');
    }

    public function destroy(Property $property)
    {
        $this->authorizeProperty($property);

        if ($property->images) {
            foreach ($property->images as $image) {
                Storage::disk('public')->delete($image);
            }
        }

        $property->delete();

        return redirect()->route('seller.properties.index')
            ->with('success', 'Property deleted successfully!');
    }

    public function toggleFeatured(Property $property)
    {
        $this->authorizeProperty($property);

        $property->update([
            'is_featured' => !$property->is_featured,
        ]);

        $status = $property->is_featured ? 'featured' : 'unfeatured';

        return redirect()->back()
            ->with('success', "Property {$status} successfully!");
    }

    public function addImages(Request $request, Property $property)
    {
        $this->authorizeProperty($property);

        $validator = Validator::make($request->all(), [
            'images' => 'required|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator);
        }

        $imagePaths = $property->images ?? [];

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('properties/' . auth()->id(), 'public');
                $imagePaths[] = $path;
            }
        }

        $property->update(['images' => $imagePaths]);

        return redirect()->back()
            ->with('success', 'Images added successfully!');
    }

    public function removeImage(Property $property, $index)
    {
        $this->authorizeProperty($property);

        $images = $property->images ?? [];

        if (isset($images[$index])) {
            Storage::disk('public')->delete($images[$index]);
            unset($images[$index]);
            $property->update(['images' => array_values($images)]);
        }

        return redirect()->back()
            ->with('success', 'Image removed successfully!');
    }

    private function authorizeProperty(Property $property)
    {
        if ($property->seller_id !== auth()->id()) {
            abort(403, 'You do not have permission to access this property.');
        }
    }
}