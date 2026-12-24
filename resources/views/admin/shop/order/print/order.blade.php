<div class="">
    <h2 class="text-base font-semibold mb-4">№: <strong>{{$order->id}}</strong></h2>
    <p><strong>{{$order->delivery->method_name}}</strong></p>
    <p>{{$order->contact->name}}</p>
    <div class="overflow-auto">

        @foreach ($groupedItems as $modificationName => $group)
            <div style="margin-bottom: 16px; page-break-inside: avoid;">
                <h3 style="margin: 0 0 8px 0; font-size: 18px; font-weight: bold; display: flex; justify-content: space-between; border-top: 1px solid #000; padding-bottom: 4px; padding-top: 6px">
                    <span>{{ Str::ucfirst($modificationName) }}</span>
                    <span>всего: {{ $group['total_quantity'] }} шт.</span>
                </h3>

                <ul style="list-style: none; margin: 0; padding: 0 0 0 12px;">
                    @foreach ($group['items'] as $item)
                        <li style="display: flex; justify-content: space-between; align-items: baseline; padding: 8px 0;">
                            <span style="padding-right: 12px;">{{ $item->product_name }}</span>
                            <strong style="white-space: nowrap;">{{ $item->modification_quantity }} шт.</strong>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endforeach

        <div style="display: flex; justify-content: space-between; align-items: baseline; padding: 4px 0; border-top: 1px solid #000;">
            <span>Сумма: </span><strong>{{$order->getTotalCost()}}</strong>
        </div>
    </div>
</div>
