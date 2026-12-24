<form method="POST" action="{{route('admin.orders.ajax.customer-update', $order)}}" data-modules="customerUpdate" accept-charset="UTF-8" class="space-y-4">
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-5">
        <div class="grid gap-5">
            <x-admin.forms.input
                name="customer[name]"
                title='Имя (ФИО)'
                value="{{ old('customer.name', $order->contact->name) }}"
                requared=' <span class="text-red-400">*</span>'
            />
            <x-admin.forms.input
                name="customer[email]"
                title='Ваш Email - адрес'
                value="{{ old('customer.email', $order->contact->email) }}"
                requared=' <span class="text-red-400">*</span>'
                :readonly="filled($order->contact?->email)"
            />
        </div>

        <div class="grid gap-5"  id="customer_phone-block">
            @foreach($order->contact->phone as $index => $phone)
                <x-admin.forms.input
                    name="customer[phone][{{$index}}]"
                    title='Либо Телефон'
                    value="{{ old('customer.phone', formatPhone($phone)) }}"
                    requared=' <span class="text-red-400">*</span>'
                />
            @endforeach
            <x-admin.forms.input
                name="customer[phone][{{ isset($index) ? $index + 1 : 0 }}]"
                title='Либо Телефон'
                value=""
            />
        </div>
    </div>
    <x-admin.forms.button text="Сохранить"/>
</form>
