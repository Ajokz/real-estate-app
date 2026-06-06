
@extends('layouts.master')

@section('body')
<div class="flex h-screen bg-gray-50">
    <!-- Sidebar -->
    <aside class="w-64 bg-white shadow-lg flex flex-col">
        <!-- Logo -->
        <div class="p-6 border-b border-gray-100">
            <div class="flex items-center gap-3">
                <div class="h-10 w-10 bg-blue-600 rounded-lg flex items-center justify-center">
                    <i class="fas fa-home text-white"></i>
                </div>
                <div>
                    <h1 class="font-bold text-gray-900">Real Estate</h1>
                    <p class="text-xs text-gray-500">Seller Panel</p>
                </div>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 py-4 overflow-y-auto">
            <a href="{{ route('seller.dashboard') }}" 
               class="sidebar-link flex items-center px-6 py-3 text-gray-700 {{ request()->routeIs('seller.dashboard') ? 'active' : '' }}">
                <i class="fas fa-chart-line w-6"></i>
                <span class="font-medium">Dashboard</span>
            </a>

            <a href="{{ route('seller.properties.index') }}" 
               class="sidebar-link flex items-center px-6 py-3 text-gray-700 {{ request()->routeIs('seller.properties.*') ? 'active' : '' }}">
                <i class="fas fa-building w-6"></i>
                <span class="font-medium">My Properties</span>
            </a>

            <a href="{{ route('seller.properties.create') }}" 
               class="sidebar-link flex items-center px-6 py-3 text-gray-700 {{ request()->routeIs('seller.properties.create') ? 'active' : '' }}">
                <i class="fas fa-plus-circle w-6"></i>
                <span class="font-medium">Add Property</span>
            </a>

            <a href="{{ route('profile.show') }}" 
               class="sidebar-link flex items-center px-6 py-3 text-gray-700 {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                <i class="fas fa-user w-6"></i>
                <span class="font-medium">Profile</span>
            </a>

            <a href="{{ route('seller.inquiries') }}" 
   class="sidebar-link flex items-center px-6 py-3 text-gray-700 {{ request()->routeIs('seller.inquiries*') ? 'active' : '' }}">
    <i class="fas fa-envelope w-6"></i>
    <span class="font-medium">Inquiries</span>
    @php
        $inquiryCount = \App\Models\Message::where('receiver_id', auth()->id())
            ->where('is_read', false)
            ->count();
    @endphp
    @if($inquiryCount > 0)
        <span class="ml-auto bg-red-500 text-white text-xs font-bold px-2 py-0.5 rounded-full min-w-[20px] text-center">{{ $inquiryCount }}</span>
    @endif
</a>
        </nav>

        <!-- User Info -->
        <div class="p-4 border-t border-gray-100">
            <div class="flex items-center gap-3">
                <img src="{{ auth()->user()->avatar_url }}" class="h-10 w-10 rounded-full object-cover" alt="Avatar">
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-gray-900 truncate">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-gray-500 truncate">{{ auth()->user()->email }}</p>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST" class="mt-3">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-2 text-sm text-red-600 bg-red-50 rounded-lg hover:bg-red-100 transition">
                    <i class="fas fa-sign-out-alt"></i>
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 overflow-y-auto">
        <!-- Top Bar -->
        <header class="bg-white shadow-sm sticky top-0 z-10">
            <div class="px-8 py-4 flex justify-between items-center">
                <h2 class="text-xl font-semibold text-gray-800">{{ $title ?? 'Dashboard' }}</h2>
                <div class="flex items-center gap-4">
                    <a href="{{ route('home') }}" class="text-gray-600 hover:text-gray-900" target="_blank">
                        <i class="fas fa-external-link-alt"></i>
                        View Site
                    </a>
                </div>
            </div>
        </header>

        <!-- Alerts -->
        <div class="px-8 pt-6">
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

        <!-- Content -->
        <div class="p-8">
            @yield('content')
        </div>
    </main>
</div>
@endsection