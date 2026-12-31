@php
    $currentId = $currentId ?? null;
    $isCurrent = $currentId !== null && (int) $item->id === (int) $currentId;
    $isPublished = (int) $item->status === 1;
    $hasChildren = $item->children->isNotEmpty();
    $authorName = $item->getAuthorName();
    $initial = mb_strtoupper(mb_substr($authorName, 0, 1));
@endphp

<article
    id="comment-{{ $item->id }}"
    class="rounded-xl border p-4 transition {{ $isCurrent ? 'border-primary bg-blue-50/40 ring-1 ring-primary/20' : 'border-gray-200 bg-white shadow-xs hover:border-primary/30 hover:shadow-sm' }}"
>
    <div class="flex items-start gap-3">
        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-primary/10 text-sm font-semibold text-primary">
            {{ $initial }}
        </div>

        <div class="min-w-0 flex-1">
            <div class="flex flex-wrap items-start justify-between gap-2">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="font-semibold text-gray-900">{{ $authorName }}</span>
                    <span class="text-xs text-gray-400">#{{ $item->id }}</span>
                    <label
                        for="comment-toggle-{{ $item->id }}"
                        title="{{ $isPublished ? 'Опубликован' : 'На модерации' }}"
                        class="relative inline-block h-6 w-11 shrink-0 cursor-pointer"
                    >
                        <input
                            type="checkbox"
                            id="comment-toggle-{{ $item->id }}"
                            class="toggle-status peer sr-only"
                            @checked($isPublished)
                            data-url="{{ route('admin.comments.toggle.status', $item) }}"
                        >
                        <span class="absolute inset-0 rounded-full bg-gray-200 transition-colors duration-200 ease-in-out peer-checked:bg-green-600 peer-disabled:pointer-events-none peer-disabled:opacity-50"></span>
                        <span class="absolute start-0.5 top-1/2 size-5 -translate-y-1/2 rounded-full bg-white shadow-xs transition-transform duration-200 ease-in-out peer-checked:translate-x-full"></span>
                    </label>
                </div>

                <span class="whitespace-nowrap text-xs text-gray-400">
                    {{ getRusDate($item->date_coment) }}
                </span>
            </div>

            <p class="mt-3 whitespace-pre-line break-words text-sm leading-relaxed text-gray-700">
                {{ $item->text }}
            </p>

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
        </div>
    </div>

    @if ($hasChildren)
        <div class="mt-4 space-y-3 border-l-2 border-gray-200 pl-4">
            @foreach ($item->children as $child)
                @include('admin.comment.partials._thread-item', [
                    'item' => $child,
                    'currentId' => $currentId,
                ])
            @endforeach
        </div>
    @endif
</article>
