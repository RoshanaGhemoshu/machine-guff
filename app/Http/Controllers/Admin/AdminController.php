<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Slide;
use App\Models\EditorPick;
use App\Models\YoutubeVideo;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'articles'      => Article::count(),
            'slides'        => Slide::count(),
            'editor_picks'  => EditorPick::count(),
            'youtube_videos'=> YoutubeVideo::count(),
            'reviews' => \App\Models\Review::count(),
        ];

        $recentArticles = Article::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentArticles'));
    }
}