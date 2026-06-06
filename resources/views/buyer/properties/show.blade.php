@extends('layouts.buyer')

@section('content')
<div class="max-w-6xl mx-auto">
    <!-- Breadcrumb -->
    <nav class="flex items-center text-sm text-gray-500 mb-4">
        <a href="{{ route('buyer.dashboard') }}" class="hover:text-blue-600">Dashboard</a>
        <i class="fas fa-chevron-right mx-2 text-xs"></i>
        <a href="{{ route('buyer.properties.index') }}" class="hover:text-blue-600">Properties</a>
        <i class="fas fa-chevron-right mx-2 text-xs"></i>
        <span class="text-gray-700">{{ Str::limit($property->title, 30) }}</span>
    </nav>

    <!-- Image Gallery -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-6">
        @if($property->images && is_array($property->images) && count($property->images) > 0)
            <div class="relative">
                <!-- Main Image -->
                <div class="relative h-96 md:h-[500px] overflow-hidden">
                    @php
                        $mainImage = $property->images[0];
                        $mainImageUrl = str_starts_with($mainImage, 'http') ? $mainImage : asset('storage/' . $mainImage);
                    @endphp
                    <img id="main-image" src="{{ $mainImageUrl }}" 
                        class="w-full h-full object-cover" 
                        alt="{{ $property->title }}"
                        onerror="this.parentElement.innerHTML='<div class=\'w-full h-full bg-gray-200 flex items-center justify-center text-gray-400\'><i class=\'fas fa-image text-5xl\'></i></div>';">
                    
                    @if($property->is_featured)
                    <div class="absolute top-4 left-4">
                        <span class="bg-orange-500 text-white text-sm font-medium px-3 py-1.5 rounded-lg shadow-lg">
                            <i class="fas fa-star mr-1"></i> Featured Property
                        </span>
                    </div>
                    @endif
                </div>
                
                <!-- Thumbnail Strip -->
                @if(count($property->images) > 1)
                <div class="flex gap-2 p-3 overflow-x-auto bg-gray-50">
                    @foreach($property->images as $index => $image)
                        @php
                            $thumbUrl = str_starts_with($image, 'http') ? $image : asset('storage/' . $image);
                        @endphp
                        <button onclick="document.getElementById('main-image').src='{{ $thumbUrl }}'" 
                            class="flex-shrink-0 h-20 w-20 rounded-lg overflow-hidden border-2 hover:border-blue-500 transition {{ $index === 0 ? 'border-blue-500' : 'border-transparent' }}">
                            <img src="{{ $thumbUrl }}" class="h-full w-full object-cover" alt="">
                        </button>
                    @endforeach
                </div>
                @endif
            </div>
        @else
            <div class="h-96 bg-gray-200 flex items-center justify-center text-gray-400">
                <i class="fas fa-image text-5xl"></i>
            </div>
        @endif
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Property Header -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $property->title }}</h1>
                        <p class="text-gray-500 flex items-center">
                            <i class="fas fa-map-marker-alt mr-2 text-blue-600"></i>
                            {{ $property->address }}, {{ $property->city }}, {{ $property->state }} {{ $property->zip_code }}
                        </p>
                    </div>
                    <div class="text-right">
                        <p class="text-3xl font-bold text-blue-600">{{ $property->formatted_price }}</p>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium mt-2
                            {{ $property->status === 'available' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                            {{ ucfirst($property->status) }}
                        </span>
                    </div>
                </div>

                <!-- Quick Stats -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-6 pt-6 border-t border-gray-100">
                    @if($property->bedrooms)
                        <div class="text-center p-4 bg-blue-50 rounded-xl">
                            <i class="fas fa-bed text-blue-600 text-2xl mb-2"></i>
                            <p class="text-2xl font-bold text-gray-900">{{ $property->bedrooms }}</p>
                            <p class="text-sm text-gray-500">Bedrooms</p>
                        </div>
                    @endif
                    @if($property->bathrooms)
                        <div class="text-center p-4 bg-blue-50 rounded-xl">
                            <i class="fas fa-bath text-blue-600 text-2xl mb-2"></i>
                            <p class="text-2xl font-bold text-gray-900">{{ $property->bathrooms }}</p>
                            <p class="text-sm text-gray-500">Bathrooms</p>
                        </div>
                    @endif
                    @if($property->square_feet)
                        <div class="text-center p-4 bg-blue-50 rounded-xl">
                            <i class="fas fa-ruler-combined text-blue-600 text-2xl mb-2"></i>
                            <p class="text-2xl font-bold text-gray-900">{{ number_format($property->square_feet) }}</p>
                            <p class="text-sm text-gray-500">Sq Ft</p>
                        </div>
                    @endif
                    @if($property->year_built)
                        <div class="text-center p-4 bg-blue-50 rounded-xl">
                            <i class="fas fa-calendar-alt text-blue-600 text-2xl mb-2"></i>
                            <p class="text-2xl font-bold text-gray-900">{{ $property->year_built }}</p>
                            <p class="text-sm text-gray-500">Year Built</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Description -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Description</h3>
                <div class="prose max-w-none text-gray-700 leading-relaxed">
                    {{ nl2br(e($property->description)) }}
                </div>
            </div>

            <!-- Amenities -->
            @if($property->amenities && is_array($property->amenities) && count($property->amenities) > 0)
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Amenities & Features</h3>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                    @foreach($property->amenities as $amenity)
                        <div class="flex items-center gap-2 p-3 bg-gray-50 rounded-lg">
                            <i class="fas fa-check-circle text-green-500"></i>
                            <span class="text-gray-700">{{ $amenity }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Property Details Table -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Property Details</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="flex justify-between py-3 border-b border-gray-100">
                        <span class="text-gray-500">Property Type</span>
                        <span class="font-medium text-gray-900 capitalize">{{ $property->type }}</span>
                    </div>
                    <div class="flex justify-between py-3 border-b border-gray-100">
                        <span class="text-gray-500">Status</span>
                        <span class="font-medium text-gray-900 capitalize">{{ $property->status }}</span>
                    </div>
                    @if($property->bedrooms)
                    <div class="flex justify-between py-3 border-b border-gray-100">
                        <span class="text-gray-500">Bedrooms</span>
                        <span class="font-medium text-gray-900">{{ $property->bedrooms }}</span>
                    </div>
                    @endif
                    @if($property->bathrooms)
                    <div class="flex justify-between py-3 border-b border-gray-100">
                        <span class="text-gray-500">Bathrooms</span>
                        <span class="font-medium text-gray-900">{{ $property->bathrooms }}</span>
                    </div>
                    @endif
                    @if($property->square_feet)
                    <div class="flex justify-between py-3 border-b border-gray-100">
                        <span class="text-gray-500">Square Feet</span>
                        <span class="font-medium text-gray-900">{{ number_format($property->square_feet) }}</span>
                    </div>
                    @endif
                    @if($property->year_built)
                    <div class="flex justify-between py-3 border-b border-gray-100">
                        <span class="text-gray-500">Year Built</span>
                        <span class="font-medium text-gray-900">{{ $property->year_built }}</span>
                    </div>
                    @endif
                    <div class="flex justify-between py-3 border-b border-gray-100">
                        <span class="text-gray-500">Listed Date</span>
                        <span class="font-medium text-gray-900">{{ $property->created_at->format('F d, Y') }}</span>
                    </div>
                    <div class="flex justify-between py-3 border-b border-gray-100">
                        <span class="text-gray-500">Property ID</span>
                        <span class="font-medium text-gray-900">#{{ $property->id }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Contact Seller Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 sticky top-24">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Contact Seller</h3>
                
                <!-- Seller Info -->
                <div class="flex items-center gap-3 mb-4 pb-4 border-b border-gray-100">
                    <img src="{{ $property->seller->avatar_url }}" 
                        class="h-14 w-14 rounded-full object-cover bg-gray-100" 
                        alt="{{ $property->seller->name }}"
                        onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($property->seller->name) }}&background=3b82f6&color=fff&size=128'">
                    <div>
                        <p class="font-semibold text-gray-900">{{ $property->seller->name }}</p>
                        @if($property->seller->sellerProfile && $property->seller->sellerProfile->company_name)
                            <p class="text-sm text-gray-500">{{ $property->seller->sellerProfile->company_name }}</p>
                        @endif
                        @if($property->seller->sellerProfile && $property->seller->sellerProfile->is_verified)
                            <span class="inline-flex items-center text-xs text-blue-600 mt-0.5">
                                <i class="fas fa-check-circle mr-1"></i> Verified Seller
                            </span>
                        @endif
                    </div>
                </div>

                @if($property->seller->phone)
                <div class="flex items-center gap-3 mb-4 p-3 bg-gray-50 rounded-lg">
                    <i class="fas fa-phone text-blue-600"></i>
                    <div>
                        <p class="text-xs text-gray-500">Phone</p>
                        <p class="font-medium text-gray-900">{{ $property->seller->phone }}</p>
                    </div>
                </div>
                @endif

                @if($property->seller->sellerProfile && $property->seller->sellerProfile->website)
                <div class="flex items-center gap-3 mb-4 p-3 bg-gray-50 rounded-lg">
                    <i class="fas fa-globe text-blue-600"></i>
                    <div>
                        <p class="text-xs text-gray-500">Website</p>
                        <a href="{{ $property->seller->sellerProfile->website }}" target="_blank" class="font-medium text-blue-600 hover:underline">
                            Visit Website <i class="fas fa-external-link-alt text-xs"></i>
                        </a>
                    </div>
                </div>
                @endif

                <!-- Contact Form -->
                <form action="{{ route('buyer.properties.contact', $property) }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Your Message <span class="text-red-500">*</span></label>
                        <textarea name="message" rows="4" required
                            class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                            placeholder="Hi, I'm interested in this property. Is it still available? Can we schedule a viewing?">{{ old('message') }}</textarea>
                        @error('message')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Your Phone (Optional)</label>
                        <input type="tel" name="phone" value="{{ old('phone') }}"
                            class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                            placeholder="+1 (555) 000-0000">
                    </div>

                    <button type="submit" 
                        class="w-full flex justify-center items-center py-3 px-4 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition shadow-lg">
                        <i class="fas fa-paper-plane mr-2"></i>
                        Send Message to Seller
                    </button>
                </form>

                <!-- Quick Actions -->
                <div class="flex gap-3 mt-4">
                    <form action="{{ route('buyer.properties.save', $property) }}" method="POST" class="flex-1">
                        @csrf
                        <button type="submit" class="w-full flex justify-center items-center py-2.5 px-4 border border-gray-300 rounded-lg text-gray-700 font-medium hover:bg-gray-50 transition">
                            <i class="far fa-heart mr-2"></i> Save
                        </button>
                    </form>
                    <button onclick="navigator.share ? navigator.share({title: '{{ $property->title }}', url: window.location.href}) : alert('Copy this URL: ' + window.location.href)" 
                        class="flex-1 flex justify-center items-center py-2.5 px-4 border border-gray-300 rounded-lg text-gray-700 font-medium hover:bg-gray-50 transition">
                        <i class="fas fa-share-alt mr-2"></i> Share
                    </button>
                </div>
            </div>

            <!-- Safety Tips -->
            <div class="bg-yellow-50 rounded-xl border border-yellow-200 p-4">
                <h4 class="text-sm font-semibold text-yellow-800 mb-2">
                    <i class="fas fa-shield-alt mr-1"></i> Safety Tips
                </h4>
                <ul class="text-xs text-yellow-700 space-y-1">
                    <li>• Meet in a public place first</li>
                    <li>• Don't pay anything before viewing</li>
                    <li>• Verify property ownership documents</li>
                    <li>• Use our messaging system for records</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Similar Properties -->
    @if($similarProperties->count() > 0)
    <div class="mt-12">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-bold text-gray-900">Similar Properties</h2>
            <a href="{{ route('buyer.properties.index') }}?type={{ $property->type }}" class="text-sm font-medium text-blue-600 hover:text-blue-800">
                View All <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($similarProperties as $similar)
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition group">
                <div class="relative h-48 overflow-hidden">
                    @php
                        $similarImage = $similar->primary_image;
                    @endphp
                    @if($similarImage)
                        <img src="{{ $similarImage }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300" alt="{{ $similar->title }}"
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
                        <span class="bg-blue-600 text-white text-xs font-medium px-2 py-1 rounded">
                            {{ ucfirst($similar->type) }}
                        </span>
                    </div>
                </div>
                <div class="p-4">
                    <h3 class="font-semibold text-gray-900 mb-1">{{ Str::limit($similar->title, 35) }}</h3>
                    <p class="text-sm text-gray-500 mb-2">{{ $similar->city }}, {{ $similar->state }}</p>
                    <div class="flex justify-between items-center">
                        <span class="text-lg font-bold text-blue-600">{{ $similar->formatted_price }}</span>
                        <a href="{{ route('buyer.properties.show', $similar) }}" class="text-sm text-blue-600 hover:text-blue-800">View</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection