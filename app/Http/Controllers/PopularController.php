<?php

namespace App\Http\Controllers;

use App\Models\Article;

class PopularController extends Controller
{
    public function index()
    {
        $articles = Article::where('category', 'popular')
            ->latest('published_at')
            ->get();

        return view('pages.popular', compact('articles'));
    }
}