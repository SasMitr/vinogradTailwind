<div class="rounded-lg border border-gray-200 bg-white p-5">
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-lg font-semibold text-gray-900">{{ $title }}</h2>
            <p class="text-sm text-gray-500">
                Всего записей: {{ method_exists($items, 'total') ? $items->total() : $items->count() }}
            </p>
        </div>

        <a
            href="{{ route('admin.' . $type . '.create.form') }}"
            class="open-modal inline-flex items-center rounded-lg bg-primary px-4 py-2 text-sm font-medium text-white transition hover:opacity-90"
        >
            + Добавить
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="table-hover w-full text-left text-sm">
            <thead>
            <tr class="border-b border-gray-200 text-xs uppercase text-gray-500">
                <th class="whitespace-nowrap py-3 pr-4">ID</th>
                <th class="whitespace-normal py-3 pr-4">Название</th>
                <th class="whitespace-normal py-3 pr-4">Заголовок</th>
                <th class="whitespace-nowrap py-3 pr-4 text-center">Товары</th>
                <th class="whitespace-nowrap py-3 text-right">Действия</th>
            </tr>
            </thead>
            <tbody id="tbody-{{ $type }}">
            @forelse ($items as $item)
                <tr id="row_{{ $type }}_{{ $item->id }}" class="border-b border-gray-100 last:border-b-0">
                    @include('admin.shop.category.partials._tr', ['item' => $item, 'type' => $type])
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="py-8 text-center text-gray-400">
                        {{ $emptyText }}
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    @if (method_exists($items, 'hasPages') && $items->hasPages())
        <div class="mt-4">
            {{ $items->links('admin.components.pagination.tailwind') }}
        </div>
    @endif
</div>
