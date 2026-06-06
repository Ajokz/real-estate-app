
@extends('layouts.seller')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-xl font-semibold text-gray-900">My Properties</h2>
    <a href="{{ route('seller.properties.create') }}" 
        class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition">
        <i class="fas fa-plus mr-2"></i> Add Property
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Property</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Price</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Featured</th>
                    <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($properties as $property)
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
                                <p class="text-sm font-medium text-gray-900">{{ Str::limit($property->title, 35) }}</p>
                                <p class="text-xs text-gray-500">{{ $property->city }}, {{ $property->state }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $property->formatted_price }}</td>
                    <td class="px-6 py-4">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                            {{ $property->status === 'available' ? 'bg-green-100 text-green-800' : 
                               ($property->status === 'sold' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                            {{ ucfirst($property->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <form action="{{ route('seller.properties.toggle-featured', $property) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-lg {{ $property->is_featured ? 'text-yellow-500' : 'text-gray-300 hover:text-yellow-500' }} transition">
                                <i class="fas fa-star"></i>
                            </button>
                        </form>
                    </td>
                    <td class="px-6 py-4 text-right text-sm font-medium">
                        <a href="{{ route('seller.properties.edit', $property) }}" class="text-blue-600 hover:text-blue-900 mr-3">Edit</a>
                        <a href="{{ route('seller.properties.show', $property) }}" class="text-gray-600 hover:text-gray-900">View</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-gray-500">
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
    
    @if($properties->hasPages())
    <div class="px-6 py-4 border-t border-gray-100">
        {{ $properties->links() }}
    </div>
    @endif
</div>
@endsection