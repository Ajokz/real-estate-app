
@extends('layouts.master')

@section('body')
<div class="min-h-screen bg-gray-50">
    <!-- Navbar -->
    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <!-- Logo -->
                <div class="flex items-center">
                    <a href="{{ route('buyer.dashboard') }}" class="flex items-center gap-2">
                        <div class="h-8 w-8 bg-blue-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-home text-white text-sm"></i>
                        </div>
                        <span class="font-bold text-xl text-gray-900">Real Estate</span>
                    </a>
                </div>

                <!-- Navigation -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('buyer.dashboard') }}" 
                       class="text-gray-600 hover:text-blue-600 font-medium {{ request()->routeIs('buyer.dashboard') ? 'text-blue-600' : '' }}">
                        Dashboard
                    </a>
                    <a href="{{ route('buyer.properties.index') }}" 
                       class="text-gray-600 hover:text-blue-600 font-medium {{ request()->routeIs('buyer.properties.*') ? 'text-blue-600' : '' }}">
                        Browse
                    </a>
                    <a href="{{ route('buyer.properties.saved') }}" 
                       class="text-gray-600 hover:text-blue-600 font-medium {{ request()->routeIs('buyer.properties.saved') ? 'text-blue-600' : '' }}">
                        Saved
                    </a>
                    <a href="{{ route('buyer.messages.index') }}" 
    class="text-gray-600 hover:text-blue-600 font-medium {{ request()->routeIs('buyer.messages*') ? 'text-blue-600' : '' }} relative">
    Messages
    @php
        $msgCount = \App\Models\Message::where('receiver_id', auth()->id())
            ->where('is_read', false)
            ->count();
    @endphp
    @if($msgCount > 0)
        <span class="absolute -top-2 -right-3 bg-red-500 text-white text-xs font-bold px-1.5 py-0.5 rounded-full min-w-[18px] text-center">{{ $msgCount }}</span>
    @endif
</a>
                </div>

                <!-- User Menu -->
                <div class="flex items-center gap-4">
                    <a href="{{ route('profile.show') }}" class="flex items-center gap-2 hover:bg-gray-50 px-3 py-2 rounded-lg transition">
                        <img src="{{ auth()->user()->avatar_url }}" class="h-8 w-8 rounded-full object-cover" alt="Avatar">
                        <span class="text-sm font-medium text-gray-700 hidden sm:block">{{ auth()->user()->name }}</span>
                    </a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="text-gray-500 hover:text-red-600 transition">
                            <i class="fas fa-sign-out-alt text-lg"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Alerts -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6">
        @if(session('success'))
            <div class="alert-auto-hide bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-4 fade-in flex items-center gap-2">
                <i class="fas fa-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert-auto-hide bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-4 fade-in flex items-center gap-2">
                <i class="fas fa-exclamation-circle"></i>
                {{ session('error') }}
            </div>
        @endif

        @if(session('warning'))
            <div class="alert-auto-hide bg-yellow-50 border border-yellow-200 text-yellow-700 px-4 py-3 rounded-lg mb-4 fade-in flex items-center gap-2">
                <i class="fas fa-exclamation-triangle"></i>
                {{ session('warning') }}
            </div>
        @endif
    </div>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200 mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <p class="text-center text-sm text-gray-500">
                &copy; {{ date('Y') }} Real Estate App. All rights reserved.
            </p>
        </div>
    </footer>
</div>
@endsection