<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Review;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function show(string $slug)
    {
        $article = Article::where('slug', $slug)->firstOrFail();

        $reviews = $article->reviews()->where('is_visible', true)->latest()->get();

        $related = Article::where('category', $article->category)
            ->where('slug', '!=', $slug)
            ->latest('published_at')
            ->take(4)
            ->get();

        $moreBrand = Article::where('brand', $article->brand)
            ->where('slug', '!=', $slug)
            ->whereNotIn('slug', $related->pluck('slug'))
            ->latest('published_at')
            ->take(4)
            ->get();

        return view('pages.article', compact('article', 'related', 'moreBrand', 'reviews'));
    }
}