@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
    @foreach ([
        ['label' => 'Articles',       'value' => $stats['articles'],       'color' => 'bg-orange-500'],
        ['label' => 'Slides',         'value' => $stats['slides'],         'color' => 'bg-blue-500'],
        ['label' => 'Editor Picks',   'value' => $stats['editor_picks'],   'color' => 'bg-purple-500'],
        ['label' => 'YouTube Videos', 'value' => $stats['youtube_videos'], 'color' => 'bg-red-500'],
        ['label' => 'Reviews',        'value' => $stats['reviews'],        'color' => 'bg-green-500'],
    ] as $stat)
    <div class="bg-white rounded-xl border border-gray-200 p-5 flex items-center gap-4">
        <div class="w-10 h-10 rounded-lg {{ $stat['color'] }} flex items-center justify-center flex-shrink-0">
            <span class="text-white font-bold text-sm">{{ $stat['value'] }}</span>
        </div>
        <p class="text-sm font-semibold text-gray-700">{{ $stat['label'] }}</p>
    </div>
    @endforeach
</div>

<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <div class="px-5 py-4 border-b border-gray-100">
        <h2 class="font-bold text-gray-900">Recent Articles</h2>
    </div>
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wide">
            <tr>
                <th class="px-5 py-3 text-left">Title</th>
                <th class="px-5 py-3 text-left">Category</th>
                <th class="px-5 py-3 text-left">Brand</th>
                <th class="px-5 py-3 text-left">Date</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @foreach ($recentArticles as $article)
            <tr class="hover:bg-gray-50">
                <td class="px-5 py-3 font-medium text-gray-900 max-w-xs">
                    <p class="line-clamp-1">{{ $article->title }}</p>
                </td>
                <td class="px-5 py-3">
                    <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-orange-50 text-orange-500">
                        {{ $article->category }}
                    </span>
                </td>
                <td class="px-5 py-3 text-gray-500">{{ $article->brand }}</td>
                <td class="px-5 py-3 text-gray-400 text-xs whitespace-nowrap">
                    {{ $article->published_at?->format('d M Y') }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection