    
@extends('layouts.buyer')

@section('content')
<!-- Search & Filters -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-8">
    <form action="{{ route('buyer.properties.index') }}" method="GET" class="space-y-4">
        <div class="flex flex-col md:flex-row gap-4">
            <div class="flex-1">
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-search text-gray-400"></i>
                    </div>
                    <input type="text" name="location" value="{{ $filters['location'] ?? '' }}"
                        class="block w-full pl-10 pr-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                        placeholder="Search by city, state, or address...">
                </div>
            </div>
            <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition">
                Search
            </button>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
            <select name="type" class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                <option value="">All Types</option>
                <option value="house" {{ ($filters['type'] ?? '') == 'house' ? 'selected' : '' }}>House</option>
                <option value="apartment" {{ ($filters['type'] ?? '') == 'apartment' ? 'selected' : '' }}>Apartment</option>
                <option value="condo" {{ ($filters['type'] ?? '') == 'condo' ? 'selected' : '' }}>Condo</option>
                <option value="land" {{ ($filters['type'] ?? '') == 'land' ? 'selected' : '' }}>Land</option>
                <option value="commercial" {{ ($filters['type'] ?? '') == 'commercial' ? 'selected' : '' }}>Commercial</option>
            </select>

            <input type="number" name="min_price" value="{{ $filters['min_price'] ?? '' }}" placeholder="Min Price"
                class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">

            <input type="number" name="max_price" value="{{ $filters['max_price'] ?? '' }}" placeholder="Max Price"
                class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">

            <select name="bedrooms" class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                <option value="">Any Beds</option>
                @for($i = 1; $i <= 5; $i++)
                    <option value="{{ $i }}" {{ ($filters['bedrooms'] ?? '') == $i ? 'selected' : '' }}>{{ $i }}+</option>
                @endfor
            </select>

            <select name="bathrooms" class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                <option value="">Any Baths</option>
                @for($i = 1; $i <= 4; $i++)
                    <option value="{{ $i }}" {{ ($filters['bathrooms'] ?? '') == $i ? 'selected' : '' }}>{{ $i }}+</option>
                @endfor
            </select>

            <select name="sort" class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                <option value="latest" {{ ($filters['sort'] ?? '') == 'latest' ? 'selected' : '' }}>Newest</option>
                <option value="price_low" {{ ($filters['sort'] ?? '') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                <option value="price_high" {{ ($filters['sort'] ?? '') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                <option value="oldest" {{ ($filters['sort'] ?? '') == 'oldest' ? 'selected' : '' }}>Oldest</option>
            </select>
        </div>
    </form>
</div>

<!-- Results -->
<div class="mb-4 flex justify-between items-center">
    <p class="text-sm text-gray-600">{{ $properties->total() }} properties found</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($properties as $property)
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition group">
        <div class="relative h-48 overflow-hidden">
            @php
                $primaryImage = $property->primary_image;
            @endphp
            @if($primaryImage)
                <img src="{{ $primaryImage }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300" alt="{{ $property->title }}"
                    onerror="this.style.display='none'; this.parentElement.querySelector('.fallback').style.display='flex';">
                <div class="fallback hidden w-full h-full bg-gray-200 items-center justify-center text-gray-400 absolute inset-0">
                    <i class="fas fa-image text-3xl"></i>
                </div>
            @else
                <div class="w-full h-full bg-gray-200 flex items-center justify-center text-gray-400">
                    <i class="fas fa-image text-3xl"></i>
                </div>
            @endif
            <div class="absolute top-3 right-3">
                <span class="bg-blue-600 text-white text-xs font-medium px-2.5 py-1 rounded-lg">
                    {{ ucfirst($property->type) }}
                </span>
            </div>
            @if($property->is_featured)
            <div class="absolute top-3 left-3">
                <span class="bg-orange-500 text-white text-xs font-medium px-2.5 py-1 rounded-lg">
                    <i class="fas fa-star mr-1"></i>Featured
                </span>
            </div>
            @endif
        </div>
        <div class="p-5">
            <h3 class="font-semibold text-gray-900 mb-1">{{ Str::limit($property->title, 40) }}</h3>
            <p class="text-sm text-gray-500 mb-3"><i class="fas fa-map-marker-alt mr-1"></i> {{ $property->city }}, {{ $property->state }}</p>
            <div class="flex items-center justify-between">
                <span class="text-xl font-bold text-blue-600">{{ $property->formatted_price }}</span>
                <a href="{{ route('buyer.properties.show', $property) }}" class="text-sm font-medium text-blue-600 hover:text-blue-800">
                    View Details <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
            <div class="mt-3 flex gap-4 text-sm text-gray-500 border-t border-gray-100 pt-3">
                @if($property->bedrooms)
                    <span><i class="fas fa-bed mr-1"></i> {{ $property->bedrooms }}</span>
                @endif
                @if($property->bathrooms)
                    <span><i class="fas fa-bath mr-1"></i> {{ $property->bathrooms }}</span>
                @endif
                @if($property->square_feet)
                    <span><i class="fas fa-ruler-combined mr-1"></i> {{ number_format($property->square_feet) }} sqft</span>
                @endif
            </div>
        </div>
    </div>
    @empty
    <div class="col-span-3 text-center py-12 bg-white rounded-xl border border-gray-100">
        <i class="fas fa-search text-4xl text-gray-300 mb-4"></i>
        <p class="text-gray-500">No properties found matching your criteria.</p>
        <a href="{{ route('buyer.properties.index') }}" class="inline-block mt-4 text-blue-600 font-medium">Clear Filters</a>
    </div>
    @endforelse
</div>

<!-- Pagination -->
<div class="mt-8">
    {{ $properties->links() }}
</div>
@endsection