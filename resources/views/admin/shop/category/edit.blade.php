@extends('admin.layouts.base')

@section('title', 'Редактировать: ' . $label . ' — ' . $category->name)

@section('content')
    <div class="rounded-lg border border-gray-200 bg-white p-5">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-lg font-semibold text-gray-900">Редактировать: {{ $label }}</h1>
                <p class="text-sm text-gray-500">{{ $category->name }}</p>
            </div>

            <a
                href="{{ route('admin.category.index') }}"
                class="inline-flex items-center rounded-lg border border-gray-200 px-4 py-2 text-sm font-medium text-gray-600 transition hover:border-primary hover:text-primary"
            >
                К категориям
            </a>
        </div>

        @include('admin.shop.category.partials._form', [
            'category' => $category,
            'type' => $type,
            'label' => $label,
        ])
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
