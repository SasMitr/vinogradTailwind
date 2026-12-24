@extends('admin.layouts.base')

@section('title', 'Добавить категорию')

@section('content')
    <div class="rounded-lg border border-gray-200 bg-white p-5">
        <div class="mb-4">
            <h1 class="text-lg font-semibold text-gray-900">Добавить категорию</h1>
        </div>

        @include('admin.blog.category.partials._form')
    </div>
@endsection

@section('scripts')
    <script src="/js/ckeditor/ckeditor.js"></script>
    <script>
        if (typeof CKEDITOR !== 'undefined') {
            const editor = CKEDITOR.replace('content');
            editor.config.height = '400px';
        }
    </script>
@endsection
