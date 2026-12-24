@extends('admin.layouts.base')

@section('title', 'Редактировать: ' . $post->name)

@section('content')
    <div class="rounded-lg border border-gray-200 bg-white p-5">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-lg font-semibold text-gray-900">Редактировать статью</h1>
                <p class="text-sm text-gray-500">{{ $post->name }}</p>
            </div>

            <a
                href="{{ route('admin.blog.posts.show', $post) }}"
                class="inline-flex items-center rounded-lg border border-gray-200 px-4 py-2 text-sm font-medium text-gray-600 transition hover:border-primary hover:text-primary"
            >
                К статье
            </a>
        </div>

        @include('admin.blog.post.partials._form', ['post' => $post, 'categories' => $categories])
    </div>
@endsection

@section('scripts')
    <script src="/js/ckeditor/ckeditor.js"></script>
    <script>
        if (typeof CKEDITOR !== 'undefined') {
            CKEDITOR.replace('content', { height: 400 });
            CKEDITOR.replace('description');
        }
    </script>
@endsection
