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
                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium {{ $isPublished ? 'bg-green-50 text-green-700' : 'bg-yellow-50 text-yellow-700' }}">
                        <span class="h-1.5 w-1.5 rounded-full {{ $isPublished ? 'bg-green-500' : 'bg-yellow-500' }}"></span>
                        {{ $isPublished ? 'Опубликован' : 'На модерации' }}
                    </span>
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
