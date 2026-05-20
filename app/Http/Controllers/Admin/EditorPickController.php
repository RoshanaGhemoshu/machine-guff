<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\EditorPick;
use Illuminate\Http\Request;

class EditorPickController extends Controller
{
    public function index()
    {
        $picks = EditorPick::with('article')->orderBy('sort_order')->get();
        return view('admin.editor-picks.index', compact('picks'));
    }

    public function create()
    {
        $articles = Article::orderBy('title')->get(['id', 'title', 'brand']);
        return view('admin.editor-picks.form', [
            'pick'     => new EditorPick(),
            'articles' => $articles,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'article_id' => 'required|exists:articles,id',
            'sort_order' => 'integer|min:0',
            'is_active'  => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        EditorPick::create($validated);

        return redirect()->route('admin.editor-picks.index')
            ->with('success', 'Editor pick added.');
    }

    public function edit(EditorPick $editorPick)
    {
        $articles = Article::orderBy('title')->get(['id', 'title', 'brand']);
        return view('admin.editor-picks.form', [
            'pick'     => $editorPick,
            'articles' => $articles,
        ]);
    }

    public function update(Request $request, EditorPick $editorPick)
    {
        $validated = $request->validate([
            'article_id' => 'required|exists:articles,id',
            'sort_order' => 'integer|min:0',
            'is_active'  => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $editorPick->update($validated);

        return redirect()->route('admin.editor-picks.index')
            ->with('success', 'Editor pick updated.');
    }

    public function destroy(EditorPick $editorPick)
    {
        $editorPick->delete();
        return redirect()->route('admin.editor-picks.index')
            ->with('success', 'Editor pick removed.');
    }
}