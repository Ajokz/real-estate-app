{{-- resources/views/auth/reset-password.blade.php --}}
@extends('layouts.auth')

@section('content')
<div class="fade-in">
    <div class="text-center mb-6">
        <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-green-100 mb-3">
            <i class="fas fa-lock-open text-green-600 text-xl"></i>
        </div>
        <h2 class="text-2xl font-bold text-gray-900">Set New Password</h2>
        <p class="text-sm text-gray-500 mt-1">Create a strong password for your account</p>
    </div>

    <form method="POST" action="{{ route('password.update') }}" class="space-y-5">
        @csrf

        <input type="hidden" name="token" value="{{ $token }}">

        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
            <input type="email" name="email" id="email" value="{{ old('email', request('email')) }}" required readonly
                class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg bg-gray-50 text-gray-600">
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">New Password</label>
            <input type="password" name="password" id="password" required minlength="8"
                class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition @error('password') border-red-500 @enderror"
                placeholder="Minimum 8 characters">
            @error('password')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
            <input type="password" name="password_confirmation" id="password_confirmation" required
                class="block w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                placeholder="Confirm your password">
        </div>

        <button type="submit" 
            class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition">
            <i class="fas fa-check mr-2 mt-0.5"></i>
            Reset Password
        </button>
    </form>
</div>
@endsection