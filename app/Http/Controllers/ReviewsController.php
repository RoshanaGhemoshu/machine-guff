<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewsController extends Controller
{
    public function index()
    {
        $articles = Article::where('category', 'review')
            ->latest('published_at')
            ->get();

        return view('pages.reviews', compact('articles'));
    }

   public function store(Request $request, string $slug)
{
    $article = Article::where('slug', $slug)->firstOrFail();

    $validator = \Validator::make($request->all(), [
        'name'    => 'required|string|max:100',
        'email'   => 'nullable|email|max:150',
        'rating'  => 'required|integer|min:1|max:5',
        'comment' => 'required|string|max:1000',
    ]);

    if ($validator->fails()) {
        return redirect()->route('article.show', $slug)
            ->withErrors($validator)
            ->withInput();
    }

    $article->reviews()->create($validator->validated());

    return redirect()->route('article.show', $slug)
        ->with('review_success', 'Thank you! Your review has been submitted.');
}
}