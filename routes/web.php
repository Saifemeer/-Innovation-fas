<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\FooterController;
use App\Http\Controllers\Admin\PricingPlanController;
use App\Http\Controllers\Admin\StatisticController;
use App\Http\Controllers\Admin\TeamController;
use App\Http\Controllers\AdminServiesController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\BuildController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\PortfolioCategoryController;
use App\Http\Controllers\PortfolioItemController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserHomeController;
use App\Http\Controllers\whyusAdminController;
use App\Models\PortfolioCategory;
use App\Models\PortfolioItem;
use Illuminate\Support\Facades\Route;


// 1. PUBLIC HOMEPAGE (FINAL DEFINITION)
// Koi bhi user is page ko access kar sakta hai (chahe logged in ho ya nahi).
// Agar admin is route ko access karega, toh RedirectIfAuthenticated use admin.dashboard par bhej dega.
Route::middleware('redirect.admin')->group(function () {
    Route::get('/', [UserHomeController::class, 'index'])->name('user.home');
});


// 2. NORMAL USER PROTECTED ROUTES (Profile Management)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// 3. GUEST ROUTES (Login and Register)
// CRITICAL FIX: Custom middleware 'redirect.role' ko hata kar standard 'guest' use kiya gaya hai.
// Ye RedirectIfAuthenticated (jismein admin aur user redirect logic hai) ko trigger karega.
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
});


// Add Google routes (uncomment if needed):
// Route::get('auth/google', [GoogleController::class, 'redirectToGoogle'])->name('google.login');
// Route::get('auth/google/callback', [GoogleController::class, 'handleGoogleCallback'])->name('google.callback');
// Route::get('/verify-temp/{token}', [RegisteredUserController::class, 'verifyTempEmail'])->name('email.verify-temp');


require __DIR__.'/auth.php';


// 4. ADMIN PROTECTED ROUTES
// CRITICAL FIX: Middleware mein 'admin' middleware alias add kiya gaya hai.
// Ab sirf verified aur logged-in ADMIN hi in routes ko access kar payega.
Route::middleware(['auth', 'verified', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Resource Routes
    Route::resource('faqs', FaqController::class);
    Route::resource('footer', FooterController::class);
    Route::resource('pricing', PricingPlanController::class);
    Route::resource('statistics', StatisticController::class);
    Route::resource('team', TeamController::class);
    
    Route::resource('servies', AdminServiesController::class)->parameters([
        'servies' => 'service'
    ]);
    
    Route::resource('blogs', BlogController::class);
    Route::resource('builds', BuildController::class);
    route::resource('contact',ContactController::class);
    route::resource('Newsletter', NewsletterController::class);
    
    Route::resource('PortfolioCategory', PortfolioCategoryController::class)
        ->parameters(['PortfolioCategory' => 'category']); // lowercase parameter
        
    Route::resource('PortfolioItem', PortfolioItemController::class, [
        'parameters' => ['PortfolioItem' => 'item']
    ]);
    
    Route::resource('why-us', whyusAdminController::class)->parameters([
        'why-us' => 'whyChooseUs'
    ]);

    // Custom Newsletter Routes
    Route::get('newsletter/export/csv', [NewsletterController::class, 'exportCsv'])
        ->name('newsletter.export.csv');
        
    Route::get('newsletter/export/excel', [NewsletterController::class, 'exportExcel'])
        ->name('newsletter.export.excel');
});


// Note: Pehle wala double definition aur 'home.page' route ko hata diya gaya hai.
// 'user.home' ab official public homepage hai.
