<form method="POST" action="{{route('admin.orders.ajax.delivery-update', $order)}}" data-modules="deliveryUpdate" accept-charset="UTF-8" class="space-y-4">
    <input type="hidden" name="delivery[method_id]" value="{{$delivery->id}}">

        <div class="grid gap-5">
            @if($delivery->isMailed())
                <x-admin.forms.input
                    name="customer[name]"
                    title='Фамилия Имя Отчество (Необходимо для почтовой формы)'
                    value="{{ old('customer.name', $order->contact->name) }}"
                    requared=' <span class="text-red-400">*</span>'
                />
                <x-admin.forms.input
                    name="delivery[postal_code]"
                    title='Индекс Вашей почты'
                    value="{{ old('delivery.postal_code', $order->delivery->postal_code) }}"
                    requared=' <span class="text-red-400">*</span>'
                />
            @else
                <x-admin.forms.input
                    name="customer[name]"
                    title='Имя'
                    value="{{ old('customer.name', $order->contact->name) }}"
                    requared=' <span class="text-red-400">*</span>'
                />
            @endif
            @if(!$delivery->isPickup())
                <x-admin.forms.textarea
                    name="delivery[address]"
                    title="Адрес"
                    value="{{ old('delivery.address', $order->delivery->address) }}"
                    requared=' <span class="text-red-400">*</span>'
                />
            @endif
        </div>
    <x-admin.forms.button text="Сохранить"/>
</form>
