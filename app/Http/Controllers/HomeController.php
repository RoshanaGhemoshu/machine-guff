<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use App\Models\Article;
use App\Models\YoutubeVideo;
use App\Models\EditorPick;
use App\Models\Slide;
use App\Models\SocialMediaSetting;

class HomeController extends Controller
{
    public function index(): View
    {
        $heroSlides = Slide::with('article')
            ->where('is_active', true)
            ->orderBy('sort_order')
             ->take(3)
            ->get();

        $slides = $heroSlides->map(function ($s) {
            $arr = $s->toArray();
            $arr['article_slug'] = $s->article?->slug;
            return $arr;
        })->toArray();

        $captions = $heroSlides->pluck('caption')->toArray();

        $socialMedia      = SocialMediaSetting::all()->keyBy('platform');
        $featuredStory    = Article::where('category', 'popular')->where('is_featured', true)->latest('published_at')->first();
        $recentArticles   = Article::where('category', 'recent-launch')->latest('published_at')->take(4)->get();
        $trendingArticles = Article::where('category', 'trending')->latest('published_at')->take(4)->get();
        $popularStories   = Article::where('category', 'popular')->where('is_featured', false)->latest('published_at')->take(4)->get();
        $reviews          = Article::where('category', 'review')->latest('published_at')->take(7)->get();

        $editorPicks = EditorPick::with('article')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->take(3)
            ->get();

        $youtubeVideos = YoutubeVideo::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('home', compact(
            'slides', 'captions', 'featuredStory', 'recentArticles',
            'trendingArticles', 'popularStories', 'reviews',
            'editorPicks', 'youtubeVideos', 'socialMedia',
        ));
    }
}