<x-admin.forms.form>

    <x-slot:method>patch</x-slot>
    <x-slot:route>{{route('admin.orders.ajax.duplicate.create', $order)}}</x-slot>
    <x-slot:modules>createOrder</x-slot>
    <x-slot:id></x-slot>

    <x-admin.forms.button text="Создать заказ на основе существующего"/>

</x-admin.forms.form>
