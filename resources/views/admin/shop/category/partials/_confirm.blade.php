<x-admin.forms.form>
    <x-slot:method>patch</x-slot>
    <x-slot:route>{{ $route }}</x-slot>
    <x-slot:modules>redirect</x-slot>
    <x-slot:id></x-slot>

    <div class="space-y-2 text-sm text-gray-600">
        <p>Вы действительно хотите удалить эту запись?</p>

        @if ($productsCount > 0)
            <p class="rounded-lg border border-yellow-200 bg-yellow-50 px-3 py-2 text-yellow-800">
                К записи привязано {{ $productsCount }} {{ trans_choice('товар|товара|товаров', $productsCount) }}.
                Удалить запись нельзя, пока к ней привязаны товары.
            </p>
        @endif
    </div>

    <x-admin.forms.button text="Удалить" />
</x-admin.forms.form>
