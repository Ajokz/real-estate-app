
@extends('layouts.seller')

@section('content')
<!-- Stats Grid -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-medium">Total Properties</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $stats['total_properties'] }}</p>
            </div>
            <div class="h-12 w-12 bg-blue-50 rounded-xl flex items-center justify-center">
                <i class="fas fa-building text-blue-600 text-lg"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-medium">Active Listings</p>
                <p class="text-2xl font-bold text-green-600 mt-1">{{ $stats['active_listings'] }}</p>
            </div>
            <div class="h-12 w-12 bg-green-50 rounded-xl flex items-center justify-center">
                <i class="fas fa-check-circle text-green-600 text-lg"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-medium">Sold</p>
                <p class="text-2xl font-bold text-purple-600 mt-1">{{ $stats['sold_properties'] }}</p>
            </div>
            <div class="h-12 w-12 bg-purple-50 rounded-xl flex items-center justify-center">
                <i class="fas fa-handshake text-purple-600 text-lg"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-medium">Pending</p>
                <p class="text-2xl font-bold text-yellow-600 mt-1">{{ $stats['pending_properties'] }}</p>
            </div>
            <div class="h-12 w-12 bg-yellow-50 rounded-xl flex items-center justify-center">
                <i class="fas fa-clock text-yellow-600 text-lg"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-medium">Featured</p>
                <p class="text-2xl font-bold text-orange-600 mt-1">{{ $stats['featured_properties'] }}</p>
            </div>
            <div class="h-12 w-12 bg-orange-50 rounded-xl flex items-center justify-center">
                <i class="fas fa-star text-orange-600 text-lg"></i>
            </div>
        </div>
    </div>
</div>

<!-- Recent Properties -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100">
    <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
        <h3 class="text-lg font-semibold text-gray-900">Recent Properties</h3>
        <a href="{{ route('seller.properties.create') }}" 
            class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition">
            <i class="fas fa-plus mr-2"></i>
            Add Property
        </a>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Property</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Price</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Type</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Date</th>
                    <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($recentProperties as $property)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4">
                        <div class="flex items-center">
                            <div class="h-12 w-12 rounded-lg bg-gray-200 flex-shrink-0 overflow-hidden flex items-center justify-center">
                                @if($property->primary_image)
                                    <img src="{{ $property->primary_image }}" class="h-full w-full object-cover" alt="" 
                                        onerror="this.style.display='none'; this.parentElement.querySelector('.fallback').style.display='flex';">
                                    <div class="fallback hidden h-full w-full items-center justify-center text-gray-400">
                                        <i class="fas fa-image"></i>
                                    </div>
                                @else
                                    <div class="h-full w-full flex items-center justify-center text-gray-400">
                                        <i class="fas fa-image"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-gray-900">{{ Str::limit($property->title, 30) }}</p>
                                <p class="text-xs text-gray-500">{{ $property->city }}, {{ $property->state }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $property->formatted_price }}</td>
                    <td class="px-6 py-4">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                            {{ $property->status === 'available' ? 'bg-green-100 text-green-800' : 
                               ($property->status === 'sold' ? 'bg-red-100 text-red-800' : 
                               ($property->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800')) }}">
                            {{ ucfirst($property->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ ucfirst($property->type) }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $property->created_at->format('M d, Y') }}</td>
                    <td class="px-6 py-4 text-right text-sm font-medium">
                        <a href="{{ route('seller.properties.edit', $property) }}" class="text-blue-600 hover:text-blue-900 mr-3">Edit</a>
                        <a href="{{ route('seller.properties.show', $property) }}" class="text-gray-600 hover:text-gray-900">View</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                        <div class="flex flex-col items-center">
                            <i class="fas fa-home text-4xl text-gray-300 mb-3"></i>
                            <p>No properties yet. <a href="{{ route('seller.properties.create') }}" class="text-blue-600 font-medium">Add your first property</a></p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($recentProperties->count() > 0)
    <div class="px-6 py-4 border-t border-gray-100 text-center">
        <a href="{{ route('seller.properties.index') }}" class="text-sm font-medium text-blue-600 hover:text-blue-800">
            View All Properties <i class="fas fa-arrow-right ml-1"></i>
        </a>
    </div>
    @endif
</div>
@endsection