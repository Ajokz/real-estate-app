{{-- resources/views/auth/register-seller-step2.blade.php --}}
@extends('layouts.auth')

@section('content')
<div class="fade-in">
    <div class="text-center mb-6">
        <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-blue-100 mb-3">
            <i class="fas fa-store text-blue-600 text-xl"></i>
        </div>
        <h2 class="text-2xl font-bold text-gray-900">Complete Your Profile</h2>
        <p class="text-sm text-gray-500 mt-1">Step 2 of 2 - Professional Details</p>
    </div>

    <!-- Progress Bar -->
    <div class="mb-6">
        <div class="flex items-center justify-between text-xs text-gray-500 mb-2">
            <span class="text-green-600"><i class="fas fa-check-circle mr-1"></i>Basic Info</span>
            <span class="font-medium text-blue-600">Profile Details</span>
        </div>
        <div class="w-full bg-gray-200 rounded-full h-2">
            <div class="bg-green-500 h-2 rounded-full" style="width: 100%"></div>
        </div>
    </div>

    <form method="POST" action="{{ route('register.complete', 'seller') }}" class="space-y-5">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- Company Name -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Company Name</label>
                <input type="text" name="company_name" value="{{ old('company_name') }}"
                    class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition @error('company_name') border-red-500 @enderror"
                    placeholder="Your Company LLC">
                @error('company_name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- License Number -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">License Number</label>
                <input type="text" name="license_number" value="{{ old('license_number') }}"
                    class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition @error('license_number') border-red-500 @enderror"
                    placeholder="RE-123456">
                @error('license_number')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Bio -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Bio / Description</label>
            <textarea name="bio" rows="3"
                class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition @error('bio') border-red-500 @enderror"
                placeholder="Tell buyers about yourself and your experience...">{{ old('bio') }}</textarea>
            @error('bio')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Address -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Business Address <span class="text-red-500">*</span></label>
            <input type="text" name="address" value="{{ old('address') }}" required
                class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition @error('address') border-red-500 @enderror"
                placeholder="123 Main Street">
            @error('address')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-2 gap-4">
            <!-- City -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">City <span class="text-red-500">*</span></label>
                <input type="text" name="city" value="{{ old('city') }}" required
                    class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition @error('city') border-red-500 @enderror"
                    placeholder="New York">
                @error('city')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- State -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">State <span class="text-red-500">*</span></label>
                <input type="text" name="state" value="{{ old('state') }}" required
                    class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition @error('state') border-red-500 @enderror"
                    placeholder="NY">
                @error('state')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <!-- ZIP -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">ZIP Code <span class="text-red-500">*</span></label>
                <input type="text" name="zip_code" value="{{ old('zip_code') }}" required
                    class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition @error('zip_code') border-red-500 @enderror"
                    placeholder="10001">
                @error('zip_code')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Experience -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Years Experience</label>
                <input type="number" name="years_experience" value="{{ old('years_experience', 0) }}" min="0"
                    class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition @error('years_experience') border-red-500 @enderror">
                @error('years_experience')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Website -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Website (Optional)</label>
            <input type="url" name="website" value="{{ old('website') }}"
                class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition @error('website') border-red-500 @enderror"
                placeholder="https://yourwebsite.com">
            @error('website')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" 
            class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition">
            <i class="fas fa-check-circle mr-2 mt-0.5"></i>
            Complete Registration
        </button>
    </form>
</div>
@endsection