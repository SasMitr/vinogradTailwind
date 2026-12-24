@extends('admin.layouts.base')

@section('title', 'Блог -> Категории')

@section('content')
    <div class="rounded-lg border border-gray-200 bg-white p-5">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-lg font-semibold text-gray-900">Категории блога</h1>
                <p class="text-sm text-gray-500">
                    Всего записей: {{ method_exists($categories, 'total') ? $categories->total() : $categories->count() }}
                </p>
            </div>

            <a
                href="{{ route('admin.blog.categories.create.form') }}"
                class="open-modal inline-flex items-center rounded-lg bg-primary px-4 py-2 text-sm font-medium text-white transition hover:opacity-90"
            >
                + Добавить категорию
            </a>
        </div>

        @if (session('success'))
            <div class="mb-4 rounded-lg border border-green-300 bg-green-50 px-4 py-3 text-sm text-green-800">
                {{ session('success') }}
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="table-hover">
                <thead>
                <tr>
                    <th>ID</th>
                    <th class="whitespace-normal">Название</th>
                    <th class="whitespace-normal">Заголовок</th>
                    <th class="text-center">Статей</th>
                    <th class="text-right">Действия</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($categories as $category)
                    <tr id="row_{{ $category->id }}">
                        @include('admin.blog.category.partials._tr')
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-8 text-center text-gray">
                            Категорий пока нет.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        @if (method_exists($categories, 'links'))
            <div class="mt-4">
                {{ $categories->links() }}
            </div>
        @endif
    </div>
@endsection

@section('scripts')
    <script src="/js/ckeditor/ckeditor.js"></script>
@endsection
