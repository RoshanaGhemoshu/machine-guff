@extends('admin.layouts.app')

@section('title', $video->exists ? 'Edit Video' : 'Add YouTube Video')

@section('content')

<div class="mb-5">
    <a href="{{ route('admin.youtube.index') }}" class="text-sm text-gray-500 hover:text-orange-500">
        ← Back to Videos
    </a>
</div>

<div class="max-w-xl">
    <div class="bg-white rounded-xl border border-gray-200 p-6">

        <form method="POST"
            action="{{ $video->exists ? route('admin.youtube.update', $video) : route('admin.youtube.store') }}">
            @csrf
            @if ($video->exists) @method('PUT') @endif

            <div class="space-y-4">

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        YouTube Video URL
                    </label>
                    <input type="text" id="youtube_url"
                        value="{{ $video->youtube_id ? 'https://www.youtube.com/watch?v='.$video->youtube_id : '' }}"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400"
                        placeholder="https://www.youtube.com/watch?v=dQw4w9WgXcQ">
                    <p class="text-xs text-gray-400 mt-1">Paste the full URL and the ID will be extracted automatically.</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        YouTube Video ID <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="youtube_id" id="youtube_id"
                        value="{{ old('youtube_id', $video->youtube_id ?? '') }}"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-orange-400"
                        placeholder="dQw4w9WgXcQ" required>
                    <p class="text-xs text-gray-400 mt-1">11-character ID — auto-filled from URL or enter manually.</p>
                    @error('youtube_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Live preview --}}
                <div id="yt-preview" class="{{ empty($video->youtube_id) ? 'hidden' : '' }}">
                    <p class="text-xs text-gray-500 mb-1.5">Preview:</p>
                    <img id="yt-thumb"
                        src="{{ $video->youtube_id ? 'https://img.youtube.com/vi/'.$video->youtube_id.'/mqdefault.jpg' : '' }}"
                        class="w-full rounded-lg bg-gray-100 aspect-video object-cover">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Title <span class="text-red-500">*</span></label>
                    <input type="text" name="title"
                        value="{{ old('title', $video->title ?? '') }}"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400"
                        required>
                    @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Channel Name</label>
                    <input type="text" name="channel"
                        value="{{ old('channel', $video->channel ?? '') }}"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400"
                        placeholder="Channel or creator name">
                    @error('channel') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Sort Order</label>
                    <input type="number" name="sort_order" min="0"
                        value="{{ old('sort_order', $video->sort_order ?? 0) }}"
                        class="w-32 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">
                </div>

                <div class="flex items-center gap-3">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" id="is_active"
                        {{ old('is_active', $video->is_active ?? true) ? 'checked' : '' }}
                        class="w-4 h-4 rounded border-gray-300 text-orange-500 focus:ring-orange-400">
                    <label for="is_active" class="text-sm font-medium text-gray-700">Active (visible on site)</label>
                </div>

            </div>

            <div class="flex gap-3 mt-6 pt-5 border-t border-gray-100">
                <button type="submit"
                    class="flex-1 py-2.5 rounded-lg text-sm font-semibold text-white"
                    style="background-color: #FF6900;">
                    {{ $video->exists ? 'Update Video' : 'Add Video' }}
                </button>
                <a href="{{ route('admin.youtube.index') }}"
                    class="flex-1 py-2.5 rounded-lg text-sm font-semibold text-gray-700 bg-gray-100 hover:bg-gray-200 text-center">
                    Cancel
                </a>
            </div>

        </form>
    </div>
</div>

<script>
function extractYouTubeId(url) {
    const match = url.match(/(?:v=|youtu\.be\/|embed\/)([a-zA-Z0-9_-]{11})/);
    return match ? match[1] : null;
}

function updatePreview(id) {
    const preview = document.getElementById('yt-preview');
    const thumb   = document.getElementById('yt-thumb');
    if (id && id.length === 11) {
        thumb.src = 'https://img.youtube.com/vi/' + id + '/mqdefault.jpg';
        preview.classList.remove('hidden');
    } else {
        preview.classList.add('hidden');
    }
}

// Auto-extract from URL
document.getElementById('youtube_url').addEventListener('input', function () {
    const id = extractYouTubeId(this.value.trim());
    if (id) {
        document.getElementById('youtube_id').value = id;
        updatePreview(id);
    }
});

// Manual ID entry also updates preview
document.getElementById('youtube_id').addEventListener('input', function () {
    updatePreview(this.value.trim());
});
</script>

@endsection