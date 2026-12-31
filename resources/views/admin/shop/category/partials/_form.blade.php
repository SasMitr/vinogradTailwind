<x-admin.forms.form
    data-tbody="#tbody-{{ $type }}"
    data-success-message="Запись успешно добавлена!"
>
    <x-slot:method>{{ isset($category) ? 'patch' : 'post' }}</x-slot>
    <x-slot:route>{{ isset($category) ? route('admin.' . $type . '.edit', $category->id) : route('admin.' . $type . '.create') }}</x-slot>
    <x-slot:modules>{{ isset($category) ? 'blogCategoryEdit' : 'blogCategoryCreate' }}</x-slot>
    <x-slot:id>{{ isset($category) ? $type . '_' . $category->id : null }}</x-slot>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
        <x-admin.forms.input
            name="name"
            title="Название"
            value="{{ old('name', $category->name ?? '') }}"
            requared=' <span class="text-red-400">*</span>'
        />

        <x-admin.forms.input
            name="title"
            title="Заголовок"
            value="{{ old('title', $category->title ?? '') }}"
            requared=' <span class="text-red-400">*</span>'
        />
    </div>

    @if ($type === 'selection')
        <x-admin.forms.select
            name="country_id"
            title="Страна происхождения"
            placeholder="Выберите страну..."
            :options="$countries ?? []"
            :value="old('country_id', $category->country_id ?? '')"
            requared=' <span class="text-red-400">*</span>'
            required
        />
    @endif

    @if (isset($category))
        <x-admin.forms.input
            name="slug"
            title="URL (slug)"
            value="{{ old('slug', $category->slug ?? '') }}"
        />
    @endif

    <x-admin.forms.textarea
        name="content"
        title="Текст"
        placeholder="Содержимое..."
        value="{{ old('content', $category->content ?? '') }}"
    />

    <x-admin.forms.input
        name="meta_desc"
        title="Meta Description"
        value="{{ old('meta_desc', $category->meta_desc ?? '') }}"
    />

    <div class="border-t border-gray-200 pt-2">
        <x-admin.forms.button text="{{ isset($category) ? 'Сохранить' : 'Добавить' }}" />
    </div>
</x-admin.forms.form>
