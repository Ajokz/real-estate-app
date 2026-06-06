
@extends('layouts.seller')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <div class="flex items-center">
            <a href="{{ route('seller.properties.index') }}" class="text-gray-500 hover:text-gray-700 mr-4">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div>
                <h2 class="text-xl font-semibold text-gray-900">{{ $property->title }}</h2>
                <p class="text-sm text-gray-500">{{ $property->address }}, {{ $property->city }}, {{ $property->state }}</p>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('seller.properties.edit', $property) }}" 
                class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition">
                <i class="fas fa-edit mr-2"></i> Edit
            </a>
            <form action="{{ route('seller.properties.destroy', $property) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this property?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700 transition">
                    <i class="fas fa-trash mr-2"></i> Delete
                </button>
            </form>
        </div>
    </div>

    <!-- Images Gallery -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-6">
        @if($property->images && is_array($property->images) && count($property->images) > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-2 p-2">
                @foreach($property->images as $index => $image)
                    @php
                        $imageUrl = str_starts_with($image, 'http') ? $image : asset('storage/' . $image);
                    @endphp
                    <div class="relative group {{ $index === 0 ? 'md:col-span-2 md:row-span-2' : '' }}">
                        <img src="{{ $imageUrl }}" 
                            class="w-full h-48 {{ $index === 0 ? 'md:h-96' : '' }} object-cover rounded-lg" 
                            alt="{{ $property->title }}"
                            onerror="this.style.display='none'; this.parentElement.querySelector('.img-fallback').style.display='flex';">
                        <div class="img-fallback hidden w-full h-48 {{ $index === 0 ? 'md:h-96' : '' }} bg-gray-200 items-center justify-center text-gray-400 rounded-lg">
                            <i class="fas fa-image text-3xl"></i>
                        </div>
                        <form action="{{ route('seller.properties.images.remove', [$property, $index]) }}" method="POST" class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 transition">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-600 text-white p-1.5 rounded-lg hover:bg-red-700" onclick="return confirm('Remove this image?')">
                                <i class="fas fa-trash text-xs"></i>
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
            
            <div class="px-4 pb-4">
                <form action="{{ route('seller.properties.images.add', $property) }}" method="POST" enctype="multipart/form-data" class="flex items-center gap-3">
                    @csrf
                    <input type="file" name="images[]" multiple accept="image/*" required
                        class="block text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition">
                    <button type="submit" class="px-4 py-2 bg-gray-100 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-200 transition">
                        <i class="fas fa-plus mr-1"></i> Add Images
                    </button>
                </form>
            </div>
        @else
            <div class="p-8 text-center">
                <i class="fas fa-image text-4xl text-gray-300 mb-3"></i>
                <p class="text-gray-500 mb-4">No images uploaded yet</p>
                <form action="{{ route('seller.properties.images.add', $property) }}" method="POST" enctype="multipart/form-data" class="flex justify-center items-center gap-3">
                    @csrf
                    <input type="file" name="images[]" multiple accept="image/*" required
                        class="block text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition">
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition">
                        Upload Images
                    </button>
                </form>
            </div>
        @endif
    </div>

    <!-- Property Details -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">Details</h3>
                    <div class="flex items-center gap-2">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                            {{ $property->status === 'available' ? 'bg-green-100 text-green-800' : 
                               ($property->status === 'sold' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                            {{ ucfirst($property->status) }}
                        </span>
                        @if($property->is_featured)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-100 text-orange-800">
                                <i class="fas fa-star mr-1"></i> Featured
                            </span>
                        @endif
                    </div>
                </div>
                
                <p class="text-gray-700 leading-relaxed">{{ $property->description }}</p>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-6 pt-6 border-t border-gray-100">
                    @if($property->bedrooms)
                        <div class="text-center">
                            <i class="fas fa-bed text-blue-600 text-xl mb-1"></i>
                            <p class="text-lg font-semibold text-gray-900">{{ $property->bedrooms }}</p>
                            <p class="text-xs text-gray-500">Bedrooms</p>
                        </div>
                    @endif
                    @if($property->bathrooms)
                        <div class="text-center">
                            <i class="fas fa-bath text-blue-600 text-xl mb-1"></i>
                            <p class="text-lg font-semibold text-gray-900">{{ $property->bathrooms }}</p>
                            <p class="text-xs text-gray-500">Bathrooms</p>
                        </div>
                    @endif
                    @if($property->square_feet)
                        <div class="text-center">
                            <i class="fas fa-ruler-combined text-blue-600 text-xl mb-1"></i>
                            <p class="text-lg font-semibold text-gray-900">{{ number_format($property->square_feet) }}</p>
                            <p class="text-xs text-gray-500">Sq Ft</p>
                        </div>
                    @endif
                    @if($property->year_built)
                        <div class="text-center">
                            <i class="fas fa-calendar text-blue-600 text-xl mb-1"></i>
                            <p class="text-lg font-semibold text-gray-900">{{ $property->year_built }}</p>
                            <p class="text-xs text-gray-500">Year Built</p>
                        </div>
                    @endif
                </div>
            </div>

            @if($property->amenities && is_array($property->amenities) && count($property->amenities) > 0)
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Amenities</h3>
                <div class="flex flex-wrap gap-2">
                    @foreach($property->amenities as $amenity)
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-50 text-blue-700">
                            <i class="fas fa-check mr-1"></i> {{ $amenity }}
                        </span>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        <div class="space-y-6">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <p class="text-sm text-gray-500 mb-1">Price</p>
                <p class="text-3xl font-bold text-blue-600">{{ $property->formatted_price }}</p>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-md font-semibold text-gray-900 mb-3">Quick Actions</h3>
                <div class="space-y-2">
                    <form action="{{ route('seller.properties.toggle-featured', $property) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full flex items-center justify-center px-4 py-2 {{ $property->is_featured ? 'bg-orange-100 text-orange-700' : 'bg-gray-100 text-gray-700' }} rounded-lg hover:bg-opacity-80 transition">
                            <i class="fas fa-star mr-2"></i>
                            {{ $property->is_featured ? 'Remove from Featured' : 'Mark as Featured' }}
                        </button>
                    </form>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <p class="text-xs text-gray-500 mb-1">Listed on</p>
                <p class="text-sm font-medium text-gray-900">{{ $property->created_at->format('F d, Y') }}</p>
                <p class="text-xs text-gray-500 mt-2 mb-1">Last updated</p>
                <p class="text-sm font-medium text-gray-900">{{ $property->updated_at->format('F d, Y') }}</p>
            </div>
        </div>
    </div>
</div>
@endsection