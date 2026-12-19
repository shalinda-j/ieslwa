<?php

use App\Http\Controllers\Admin\AboutPageController;
use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\CarouselController;
use App\Http\Controllers\Admin\ChatbotController;
use App\Http\Controllers\Admin\CommitteeMemberController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EmailSubscriberController;
use App\Http\Controllers\Admin\EmailTemplateController;
use App\Http\Controllers\Admin\EventCategoryController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\HistoryController;
use App\Http\Controllers\Admin\IssueController;
use App\Http\Controllers\Admin\KnowledgeSpaceController;
use App\Http\Controllers\Admin\MemberApplicationController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\Admin\MembershipTypeController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\NewsletterController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PartnerApplicationController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\SecurityController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\SponsorController;
use App\Http\Controllers\Admin\SubCommitteeController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->middleware(['admin.access', 'ip.restrict'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Knowledge Space — in-app admin guide (book icon in the header)
    Route::get('/knowledge-space', [KnowledgeSpaceController::class, 'index'])->name('knowledge-space.index');

    // Carousel Management
    Route::resource('carousel', CarouselController::class);

    // Announcements Management
    Route::resource('announcements', AnnouncementController::class);
    Route::patch('announcements/{announcement}/toggle', [AnnouncementController::class, 'toggleStatus'])->name('announcements.toggle');

    // Members Management
    Route::resource('members', MemberController::class);
    Route::post('members/applications', [MemberController::class, 'storeApplication'])->name('members.store-application');
    Route::post('members/{member}/approve', [MemberController::class, 'approve'])->name('members.approve');
    Route::post('members/{member}/reject', [MemberController::class, 'reject'])->name('members.reject');
    Route::post('members/{member}/confirm-cancellation', [MemberController::class, 'confirmCancellation'])->name('members.confirm-cancellation');

    // Membership Types Management — referenced by the admin layout sidebar
    Route::resource('membership-types', MembershipTypeController::class)
        ->only(['index', 'edit', 'update']);

    // Member Applications Management
    Route::resource('applications', MemberApplicationController::class)
        ->only(['index', 'show']);
    Route::get('applications/{application}/cv', [MemberApplicationController::class, 'cv'])->name('applications.cv');
    Route::middleware('admin.access:privileged')->group(function () {
        Route::post('applications/{application}/approve', [MemberApplicationController::class, 'approve'])->name('applications.approve');
        Route::post('applications/{application}/reject', [MemberApplicationController::class, 'reject'])->name('applications.reject');
        Route::post('applications/{application}/cancel', [MemberApplicationController::class, 'cancel'])->name('applications.cancel');
        Route::delete('applications/{application}', [MemberApplicationController::class, 'destroy'])->name('applications.destroy');
    });

    // Events Management
    Route::resource('events', EventController::class);
    Route::post('event-categories', [EventCategoryController::class, 'store'])->name('event-categories.store');

    // Pages Management
    Route::resource('pages', PageController::class);

    // News Management
    Route::resource('news', NewsController::class);

    // Newsletter Management
    Route::resource('newsletters', NewsletterController::class);

    // Gallery Management
    Route::resource('gallery', GalleryController::class);
    Route::post('gallery/{gallery}/toggle', [GalleryController::class, 'toggleAlbum'])->name('gallery.albums.toggle');
    Route::post('gallery/{gallery}/images', [GalleryController::class, 'uploadImages'])->name('gallery.images.upload');
    Route::delete('gallery/images/{image}', [GalleryController::class, 'deleteImage'])->name('gallery.images.delete');

    // Gallery Videos (YouTube links)
    Route::post('gallery-videos', [GalleryController::class, 'storeVideo'])->name('gallery.videos.store');
    Route::delete('gallery-videos/{video}', [GalleryController::class, 'destroyVideo'])->name('gallery.videos.destroy');
    Route::patch('gallery-videos/{video}/toggle', [GalleryController::class, 'toggleVideo'])->name('gallery.videos.toggle');

    // Settings
    Route::middleware('admin.access:privileged')->group(function () {
        Route::get('settings', [SettingsController::class, 'index'])->name('settings.index');
        Route::put('settings', [SettingsController::class, 'update'])->name('settings.update');
    });

    // FAQs
    Route::resource('faqs', FaqController::class);

    // Sponsors
    Route::post('sponsors/settings', [SponsorController::class, 'updateSettings'])->name('sponsors.settings.update');
    Route::post('sponsors/page-settings', [SponsorController::class, 'updatePageSettings'])->name('sponsors.page-settings.update');
    Route::resource('sponsors', SponsorController::class);
    Route::post('sponsors/{sponsor}/toggle', [SponsorController::class, 'toggleStatus'])->name('sponsors.toggle');

    // Partner Applications (public "Become a Partner" enquiries)
    Route::resource('partner-applications', PartnerApplicationController::class)
        ->only(['index', 'show', 'destroy'])
        ->parameters(['partner-applications' => 'partner_application']);
    Route::post('partner-applications/{partner_application}/reviewing', [PartnerApplicationController::class, 'markReviewing'])->name('partner-applications.reviewing');
    Route::post('partner-applications/{partner_application}/approve', [PartnerApplicationController::class, 'approve'])->name('partner-applications.approve');
    Route::post('partner-applications/{partner_application}/reject', [PartnerApplicationController::class, 'reject'])->name('partner-applications.reject');

    // Users & Roles
    Route::middleware('admin.access:privileged')->group(function () {
        Route::delete('users/bulk-destroy', [UserController::class, 'bulkDestroy'])->name('users.bulk-destroy');
        Route::resource('users', UserController::class);
    });

    // Email Management
    Route::resource('email-templates', EmailTemplateController::class);
    Route::post('email-templates/{email_template}/test', [EmailTemplateController::class, 'sendTest'])->name('email-templates.test');

    Route::get('email-subscribers/export', [EmailSubscriberController::class, 'export'])->name('email-subscribers.export');
    Route::resource('email-subscribers', EmailSubscriberController::class)->except(['show', 'create', 'edit']);

    // Security
    Route::middleware('admin.access:privileged')->group(function () {
        Route::get('security', [SecurityController::class, 'index'])->name('security.index');
        Route::post('security/ip-restrictions', [SecurityController::class, 'storeIpRestriction'])->name('security.ip-restrictions.store');
        Route::delete('security/ip-restrictions/{id}', [SecurityController::class, 'destroyIpRestriction'])->name('security.ip-restrictions.destroy');
        Route::post('security/recaptcha', [SecurityController::class, 'updateRecaptchaSettings'])->name('security.recaptcha.update');
    });

    // Chatbot
    Route::get('chatbot', [ChatbotController::class, 'index'])->name('chatbot.index');
    Route::post('chatbot/settings', [ChatbotController::class, 'updateSettings'])
        ->middleware('admin.access:privileged')
        ->name('chatbot.update-settings');
    Route::get('chatbot/history', [ChatbotController::class, 'history'])->name('chatbot.history');

    // Menu Builder
    Route::get('menus/builder', [MenuController::class, 'builder'])->name('menus.builder');
    Route::get('menus/load/{location}', [MenuController::class, 'loadMenuByLocation'])->name('menus.load');
    Route::get('menus/item/{id}', [MenuController::class, 'getMenuItem'])->name('menus.item.get');
    Route::put('menus/item/{id}', [MenuController::class, 'updateMenuItem'])->name('menus.item.update');
    Route::delete('menus/item/{id}', [MenuController::class, 'deleteMenuItem'])->name('menus.item.delete');
    Route::post('menus/item/{id}/toggle', [MenuController::class, 'toggleItemVisibility'])->name('menus.item.toggle');
    Route::resource('menus', MenuController::class);
    Route::post('menus/{menu}/items', [MenuController::class, 'storeItem'])->name('menus.items.store');
    Route::put('menus/{menu}/items/reorder', [MenuController::class, 'reorderItems'])->name('menus.items.reorder');

    // Contact Management
    Route::get('contact', [ContactController::class, 'index'])->name('contact.index');
    Route::get('contact/info/{id}', [ContactController::class, 'getContactInfo'])->name('contact.info.get');
    Route::post('contact/info', [ContactController::class, 'storeInfo'])->name('contact.info.store');
    Route::put('contact/info/{id}', [ContactController::class, 'updateInfo'])->name('contact.info.update');
    Route::delete('contact/info/{id}', [ContactController::class, 'destroyInfo'])->name('contact.info.destroy');
    Route::get('contact/submissions', [ContactController::class, 'submissions'])->name('contact.submissions');
    Route::get('contact/show/{id}', [ContactController::class, 'show'])->name('contact.show');
    Route::get('contact/submissions/export', [ContactController::class, 'exportSubmissions'])->name('contact.submissions.export');
    Route::get('contact/submissions/{id}', [ContactController::class, 'getSubmission'])->name('contact.submissions.get');
    Route::post('contact/submissions/{id}/mark-read', [ContactController::class, 'markAsRead'])->name('contact.submissions.mark-read');
    Route::delete('contact/submissions/{id}', [ContactController::class, 'deleteSubmission'])->name('contact.submissions.delete');
    Route::get('contact/submissions/{id}/reply', [ContactController::class, 'showReplyForm'])->name('contact.submissions.reply.form');
    Route::post('contact/submissions/{id}/reply', [ContactController::class, 'replySubmission'])->name('contact.submissions.reply');

    // Committee Management
    Route::post('committee/settings', [CommitteeMemberController::class, 'updateSettings'])->name('committee.settings.update');
    Route::resource('committee', CommitteeMemberController::class);

    // Sub-Committee Management
    Route::get('sub-committees/create', [SubCommitteeController::class, 'create'])->name('sub-committees.create');
    Route::post('sub-committees', [SubCommitteeController::class, 'store'])->name('sub-committees.store');
    Route::get('sub-committees/{subCommittee}/edit', [SubCommitteeController::class, 'edit'])->name('sub-committees.edit');
    Route::put('sub-committees/{subCommittee}', [SubCommitteeController::class, 'update'])->name('sub-committees.update');
    Route::delete('sub-committees/{subCommittee}', [SubCommitteeController::class, 'destroy'])->name('sub-committees.destroy');
    Route::patch('sub-committees/{subCommittee}/toggle', [SubCommitteeController::class, 'toggle'])->name('sub-committees.toggle');

    // History Management
    Route::resource('history', HistoryController::class);
    Route::patch('history/{history}/toggle', [HistoryController::class, 'toggleStatus'])->name('history.toggle');

    // About Page Management
    Route::get('about-page', [AboutPageController::class, 'index'])->name('about-page.index');
    Route::post('about-page/settings', [AboutPageController::class, 'updateSettings'])->name('about-page.settings');

    // Stats
    Route::get('about-page/stats/create', [AboutPageController::class, 'createStat'])->name('about-page.stats.create');
    Route::post('about-page/stats', [AboutPageController::class, 'storeStat'])->name('about-page.stats.store');
    Route::get('about-page/stats/{stat}/edit', [AboutPageController::class, 'editStat'])->name('about-page.stats.edit');
    Route::put('about-page/stats/{stat}', [AboutPageController::class, 'updateStat'])->name('about-page.stats.update');
    Route::delete('about-page/stats/{stat}', [AboutPageController::class, 'destroyStat'])->name('about-page.stats.destroy');
    Route::patch('about-page/stats/{stat}/toggle', [AboutPageController::class, 'toggleStat'])->name('about-page.stats.toggle');

    // Core Values
    Route::get('about-page/values/create', [AboutPageController::class, 'createValue'])->name('about-page.values.create');
    Route::post('about-page/values', [AboutPageController::class, 'storeValue'])->name('about-page.values.store');
    Route::get('about-page/values/{value}/edit', [AboutPageController::class, 'editValue'])->name('about-page.values.edit');
    Route::put('about-page/values/{value}', [AboutPageController::class, 'updateValue'])->name('about-page.values.update');
    Route::delete('about-page/values/{value}', [AboutPageController::class, 'destroyValue'])->name('about-page.values.destroy');
    Route::patch('about-page/values/{value}/toggle', [AboutPageController::class, 'toggleValue'])->name('about-page.values.toggle');

    // Activities
    Route::get('about-page/activities/create', [AboutPageController::class, 'createActivity'])->name('about-page.activities.create');
    Route::post('about-page/activities', [AboutPageController::class, 'storeActivity'])->name('about-page.activities.store');
    Route::get('about-page/activities/{activity}/edit', [AboutPageController::class, 'editActivity'])->name('about-page.activities.edit');
    Route::put('about-page/activities/{activity}', [AboutPageController::class, 'updateActivity'])->name('about-page.activities.update');
    Route::delete('about-page/activities/{activity}', [AboutPageController::class, 'destroyActivity'])->name('about-page.activities.destroy');
    Route::patch('about-page/activities/{activity}/toggle', [AboutPageController::class, 'toggleActivity'])->name('about-page.activities.toggle');

    // Documents
    Route::get('about-page/documents/create', [AboutPageController::class, 'createDocument'])->name('about-page.documents.create');
    Route::post('about-page/documents', [AboutPageController::class, 'storeDocument'])->name('about-page.documents.store');
    Route::get('about-page/documents/{document}/edit', [AboutPageController::class, 'editDocument'])->name('about-page.documents.edit');
    Route::put('about-page/documents/{document}', [AboutPageController::class, 'updateDocument'])->name('about-page.documents.update');
    Route::delete('about-page/documents/{document}', [AboutPageController::class, 'destroyDocument'])->name('about-page.documents.destroy');
    Route::patch('about-page/documents/{document}/toggle', [AboutPageController::class, 'toggleDocument'])->name('about-page.documents.toggle');

    // Issue Management
    Route::resource('issues', IssueController::class);
    Route::post('issues/{issue}/assign', [IssueController::class, 'assign'])->name('issues.assign');
    Route::post('issues/{issue}/resolve', [IssueController::class, 'resolve'])->name('issues.resolve');
    Route::post('issues/{issue}/close', [IssueController::class, 'close'])->name('issues.close');

    // Profile Management (inside admin panel)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/profile/cancel-membership', [ProfileController::class, 'requestCancellation'])->name('profile.cancel-membership');
});
