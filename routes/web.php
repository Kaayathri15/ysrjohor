<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\DonorController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\RoleController;
use Illuminate\Http\Request;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Models\Page;
use App\Http\Controllers\PageController;
use App\Http\Controllers\VolunteerController;
use App\Http\Controllers\PartnerController;
use App\Http\Controllers\Admin\AdminVolunteerController;
use App\Http\Controllers\Admin\AdminPartnerController;

Route::get('/', function () {
    return view('home');
})->name('home');


// About page
Route::get('/about', function () {
    return view('about');
})->name('about');

// Royal page
Route::get('/royal-mandate', function () {
    return view('royal-mandate');
})->name('royal');

// Governance page
Route::get('/governance', function () {
    return view('governance');
})->name('governance');

// Management page
Route::get('/management-team', function () {
    return view('management-team');
})->name('management');

// Sister Foundations page
Route::get('/sister-foundations', function () {
    return view('sister-foundations');
})->name('sister-foundations');

// Welfare page
Route::get('/welfare', function () {
    return view('welfare');
})->name('welfare');

// Education page
Route::get('/education', function () {
    return view('education');
})->name('education');

// Entrepreneurship page
Route::get('/entrepreneurship', function () {
    return view('entrepreneurship');
})->name('entrepreneurship');

// Major Projects page
Route::get('/major-projects', function () {
    return view('major-projects');
})->name('major-projects');

// How to Apply page
Route::get('/how-to-apply', function () {
    return view('how-to-apply');
})->name('how-to-apply');

// Aid Programs page
Route::get('/aid-programs', function () {
    return view('aid-programs');
})->name('aid-programs');

// Temp Home page
Route::get('/homev2', function () {
    return view('home');
})->name('home');

Route::get('/volunteer', function () {
    return view('volunteer');
})->name('volunteer');


Route::get('/partner', function () {
    return view('partner');
})->name('partner ');
Route::post('/partner', [PartnerController::class, 'store'])
    ->name('partner.store');

Route::post('/volunteer', [VolunteerController::class, 'store'])->name('volunteer.store');
// Campaign routes (front-end)
Route::get('/donation', [App\Http\Controllers\CampaignController::class, 'index'])->name('donation');

Route::get('/campaigns', [App\Http\Controllers\CampaignController::class, 'index'])->name('campaigns.index');
Route::get('/campaigns/{slug}', [App\Http\Controllers\CampaignController::class, 'show'])->name('campaigns.show');
Route::get('/admin-preview/campaigns/{slug}', [App\Http\Controllers\CampaignController::class, 'adminPreview'])->name('campaigns.admin-preview');

Route::get('/donate-now', function () {
    $campaign = null;

    // Check if campaign parameter is provided
    if (request('campaign')) {
        $campaign = \App\Models\Campaign::where('slug', request('campaign'))->first();
    }

    // Get enabled payment methods grouped by category
    $paymentMethods = \App\Models\PaymentMethod::enabled()
        ->orderBy('display_order')
        ->orderBy('name')
        ->get()
        ->groupBy('category');

    // Get popular methods
    $popularMethods = \App\Models\PaymentMethod::enabled()
        ->popular()
        ->orderBy('display_order')
        ->get();

    // Create a map of payment codes to fee data for JavaScript
    $paymentMethodFees = \App\Models\PaymentMethod::enabled()
        ->whereNotNull('fee_type')
        ->get()
        ->mapWithKeys(function ($method) {
            return [$method->code => [
                'fee_type' => $method->fee_type,
                'fee_amount' => $method->fee_amount,
            ]];
        })
        ->toArray();

    return view('donate-now', compact('campaign', 'paymentMethods', 'popularMethods', 'paymentMethodFees'));
})->name('donate-now');

Route::get('/donation-details', function () {
    return view('donation-details');
})->name('donation-details');

Route::get('/donation/{donation}', function (\App\Models\Donation $donation) {
    return view('donation-details', compact('donation'));
})->name('donation.details');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

// Removed volunteer landing page as volunteer role is replaced by donor

// Donor Profile Routes (Public)
Route::get('/donor/create-profile', [DonorController::class, 'create'])
    ->middleware('donor.security')
    ->name('donor.profile.create');
Route::post('/donor/create-profile', [DonorController::class, 'store'])
    ->middleware(['throttle:5,1', 'donor.security']) // 5 attempts per minute
    ->name('donor.profile.store');
Route::get('/donor/test', [DonorController::class, 'test'])->name('donor.test');
Route::get('/donor/test-db', [DonorController::class, 'testDb'])->name('donor.test-db');
Route::get('/donor/profile/success', [DonorController::class, 'success'])->name('donor.profile.success');

// Donor Dashboard Routes
Route::middleware(['auth', 'donor.security'])->prefix('donor')->name('donor.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Donor\DashboardController::class, 'index'])->name('dashboard');

    // Donor Profile Management - Use direct controller methods
    Route::get('/profile', [DonorController::class, 'showProfile'])->name('profile.show');
    Route::get('/profile/edit', [DonorController::class, 'editProfile'])->name('profile.edit');
    Route::put('/profile', [DonorController::class, 'updateProfile'])->name('profile.update');

    // Donor Donations
    Route::get('/donations', [App\Http\Controllers\Donor\DonationController::class, 'index'])->name('donations.index');
    Route::get('/donations/{donation}', [App\Http\Controllers\Donor\DonationController::class, 'show'])->name('donations.show');
    Route::get('/donations/{donation}/receipt', [App\Http\Controllers\Donor\DonationController::class, 'downloadReceipt'])->name('donations.receipt');

    // Donor Campaigns
    Route::get('/campaigns', [App\Http\Controllers\Donor\CampaignController::class, 'index'])->name('campaigns.index');
    Route::get('/campaigns/{campaign}', [App\Http\Controllers\Donor\CampaignController::class, 'show'])->name('campaigns.show');

    // Donor Events
    Route::get('/events', [App\Http\Controllers\Donor\EventController::class, 'index'])->name('events.index');
    Route::get('/events/{event}', [App\Http\Controllers\Donor\EventController::class, 'show'])->name('events.show');

    // Donor Reports
    Route::get('/reports', [App\Http\Controllers\Donor\ReportController::class, 'index'])->name('reports.index');

    // Donor Recurring Donations
    Route::get('/recurring-donations', [App\Http\Controllers\Donor\RecurringDonationController::class, 'index'])->name('recurring-donations.index');
    Route::get('/recurring-donations/{donation}', [App\Http\Controllers\Donor\RecurringDonationController::class, 'show'])->name('recurring-donations.show');
    Route::post('/recurring-donations/{donation}/stop', [App\Http\Controllers\Donor\RecurringDonationController::class, 'stop'])->name('recurring-donations.stop');
});

// Additional placeholder routes
Route::get('/event-grid', function () {
    return view('event-grid');
})->name('event-grid');
Route::get('/event-list', function () {
    return view('event-list');
})->name('event-list');
Route::get('/event-details', function () {
    return view('event-details');
})->name('event-details');
Route::get('/team', function () {
    return view('team');
})->name('team');
Route::get('/team-details', function () {
    return view('team-details');
})->name('team-details');
Route::get('/faq', function () {
    return view('faq');
})->name('faq');
Route::get('/gallery', function () {
    return view('gallery');
})->name('gallery');
Route::get('/blog-grid', function () {
    return view('blog-grid');
})->name('blog-grid');
Route::get('/blog-standard', function () {
    return view('blog-standard');
})->name('blog-standard');
Route::get('/blog-details', function () {
    return view('blog-details');
})->name('blog-details');
Route::get('/index-2', function () {
    return view('index-2');
})->name('index-2');
Route::get('/index-one-page', function () {
    return view('index-one-page');
})->name('index-one-page');
Route::get('/index2-one-page', function () {
    return view('index2-one-page');
})->name('index2-one-page');
Route::get('/index3-one-page', function () {
    return view('index3-one-page');
})->name('index3-one-page');
Route::get('/index3', function () {
    return view('index3');
})->name('index3');
Route::get('/index2', function () {
    return view('index2');
})->name('index2');
Route::get('/index-2', function () {
    return view('index-2');
})->name('index-2');
Route::get('/home-dark', function () {
    return view('home-dark');
})->name('home-dark');
Route::get('/search', function () {
    return view('home');
})->name('search');
Route::get('/404', function () {
    return view('errors.404');
})->name('404');

// Contact form submission
Route::post('/contact', function (Illuminate\Http\Request $request) {
    // Validate the form data
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'phone' => 'required|string|max:20',
        'subject' => 'nullable|string|max:255',
        'message' => 'required|string|max:1000',
        'recaptcha_token' => ['required', 'string', new \App\Rules\RecaptchaV3('contact')],
    ]);

    // Here you would typically save to database or send email
    // For now, we'll just return a success message

    return redirect()->back()->with('success', 'Thank you for your message! We will get back to you soon.');
})->name('contact.store');

// Newsletter subscription
Route::post('/newsletter/subscribe', function (Illuminate\Http\Request $request) {
    $request->validate([
        'email' => ['required', 'email', 'max:255'],
        'recaptcha_token' => ['required', 'string', new \App\Rules\RecaptchaV3('newsletter')],
    ]);
    return redirect()->back()->with('success', 'Thank you for subscribing!');
})->name('newsletter.subscribe');

// Donation form submission
Route::post('/donation', [DonationController::class, 'store'])
    ->middleware('throttle:3,1') // 3 attempts per minute
    ->name('donation.store');

// Donation login route
Route::post('/donation/login', [DonationController::class, 'login'])
    ->middleware('throttle:5,1') // 5 attempts per minute
    ->name('donation.login');

Route::post('/donation/logout', [DonationController::class, 'logout'])
    ->name('donation.logout');

// Payment Routes - CSRF exempt routes
Route::prefix('payment')->name('payment.')->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class])->group(function () {
    Route::match(['GET', 'POST'], '/return', [PaymentController::class, 'handleReturn'])->name('return');
    Route::post('/callback', [PaymentController::class, 'handleCallback'])->name('callback');
    Route::post('/kiplepay/webhook', [PaymentController::class, 'handleWebhook'])->name('webhook'); // Add webhook route here
    Route::post('/query-status', [PaymentController::class, 'queryStatus'])->name('query-status');
    Route::post('/refund', [PaymentController::class, 'processRefund'])->name('refund');
});

// Public Static Pages
Route::get('/pages/{slug}', [PageController::class, 'showBySlug'])->name('pages.show');
// Friendly legal URLs
Route::get('/terms-and-conditions', function () {
    $page = Page::published()->where('slug', 'terms-and-conditions')->first();
    abort_unless($page, 404);
    return app(PageController::class)->showBySlug('terms-and-conditions');
})->name('terms');
Route::get('/privacy-policy', function () {
    $page = Page::published()->where('slug', 'privacy-policy')->first();
    abort_unless($page, 404);
    return app(PageController::class)->showBySlug('privacy-policy');
})->name('privacy');

// Payment Routes - Regular routes (with CSRF)
Route::prefix('payment')->name('payment.')->group(function () {
    Route::post('/process', [PaymentController::class, 'processPayment'])->name('process');
    Route::get('/result', [PaymentController::class, 'showResult'])->name('result');
    Route::get('/test-info', [PaymentController::class, 'showTestInfo'])->name('test-info');
    Route::get('/fpx-status', [PaymentController::class, 'getFpxStatus'])->name('fpx-status');
});

// Comment form submission
Route::post('/comment', [App\Http\Controllers\CommentController::class, 'store'])->name('comment.store');

// Removed volunteer form submission route

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle.login:5,15');

    // Password Reset Routes
    Route::get('/forgot-password', [PasswordResetController::class, 'showRequestForm'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'resetPassword'])->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/profile', [AuthController::class, 'showProfile'])->name('profile');
    Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
    Route::get('/change-password', [AuthController::class, 'showChangePasswordForm'])->name('change-password');
    Route::put('/change-password', [AuthController::class, 'changePassword'])->name('change-password.update');
    Route::post('/profile/theme', [AuthController::class, 'updateTheme'])->name('profile.theme');
});


// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        $totalDonations = \App\Models\Donation::where('status', '!=', 'pending_authorization')->count();
        $totalDonationAmount = \App\Models\Donation::whereIn('status', ['completed', 'success'])->sum('amount');
        $totalDonors = \App\Models\Donor::count();
        $activeCampaigns = \App\Models\Campaign::where('status', 'active')->count();
        $recentDonations = \App\Models\Donation::with(['donor', 'campaign'])
            ->where('status', '!=', 'pending_authorization')
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalDonations',
            'totalDonationAmount',
            'totalDonors',
            'activeCampaigns',
            'recentDonations'
        ));
    })->name('dashboard');

    // User Management
    Route::resource('users', UserController::class);
    Route::post('/users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset-password');
    Route::post('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');

    // Role Management
    Route::resource('roles', RoleController::class);

    // Donation Management
    Route::resource('donations', \App\Http\Controllers\Admin\DonationController::class);
    Route::get('/donations/transactions', [\App\Http\Controllers\Admin\DonationController::class, 'transactions'])->name('donations.transactions');
    Route::post('/donations/{donation}/sync-status', [\App\Http\Controllers\Admin\DonationController::class, 'syncStatus'])->name('donations.sync-status');
    Route::post('/donations/{donation}/stop-recurring', [\App\Http\Controllers\Admin\DonationController::class, 'stopRecurring'])->name('donations.stop-recurring'); // Add Stop Recurring route
    Route::match(['GET', 'POST'], '/donations/export', [\App\Http\Controllers\Admin\DonationController::class, 'export'])->name('donations.export');
    Route::get('/donations/{donation}/receipt', [\App\Http\Controllers\Admin\DonationController::class, 'receipt'])->name('donations.receipt');

    // Recurring Donation Management
    Route::get('/recurring-donations', [\App\Http\Controllers\Admin\RecurringDonationController::class, 'index'])->name('recurring-donations.index');
    Route::get('/recurring-donations/{id}', [\App\Http\Controllers\Admin\RecurringDonationController::class, 'show'])->name('recurring-donations.show');
    Route::post('/recurring-donations/{id}/stop', [\App\Http\Controllers\Admin\RecurringDonationController::class, 'stop'])->name('recurring-donations.stop');

    // Donor Management
    Route::resource('donors', \App\Http\Controllers\Admin\DonorController::class);
    Route::post('/donors/{donor}/toggle-status', [\App\Http\Controllers\Admin\DonorController::class, 'toggleStatus'])->name('donors.toggle-status');

    // Campaign Management
    Route::resource('campaigns', \App\Http\Controllers\Admin\CampaignController::class);
    Route::post('/campaigns/{campaign}/toggle-status', [\App\Http\Controllers\Admin\CampaignController::class, 'toggleStatus'])->name('campaigns.toggle-status');
    Route::post('/campaigns/{campaign}/update-status', [\App\Http\Controllers\Admin\CampaignController::class, 'updateStatus'])->name('campaigns.update-status');
    Route::post('/campaigns/upload-description-image', [\App\Http\Controllers\Admin\CampaignController::class, 'uploadDescriptionImage'])->name('campaigns.upload-description-image');

    // Static Pages Management
    Route::resource('pages', AdminPageController::class)->except(['show']);

    // Settings Management
    Route::get('/settings', [App\Http\Controllers\Admin\SettingsController::class, 'index'])->name('settings.index');
    Route::put('/settings', [App\Http\Controllers\Admin\SettingsController::class, 'update'])->name('settings.update');
    Route::post('/settings/reset', [App\Http\Controllers\Admin\SettingsController::class, 'reset'])->name('settings.reset');

    // Payment Methods Management
    Route::get('/payment-methods', [App\Http\Controllers\Admin\PaymentMethodController::class, 'index'])->name('payment-methods.index');
    Route::get('/payment-methods/{paymentMethod}', [App\Http\Controllers\Admin\PaymentMethodController::class, 'show'])->name('payment-methods.show');
    Route::put('/payment-methods/{paymentMethod}', [App\Http\Controllers\Admin\PaymentMethodController::class, 'update'])->name('payment-methods.update');
    Route::post('/payment-methods/{paymentMethod}/toggle', [App\Http\Controllers\Admin\PaymentMethodController::class, 'toggleStatus'])->name('payment-methods.toggle');
    Route::post('/payment-methods/bulk-update', [App\Http\Controllers\Admin\PaymentMethodController::class, 'bulkUpdate'])->name('payment-methods.bulk-update');
    Route::post('/payment-methods/update-order', [App\Http\Controllers\Admin\PaymentMethodController::class, 'updateOrder'])->name('payment-methods.update-order');
    Route::get('/payment-methods/statistics/data', [App\Http\Controllers\Admin\PaymentMethodController::class, 'statistics'])->name('payment-methods.statistics');
    Route::post('/payment-methods/sync', [App\Http\Controllers\Admin\PaymentMethodController::class, 'sync'])->name('payment-methods.sync');

    Route::get('volunteers/export', [AdminVolunteerController::class, 'export'])
        ->name('volunteers.export');
    Route::get('volunteers', [AdminVolunteerController::class, 'index'])
        ->name('volunteers.index');
    Route::get('volunteers/{id}', [AdminVolunteerController::class, 'show'])
        ->name('volunteers.show');
    Route::post('volunteers/{id}/status', [AdminVolunteerController::class, 'updateStatus'])
        ->name('volunteers.status');



    Route::get('partners/export', [AdminPartnerController::class, 'export'])
        ->name('partners.export');
    Route::get('partners', [AdminPartnerController::class, 'index'])
        ->name('partners.index');
    Route::get('partners/{id}', [AdminPartnerController::class, 'show'])
        ->name('partners.show');
    Route::post('partners/{id}/status', [AdminPartnerController::class, 'updateStatus'])
        ->name('partners.status');
});

// Test Vuexy Integration
Route::get('/test-vuexy', function () {
    return view('test-vuexy');
})->name('test.vuexy');

// Test Admin Menu Data
Route::get('/test-menu', function () {
    $menuData = [json_decode(file_get_contents(resource_path('menu/adminMenu.json')))];
    return response()->json($menuData);
})->name('test.menu');

// Management Routes
Route::middleware(['auth', 'role:management'])->prefix('management')->name('management.')->group(function () {
    Route::get('/dashboard', function () {
        return view('management.dashboard');
    })->name('dashboard');
});

// Removed volunteer dashboard routes
