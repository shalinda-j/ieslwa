<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Str;

/**
 * In-app "Knowledge Space" — renders the complete admin guide as a polished,
 * scrollable, searchable document inside the Admin panel.
 *
 * The guide source lives at resources/markdown/admin-guide.md (a deploy-safe
 * copy that always ships with the app via resource_path()). It is parsed to
 * HTML with league/commonmark, the redundant inline table-of-contents is
 * stripped (a sticky sidebar TOC replaces it), and heading anchors are injected
 * so the sidebar TOC and section search can deep-link to each section.
 */
class KnowledgeSpaceController extends Controller
{
    public function index()
    {
        $html = '';
        $toc = [];
        $updatedAt = null;

        $markdown = $this->loadGuideMarkdown();

        if ($markdown !== null) {
            // Surface the "Last updated:" stamp from the doc header.
            if (preg_match('/Last updated:\*?\*?\s*:?\s*([^\n]+)/i', $markdown, $m)) {
                $updatedAt = trim($m[1], " \t*");
            }

            // Drop the manual "Table of contents" block — the sticky sidebar TOC
            // replaces it, so we don't render a second (and stale-anchored) list.
            $markdown = preg_replace('/## Table of contents.*?(?=## 1\.)/s', '', $markdown);

            $html = (string) Str::markdown($markdown, [
                'html_input' => 'strip',
                'allow_unsafe_links' => false,
            ]);

            // Inject id anchors on every heading + build the sidebar TOC from them.
            $html = preg_replace_callback(
                '/<(h[1-3])>(.*?)<\/\1>/s',
                function ($m) use (&$toc) {
                    [$full, $tag, $inner] = $m;
                    $text = trim(html_entity_decode(strip_tags($inner), ENT_QUOTES));
                    $id = Str::slug($text);

                    $toc[] = [
                        'level' => (int) ltrim($tag, 'h'),
                        'id' => $id,
                        'text' => $text,
                    ];

                    return '<' . $tag . ' id="' . e($id) . '" class="guide-anchor scroll-mt-24">' . $inner . '</' . $tag . '>';
                },
                $html
            );
        }

        return view('admin.knowledge-space.index', compact('html', 'toc', 'updatedAt'));
    }

    /**
     * Load the guide markdown from a deploy-safe location, with a fallback.
     */
    protected function loadGuideMarkdown(): ?string
    {
        $paths = [
            resource_path('markdown/admin-guide.md'),
            base_path('docs/admin-panel-complete-guide.md'),
        ];

        foreach ($paths as $path) {
            if (is_file($path)) {
                return file_get_contents($path) ?: null;
            }
        }

        return null;
    }
}
