<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->get('q', '');

        $results = Article::where('title', 'like', "%{$query}%")
            ->orWhere('brand', 'like', "%{$query}%")
            ->orWhere('excerpt', 'like', "%{$query}%")
            ->latest('published_at')
            ->take(20)
            ->get();

        return view('pages.search', compact('results', 'query'));
    }

    public function suggestions(Request $request)
    {
        $query = $request->get('q', '');

        if (strlen($query) < 2) {
            return response()->json([]);
        }

        $results = Article::where('title', 'like', "%{$query}%")
            ->orWhere('brand', 'like', "%{$query}%")
            ->latest('published_at')
            ->take(6)
            ->get(['title', 'slug', 'brand', 'category']);

        return response()->json($results->map(fn($a) => [
            'label'    => $a->title,
            'slug'     => $a->slug,
            'brand'    => $a->brand,
            'category' => $a->category,
        ]));
    }
}