@extends('admin.layouts.app')

@section('title', 'Hero Slides')

@section('content')

<div class="flex items-center justify-between mb-6">
    <p class="text-sm text-gray-500">These are the 3 images shown in the hero section. Sort order controls position.</p>
    <a href="{{ route('admin.slides.create') }}"
        class="inline-flex items-center gap-1.5 text-sm font-medium text-white px-4 py-2 rounded-lg"
        style="background-color: #FF6900;">
        + Add Slide
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
    @forelse ($slides as $slide)
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="h-44 bg-gray-100 overflow-hidden">
            <img src="{{ asset($slide->img) }}" alt="{{ $slide->alt }}"
                class="w-full h-full object-cover">
        </div>
        <div class="p-4">
            <div class="flex items-start justify-between gap-2 mb-2">
                <div>
                    <p class="font-semibold text-gray-900 text-sm leading-snug">
                        {{ $slide->caption ?: '(no caption)' }}
                    </p>
                    <p class="text-xs text-gray-400 mt-0.5">Sort: {{ $slide->sort_order }}</p>
                </div>
                <span class="text-xs px-2 py-0.5 rounded-full font-medium flex-shrink-0
                    {{ $slide->is_active ? 'bg-green-50 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                    {{ $slide->is_active ? 'Active' : 'Hidden' }}
                </span>
            </div>
            <div class="flex items-center gap-3 pt-2 border-t border-gray-100">
                <a href="{{ route('admin.slides.edit', $slide) }}"
                    class="text-sm text-orange-500 font-medium hover:underline">Edit</a>
                <form method="POST" action="{{ route('admin.slides.destroy', $slide) }}"
                    onsubmit="return confirm('Delete this slide?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-sm text-red-500 font-medium hover:underline">Delete</button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="col-span-3 py-12 text-center text-gray-400 bg-white rounded-xl border border-gray-200">
        No slides yet. Add your first one.
    </div>
    @endforelse
</div>

@endsection