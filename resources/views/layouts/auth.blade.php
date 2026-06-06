
@extends('layouts.master')

@section('body')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-50 to-indigo-100 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8 fade-in">
        <!-- Logo -->
        <div class="text-center">
            <div class="mx-auto h-16 w-16 bg-blue-600 rounded-full flex items-center justify-center mb-4">
                <i class="fas fa-home text-white text-2xl"></i>
            </div>
            <h2 class="text-3xl font-bold text-gray-900">{{ $title ?? 'Real Estate App' }}</h2>
            <p class="mt-2 text-sm text-gray-600">Your trusted property marketplace</p>
        </div>

        <!-- Alerts -->
        @if(session('success'))
            <div class="alert-auto-hide bg-green-50 border-l-4 border-green-500 p-4 rounded fade-in">
                <div class="flex">
                    <i class="fas fa-check-circle text-green-500 mt-0.5 mr-3"></i>
                    <p class="text-sm text-green-700">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="alert-auto-hide bg-red-50 border-l-4 border-red-500 p-4 rounded fade-in">
                <div class="flex">
                    <i class="fas fa-exclamation-circle text-red-500 mt-0.5 mr-3"></i>
                    <p class="text-sm text-red-700">{{ session('error') }}</p>
                </div>
            </div>
        @endif

        @if(session('warning'))
            <div class="alert-auto-hide bg-yellow-50 border-l-4 border-yellow-500 p-4 rounded fade-in">
                <div class="flex">
                    <i class="fas fa-exclamation-triangle text-yellow-500 mt-0.5 mr-3"></i>
                    <p class="text-sm text-yellow-700">{{ session('warning') }}</p>
                </div>
            </div>
        @endif

        <!-- Main Content -->
        <div class="bg-white py-8 px-6 shadow-xl rounded-2xl">
            @yield('content')
        </div>

        <!-- Footer -->
        <p class="text-center text-xs text-gray-500">
            &copy; {{ date('Y') }} Real Estate App. All rights reserved.
        </p>
    </div>
</div>
@endsection