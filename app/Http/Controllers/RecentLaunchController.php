<?php

namespace App\Http\Controllers;

use App\Models\Article;

class RecentLaunchController extends Controller
{
    public function index()
    {
        $articles = Article::where('category', 'recent-launch')
            ->latest('published_at')
            ->get();

        return view('pages.recent-launch', compact('articles'));
    }
}