<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $buyerProfile = $user->buyerProfile;

        // Get recommended properties based on buyer preferences
        $recommendedQuery = Property::available();

        if ($buyerProfile) {
            if ($buyerProfile->preferred_location) {
                $recommendedQuery->where(function ($q) use ($buyerProfile) {
                    $q->where('city', 'like', '%' . $buyerProfile->preferred_location . '%')
                      ->orWhere('state', 'like', '%' . $buyerProfile->preferred_location . '%');
                });
            }

            if ($buyerProfile->budget_max) {
                $recommendedQuery->where('price', '<=', $buyerProfile->budget_max);
            }

            if ($buyerProfile->property_type) {
                $recommendedQuery->where('type', $buyerProfile->property_type);
            }

            if ($buyerProfile->bedrooms_min) {
                $recommendedQuery->where('bedrooms', '>=', $buyerProfile->bedrooms_min);
            }
        }

        $recommendedProperties = $recommendedQuery
            ->latest()
            ->take(6)
            ->get();

        // Get recently viewed (implement with session or database)
        $recentlyViewed = [];

        // Get saved properties count
        $savedCount = 0; // Implement favorites system

        // Get featured properties
        $featuredProperties = Property::available()
            ->featured()
            ->latest()
            ->take(3)
            ->get();

        return view('buyer.dashboard', [
            'title' => 'Buyer Dashboard',
            'recommendedProperties' => $recommendedProperties,
            'featuredProperties' => $featuredProperties,
            'recentlyViewed' => $recentlyViewed,
            'savedCount' => $savedCount,
            'buyerProfile' => $buyerProfile,
        ]);
    }
}