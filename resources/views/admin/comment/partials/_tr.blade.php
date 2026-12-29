<td class="text-gray">{{ $comment->id }}</td>

<td class="whitespace-nowrap break-words max-w-xs text-sm text-gray-600">
    {{ getRusDate($comment->date_coment) }}
</td>

<td class="whitespace-normal">
    <div class="font-medium text-gray-900">{{ $comment->getAuthorName() }}</div>
    @if ($email = $comment->getAuthorEmail())
        <div class="text-xs text-gray-500">{{ $email }}</div>
    @endif
</td>

<td class="max-w-md whitespace-normal break-words">
    <a
        href="{{ route('admin.comments.show', $comment) }}"
        class="text-gray-800 hover:text-primary"
    >
        {{ \Illuminate\Support\Str::limit($comment->text, 140) }}
    </a>

    @if ($comment->parent_id)
        <div class="mt-1 text-xs text-gray-500">
            Ответ на комментарий #{{ $comment->parent_id }}
        </div>
    @endif
</td>

<td class="whitespace-normal">
    @if ($comment->post)
        <a
            href="{{ route('admin.blog.posts.show', $comment->post) }}"
            class="text-primary hover:underline"
        >
            Статья: {{ $comment->post->name }}
        </a>
    @elseif ($comment->product)
        <a
            href="{{ route('admin.product.show', $comment->product) }}"
            class="text-primary hover:underline"
        >
            Товар: {{ $comment->product->name }}
        </a>
    @else
        <span class="text-gray-400">—</span>
    @endif
</td>

<td class="text-center">
    @if ((int) $comment->children_count > 0)
        <span class="inline-flex min-w-6 items-center justify-center rounded-full bg-blue-50 px-2 py-0.5 text-xs font-medium text-blue-700">
            {{ $comment->children_count }}
        </span>
    @else
        <span class="text-gray-400">0</span>
    @endif
</td>

<td>
    <div class="flex flex-nowrap items-center justify-center gap-1">
        <div class="flex items-center gap-x-3">
            <label
                for="toggle-{{ $comment->id }}"
                title="{{ (int) $comment->status === 1 ? 'Опубликован' : 'На модерации' }}"
                class="relative inline-block h-6 w-11 cursor-pointer"
            >
                <input
                    type="checkbox"
                    id="toggle-{{ $comment->id }}"
                    class="toggle-status peer sr-only"
                    @checked((int) $comment->status === 1)
                    data-url="{{ route('admin.comments.toggle.status', $comment) }}"
                >
                <span class="absolute inset-0 rounded-full bg-gray-200 transition-colors duration-200 ease-in-out peer-checked:bg-green-600 peer-disabled:pointer-events-none peer-disabled:opacity-50"></span>
                <span class="absolute start-0.5 top-1/2 size-5 -translate-y-1/2 rounded-full bg-white shadow-xs transition-transform duration-200 ease-in-out peer-checked:translate-x-full"></span>
            </label>
        </div>

        <a
            href="{{ route('admin.comments.show', $comment) }}"
            title="Просмотр"
            class="flex h-10 w-10 items-center justify-center bg-emerald-50 text-emerald-500 transition-all duration-300 hover:bg-emerald-500 hover:text-white"
        >
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
            </svg>
        </a>

        <a
            href="{{ route('admin.comments.edit.form', $comment) }}"
            title="Редактировать"
            class="open-modal flex h-10 w-10 items-center justify-center bg-blue-50 text-blue-500 transition-all duration-300 hover:bg-blue-500 hover:text-white"
        >
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4">
                <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L6.832 19.82a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.863 4.487Zm0 0L19.5 7.125" />
            </svg>
        </a>

        <a
            href="{{ route('admin.comments.delete.confirm', $comment) }}"
            title="Удалить"
            class="open-modal flex h-10 w-10 items-center justify-center bg-red-50 text-red-500 transition-all duration-300 hover:bg-red-500 hover:text-white"
        >
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5">
                <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
            </svg>
        </a>
    </div>
</td>
