<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\GalleryAlbum;
use App\Models\News;
use App\Models\Newsletter;
use App\Models\Page;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    /**
     * Generate XML sitemap for search engines and AI crawlers
     * Enhanced with image extensions for GEO optimization
     */
    public function index(): Response
    {
        $urls = $this->collectUrls();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"'."\n";
        $xml .= '         xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">'."\n";

        foreach ($urls as $url) {
            $xml .= '  <url>'."\n";
            $xml .= '    <loc>'.htmlspecialchars($url['loc']).'</loc>'."\n";

            if (isset($url['lastmod'])) {
                $xml .= '    <lastmod>'.$url['lastmod'].'</lastmod>'."\n";
            }

            $xml .= '    <changefreq>'.($url['changefreq'] ?? 'monthly').'</changefreq>'."\n";
            $xml .= '    <priority>'.($url['priority'] ?? '0.5').'</priority>'."\n";

            // Add image extension for GEO/visual search optimization
            if (isset($url['images'])) {
                foreach ($url['images'] as $image) {
                    $xml .= '    <image:image>'."\n";
                    $xml .= '      <image:loc>'.htmlspecialchars($image['loc']).'</image:loc>'."\n";
                    if (isset($image['title'])) {
                        $xml .= '      <image:title>'.htmlspecialchars($image['title']).'</image:title>'."\n";
                    }
                    if (isset($image['caption'])) {
                        $xml .= '      <image:caption>'.htmlspecialchars($image['caption']).'</image:caption>'."\n";
                    }
                    $xml .= '    </image:image>'."\n";
                }
            }

            $xml .= '  </url>'."\n";
        }

        $xml .= '</urlset>';

        return response($xml, 200)
            ->header('Content-Type', 'application/xml')
            ->header('Cache-Control', 'public, max-age=3600');
    }

    /**
     * Collect all URLs for the sitemap
     */
    protected function collectUrls(): array
    {
        $urls = [];

        // Homepage with OG image
        $urls[] = [
            'loc' => url('/'),
            'lastmod' => $this->latestContentUpdate(),
            'changefreq' => 'daily',
            'priority' => '1.0',
            'images' => [
                ['loc' => asset('images/og-default.jpg'), 'title' => 'IESL WA - Institution of Engineers Sri Lanka Western Australia'],
            ],
        ];

        $publishedMembershipPages = [];
        if (class_exists(Page::class)) {
            try {
                $publishedMembershipPages = Page::whereIn('slug', ['entry-requirements', 'code-of-ethics'])
                    ->where('status', 'published')
                    ->pluck('slug')
                    ->toArray();
            } catch (\Throwable $e) {
                $publishedMembershipPages = [];
            }
        }

        // Static pages (membership requirements/ethics only when published)
        $staticPages = [
            ['route' => 'about.index', 'priority' => '0.8', 'title' => 'About IESL WA'],
            ['route' => 'about.mission', 'priority' => '0.7', 'title' => 'Mission & Vision'],
            ['route' => 'about.history', 'priority' => '0.7', 'title' => 'Our History'],
            ['route' => 'committees.index', 'priority' => '0.7', 'title' => 'Committees'],
            ['route' => 'sponsors.index', 'priority' => '0.7', 'title' => 'Our Sponsors & Partners'],
            ['route' => 'events.index', 'priority' => '0.9', 'title' => 'Events & Programs'],
            ['route' => 'news.index', 'priority' => '0.9', 'title' => 'News & Updates'],
            ['route' => 'newsletters.index', 'priority' => '0.8', 'title' => 'Newsletters'],
            ['route' => 'gallery.index', 'priority' => '0.8', 'title' => 'Photo Gallery'],
            ['route' => 'membership.apply', 'priority' => '0.8', 'title' => 'Apply for Membership'],
            ['route' => 'partners.apply', 'priority' => '0.7', 'title' => 'Become a Partner'],
            ['route' => 'contact', 'priority' => '0.7', 'title' => 'Contact Us'],
            ['route' => 'faq.index', 'priority' => '0.7', 'title' => 'FAQs'],
        ];

        if (in_array('entry-requirements', $publishedMembershipPages, true)) {
            $staticPages[] = ['route' => 'membership.requirements', 'priority' => '0.7', 'title' => 'Membership Eligibility'];
        }
        if (in_array('code-of-ethics', $publishedMembershipPages, true)) {
            $staticPages[] = ['route' => 'membership.ethics', 'priority' => '0.6', 'title' => 'Code of Professional Ethics'];
        }

        foreach ($staticPages as $page) {
            if (\Route::has($page['route'])) {
                $urls[] = [
                    'loc' => route($page['route']),
                    'changefreq' => 'weekly',
                    'priority' => $page['priority'],
                ];
            }
        }

        // Dynamic Events with images
        if (class_exists(Event::class)) {
            try {
                $events = Event::where('status', 'published')->orderByDesc('updated_at')->get();
                foreach ($events as $event) {
                    $urlData = [
                        'loc' => route('events.show', $event->slug ?? $event->id),
                        'lastmod' => $event->updated_at?->toDateString(),
                        'changefreq' => 'weekly',
                        'priority' => '0.7',
                    ];

                    if ($event->featured_image) {
                        $urlData['images'] = [
                            ['loc' => asset('storage/'.$event->featured_image), 'title' => $event->title],
                        ];
                    }

                    $urls[] = $urlData;
                }
            } catch (\Exception $e) {
                // Model or table doesn't exist, skip
            }
        }

        // Dynamic News (published only) with images
        if (class_exists(News::class)) {
            try {
                $news = News::where('status', 'published')
                    ->whereNotNull('published_at')
                    ->where('published_at', '<=', now())
                    ->orderByDesc('updated_at')
                    ->get();
                foreach ($news as $article) {
                    $urlData = [
                        'loc' => route('news.show', $article->slug ?? $article->id),
                        'lastmod' => $article->updated_at?->toDateString(),
                        'changefreq' => 'weekly',
                        'priority' => '0.7',
                    ];

                    if ($article->featured_image) {
                        $urlData['images'] = [
                            ['loc' => asset('storage/'.$article->featured_image), 'title' => $article->title],
                        ];
                    }

                    $urls[] = $urlData;
                }
            } catch (\Exception $e) {
                // Model or table doesn't exist, skip
            }
        }

        // Active Newsletters
        if (class_exists(Newsletter::class)) {
            try {
                $newsletters = Newsletter::where('is_active', true)->orderByDesc('year')->get();
                foreach ($newsletters as $newsletter) {
                    $urls[] = [
                        'loc' => route('newsletters.show', $newsletter),
                        'lastmod' => $newsletter->updated_at?->toDateString(),
                        'changefreq' => 'monthly',
                        'priority' => '0.6',
                    ];
                }
            } catch (\Exception $e) {
                // skip
            }
        }

        // Gallery Albums with images
        if (class_exists(GalleryAlbum::class)) {
            try {
                $albums = GalleryAlbum::where('is_active', true)->orderByDesc('updated_at')->get();
                foreach ($albums as $album) {
                    $urlData = [
                        'loc' => route('gallery.album', $album->id),
                        'lastmod' => $album->updated_at?->toDateString(),
                        'changefreq' => 'monthly',
                        'priority' => '0.6',
                    ];

                    $cover = $album->getCoverImageUrl();
                    if ($cover !== '') {
                        $urlData['images'] = [
                            ['loc' => $cover, 'title' => $album->name, 'caption' => $album->description],
                        ];
                    }

                    $urls[] = $urlData;
                }
            } catch (\Exception $e) {
                // Model or table doesn't exist, skip
            }
        }

        // Dynamic Pages
        if (class_exists(Page::class)) {
            try {
                $pages = Page::where('status', 'published')->get();
                foreach ($pages as $page) {
                    $urls[] = [
                        'loc' => route('page.show', $page->slug),
                        'lastmod' => $page->updated_at?->toDateString(),
                        'changefreq' => 'monthly',
                        'priority' => '0.5',
                    ];
                }
            } catch (\Exception $e) {
                // Model or table doesn't exist, skip
            }
        }

        return $urls;
    }

    /**
     * Most recent content update timestamp for the homepage lastmod, or today.
     */
    protected function latestContentUpdate(): string
    {
        $timestamps = [];

        foreach ([Event::class, News::class, GalleryAlbum::class, Page::class] as $model) {
            if (class_exists($model)) {
                try {
                    $max = $model::max('updated_at');
                    if ($max) {
                        $timestamps[] = $max;
                    }
                } catch (\Throwable $e) {
                    // skip
                }
            }
        }

        return $timestamps !== []
            ? \Carbon\Carbon::parse(max($timestamps))->toDateString()
            : now()->toDateString();
    }
}
