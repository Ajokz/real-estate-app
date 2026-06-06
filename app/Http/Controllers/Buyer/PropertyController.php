<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    public function index(Request $request)
    {
        $query = Property::available();

        // Apply filters
        if ($request->filled('location')) {
            $location = $request->location;
            $query->where(function ($q) use ($location) {
                $q->where('city', 'like', '%' . $location . '%')
                  ->orWhere('state', 'like', '%' . $location . '%')
                  ->orWhere('address', 'like', '%' . $location . '%')
                  ->orWhere('zip_code', 'like', '%' . $location . '%');
            });
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        if ($request->filled('bedrooms')) {
            $query->where('bedrooms', '>=', $request->bedrooms);
        }

        if ($request->filled('bathrooms')) {
            $query->where('bathrooms', '>=', $request->bathrooms);
        }

        // Sorting
        $sort = $request->get('sort', 'latest');
        switch ($sort) {
            case 'price_low':
                $query->orderBy('price', 'asc');
                break;
            case 'price_high':
                $query->orderBy('price', 'desc');
                break;
            case 'oldest':
                $query->oldest();
                break;
            default:
                $query->latest();
                break;
        }

        $properties = $query->paginate(12)->withQueryString();

        return view('buyer.properties.index', [
            'title' => 'Browse Properties',
            'properties' => $properties,
            'filters' => $request->only(['location', 'type', 'min_price', 'max_price', 'bedrooms', 'bathrooms', 'sort']),
        ]);
    }

    public function show(Property $property)
    {
        // Only show available properties unless it's the seller's own
        if ($property->status !== 'available' && $property->seller_id !== auth()->id()) {
            abort(404);
        }

        $property->load('seller.sellerProfile');

        // Get similar properties
        $similarProperties = Property::available()
            ->where('id', '!=', $property->id)
            ->where('type', $property->type)
            ->where('city', $property->city)
            ->latest()
            ->take(4)
            ->get();

        // Check if saved (implement with session or pivot table)
        $isSaved = false;

        return view('buyer.properties.show', [
            'title' => $property->title,
            'property' => $property,
            'similarProperties' => $similarProperties,
            'isSaved' => $isSaved,
        ]);
    }

    public function saved()
    {
        // Implement saved properties retrieval
        $savedProperties = collect();

        return view('buyer.properties.saved', [
            'title' => 'Saved Properties',
            'savedProperties' => $savedProperties,
        ]);
    }

    public function saveProperty(Property $property)
    {
        // Implement save logic (session or database)
        return redirect()->back()
            ->with('success', 'Property saved to your favorites!');
    }

    public function unsaveProperty(Property $property)
    {
        // Implement unsave logic
        return redirect()->back()
            ->with('success', 'Property removed from favorites.');
    }

    public function contactSeller(Request $request, Property $property)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
            'phone' => 'nullable|string|max:20',
        ]);

        // Implement contact logic (email notification, message storage, etc.)

        return redirect()->back()
            ->with('success', 'Message sent to seller successfully!');
    }
}