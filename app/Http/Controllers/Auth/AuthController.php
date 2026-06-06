<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\SellerProfile;
use App\Models\BuyerProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Auth\Events\PasswordReset;

class AuthController extends Controller
{
    // ==================== REGISTRATION STEP 1 ====================

    public function showRegisterStep1($role)
    {
        if (!in_array($role, ['seller', 'buyer'])) {
            abort(404);
        }

        return view('auth.register-step1', [
            'role' => $role,
            'title' => $role === 'seller' ? 'Register as Seller' : 'Register as Buyer'
        ]);
    }

    public function processRegisterStep1(Request $request, $role)
    {
        if (!in_array($role, ['seller', 'buyer'])) {
            abort(404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'required|string|max:20',
            'password' => 'required|string|min:8|confirmed',
            'password_confirmation' => 'required|string|min:8',
        ], [
            'name.required' => 'Full name is required.',
            'email.required' => 'Email address is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email is already registered.',
            'phone.required' => 'Phone number is required.',
            'password.required' => 'Password is required.',
            'password.min' => 'Password must be at least 8 characters.',
            'password.confirmed' => 'Passwords do not match.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'role' => $role,
            'registration_step' => 'basic',
            'remember_token' => Str::random(60),
        ]);

        // Log the user in
        Auth::login($user);

        // Redirect to step 2
        return redirect()->route('register.step2', ['role' => $role])
            ->with('success', 'Account created! Please complete your profile.');
    }

    // ==================== REGISTRATION STEP 2 ====================

    public function showRegisterStep2($role)
    {
        $user = Auth::user();

        // If already complete, redirect to dashboard
        if ($user->isRegistrationComplete()) {
            return redirect()->route($user->role . '.dashboard');
        }

        // If wrong role, redirect to correct step 2
        if ($user->role !== $role) {
            return redirect()->route('register.step2', ['role' => $user->role]);
        }

        $view = $role === 'seller' ? 'auth.register-seller-step2' : 'auth.register-buyer-step2';

        return view($view, [
            'role' => $role,
            'user' => $user,
            'title' => 'Complete Your Profile'
        ]);
    }

    public function processRegisterStep2(Request $request, $role)
    {
        $user = Auth::user();

        if ($user->role !== $role) {
            return redirect()->route('register.step2', ['role' => $user->role]);
        }

        if ($role === 'seller') {
            return $this->processSellerStep2($request, $user);
        }

        return $this->processBuyerStep2($request, $user);
    }

    private function processSellerStep2(Request $request, User $user)
    {
        $validator = Validator::make($request->all(), [
            'company_name' => 'nullable|string|max:255',
            'license_number' => 'nullable|string|max:255',
            'bio' => 'nullable|string|max:2000',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'zip_code' => 'required|string|max:20',
            'website' => 'nullable|url|max:255',
            'years_experience' => 'nullable|integer|min:0|max:100',
        ], [
            'address.required' => 'Business address is required.',
            'city.required' => 'City is required.',
            'state.required' => 'State is required.',
            'zip_code.required' => 'ZIP code is required.',
            'website.url' => 'Please enter a valid website URL.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        SellerProfile::create([
            'user_id' => $user->id,
            'company_name' => $request->company_name,
            'license_number' => $request->license_number,
            'bio' => $request->bio,
            'address' => $request->address,
            'city' => $request->city,
            'state' => $request->state,
            'zip_code' => $request->zip_code,
            'website' => $request->website,
            'years_experience' => $request->years_experience ?? 0,
        ]);

        $user->update(['registration_step' => 'complete']);

        return redirect()->route('seller.dashboard')
            ->with('success', 'Welcome! Your seller profile is complete.');
    }

    private function processBuyerStep2(Request $request, User $user)
    {
        $validator = Validator::make($request->all(), [
            'preferred_location' => 'nullable|string|max:255',
            'budget_min' => 'nullable|numeric|min:0',
            'budget_max' => 'nullable|numeric|gte:budget_min',
            'property_type' => 'nullable|in:house,apartment,condo,land,commercial',
            'bedrooms_min' => 'nullable|integer|min:0|max:20',
            'bathrooms_min' => 'nullable|integer|min:0|max:20',
            'additional_requirements' => 'nullable|string|max:2000',
        ], [
            'budget_max.gte' => 'Maximum budget must be greater than or equal to minimum budget.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        BuyerProfile::create([
            'user_id' => $user->id,
            'preferred_location' => $request->preferred_location,
            'budget_min' => $request->budget_min,
            'budget_max' => $request->budget_max,
            'property_type' => $request->property_type,
            'bedrooms_min' => $request->bedrooms_min,
            'bathrooms_min' => $request->bathrooms_min,
            'additional_requirements' => $request->additional_requirements,
        ]);

        $user->update(['registration_step' => 'complete']);

        return redirect()->route('buyer.dashboard')
            ->with('success', 'Welcome! Your buyer profile is complete.');
    }

    // ==================== LOGIN ====================

    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route(Auth::user()->role . '.dashboard');
        }
        return view('auth.login', ['title' => 'Login']);
    }

    public function processLogin(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|string|email',
            'password' => 'required|string',
            'remember' => 'nullable|boolean',
        ], [
            'email.required' => 'Email is required.',
            'email.email' => 'Please enter a valid email.',
            'password.required' => 'Password is required.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $credentials = $request->only('email', 'password');
        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            $user = Auth::user();

            // Check if account is active
            if (!$user->is_active) {
                Auth::logout();
                return redirect()->route('login')
                    ->with('error', 'Your account has been deactivated. Please contact support.');
            }

            // Check if registration is complete
            if (!$user->isRegistrationComplete()) {
                return redirect()->route('register.step2', ['role' => $user->role])
                    ->with('warning', 'Please complete your registration.');
            }

            return redirect()->intended(route($user->role . '.dashboard'))
                ->with('success', 'Welcome back, ' . $user->name . '!');
        }

        return redirect()->back()
            ->with('error', 'Invalid email or password.')
            ->withInput();
    }

    // ==================== LOGOUT ====================

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'You have been logged out successfully.');
    }

    // ==================== FORGOT PASSWORD ====================

    public function showForgotPassword()
    {
        return view('auth.forgot-password', ['title' => 'Reset Password']);
    }

    public function processForgotPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email',
        ], [
            'email.exists' => 'We could not find an account with that email address.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $status = Password::sendResetLink(
            $request->only('email')
        );

        if ($status === Password::RESET_LINK_SENT) {
            return redirect()->route('login')
                ->with('success', 'Password reset link has been sent to your email.');
        }

        return redirect()->back()
            ->with('error', 'Unable to send reset link. Please try again.');
    }

    // ==================== RESET PASSWORD ====================

    public function showResetPassword($token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'title' => 'Set New Password'
        ]);
    }

    public function processResetPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')
                ->with('success', 'Your password has been reset successfully. Please login.');
        }

        return redirect()->back()
            ->with('error', 'Invalid token or email address.');
    }

    // ==================== CHANGE PASSWORD (Logged in users) ====================

    public function showChangePassword()
    {
        return view('auth.change-password', ['title' => 'Change Password']);
    }

    public function processChangePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:8|confirmed|different:current_password',
        ], [
            'new_password.different' => 'New password must be different from current password.',
            'new_password.confirmed' => 'Password confirmation does not match.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return redirect()->back()
                ->with('error', 'Current password is incorrect.');
        }

        $user->update([
            'password' => Hash::make($request->new_password),
            'remember_token' => Str::random(60),
        ]);

        // Re-login to refresh session
        Auth::login($user);

        return redirect()->route($user->role . '.dashboard')
            ->with('success', 'Password changed successfully.');
    }
}