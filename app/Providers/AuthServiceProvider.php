<?php

namespace App\Providers;

use App\Models\Announcement;
use App\Models\Carousel;
use App\Models\CommitteeMember;
use App\Models\Event;
use App\Models\EventCategory;
use App\Models\Faq;
use App\Models\GalleryAlbum;
use App\Models\Issue;
use App\Models\Member;
use App\Models\News;
use App\Models\Newsletter;
use App\Models\Page;
use App\Models\Sponsor;
use App\Policies\AnnouncementPolicy;
use App\Policies\CarouselPolicy;
use App\Policies\CommitteeMemberPolicy;
use App\Policies\EventCategoryPolicy;
use App\Policies\EventPolicy;
use App\Policies\FaqPolicy;
use App\Policies\GalleryAlbumPolicy;
use App\Policies\IssuePolicy;
use App\Policies\MemberPolicy;
use App\Policies\NewsletterPolicy;
use App\Policies\NewsPolicy;
use App\Policies\PagePolicy;
use App\Policies\SponsorPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Member::class => MemberPolicy::class,
        Event::class => EventPolicy::class,
        Announcement::class => AnnouncementPolicy::class,
        Carousel::class => CarouselPolicy::class,
        CommitteeMember::class => CommitteeMemberPolicy::class,
        Faq::class => FaqPolicy::class,
        GalleryAlbum::class => GalleryAlbumPolicy::class,
        News::class => NewsPolicy::class,
        Page::class => PagePolicy::class,
        Sponsor::class => SponsorPolicy::class,
        Issue::class => IssuePolicy::class,
        Newsletter::class => NewsletterPolicy::class,
        EventCategory::class => EventCategoryPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();
    }
}
