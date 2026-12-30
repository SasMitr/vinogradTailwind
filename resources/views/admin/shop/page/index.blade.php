@extends('admin.layouts.base')

@section('title', 'Admin | Страницы')

@section('content')

    <div class="overflow-auto">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-lg font-semibold text-gray-900">Страницы</h1>
                <p class="text-sm text-gray-500">Всего записей: {{ $pages->count() }}</p>
            </div>

            <a href="{{ route('admin.page.create.form') }}" class="open-modal inline-flex items-center gap-2 rounded-lg bg-primary px-4 py-2 text-sm font-medium text-white transition hover:opacity-90">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                    <line x1="12" x2="12" y1="5" y2="19"></line>
                    <line x1="5" x2="19" y1="12" y2="12"></line>
                </svg>
                Добавить страницу
            </a>
        </div>

        <table class="table-striped" id="myTable">
            <thead>
            <tr class="text-left">
                <th>ID</th>
                <th>Название</th>
                <th>Заголовок</th>
                <th>Действия</th>
            </tr>
            </thead>
            <tbody>

            @forelse($pages as $page)
                <tr id="row_{{ $page->id }}">
                    @include('admin.shop.page.partials._tr', ['page' => $page])
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="py-8 text-center text-gray">
                        Страниц пока нет.
                    </td>
                </tr>
            @endforelse

            </tbody>
        </table>

    </div>

@endsection

@section('scripts')
    <script src="/js/ckeditor/ckeditor.js"></script>
@endsection
