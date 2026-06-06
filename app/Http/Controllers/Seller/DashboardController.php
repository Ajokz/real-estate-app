<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $sellerProfile = $user->sellerProfile;

        $stats = [
            'total_properties' => Property::where('seller_id', $user->id)->count(),
            'active_listings' => Property::where('seller_id', $user->id)->available()->count(),
            'sold_properties' => Property::where('seller_id', $user->id)->where('status', 'sold')->count(),
            'pending_properties' => Property::where('seller_id', $user->id)->where('status', 'pending')->count(),
            'featured_properties' => Property::where('seller_id', $user->id)->featured()->count(),
            'total_views' => 0, // Implement if you add view tracking
        ];

        $recentProperties = Property::where('seller_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        $recentInquiries = []; // Implement inquiry system

        return view('seller.dashboard', [
            'title' => 'Seller Dashboard',
            'stats' => $stats,
            'recentProperties' => $recentProperties,
            'recentInquiries' => $recentInquiries,
            'sellerProfile' => $sellerProfile,
        ]);
    }
}