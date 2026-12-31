<tr
    id="message-row-{{ $message->id }}"
    class="border-b border-gray-100 transition {{ $message->isUnread() ? 'border-l-4 border-l-blue-500 bg-blue-50/60' : 'hover:bg-gray-50' }}"
>
    <td class="py-3 pr-4 align-top">
        <input
            type="checkbox"
            name="ids[]"
            value="{{ $message->id }}"
            class="message-checkbox size-4 rounded border-gray-300 text-primary focus:ring-primary"
            aria-label="Выбрать сообщение #{{ $message->id }}"
            x-model="selected"
        >
    </td>

    <td class="py-3 pr-4 text-center align-top">
{{--        @dd($message->replies_count)--}}
        @if ($message->replies_count > 0)
{{--        @if ($message->is_answer())--}}
            <span
                title="На сообщение ответили"
                aria-label="На сообщение ответили"
                class="inline-flex h-6 w-6 items-center justify-center text-blue-600"
            >
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 15 3 9m0 0 6-6M3 9h12a6 6 0 0 1 0 12h-3" />
                </svg>

            </span>
        @endif
    </td>

    <td class="max-w-xs whitespace-normal py-3 pr-4 align-top break-words">
        <div class="flex flex-wrap items-center gap-2">
            <a
                href="{{ route('admin.messages.show', $message) }}"
                class="font-medium text-primary hover:underline"
            >
                {{ $message->name ?: 'Без имени' }}
            </a>
        </div>
        @if ($message->email)
            <button
                type="button"
                class="message-orders mt-0.5 block text-left text-xs font-normal text-gray-500 transition hover:text-primary hover:underline"
                data-url="{{ route('admin.messages.orders', $message) }}"
                title="Показать заказы автора сообщения"
            >
                {{ $message->email }}
            </button>
        @endif
    </td>

    <td class="max-w-md whitespace-normal py-3 pr-4 align-top break-words">
        {{ limit($message->message, 160) }}
    </td>

    <td class="whitespace-nowrap py-3 align-top text-gray-600">
        {{ getRusDate($message->date_at) }}
    </td>
</tr>
