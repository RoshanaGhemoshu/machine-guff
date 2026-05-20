<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Slide;
use Illuminate\Http\Request;

class SlideController extends Controller
{
    public function index()
    {
        $slides = Slide::orderBy('sort_order')->get();
        return view('admin.slides.index', compact('slides'));
    }

    public function create()
    {
        $articles = Article::orderBy('title')->get(['id', 'title']);
        return view('admin.slides.form', ['slide' => new Slide(), 'articles' => $articles]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'alt'        => 'nullable|string|max:255',
            'caption'    => 'nullable|string|max:255',
            'article_id' => 'nullable|exists:articles,id',
            'sort_order' => 'integer|min:0',
            'is_active'  => 'boolean',
            'img'        => 'required|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $validated['img']        = 'storage/' . $request->file('img')->store('slides', 'public');
        $validated['is_active']  = $request->boolean('is_active');

        Slide::create($validated);

        return redirect()->route('admin.slides.index')->with('success', 'Slide added.');
    }

    public function edit(Slide $slide)
    {
        $articles = Article::orderBy('title')->get(['id', 'title']);
        return view('admin.slides.form', compact('slide', 'articles'));
    }

    public function update(Request $request, Slide $slide)
    {
        $validated = $request->validate([
            'alt'        => 'nullable|string|max:255',
            'caption'    => 'nullable|string|max:255',
            'article_id' => 'nullable|exists:articles,id',
            'sort_order' => 'integer|min:0',
            'is_active'  => 'boolean',
            'img'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        if ($request->hasFile('img')) {
            $validated['img'] = 'storage/' . $request->file('img')->store('slides', 'public');
        } else {
            unset($validated['img']);
        }

        $validated['is_active'] = $request->boolean('is_active');

        $slide->update($validated);

        return redirect()->route('admin.slides.index')->with('success', 'Slide updated.');
    }

    public function destroy(Slide $slide)
    {
        $slide->delete();
        return redirect()->route('admin.slides.index')->with('success', 'Slide deleted.');
    }
}