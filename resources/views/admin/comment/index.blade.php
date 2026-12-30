@extends('admin.layouts.base')

@section('title', 'Комментарии')

@section('content')
    <div class="rounded-lg border border-gray-200 bg-white p-5">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-lg font-semibold text-gray-900">Комментарии</h1>
                <p class="text-sm text-gray-500">
                    Всего записей: {{ method_exists($comments, 'total') ? $comments->total() : $comments->count() }}
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-1 rounded-lg border border-gray-200 bg-gray-50 p-1 text-sm">
                <a
                    href="{{ route('admin.comments.index') }}"
                    class="rounded-md px-3 py-1.5 transition {{ $type === null ? 'bg-white font-medium text-gray-900 shadow-xs' : 'text-gray-500 hover:text-gray-700' }}"
                >
                    Все
                </a>
                <a
                    href="{{ route('admin.comments.index', ['type' => 'post']) }}"
                    class="rounded-md px-3 py-1.5 transition {{ $type === 'post' ? 'bg-white font-medium text-gray-900 shadow-xs' : 'text-gray-500 hover:text-gray-700' }}"
                >
                    К статьям
                </a>
                <a
                    href="{{ route('admin.comments.index', ['type' => 'product']) }}"
                    class="rounded-md px-3 py-1.5 transition {{ $type === 'product' ? 'bg-white font-medium text-gray-900 shadow-xs' : 'text-gray-500 hover:text-gray-700' }}"
                >
                    К товарам
                </a>
            </div>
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
                    <th class="w-32 max-w-32 whitespace-normal">Дата</th>
                    <th>Автор</th>
                    <th class="whitespace-normal">Комментарий</th>
                    <th class="whitespace-normal">Объект</th>
                    <th class="text-center">Ответы</th>
                    <th class="text-right">Действия</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($comments as $comment)
                    <tr id="row_{{ $comment->id }}">
                        @include('admin.comment.partials._tr')
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-8 text-center text-gray">
                            Комментариев пока нет.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        @if (method_exists($comments, 'links'))
            <div class="mt-4">
                {{ $comments->links('admin.components.pagination.tailwind') }}
            </div>
        @endif
    </div>
@endsection
