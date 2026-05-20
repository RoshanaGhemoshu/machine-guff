<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\YoutubeVideo;
use Illuminate\Http\Request;

class YoutubeVideoController extends Controller
{
    public function index()
    {
        $videos = YoutubeVideo::orderBy('sort_order')->get();
        return view('admin.youtube.index', compact('videos'));
    }

    public function create()
    {
        return view('admin.youtube.form', ['video' => new YoutubeVideo()]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'youtube_id' => 'required|string|max:20',
            'title'      => 'required|string|max:255',
            'channel'    => 'nullable|string|max:100',
            'avatar'     => 'nullable|string|max:500',
            'sort_order' => 'integer|min:0',
            'is_active'  => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        YoutubeVideo::create($validated);

        return redirect()->route('admin.youtube.index')
            ->with('success', 'Video added.');
    }

    public function edit(YoutubeVideo $youtube)
    {
        return view('admin.youtube.form', ['video' => $youtube]);
    }

    public function update(Request $request, YoutubeVideo $youtube)
    {
        $validated = $request->validate([
            'youtube_id' => 'required|string|max:20',
            'title'      => 'required|string|max:255',
            'channel'    => 'nullable|string|max:100',
            'avatar'     => 'nullable|string|max:500',
            'sort_order' => 'integer|min:0',
            'is_active'  => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $youtube->update($validated);

        return redirect()->route('admin.youtube.index')
            ->with('success', 'Video updated.');
    }

    public function destroy(YoutubeVideo $youtube)
    {
        $youtube->delete();
        return redirect()->route('admin.youtube.index')
            ->with('success', 'Video deleted.');
    }
}