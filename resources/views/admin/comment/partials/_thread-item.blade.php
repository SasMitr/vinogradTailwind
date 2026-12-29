@php
    $isCurrent = (int) $item->id === (int) $currentId;
    $hasChildren = $item->children->isNotEmpty();
@endphp

<div
    id="comment-{{ $item->id }}"
    class="rounded-lg border p-4 {{ $isCurrent ? 'border-primary bg-blue-50/40 ring-1 ring-primary/20' : 'border-gray-200 bg-white' }}"
>
    <div class="mb-2 flex flex-wrap items-center justify-between gap-2 text-xs text-gray-500">
        <div class="flex flex-wrap items-center gap-2">
            <span class="font-medium text-gray-700">{{ $item->getAuthorName() }}</span>
            <span>#{{ $item->id }}</span>
            <span class="inline-flex items-center rounded-full px-2 py-0.5 font-medium {{ (int) $item->status === 1 ? 'bg-green-50 text-green-700' : 'bg-yellow-50 text-yellow-700' }}">
                {{ (int) $item->status === 1 ? 'Опубликован' : 'На модерации' }}
            </span>
        </div>

        <span>{{ getRusDate($item->date_coment) }}</span>
    </div>

    <p class="whitespace-pre-line break-words text-sm text-gray-700">{{ $item->text }}</p>

    <div class="mt-3 flex flex-wrap items-center gap-2 text-xs">
        <a
            href="{{ route('admin.comments.show', $item) }}"
            class="rounded-md border border-gray-200 px-2.5 py-1 font-medium text-gray-600 transition hover:border-primary hover:text-primary"
        >
            Открыть
        </a>

        <a
            href="{{ route('admin.comments.edit.form', $item) }}"
            class="open-modal rounded-md border border-blue-200 bg-blue-50 px-2.5 py-1 font-medium text-blue-600 transition hover:border-blue-500 hover:bg-blue-500 hover:text-white"
        >
            Редактировать
        </a>

        <a
            href="{{ route('admin.comments.delete.confirm', $item) }}"
            class="open-modal rounded-md border border-red-200 bg-red-50 px-2.5 py-1 font-medium text-red-600 transition hover:border-red-500 hover:bg-red-500 hover:text-white"
        >
            Удалить
        </a>
    </div>

    @if ($hasChildren)
        <div class="mt-4 space-y-3 border-l-2 border-gray-200 pl-4">
            @foreach ($item->children as $child)
                @include('admin.comment.partials._thread-item', ['item' => $child, 'currentId' => $currentId])
            @endforeach
        </div>
    @endif
</div>
