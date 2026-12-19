<?php

use App\Http\Controllers\Frontend\AboutController;
use App\Http\Controllers\Frontend\AnnouncementController;
use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Frontend\EventController;
use App\Http\Controllers\Frontend\FaqController;
use App\Http\Controllers\Frontend\GalleryController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\MembershipController;
use App\Http\Controllers\Frontend\NewsController;
use App\Http\Controllers\Frontend\NewsletterController;
use App\Http\Controllers\Frontend\PageController;
use App\Http\Controllers\Frontend\PartnerApplicationController;
use App\Http\Controllers\Frontend\SearchController;
use App\Http\Controllers\Frontend\SponsorController;
use App\Http\Controllers\HealthCheckController;
use App\Http\Controllers\LlmsTxtController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\SuperAdmin\AnalyticsController;
use App\Http\Controllers\SuperAdmin\Auth\LoginController;
use App\Http\Controllers\SuperAdmin\SettingsController;
use App\Http\Controllers\SuperAdmin\UserController;
use Illuminate\Support\Facades\Route;

// Sitemap for SEO and AI crawlers
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

// llms.txt for Generative Engine Optimization (AI crawlers)
Route::get('/llms.txt', LlmsTxtController::class)->name('llms');

// Frontend Routes
Route::get('/', [HomeController::class, 'index'])->name('home');

// About Routes
Route::prefix('about')->name('about.')->group(function () {
    Route::get('/', [AboutController::class, 'index'])->name('index');
    Route::get('/mission', [AboutController::class, 'mission'])->name('mission');
    Route::get('/history', [AboutController::class, 'history'])->name('history');
});
Route::get('/committees', [AboutController::class, 'committees'])->name('committees.index');

// Events Routes
Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/events/{slug}', [EventController::class, 'show'])->name('events.show');

// Membership Routes
Route::prefix('membership')->name('membership.')->group(function () {
    Route::get('/apply', [MembershipController::class, 'apply'])->name('apply');
    Route::post('/apply', [MembershipController::class, 'store'])
        ->middleware(['ip.blocklist:public_form', 'throttle:3,1', 'honeypot'])
        ->name('store');
    Route::get('/requirements', [MembershipController::class, 'entryRequirements'])->name('requirements');
    Route::get('/ethics', [MembershipController::class, 'codeOfEthics'])->name('ethics');
    Route::get('/verify/{id}/{hash}', [MembershipController::class, 'verifyEmail'])
        ->middleware('signed')
        ->name('verification.verify_member');
    Route::get('/cancel/{id}/{hash}', [MembershipController::class, 'cancel'])
        ->middleware('signed')
        ->name('cancel');
    Route::post('/cancel/{id}/{hash}', [MembershipController::class, 'confirmCancellation'])
        ->middleware('signed')
        ->name('cancel.confirm');
});

// News Routes
Route::get('/news', [NewsController::class, 'index'])->name('news.index');
Route::get('/news/{slug}', [NewsController::class, 'show'])->name('news.show');

// Gallery Routes
Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');
Route::get('/gallery/{album}', [GalleryController::class, 'album'])->name('gallery.album');

// Search Route
Route::get('/search', [SearchController::class, 'index'])
    ->middleware('throttle:30,1')
    ->name('search');

// Contact Routes
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware(['ip.blocklist:public_form', 'throttle:5,1', 'honeypot'])
    ->name('contact.store');

// FAQ Routes
Route::get('/faq', [FaqController::class, 'index'])->name('faq.index');

// Newsletter Routes
Route::get('/newsletters', [NewsletterController::class, 'index'])->name('newsletters.index');
Route::get('/newsletters/{newsletter}', [NewsletterController::class, 'show'])->name('newsletters.show');

// Announcement detail (must be before /{slug} catch-all)
Route::get('/announcements/{announcement}', [AnnouncementController::class, 'show'])
    ->name('announcements.show');

// Sponsors page (must be before /{slug} catch-all)
Route::get('/sponsors', [SponsorController::class, 'index'])->name('sponsors.index');

// Become a Partner application form (must be before /{slug} catch-all)
Route::get('/become-a-partner', [PartnerApplicationController::class, 'create'])->name('partners.apply');
Route::post('/become-a-partner', [PartnerApplicationController::class, 'store'])
    ->middleware(['ip.blocklist:public_form', 'throttle:3,1', 'honeypot'])
    ->name('partners.store');
Route::get('/become-a-partner/thank-you', [PartnerApplicationController::class, 'thankYou'])->name('partners.thank-you');

// Deep readiness check (must be before /{slug} catch-all)
Route::get('/health', HealthCheckController::class)->name('health.deep');

// Include Auth Routes (before dynamic page route to avoid /{slug} catching /login, /register, etc.)
require __DIR__.'/auth.php';

// Profile Routes - redirect to admin profile for authenticated admin users
Route::middleware('auth')->group(function () {
    Route::get('/profile', function () {
        return redirect()->route('admin.profile.edit');
    })->name('profile.edit');
});

// Dynamic Pages (Must be last to avoid conflicts)
Route::get('/{slug}', [PageController::class, 'show'])->name('page.show');

// Include Admin Routes
require __DIR__.'/admin.php';

// Super Admin Routes
Route::prefix('super-admin')->name('super-admin.')->middleware('ip.restrict')->group(function () {
    // Guest routes
    Route::middleware('guest:super_admin')->group(function () {
        Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
        Route::post('login', [LoginController::class, 'login'])
            ->middleware('throttle:5,1') // 5 attempts per minute
            ->name('login.store');
    });

    // Authenticated routes
    Route::middleware('auth:super_admin')->group(function () {
        Route::get('dashboard', [AnalyticsController::class, 'index'])->name('dashboard');

        Route::delete('users/bulk-destroy', [UserController::class, 'bulkDestroy'])->name('users.bulk-destroy');
        Route::resource('users', UserController::class);
        Route::patch('users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');

        Route::get('settings', [SettingsController::class, 'index'])->name('settings.index');
        Route::put('settings', [SettingsController::class, 'update'])->name('settings.update');
        Route::post('settings/test-email', [SettingsController::class, 'testEmail'])->name('settings.test-email');

        // SEO / AEO / GEO / LEO discoverability settings
        Route::get('seo', [SettingsController::class, 'seo'])->name('seo.index');
        Route::put('seo', [SettingsController::class, 'updateSeo'])->name('seo.update');

        // Site Status / Maintenance mode ("Under Construction")
        Route::get('site-status', [SettingsController::class, 'siteStatus'])->name('site-status.index');
        Route::put('site-status', [SettingsController::class, 'updateSiteStatus'])->name('site-status.update');

        Route::post('logout', [LoginController::class, 'logout'])->name('logout');
    });
});
