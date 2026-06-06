
@extends('layouts.buyer')

@section('content')
<div class="max-w-6xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Saved Properties</h1>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 text-center">
        <i class="fas fa-heart text-4xl text-gray-300 mb-4"></i>
        <p class="text-gray-500 mb-4">Saved properties feature coming soon!</p>
        <a href="{{ route('buyer.properties.index') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition">
            <i class="fas fa-search mr-2"></i> Browse Properties
        </a>
    </div>
</div>
@endsection