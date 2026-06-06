
@extends('layouts.master')

@section('body')
<div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100">
    <!-- Navbar -->
    <nav class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center gap-2">
                    <div class="h-8 w-8 bg-blue-600 rounded-lg flex items-center justify-center">
                        <i class="fas fa-home text-white text-sm"></i>
                    </div>
                    <span class="font-bold text-xl text-gray-900">Real Estate</span>
                </div>
                <div class="flex items-center gap-4">
                    <a href="{{ route('login') }}" class="text-gray-600 hover:text-gray-900 font-medium">Sign In</a>
                    <a href="{{ route('register', 'buyer') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 font-medium">Get Started</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="text-center">
            <h1 class="text-5xl font-bold text-gray-900 mb-6">Find Your Perfect Home</h1>
            <p class="text-xl text-gray-600 mb-10 max-w-2xl mx-auto">Connect with trusted sellers and discover your dream property. Whether you're buying or selling, we've got you covered.</p>
            
            <div class="flex justify-center gap-4">
                <a href="{{ route('register', 'buyer') }}" 
                    class="inline-flex items-center px-8 py-4 bg-blue-600 text-white text-lg font-medium rounded-xl hover:bg-blue-700 transition shadow-lg">
                    <i class="fas fa-search mr-2"></i>
                    I'm a Buyer
                </a>
                <a href="{{ route('register', 'seller') }}" 
                    class="inline-flex items-center px-8 py-4 bg-white text-blue-600 text-lg font-medium rounded-xl hover:bg-gray-50 transition shadow-lg border border-blue-200">
                    <i class="fas fa-store mr-2"></i>
                    I'm a Seller
                </a>
            </div>
        </div>

        <!-- Features -->
        <div class="mt-20 grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white rounded-xl p-8 shadow-sm text-center">
                <div class="h-14 w-14 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-search text-blue-600 text-xl"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Easy Search</h3>
                <p class="text-gray-600">Find properties that match your preferences with our advanced search filters.</p>
            </div>

            <div class="bg-white rounded-xl p-8 shadow-sm text-center">
                <div class="h-14 w-14 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-shield-alt text-green-600 text-xl"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Verified Sellers</h3>
                <p class="text-gray-600">All sellers are verified to ensure safe and trustworthy transactions.</p>
            </div>

            <div class="bg-white rounded-xl p-8 shadow-sm text-center">
                <div class="h-14 w-14 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-heart text-purple-600 text-xl"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Save Favorites</h3>
                <p class="text-gray-600">Save your favorite properties and compare them side by side.</p>
            </div>
        </div>
    </div>
</div>
@endsection