@extends('admin.layouts.base')

@section('title', 'Admin | Редактировать страницу')

@section('content')

    <div class="rounded-lg border border-gray-200 bg-white p-5">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-lg font-semibold text-gray-900">Редактировать страницу</h1>
                <p class="text-sm text-gray-500">{{ $page->name }}</p>
            </div>

            <a href="{{ route('admin.page.show', $page) }}"
               class="inline-flex items-center rounded-lg border border-gray-200 px-4 py-2 text-sm font-medium text-gray-600 transition hover:border-primary hover:text-primary">
                К странице
            </a>
        </div>

        @include('admin.shop.page.partials._form', ['page' => $page])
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
