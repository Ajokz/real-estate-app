{{-- resources/views/auth/register-buyer-step2.blade.php --}}
@extends('layouts.auth')

@section('content')
<div class="fade-in">
    <div class="text-center mb-6">
        <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-green-100 mb-3">
            <i class="fas fa-user text-green-600 text-xl"></i>
        </div>
        <h2 class="text-2xl font-bold text-gray-900">Set Your Preferences</h2>
        <p class="text-sm text-gray-500 mt-1">Step 2 of 2 - Property Preferences (Optional)</p>
    </div>

    <!-- Progress Bar -->
    <div class="mb-6">
        <div class="flex items-center justify-between text-xs text-gray-500 mb-2">
            <span class="text-green-600"><i class="fas fa-check-circle mr-1"></i>Basic Info</span>
            <span class="font-medium text-blue-600">Preferences</span>
        </div>
        <div class="w-full bg-gray-200 rounded-full h-2">
            <div class="bg-green-500 h-2 rounded-full" style="width: 100%"></div>
        </div>
    </div>

    <form method="POST" action="{{ route('register.complete', 'buyer') }}" class="space-y-5">
        @csrf

        <!-- Preferred Location -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Preferred Location</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fas fa-map-marker-alt text-gray-400"></i>
                </div>
                <input type="text" name="preferred_location" value="{{ old('preferred_location') }}"
                    class="block w-full pl-10 pr-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                    placeholder="e.g., New York, NY">
            </div>
        </div>

        <!-- Budget Range -->
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Min Budget ($)</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-dollar-sign text-gray-400"></i>
                    </div>
                    <input type="number" name="budget_min" value="{{ old('budget_min') }}" min="0"
                        class="block w-full pl-10 pr-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition @error('budget_min') border-red-500 @enderror">
                </div>
                @error('budget_min')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Max Budget ($)</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-dollar-sign text-gray-400"></i>
                    </div>
                    <input type="number" name="budget_max" value="{{ old('budget_max') }}" min="0"
                        class="block w-full pl-10 pr-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition @error('budget_max') border-red-500 @enderror">
                </div>
                @error('budget_max')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Property Type & Bedrooms -->
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Property Type</label>
                <select name="property_type"
                    class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                    <option value="">Any</option>
                    <option value="house" {{ old('property_type') == 'house' ? 'selected' : '' }}>House</option>
                    <option value="apartment" {{ old('property_type') == 'apartment' ? 'selected' : '' }}>Apartment</option>
                    <option value="condo" {{ old('property_type') == 'condo' ? 'selected' : '' }}>Condo</option>
                    <option value="land" {{ old('property_type') == 'land' ? 'selected' : '' }}>Land</option>
                    <option value="commercial" {{ old('property_type') == 'commercial' ? 'selected' : '' }}>Commercial</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Min Bedrooms</label>
                <select name="bedrooms_min"
                    class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                    <option value="">Any</option>
                    @for($i = 1; $i <= 6; $i++)
                        <option value="{{ $i }}" {{ old('bedrooms_min') == $i ? 'selected' : '' }}>{{ $i }}+</option>
                    @endfor
                </select>
            </div>
        </div>

        <!-- Bathrooms -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Min Bathrooms</label>
            <select name="bathrooms_min"
                class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                <option value="">Any</option>
                @for($i = 1; $i <= 5; $i++)
                    <option value="{{ $i }}" {{ old('bathrooms_min') == $i ? 'selected' : '' }}>{{ $i }}+</option>
                @endfor
            </select>
        </div>

        <!-- Additional Requirements -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Additional Requirements</label>
            <textarea name="additional_requirements" rows="3"
                class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                placeholder="e.g., Pool, Garage, Near schools, Pet friendly...">{{ old('additional_requirements') }}</textarea>
        </div>

        <button type="submit" 
            class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition">
            <i class="fas fa-check-circle mr-2 mt-0.5"></i>
            Complete Registration
        </button>

        <p class="text-center text-xs text-gray-500">
            You can skip this step and update preferences later in your profile.
        </p>
    </form>
</div>
@endsection