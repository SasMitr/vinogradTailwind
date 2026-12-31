<div class="overflow-auto">
    <table class="min-w-[900px] w-full text-left text-sm">
        <thead>
        <tr class="border-b border-gray-200 text-xs uppercase text-gray-500">
            <th class="whitespace-nowrap py-2 pr-4">№</th>
            <th class="whitespace-nowrap py-2 pr-4">Доставка</th>
            <th class="whitespace-nowrap py-2 pr-4">Дата</th>
            <th class="whitespace-nowrap py-2 pr-4">Стоимость</th>
            <th class="whitespace-nowrap py-2 pr-4">Клиент</th>
            <th class="whitespace-nowrap py-2 pr-4">Примечание</th>
            <th class="whitespace-nowrap py-2 pr-4">Статус</th>
            <th class="whitespace-nowrap py-2"></th>
        </tr>
        </thead>
        <tbody>
        @foreach($orders as $order)
            <tr class="border-b border-gray-100 last:border-b-0">
                <td class="whitespace-nowrap py-3 pr-4 align-top">
                    {{ $order->id }}
                    @if($order->isCreatedByAdmin())
                        <span class="text-red-600">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24"
                                 class="inline-block main-grid-item-icon" fill="none" stroke="currentColor"
                                 stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                              <polyline points="20 6 9 17 4 12"/>
                            </svg>
                        </span>
                    @endif
                </td>
                <td class="max-w-xs whitespace-normal break-words py-3 pr-4 align-top">
                    {{ $order->delivery?->method_name }}
                </td>
                <td class="whitespace-nowrap py-3 pr-4 align-top">
                    {{ getRusDate($order->created_at) }}
                </td>
                <td class="whitespace-nowrap py-3 pr-4 align-top">
                    {{ $order->cost }}
                </td>
                <td class="max-w-xs whitespace-normal break-words py-3 pr-4 align-top">
                    {{ $order->contact?->name }}
                </td>
                <td class="max-w-xs whitespace-normal break-words py-3 pr-4 align-top">
                    {{ $order->admin_note }}
                </td>
                <td class="whitespace-nowrap py-3 pr-4 align-top">
                    {!! $order->statuses->name($order->current_status) !!}
                </td>
                <td class="whitespace-nowrap py-3 align-top">
                    <a class="inline-block p-2.5 border text-blue-400 border-blue-400 transition-all duration-300 hover:bg-blue-400 hover:text-white"
                       href="{{ route('admin.orders.order', $order) }}" role="button">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16"
                             class="main-grid-item-icon" fill="none" stroke="currentColor"
                             stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </a>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
