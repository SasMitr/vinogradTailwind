<div class="overflow-auto">
    <table class="min-w-[900px] w-full text-left text-sm">
        <thead>
        <tr class="border-b border-gray-200 text-xs uppercase text-gray-500">
            <th class="whitespace-nowrap py-2 pr-4">ID</th>
            <th class="whitespace-nowrap py-2 pr-4">Название</th>
            <th class="whitespace-nowrap py-2 pr-4">Назначение</th>
            <th class="whitespace-nowrap py-2 pr-4">Селекционер</th>
            <th class="whitespace-nowrap py-2 pr-4">Страна</th>
            <th class="whitespace-nowrap py-2 pr-4">Статус</th>
            <th class="whitespace-nowrap py-2"></th>
        </tr>
        </thead>
        <tbody>
        @forelse ($products as $product)
            <tr class="border-b border-gray-100 last:border-b-0">
                <td class="whitespace-nowrap py-3 pr-4 align-top">{{ $product->id }}</td>
                <td class="max-w-xs whitespace-normal break-words py-3 pr-4 align-top">
                    <a
                        href="{{ route('admin.product.show', $product->id) }}"
                        class="font-medium text-primary hover:underline"
                    >
                        {{ $product->name }}
                    </a>
                    <div class="text-xs text-gray-400">{{ $product->slug }}</div>
                </td>
                <td class="whitespace-nowrap py-3 pr-4 align-top">{{ $product->category?->name ?? '—' }}</td>
                <td class="whitespace-nowrap py-3 pr-4 align-top">{{ $product->selection?->name ?? '—' }}</td>
                <td class="whitespace-nowrap py-3 pr-4 align-top">{{ $product->effective_country?->name ?? '—' }}</td>
                <td class="whitespace-nowrap py-3 pr-4 align-top">
                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ (int) $product->status === 1 ? 'bg-green-50 text-green-700' : 'bg-yellow-50 text-yellow-700' }}">
                        {{ (int) $product->status === 1 ? 'Активен' : 'Черновик' }}
                    </span>
                </td>
                <td class="whitespace-nowrap py-3 align-top">
                    <a
                        href="{{ route('admin.product.show', $product->id) }}"
                        title="Открыть товар"
                        class="inline-flex h-8 w-8 items-center justify-center border border-blue-300 text-blue-500 transition hover:bg-blue-500 hover:text-white"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        </svg>
                    </a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="py-8 text-center text-gray-400">
                    У этой записи пока нет товаров.
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>
