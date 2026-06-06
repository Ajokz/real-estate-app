<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Seller\DashboardController as SellerDashboard;
use App\Http\Controllers\Seller\PropertyController as SellerProperty;
use App\Http\Controllers\Buyer\DashboardController as BuyerDashboard;
use App\Http\Controllers\Buyer\PropertyController as BuyerProperty;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MessageController;


// ==================== PUBLIC ROUTES ====================

Route::get('/', function () {
    return view('welcome', ['title' => 'Welcome']);
})->name('home');

// ==================== GUEST ROUTES ====================

Route::middleware('guest')->group(function () {
    
    // Registration Step 1
    Route::get('/register/{role}', [AuthController::class, 'showRegisterStep1'])
        ->name('register')
        ->where('role', 'seller|buyer');
    
    Route::post('/register/{role}', [AuthController::class, 'processRegisterStep1'])
        ->name('register.step1')
        ->where('role', 'seller|buyer');

    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');
    
    Route::post('/login', [AuthController::class, 'processLogin'])
        ->name('login.process');

    // Forgot Password
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])
        ->name('password.request');
    
    Route::post('/forgot-password', [AuthController::class, 'processForgotPassword'])
        ->name('password.email');

    // Reset Password
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])
        ->name('password.reset');
    
    Route::post('/reset-password', [AuthController::class, 'processResetPassword'])
        ->name('password.update');
});

// ==================== AUTHENTICATED ROUTES ====================

Route::middleware('auth')->group(function () {
    
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Registration Step 2
    Route::get('/register/{role}/complete', [AuthController::class, 'showRegisterStep2'])
        ->name('register.step2')
        ->where('role', 'seller|buyer');
    
    Route::post('/register/{role}/complete', [AuthController::class, 'processRegisterStep2'])
        ->name('register.complete')
        ->where('role', 'seller|buyer');

    // Change Password
    Route::get('/change-password', [AuthController::class, 'showChangePassword'])
        ->name('password.change');
    
    Route::post('/change-password', [AuthController::class, 'processChangePassword'])
        ->name('password.change.process');

    // Profile Management
    Route::get('/profile', [ProfileController::class, 'show'])
        ->name('profile.show');
    
    Route::put('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');
    
    Route::post('/profile/avatar', [ProfileController::class, 'updateAvatar'])
        ->name('profile.avatar');
});

// ==================== SELLER ROUTES ====================

Route::middleware(['auth', 'role:seller', 'registration.complete'])
    ->prefix('seller')
    ->name('seller.')
    ->group(function () {
        
        // Dashboard
        Route::get('/dashboard', [SellerDashboard::class, 'index'])
            ->name('dashboard');

        // Property Management
        Route::resource('properties', SellerProperty::class);
        
        Route::post('/properties/{property}/toggle-featured', [SellerProperty::class, 'toggleFeatured'])
            ->name('properties.toggle-featured');
        
        Route::post('/properties/{property}/images', [SellerProperty::class, 'addImages'])
            ->name('properties.images.add');
        
        Route::delete('/properties/{property}/images/{index}', [SellerProperty::class, 'removeImage'])
            ->name('properties.images.remove');

        // Inquiries / Messages
        Route::get('/inquiries', [MessageController::class, 'sellerInquiries'])
            ->name('inquiries');
        
        Route::post('/messages/{message}/reply', [MessageController::class, 'reply'])
            ->name('messages.reply');
    });

// ==================== BUYER ROUTES ====================

Route::middleware(['auth', 'role:buyer', 'registration.complete'])
    ->prefix('buyer')
    ->name('buyer.')
    ->group(function () {
        
        // Dashboard
        Route::get('/dashboard', [BuyerDashboard::class, 'index'])
            ->name('dashboard');

        // Browse Properties
        Route::get('/properties', [BuyerProperty::class, 'index'])
            ->name('properties.index');
        
        Route::get('/properties/{property}', [BuyerProperty::class, 'show'])
            ->name('properties.show');

        // Contact Seller
        Route::post('/properties/{property}/contact', [MessageController::class, 'store'])
            ->name('properties.contact');

        // Saved/Favorite Properties
        Route::get('/saved', [BuyerProperty::class, 'saved'])
            ->name('properties.saved');
        
        Route::post('/properties/{property}/save', [BuyerProperty::class, 'saveProperty'])
            ->name('properties.save');
        
        Route::delete('/properties/{property}/unsave', [BuyerProperty::class, 'unsaveProperty'])
            ->name('properties.unsave');

        // My Messages
        Route::get('/messages', [MessageController::class, 'buyerMessages'])
            ->name('messages.index');
    });

    // Add to routes/web.php - replace the old message routes with these:



// ==================== BUYER MESSAGE ROUTES ====================

Route::middleware(['auth', 'role:buyer', 'registration.complete'])
    ->prefix('buyer')
    ->name('buyer.')
    ->group(function () {
        
        // Contact seller (first message from property page)
        Route::post('/properties/{property}/contact', [MessageController::class, 'store'])
            ->name('properties.contact');

        // Conversations list
        Route::get('/messages', [MessageController::class, 'buyerConversations'])
            ->name('messages.index');

        // Chat view
        Route::get('/messages/{conversation}', [MessageController::class, 'buyerChat'])
            ->name('messages.chat');

        // Send message in chat
        Route::post('/messages/{conversation}/send', [MessageController::class, 'sendMessage'])
            ->name('messages.send');
    });

// ==================== SELLER MESSAGE ROUTES ====================

Route::middleware(['auth', 'role:seller', 'registration.complete'])
    ->prefix('seller')
    ->name('seller.')
    ->group(function () {
        
        // Conversations list (inquiries)
        Route::get('/inquiries', [MessageController::class, 'sellerConversations'])
            ->name('inquiries');

        // Chat view
        Route::get('/inquiries/{conversation}', [MessageController::class, 'sellerChat'])
            ->name('inquiries.chat');

        // Send message in chat
        Route::post('/inquiries/{conversation}/send', [MessageController::class, 'sendMessage'])
            ->name('inquiries.send');
    });