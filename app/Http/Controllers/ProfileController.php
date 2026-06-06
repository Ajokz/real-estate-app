<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function show()
    {
        $user = auth()->user();
        $profile = $user->role === 'seller' ? $user->sellerProfile : $user->buyerProfile;

        return view('profile.show', [
            'title' => 'My Profile',
            'user' => $user,
            'profile' => $profile,
        ]);
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'required|string|max:20',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
        ]);

        if ($user->isSeller() && $user->sellerProfile) {
            $user->sellerProfile->update($request->only([
                'company_name', 'license_number', 'bio', 'address',
                'city', 'state', 'zip_code', 'website', 'years_experience'
            ]));
        } elseif ($user->isBuyer() && $user->buyerProfile) {
            $user->buyerProfile->update($request->only([
                'preferred_location', 'budget_min', 'budget_max',
                'property_type', 'bedrooms_min', 'bathrooms_min',
                'additional_requirements'
            ]));
        }

        return redirect()->route('profile.show')
            ->with('success', 'Profile updated successfully!');
    }

    public function updateAvatar(Request $request)
    {
        $request->validate([
            'avatar' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user = auth()->user();

        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
        }

        $path = $request->file('avatar')->store('avatars', 'public');

        $user->update(['avatar' => $path]);

        return redirect()->back()
            ->with('success', 'Avatar updated successfully!');
    }
}