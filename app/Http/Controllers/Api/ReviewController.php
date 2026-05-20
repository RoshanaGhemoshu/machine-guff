<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(string $slug)
    {
        $article = Article::where('slug', $slug)->firstOrFail();

        $reviews = $article->reviews()
            ->where('is_visible', true)
            ->latest()
            ->get()
            ->map(fn($r) => [
                'id'         => $r->id,
                'name'       => $r->name,
                'rating'     => $r->rating,
                'comment'    => $r->comment,
                'created_at' => $r->created_at->diffForHumans(),
                'initial'    => strtoupper(substr($r->name, 0, 1)),
            ]);

        return response()->json([
            'success' => true,
            'reviews' => $reviews,
            'count'   => $reviews->count(),
        ]);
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
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors(),
            ], 422);
        }

        $review = $article->reviews()->create($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Thank you! Your review has been submitted.',
            'review'  => [
                'id'         => $review->id,
                'name'       => $review->name,
                'rating'     => $review->rating,
                'comment'    => $review->comment,
                'created_at' => $review->created_at->diffForHumans(),
                'initial'    => strtoupper(substr($review->name, 0, 1)),
            ],
        ], 201);
    }
}