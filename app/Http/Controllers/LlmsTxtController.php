<?php

namespace App\Http\Controllers;

use App\Services\SeoService;
use Illuminate\Http\Response;

class LlmsTxtController extends Controller
{
    /**
     * Serve /llms.txt — the emerging Generative Engine Optimization (GEO)
     * standard that hands AI crawlers (ChatGPT, Claude, Perplexity, Gemini)
     * a clean, structured Markdown summary of the site. Content is generated
     * from the editable SEO settings. Disabled via the Super Admin toggle.
     *
     * @see https://llmstxt.org
     */
    public function __invoke(SeoService $seo): Response
    {
        abort_unless($seo->llmsTxtEnabled(), 404);

        return response($seo->getLlmsTxt(), 200)
            ->header('Content-Type', 'text/markdown; charset=utf-8')
            ->header('Cache-Control', 'public, max-age=3600');
    }
}
