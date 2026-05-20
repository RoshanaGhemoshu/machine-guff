@extends('admin.layouts.app')

@section('title', 'New Article')

@section('content')

<div class="mb-5">
    <a href="{{ route('admin.articles.index') }}" class="text-sm text-gray-500 hover:text-orange-500">
        ← Back to Articles
    </a>
</div>

<form method="POST" action="{{ route('admin.articles.store') }}" enctype="multipart/form-data">
    @include('admin.articles._form', ['article' => new \App\Models\Article()])
</form>

@endsection