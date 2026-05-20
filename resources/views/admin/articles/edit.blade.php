@extends('admin.layouts.app')

@section('title', 'Edit Article')

@section('content')

<div class="mb-5 flex items-center justify-between">
    <a href="{{ route('admin.articles.index') }}" class="text-sm text-gray-500 hover:text-orange-500">
        ← Back to Articles
    </a>
    <form method="POST" action="{{ route('admin.articles.destroy', $article) }}"
        onsubmit="return confirm('Permanently delete this article?')">
        @csrf @method('DELETE')
        <button type="submit" class="text-sm text-red-500 hover:underline">Delete Article</button>
    </form>
</div>

<form method="POST" action="{{ route('admin.articles.update', $article) }}" enctype="multipart/form-data">
    @method('PUT')
    @include('admin.articles._form', ['article' => $article])
</form>

@endsection