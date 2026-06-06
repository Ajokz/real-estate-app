
@extends('layouts.buyer')

@section('content')
<!-- Welcome Section -->
<div class="bg-gradient-to-r from-blue-600 to-blue-700 rounded-2xl p-8 mb-8 text-white">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="text-3xl font-bold">Welcome back, {{ auth()->user()->name }}!</h1>
            <p class="text-blue-100 mt-2">Find your dream property today</p>
        </div>
        <a href="{{ route('buyer.properties.index') }}" 
            class="inline-flex items-center px-6 py-3 bg-white text-blue-600 font-medium rounded-xl hover:bg-blue-50 transition shadow-lg">
            <i class="fas fa-search mr-2"></i>
            Browse Properties
        </a>
    </div>
</div>

<!-- Quick Stats -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-medium">Saved Properties</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $savedCount }}</p>
            </div>
            <div class="h-12 w-12 bg-red-50 rounded-xl flex items-center justify-center">
                <i class="fas fa-heart text-red-500 text-lg"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-medium">Recommended</p>
                <p class="text-2xl font-bold text-blue-600 mt-1">{{ $recommendedProperties->count() }}</p>
            </div>
            <div class="h-12 w-12 bg-blue-50 rounded-xl flex items-center justify-center">
                <i class="fas fa-thumbs-up text-blue-600 text-lg"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-medium">Featured Today</p>
                <p class="text-2xl font-bold text-orange-600 mt-1">{{ $featuredProperties->count() }}</p>
            </div>
            <div class="h-12 w-12 bg-orange-50 rounded-xl flex items-center justify-center">
                <i class="fas fa-star text-orange-600 text-lg"></i>
            </div>
        </div>
    </div>
</div>

<!-- Recommended Properties -->
<div class="mb-8">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-bold text-gray-900">Recommended For You</h2>
        <a href="{{ route('buyer.properties.index') }}" class="text-sm font-medium text-blue-600 hover:text-blue-800">
            View All <i class="fas fa-arrow-right ml-1"></i>
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($recommendedProperties as $property)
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
            <p class="text-gray-500">No recommendations yet. Update your preferences or browse all properties.</p>
            <a href="{{ route('buyer.properties.index') }}" class="inline-block mt-4 text-blue-600 font-medium">Browse All Properties</a>
        </div>
        @endforelse
    </div>
</div>

<!-- Featured Properties -->
@if($featuredProperties->count() > 0)
<div>
    <h2 class="text-xl font-bold text-gray-900 mb-6">Featured Properties</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($featuredProperties as $property)
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition">
            <div class="relative h-40 overflow-hidden">
                @php
                    $primaryImage = $property->primary_image;
                @endphp
                @if($primaryImage)
                    <img src="{{ $primaryImage }}" class="w-full h-full object-cover" alt="{{ $property->title }}"
                        onerror="this.style.display='none'; this.parentElement.querySelector('.fallback').style.display='flex';">
                    <div class="fallback hidden w-full h-full bg-gray-200 items-center justify-center text-gray-400 absolute inset-0">
                        <i class="fas fa-image text-2xl"></i>
                    </div>
                @else
                    <div class="w-full h-full bg-gray-200 flex items-center justify-center text-gray-400">
                        <i class="fas fa-image text-2xl"></i>
                    </div>
                @endif
            </div>
            <div class="p-4">
                <h3 class="font-semibold text-gray-900 text-sm mb-1">{{ Str::limit($property->title, 35) }}</h3>
                <p class="text-lg font-bold text-blue-600">{{ $property->formatted_price }}</p>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif
@endsection