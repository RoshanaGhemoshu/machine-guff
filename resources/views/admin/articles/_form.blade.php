{{-- Shared form fields for article create/edit --}}

@csrf

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Main column --}}
    <div class="lg:col-span-2 space-y-5">

        <div class="bg-white rounded-xl border border-gray-200 p-5 space-y-4">
            <h3 class="font-semibold text-gray-800">Article Details</h3>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Title <span class="text-red-500">*</span></label>
                <input type="text" name="title" value="{{ old('title', $article->title ?? '') }}"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400"
                    required>
                @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Slug
                    <span class="text-gray-400 text-xs">(leave blank to auto-generate)</span>
                </label>
                <input type="text" name="slug" value="{{ old('slug', $article->slug ?? '') }}"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">
                @error('slug') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Excerpt</label>
                <textarea name="excerpt" rows="3"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400 resize-none">{{ old('excerpt', $article->excerpt ?? '') }}</textarea>
                @error('excerpt') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Body</label>
                <textarea name="body" rows="12"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400 resize-y font-mono">{{ old('body', $article->body ?? '') }}</textarea>
                @error('body') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

    </div>

    {{-- Sidebar column --}}
    <div class="space-y-5">

        <div class="bg-white rounded-xl border border-gray-200 p-5 space-y-4">
            <h3 class="font-semibold text-gray-800">Publish Settings</h3>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Type <span class="text-red-500">*</span></label>
                <select name="type"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400"
                    required>
                    @foreach ([
                        'recent'      => 'Recent Launch',
                        'trending'    => 'Trending Now',
                        'popular'     => 'Popular Stories',
                        'review'      => 'Reviews',
                        'editor-pick' => "Editor's Pick",
                    ] as $val => $label)
                    <option value="{{ $val }}" {{ old('type', $article->category ?? 'recent') === $val ? 'selected' : '' }}>
                        {{ $label }}
                    </option>
                    @endforeach
                </select>
                @error('type') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Category <span class="text-red-500">*</span></label>
                <input type="text" name="category" value="{{ old('category', $article->category ?? '') }}"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400"
                    required>
                @error('category') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Published At</label>
                <input type="date" name="published_at"
                    value="{{ old('published_at', isset($article->published_at) ? \Carbon\Carbon::parse($article->published_at)->format('Y-m-d') : '') }}"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">
                @error('published_at') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center gap-3">
                <input type="hidden" name="is_featured" value="0">
                <input type="checkbox" name="is_featured" value="1" id="is_featured"
                    {{ old('is_featured', $article->is_featured ?? false) ? 'checked' : '' }}
                    class="w-4 h-4 rounded border-gray-300 text-orange-500 focus:ring-orange-400">
                <label for="is_featured" class="text-sm font-medium text-gray-700">Featured article</label>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-5 space-y-4">
            <h3 class="font-semibold text-gray-800">Brand</h3>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Brand Name <span class="text-red-500">*</span></label>
                <input type="text" name="brand" value="{{ old('brand', $article->brand ?? '') }}"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400"
                    required>
                @error('brand') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Brand Color <span class="text-red-500">*</span></label>
                <div class="flex items-center gap-2">
                    <input type="color" name="brand_color"
                        value="{{ old('brand_color', $article->brand_color ?? '#FF6900') }}"
                        class="w-10 h-10 rounded cursor-pointer border border-gray-300">
                    <input type="text" id="brand_color_text"
                        value="{{ old('brand_color', $article->brand_color ?? '#FF6900') }}"
                        class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-orange-400"
                        oninput="document.querySelector('[name=brand_color]').value=this.value">
                </div>
                <script>
                    document.querySelector('[name=brand_color]').addEventListener('input', function() {
                        document.getElementById('brand_color_text').value = this.value;
                    });
                </script>
                @error('brand_color') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Image Overlay Color</label>
                <div class="flex items-center gap-2">
                    <input type="color" name="img_color"
                        value="{{ old('img_color', $article->img_color ?? '#000000') }}"
                        class="w-10 h-10 rounded cursor-pointer border border-gray-300">
                    <input type="text" id="img_color_text"
                        value="{{ old('img_color', $article->img_color ?? '#000000') }}"
                        class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-orange-400"
                        oninput="document.querySelector('[name=img_color]').value=this.value">
                </div>
                <script>
                    document.querySelector('[name=img_color]').addEventListener('input', function() {
                        document.getElementById('img_color_text').value = this.value;
                    });
                </script>
                @error('img_color') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-5 space-y-4">
            <h3 class="font-semibold text-gray-800">Thumbnail</h3>

            @if (!empty($article->thumbnail))
            <div class="mb-2">
                <img src="{{ asset($article->thumbnail) }}" alt=""
                    class="w-full h-32 object-cover rounded-lg bg-gray-100">
                <p class="text-xs text-gray-400 mt-1">Current thumbnail. Upload a new one to replace it.</p>
            </div>
            @endif

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    {{ !empty($article->thumbnail) ? 'Replace Thumbnail' : 'Upload Thumbnail' }}
                    @if (empty($article->thumbnail))
                    <span class="text-red-500">*</span>
                    @endif
                </label>
                <input type="file" name="thumbnail" accept="image/*"
                    class="w-full text-sm text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-sm file:font-medium
                           {{ $errors->has('thumbnail') ? 'file:bg-red-50 file:text-red-700' : 'file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100' }}">
                <p class="text-xs text-gray-400 mt-1">JPG, PNG or WebP. Max 4MB.</p>
                @error('thumbnail')
                <p class="text-red-500 text-xs mt-1 font-medium">⚠ {{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="flex gap-3">
            <button type="submit"
                class="flex-1 py-2.5 rounded-lg text-sm font-semibold text-white transition-colors"
                style="background-color: #FF6900;">
                Save Article
            </button>
            <a href="{{ route('admin.articles.index') }}"
                class="flex-1 py-2.5 rounded-lg text-sm font-semibold text-gray-700 bg-gray-100 hover:bg-gray-200 transition-colors text-center">
                Cancel
            </a>
        </div>

    </div>

</div>

{{-- Scroll to first validation error on page load --}}
@if ($errors->any())
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const firstError = document.querySelector('.text-red-500');
        if (firstError) {
            const offset = firstError.getBoundingClientRect().top + window.scrollY - 120;
            window.scrollTo({ top: offset, behavior: 'smooth' });

            firstError.style.transition = 'background 0.3s';
            firstError.style.background = '#fef2f2';
            firstError.style.borderRadius = '4px';
            firstError.style.padding = '2px 6px';
            setTimeout(() => firstError.style.background = 'transparent', 2000);
        }
    });
</script>
@endif

{{-- Alert popup when thumbnail is missing --}}
@if ($errors->has('thumbnail'))
<script>
    document.addEventListener('DOMContentLoaded', function () {
        alert('⚠ Please select a thumbnail image before saving.');
    });
</script>
@endif