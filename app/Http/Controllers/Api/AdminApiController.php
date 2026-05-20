<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\HeroSlide;
use App\Models\YoutubeVideo;
use App\Models\EditorPick;
use App\Models\SocialMediaSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminApiController extends Controller
{
    public function homepage()
    {
        return response()->json([
            'hero_slides'    => HeroSlide::orderBy('sort_order')->get(),
            'articles'       => Article::latest()->get(),
            'youtube_videos' => YoutubeVideo::orderBy('sort_order')->get(),
            'editor_picks'   => EditorPick::with('article')->orderBy('sort_order')->get(),
            'social_media'   => SocialMediaSetting::all()->keyBy('platform'),
        ]);
    }

    // ── Articles ──────────────────────────────────────────────────────────────

    public function storeArticle(Request $request)
    {
        $data = $request->only([
            'title','excerpt','category','brand','brand_color',
            'is_featured','published_at','body','img_color'
        ]);

        $data['slug']         = Str::slug($data['title']) . '-' . Str::random(5);
        $data['published_at'] = $data['published_at'] ?? now();
        $data['is_featured']  = filter_var($data['is_featured'] ?? false, FILTER_VALIDATE_BOOLEAN);

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = '/' . $request->file('thumbnail')->store('thumbnails', 'public');
        }

        return response()->json(Article::create($data));
    }

    public function updateArticle(Request $request, $id)
    {
        $article = Article::findOrFail($id);
        $data    = $request->only([
            'title','excerpt','category','brand','brand_color',
            'is_featured','published_at','body','img_color'
        ]);

        $data['is_featured']  = filter_var($data['is_featured'] ?? $article->is_featured, FILTER_VALIDATE_BOOLEAN);
        $data['published_at'] = $data['published_at'] ?? $article->published_at ?? now();

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = '/' . $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $article->update($data);
        return response()->json($article);
    }

    public function deleteArticle($id)
    {
        Article::findOrFail($id)->delete();
        return response()->json(['ok' => true]);
    }

    // ── Hero Slides ───────────────────────────────────────────────────────────

    public function storeSlide(Request $request)
    {
        $data = $request->only([
            'tag','tagline','title','subtitle','badge',
            'bg_color','caption','dark','is_active','sort_order'
        ]);
        $data['dark']      = filter_var($data['dark']      ?? true,  FILTER_VALIDATE_BOOLEAN);
        $data['is_active'] = filter_var($data['is_active'] ?? true,  FILTER_VALIDATE_BOOLEAN);

        if ($request->hasFile('img')) {
            $data['img'] = '/' . $request->file('img')->store('slides', 'public');
        }

        return response()->json(HeroSlide::create($data));
    }

    public function updateSlide(Request $request, $id)
    {
        $slide = HeroSlide::findOrFail($id);
        $data  = $request->only([
            'tag','tagline','title','subtitle','badge',
            'bg_color','caption','dark','is_active','sort_order'
        ]);

        if (isset($data['dark']))      $data['dark']      = filter_var($data['dark'],      FILTER_VALIDATE_BOOLEAN);
        if (isset($data['is_active'])) $data['is_active'] = filter_var($data['is_active'], FILTER_VALIDATE_BOOLEAN);

        if ($request->hasFile('img')) {
            $data['img'] = '/' . $request->file('img')->store('slides', 'public');
        }

        $slide->update($data);
        return response()->json($slide);
    }

    public function deleteSlide($id)
    {
        HeroSlide::findOrFail($id)->delete();
        return response()->json(['ok' => true]);
    }

    // ── YouTube Videos ────────────────────────────────────────────────────────

    public function storeVideo(Request $request)
    {
        return response()->json(
            YoutubeVideo::create($request->only(['youtube_id','title','channel','sort_order','is_active']))
        );
    }

    public function updateVideo(Request $request, $id)
    {
        $video = YoutubeVideo::findOrFail($id);
        $video->update($request->only(['youtube_id','title','channel','sort_order','is_active']));
        return response()->json($video);
    }

    public function deleteVideo($id)
    {
        YoutubeVideo::findOrFail($id)->delete();
        return response()->json(['ok' => true]);
    }

    // ── Editor Picks ──────────────────────────────────────────────────────────

    public function storePick(Request $request)
    {
        return response()->json(
            EditorPick::create($request->only(['article_id','sort_order','is_active']))
        );
    }

    public function deletePick($id)
    {
        EditorPick::findOrFail($id)->delete();
        return response()->json(['ok' => true]);
    }

    // ── Social Media ──────────────────────────────────────────────────────────

    public function updateSocial(Request $request, $platform)
    {
        $setting = SocialMediaSetting::firstOrNew(['platform' => $platform]);
        $setting->fill($request->only(['handle','url','page_name','is_active']));
        $setting->save();
        return response()->json($setting);
    }
}