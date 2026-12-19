<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\AboutActivity;
use App\Models\AboutCoreValue;
use App\Models\AboutDocument;
use App\Models\AboutStat;
use App\Models\CommitteeMember;
use App\Models\Setting;
use App\Models\SubCommittee;

class AboutController extends Controller
{
    /**
     * Display the main About page
     */
    public function index()
    {
        $stats = AboutStat::active()->ordered()->get();
        $values = AboutCoreValue::active()->ordered()->get();
        $activities = AboutActivity::active()->ordered()->get();
        $documents = AboutDocument::active()->ordered()->get();

        $aboutSettings = Setting::whereIn('key', [
            'about_hero_title',
            'about_hero_subtitle',
            'about_intro_title',
            'about_intro_body_1',
            'about_intro_body_2',
        ])->pluck('value', 'key');

        return view('frontend.about.index', compact('stats', 'values', 'activities', 'documents', 'aboutSettings'));
    }

    public function mission()
    {
        $page = \App\Models\Page::where('slug', 'mission-vision')->first();

        return view('frontend.about.mission', compact('page'));
    }

    /**
     * Display the History page
     */
    public function history()
    {
        $page = \App\Models\Page::where('slug', 'history')->first();
        $historyItems = \App\Models\HistoryItem::active()->ordered()->timeline()->get();
        $valueCards = \App\Models\HistoryItem::active()->ordered()->valueCards()->get();

        return view('frontend.about.history', compact('page', 'historyItems', 'valueCards'));
    }

    /**
     * Display the Committees page
     */
    public function committees()
    {
        $executive = CommitteeMember::active()->category('executive')->get();
        $council = CommitteeMember::active()->category('council')->get();
        $staff = CommitteeMember::active()->category('staff')->get();
        $subCommittees = SubCommittee::active()->ordered()->get();
        $headings = Setting::getByGroup('committee');

        return view('frontend.about.committees', compact('executive', 'council', 'staff', 'subCommittees', 'headings'));
    }
}
