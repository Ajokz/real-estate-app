
@extends(auth()->user()->isSeller() ? 'layouts.seller' : 'layouts.buyer')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Profile Header -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-6">
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 h-32"></div>
        <div class="px-6 pb-6">
            <div class="relative flex justify-between items-end -mt-12">
                <div class="flex items-end">
                    <div class="relative">
                        <img src="{{ $user->avatar_url }}" 
                            class="h-24 w-24 rounded-full border-4 border-white object-cover shadow-md bg-gray-100" 
                            alt="Profile"
                            onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=3b82f6&color=fff&size=128'">
                        <form action="{{ route('profile.avatar') }}" method="POST" enctype="multipart/form-data" 
                            class="absolute bottom-0 right-0">
                            @csrf
                            <label class="cursor-pointer bg-white rounded-full p-1.5 shadow-md hover:bg-gray-50 transition">
                                <i class="fas fa-camera text-gray-600 text-xs"></i>
                                <input type="file" name="avatar" class="hidden" accept="image/*" onchange="this.form.submit()">
                            </label>
                        </form>
                    </div>
                    <div class="ml-4 mb-1">
                        <h1 class="text-2xl font-bold text-gray-900">{{ $user->name }}</h1>
                        <p class="text-sm text-gray-500 capitalize">
                            <i class="fas {{ $user->isSeller() ? 'fa-store' : 'fa-user' }} mr-1"></i>
                            {{ $user->role }}
                            @if($user->isSeller() && $profile && $profile->is_verified)
                                <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800">
                                    <i class="fas fa-check-circle mr-1"></i> Verified
                                </span>
                            @endif
                        </p>
                    </div>
                </div>
                <a href="{{ route($user->role . '.dashboard') }}" 
                    class="text-sm text-blue-600 hover:text-blue-800 font-medium mb-1">
                    <i class="fas fa-arrow-left mr-1"></i> Back to Dashboard
                </a>
            </div>
        </div>
    </div>

    <!-- Profile Form -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-6">Edit Profile</h2>

        <form method="POST" action="{{ route('profile.update') }}" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Basic Info -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                        class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                        class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                    @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                <input type="tel" name="phone" value="{{ old('phone', $user->phone) }}" required
                    class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                @error('phone')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Seller-Specific Fields -->
            @if($user->isSeller() && $profile)
                <div class="border-t border-gray-100 pt-6">
                    <h3 class="text-md font-semibold text-gray-900 mb-4">Business Information</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Company Name</label>
                            <input type="text" name="company_name" value="{{ old('company_name', $profile->company_name) }}"
                                class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">License Number</label>
                            <input type="text" name="license_number" value="{{ old('license_number', $profile->license_number) }}"
                                class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                        </div>
                    </div>

                    <div class="mt-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Bio / Description</label>
                        <textarea name="bio" rows="3"
                            class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">{{ old('bio', $profile->bio) }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Address</label>
                            <input type="text" name="address" value="{{ old('address', $profile->address) }}"
                                class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">City</label>
                            <input type="text" name="city" value="{{ old('city', $profile->city) }}"
                                class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">State</label>
                            <input type="text" name="state" value="{{ old('state', $profile->state) }}"
                                class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">ZIP Code</label>
                            <input type="text" name="zip_code" value="{{ old('zip_code', $profile->zip_code) }}"
                                class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Years Experience</label>
                            <input type="number" name="years_experience" value="{{ old('years_experience', $profile->years_experience) }}" min="0"
                                class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                        </div>
                    </div>

                    <div class="mt-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Website</label>
                        <input type="url" name="website" value="{{ old('website', $profile->website) }}"
                            class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                            placeholder="https://yourwebsite.com">
                    </div>
                </div>
            @endif

            <!-- Buyer-Specific Fields -->
            @if($user->isBuyer() && $profile)
                <div class="border-t border-gray-100 pt-6">
                    <h3 class="text-md font-semibold text-gray-900 mb-4">Property Preferences</h3>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Preferred Location</label>
                        <input type="text" name="preferred_location" value="{{ old('preferred_location', $profile->preferred_location) }}"
                            class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                            placeholder="e.g., New York, NY">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Min Budget ($)</label>
                            <input type="number" name="budget_min" value="{{ old('budget_min', $profile->budget_min) }}" min="0"
                                class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Max Budget ($)</label>
                            <input type="number" name="budget_max" value="{{ old('budget_max', $profile->budget_max) }}" min="0"
                                class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Property Type</label>
                            <select name="property_type"
                                class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                                <option value="">Any</option>
                                <option value="house" {{ $profile->property_type == 'house' ? 'selected' : '' }}>House</option>
                                <option value="apartment" {{ $profile->property_type == 'apartment' ? 'selected' : '' }}>Apartment</option>
                                <option value="condo" {{ $profile->property_type == 'condo' ? 'selected' : '' }}>Condo</option>
                                <option value="land" {{ $profile->property_type == 'land' ? 'selected' : '' }}>Land</option>
                                <option value="commercial" {{ $profile->property_type == 'commercial' ? 'selected' : '' }}>Commercial</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Min Bedrooms</label>
                            <select name="bedrooms_min"
                                class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                                <option value="">Any</option>
                                @for($i = 1; $i <= 6; $i++)
                                    <option value="{{ $i }}" {{ $profile->bedrooms_min == $i ? 'selected' : '' }}>{{ $i }}+</option>
                                @endfor
                            </select>
                        </div>
                    </div>

                    <div class="mt-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Min Bathrooms</label>
                        <select name="bathrooms_min"
                            class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                            <option value="">Any</option>
                            @for($i = 1; $i <= 5; $i++)
                                <option value="{{ $i }}" {{ $profile->bathrooms_min == $i ? 'selected' : '' }}>{{ $i }}+</option>
                            @endfor
                        </select>
                    </div>

                    <div class="mt-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Additional Requirements</label>
                        <textarea name="additional_requirements" rows="3"
                            class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                            placeholder="e.g., Pool, Garage, Near schools...">{{ old('additional_requirements', $profile->additional_requirements) }}</textarea>
                    </div>
                </div>
            @endif

            <!-- Submit -->
            <div class="border-t border-gray-100 pt-6 flex items-center justify-between">
                <button type="submit" 
                    class="inline-flex items-center px-6 py-3 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition">
                    <i class="fas fa-save mr-2"></i>
                    Save Changes
                </button>
                <a href="{{ route('password.change') }}" class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                    <i class="fas fa-lock mr-1"></i> Change Password
                </a>
            </div>
        </form>
    </div>
</div>
@endsection