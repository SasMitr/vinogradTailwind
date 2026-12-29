@php
    $isUnread = $message->isUnread();
    $hasReply = (int) ($message->replies_count ?? 0) > 0;
    $senderName = $message->name ?: 'Без имени';
@endphp

<tr
    id="message-row-{{ $message->id }}"
    class="border-b border-gray-100 transition {{ $isUnread ? 'border-l-4 border-l-blue-500 bg-blue-50/60' : 'hover:bg-gray-50' }}"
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
        @if ($hasReply)
            <span
                title="На сообщение ответили"
                aria-label="На сообщение ответили"
                class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-green-50 text-green-600"
            >
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                </svg>
            </span>
        @endif
    </td>

    <td class="max-w-xs whitespace-normal py-3 pr-4 align-top break-words">
        <div class="flex flex-wrap items-center gap-2">
            <a
                href="{{ route('admin.messages.show', $message) }}"
                class="font-medium {{ $isUnread ? 'text-gray-900' : 'text-primary' }} hover:underline"
            >
                {{ $senderName }}
            </a>
            @if ($isUnread)
                <span class="inline-flex items-center rounded-full bg-blue-100 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-blue-700">
                    Новое
                </span>
            @endif
        </div>
        @if ($message->email)
            <div class="mt-0.5 text-xs font-normal text-gray-500">{{ $message->email }}</div>
        @endif
    </td>

    <td class="max-w-md whitespace-normal py-3 pr-4 align-top break-words">
        <a
            href="{{ route('admin.messages.show', $message) }}"
            class="{{ $isUnread ? 'font-medium text-gray-800' : 'text-gray-600' }} hover:text-primary"
        >
            {{ \Illuminate\Support\Str::limit($message->message, 160) }}
        </a>
    </td>

    <td class="whitespace-nowrap py-3 align-top text-gray-600">
        {{ getRusDate($message->date_at) }}
    </td>
</tr>
