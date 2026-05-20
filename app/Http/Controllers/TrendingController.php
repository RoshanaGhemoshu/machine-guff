<?php

namespace App\Http\Controllers;

use App\Models\Article;

class TrendingController extends Controller
{
    public function index()
    {
        $articles = Article::where('category', 'trending')
            ->latest('published_at')
            ->get();

        return view('pages.trending', compact('articles'));
    }
}