<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $query = Article::query();

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('brand', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('type')) {
            $query->where('category', $request->type);
        }

        $articles = $query->latest()->paginate(15)->withQueryString();

        return view('admin.articles.index', compact('articles'));
    }

    public function create()
    {
        return view('admin.articles.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'slug'         => 'nullable|string|unique:articles,slug',
            'brand'        => 'required|string|max:100',
            'brand_color'  => 'required|string|max:20',
            'excerpt'      => 'nullable|string|max:500',
            'body'         => 'nullable|string',
            'thumbnail'    => 'required|image|mimes:jpg,jpeg,png,webp|max:4096',
            'img_color'    => 'nullable|string|max:20',
            'is_featured'  => 'boolean',
            'type'         => 'required|in:recent,trending,popular,review,editor-pick',
            'published_at' => 'nullable|date',
        ]);

        $validated['thumbnail']    = 'storage/' . $request->file('thumbnail')->store('thumbnails', 'public');
        $validated['slug']         = $validated['slug'] ?: Str::slug($validated['title']) . '-' . Str::random(5);
        $validated['is_featured']  = $request->boolean('is_featured');
        $validated['category']     = $this->mapTypeToCategory($validated['type']);
        $validated['published_at'] = $validated['published_at'] ?? now();

        unset($validated['type']);

        Article::create($validated);

        return redirect()->route('admin.articles.index')
            ->with('success', 'Article created successfully.');
    }

    public function edit(Article $article)
    {
        return view('admin.articles.edit', compact('article'));
    }

    public function update(Request $request, Article $article)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'slug'         => 'nullable|string|unique:articles,slug,' . $article->id,
            'brand'        => 'required|string|max:100',
            'brand_color'  => 'required|string|max:20',
            'excerpt'      => 'nullable|string|max:500',
            'body'         => 'nullable|string',
            'thumbnail'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'img_color'    => 'nullable|string|max:20',
            'is_featured'  => 'boolean',
            'type'         => 'required|in:recent,trending,popular,review,editor-pick',
            'published_at' => 'nullable|date',
        ]);

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = 'storage/' . $request->file('thumbnail')
                ->store('thumbnails', 'public');
        } else {
            unset($validated['thumbnail']);
        }

        $validated['slug']         = empty($validated['slug'])
            ? Str::slug($validated['title']) . '-' . Str::random(5)
            : $validated['slug'];
        $validated['is_featured']  = $request->boolean('is_featured');
        $validated['category']     = $this->mapTypeToCategory($validated['type']);
        $validated['published_at'] = $validated['published_at'] ?? $article->published_at ?? now();

        unset($validated['type']);

        $article->update($validated);

        return redirect()->route('admin.articles.index')
            ->with('success', 'Article updated successfully.');
    }

    public function destroy(Article $article)
    {
        $article->delete();

        return redirect()->route('admin.articles.index')
            ->with('success', 'Article deleted.');
    }

    private function mapTypeToCategory(string $type): string
    {
        return match($type) {
            'recent'      => 'recent-launch',
            'trending'    => 'trending',
            'popular'     => 'popular',
            'review'      => 'review',
            'editor-pick' => 'editor-pick',
            default       => $type,
        };
    }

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