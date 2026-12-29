<x-admin.forms.form>

    <x-slot:method>patch</x-slot>
    <x-slot:route>{{ isset($delivery) ? route('admin.delivery.update', $delivery) : route('admin.delivery.create') }}</x-slot>
    <x-slot:modules>{{ isset($delivery) ? 'm_edit' : 'm_create' }}</x-slot>
    <x-slot:id>{{ isset($delivery) ? $delivery->id : null }}</x-slot>

    <x-admin.forms.input
        type="text"
        name="name"
        title="Название"
        value="{{ old('name', isset($delivery) ? $delivery->name : '') }}"
        requared=' <span class="text-red-400">*</span>'
    />

    <x-admin.forms.textarea
        name="content"
        title="Описание"
        placeholder="Описание способа доставки..."
        value="{{ old('content', isset($delivery) ? $delivery->content : '') }}"
    />

    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
        <x-admin.forms.input
            type="number"
            name="cost"
            title="Стоимость"
            value="{{ old('cost', isset($delivery) ? $delivery->cost : 0) }}"
            requared=' <span class="text-red-400">*</span>'
        />

        <x-admin.forms.input
            type="number"
            name="price"
            title="Цена"
            value="{{ old('price', isset($delivery) ? $delivery->price : 0) }}"
            requared=' <span class="text-red-400">*</span>'
        />

        <x-admin.forms.input
            type="number"
            name="min_weight"
            title="Минимальный вес"
            value="{{ old('min_weight', isset($delivery) ? $delivery->min_weight : 0) }}"
        />

        <x-admin.forms.input
            type="number"
            name="max_weight"
            title="Максимальный вес"
            value="{{ old('max_weight', isset($delivery) ? $delivery->max_weight : '') }}"
        />
    </div>

    <x-admin.forms.button text="{{ isset($delivery) ? 'Сохранить' : 'Добавить' }}"/>

</x-admin.forms.form>
