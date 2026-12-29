<td>{{ $delivery->id }}</td>
<td class="whitespace-normal break-words max-w-md">
    <div class="font-medium">{{ $delivery->name }}</div>
    <div class="text-xs text-gray-400">{{ $delivery->slug }}</div>
</td>
<td>
    <div class="flex items-center gap-x-3">
        <label
            for="toggle-{{ $delivery->id }}"
            title="{{ $delivery->status ? 'Активен' : 'Черновик' }}"
            class="relative inline-block w-11 h-6 cursor-pointer"
        >
            <input
                type="checkbox"
                id="toggle-{{ $delivery->id }}"
                class="toggle-status peer sr-only"
                @checked((int) $delivery->status === 1)
                data-url="{{ route('admin.delivery.toggle.status', $delivery) }}"
            >
            <span class="absolute inset-0 bg-gray-200 rounded-full transition-colors duration-200 ease-in-out peer-checked:bg-green-600 peer-disabled:opacity-50 peer-disabled:pointer-events-none"></span>
            <span class="absolute top-1/2 start-0.5 -translate-y-1/2 size-5 bg-white rounded-full shadow-xs transition-transform duration-200 ease-in-out peer-checked:translate-x-full"></span>
        </label>
    </div>
</td>
<td class="flex gap-1">
    <a href="{{ route('admin.delivery.update.form', $delivery) }}"
       class="open-modal text-blue-700 hover:text-white border border-blue-700 hover:bg-blue-800 font-medium text-sm p-2 inline-flex items-center">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4">
            <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L6.832 19.82a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.863 4.487Zm0 0L19.5 7.125" />
        </svg>
    </a>
    <a href="{{route('admin.delivery.remove', $delivery)}}" type="button"
       class="open-modal text-red-700 hover:text-white border border-red-700 hover:bg-red-800 font-medium text-sm p-2 inline-flex items-center">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5">
            <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
        </svg>
    </a>
</td>
