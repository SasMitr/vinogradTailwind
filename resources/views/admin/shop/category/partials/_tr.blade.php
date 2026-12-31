<td class="whitespace-nowrap py-3 pr-4 align-top text-gray-500">{{ $item->id }}</td>

<td class="max-w-xs whitespace-normal break-words py-3 pr-4 align-top">
    <a
        href="{{ route('admin.' . $type . '.show', $item->id) }}"
        class="font-medium text-dark hover:text-primary"
    >
        {{ $item->name }}
    </a>
    <div class="text-xs text-gray-400">{{ $item->slug }}</div>
</td>

<td class="max-w-xs whitespace-normal break-words py-3 pr-4 align-top">
    {{ \Illuminate\Support\Str::limit((string) $item->title, 140) }}
</td>

<td class="whitespace-nowrap py-3 pr-4 text-center align-top">
    <button
        type="button"
        class="message-orders inline-flex items-center gap-1.5 rounded-md border border-primary/30 bg-primary/5 px-2.5 py-1 text-xs font-medium text-primary transition hover:bg-primary hover:text-white"
        data-url="{{ route('admin.' . $type . '.products', $item->id) }}"
        title="Показать товары"
    >
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4">
            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5 12 12 3.75 7.5m16.5 0-8.25 4.5m8.25-4.5v9L12 16.5m0 0-8.25-4.5m8.25 4.5v9M12 12 3.75 7.5m8.25 4.5V3.75" />
        </svg>
        Товары ({{ $item->products_count ?? 0 }})
    </button>
</td>

<td class="py-3 align-top">
    <div class="flex flex-nowrap items-center justify-end gap-1">
        <div class="flex items-center gap-x-3">
            <label
                for="toggle-{{ $type }}-{{ $item->id }}"
                title="{{ (int) $item->status === 1 ? 'Активна' : 'Скрыта' }}"
                class="relative inline-block h-6 w-11 cursor-pointer"
            >
                <input
                    type="checkbox"
                    id="toggle-{{ $type }}-{{ $item->id }}"
                    class="toggle-status peer sr-only"
                    @checked((int) $item->status === 1)
                    data-url="{{ route('admin.' . $type . '.ajax.status', $item->id) }}"
                >
                <span class="absolute inset-0 rounded-full bg-gray-200 transition-colors duration-200 ease-in-out peer-checked:bg-green-600 peer-disabled:pointer-events-none peer-disabled:opacity-50"></span>
                <span class="absolute start-0.5 top-1/2 size-5 -translate-y-1/2 rounded-full bg-white shadow-xs transition-transform duration-200 ease-in-out peer-checked:translate-x-full"></span>
            </label>
        </div>

        <a
            href="{{ route('admin.' . $type . '.edit.form', $item->id) }}"
            title="Редактировать"
            class="open-modal flex h-10 w-10 items-center justify-center bg-blue-50 text-blue-500 transition-all duration-300 hover:bg-blue-500 hover:text-white"
        >
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4">
                <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L6.832 19.82a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.863 4.487Zm0 0L19.5 7.125" />
            </svg>
        </a>

        <a
            href="{{ route('admin.' . $type . '.delete.confirm', $item->id) }}"
            title="Удалить"
            class="open-modal flex h-10 w-10 items-center justify-center bg-red-50 text-red-500 transition-all duration-300 hover:bg-red-500 hover:text-white"
        >
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5">
                <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
            </svg>
        </a>
    </div>
</td>
