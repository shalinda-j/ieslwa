<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Faq;

class FaqController extends Controller
{
    public function index()
    {
        $faqs = Faq::active()->ordered()->get()->groupBy('category');

        // Prepare FAQ schema data for AEO optimization
        $faqSchemaData = [];
        foreach ($faqs as $category => $categoryFaqs) {
            foreach ($categoryFaqs as $faq) {
                $faqSchemaData[] = [
                    'question' => $faq->question,
                    'answer' => $faq->answer,
                ];
            }
        }

        return view('frontend.faq.index', compact('faqs', 'faqSchemaData'));
    }
}
