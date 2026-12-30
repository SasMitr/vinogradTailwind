<x-admin.forms.form>

    <x-slot:method>patch</x-slot>
    <x-slot:route>{{ isset($page) ? route('admin.page.update', $page) : route('admin.page.create') }}</x-slot>
    <x-slot:modules>{{ isset($page) ? 'm_edit' : 'm_create' }}</x-slot>
    <x-slot:id>{{ isset($page) ? $page->id : null }}</x-slot>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
        <x-admin.forms.input
            type="text"
            name="name"
            title="Название"
            value="{{ old('name', $page->name ?? '') }}"
            requared=' <span class="text-red-400">*</span>'
        />

        <x-admin.forms.input
            type="text"
            name="title"
            title="Заголовок"
            value="{{ old('title', $page->title ?? '') }}"
            requared=' <span class="text-red-400">*</span>'
        />
    </div>

    <x-admin.forms.input
        type="text"
        name="slug"
        title="URL (slug)"
        value="{{ old('slug', $page->slug ?? '') }}"
    />

    <x-admin.forms.textarea
        name="content"
        title="Текст страницы"
        placeholder="Содержимое страницы..."
        value="{{ old('content', $page->content ?? '') }}"
        requared=' <span class="text-red-400">*</span>'
    />

    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
        <x-admin.forms.input
            type="text"
            name="meta_key"
            title="Meta Keywords"
            value="{{ old('meta_key', $page->meta_key ?? '') }}"
        />

        <x-admin.forms.textarea
            name="meta_desc"
            title="Meta Description"
            placeholder="Описание страницы для поисковых систем..."
            value="{{ old('meta_desc', $page->meta_desc ?? '') }}"
        />
    </div>

    <x-admin.forms.button text="{{ isset($page) ? 'Сохранить' : 'Добавить' }}"/>

</x-admin.forms.form>
