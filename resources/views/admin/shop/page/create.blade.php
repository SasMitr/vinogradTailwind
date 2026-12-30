@extends('admin.layouts.base')

@section('title', 'Admin | Добавить страницу')

@section('content')

    <div class="rounded-lg border border-gray-200 bg-white p-5">
        <h1 class="mb-4 text-lg font-semibold text-gray-900">Добавить страницу</h1>

        @include('admin.shop.page.partials._form')
    </div>

@endsection

@section('scripts')
    <script src="/js/ckeditor/ckeditor.js"></script>
    <script>
        if (typeof CKEDITOR !== 'undefined' && document.getElementById('content')) {
            const editor = CKEDITOR.replace('content');
            editor.config.height = '400px';
        }
    </script>
@endsection
