@extends('admin.layouts.base')

@section('title', 'Виноград -> Категории')

@section('content')
    <div class="space-y-5">
        <div class="rounded-lg border border-gray-200 bg-white p-5">
            <h1 class="text-lg font-semibold text-gray-900">Категории товаров</h1>
            <p class="text-sm text-gray-500">
                Категории по назначению, селекционеры и страны происхождения.
            </p>
        </div>

        @include('admin.shop.category.partials._table', [
            'title' => 'Категории по назначению',
            'items' => $categories,
            'type' => 'category',
            'emptyText' => 'Категорий пока нет.',
        ])

        <div class="grid grid-cols-1 gap-5 xl:grid-cols-2">
            @include('admin.shop.category.partials._table', [
                'title' => 'Селекционеры',
                'items' => $selections,
                'type' => 'selection',
                'emptyText' => 'Селекционеров пока нет.',
            ])

            @include('admin.shop.category.partials._table', [
                'title' => 'Страны происхождения',
                'items' => $countries,
                'type' => 'country',
                'emptyText' => 'Стран пока нет.',
            ])
        </div>
    </div>
@endsection

@section('scripts')
    <script src="/js/ckeditor/ckeditor.js"></script>
@endsection
