<x-admin.forms.form enctype="multipart/form-data">
    <x-slot:method>{{ isset($post) ? 'patch' : 'post' }}</x-slot>
    <x-slot:route>{{ isset($post) ? route('admin.blog.posts.edit', $post) : route('admin.blog.posts.create') }}</x-slot>
    <x-slot:modules>{{ isset($post) ? 'blogPostEdit' : 'blogPostCreate' }}</x-slot>
    <x-slot:id>{{ isset($post) ? $post->id : null }}</x-slot>

    <div x-data="{
        tab: 'image',
        preview: '{{ isset($post) && method_exists($post, 'getImage') ? $post->getImage('660x495') : '' }}'
    }">
        {{-- Навигация по вкладкам --}}
        <div class="mb-5 flex flex-wrap border-b border-gray-200">
            <button
                type="button"
                @click="tab = 'image'"
                :class="tab === 'image'
                    ? 'border-blue-500 text-blue-600'
                    : 'border-transparent text-gray-500 hover:text-gray-700'"
                class="cursor-pointer border-b-2 px-4 py-2.5 text-sm font-medium transition"
            >
                1. Изображение
            </button>

            <button
                type="button"
                @click="tab = 'main'"
                :class="tab === 'main'
                    ? 'border-blue-500 text-blue-600'
                    : 'border-transparent text-gray-500 hover:text-gray-700'"
                class="cursor-pointer border-b-2 px-4 py-2.5 text-sm font-medium transition"
            >
                2. Основное
            </button>

            <button
                type="button"
                @click="tab = 'content'"
                :class="tab === 'content'
                    ? 'border-blue-500 text-blue-600'
                    : 'border-transparent text-gray-500 hover:text-gray-700'"
                class="cursor-pointer border-b-2 px-4 py-2.5 text-sm font-medium transition"
            >
                3. Текст статьи
            </button>

            <button
                type="button"
                @click="tab = 'seo'"
                :class="tab === 'seo'
                    ? 'border-blue-500 text-blue-600'
                    : 'border-transparent text-gray-500 hover:text-gray-700'"
                class="cursor-pointer border-b-2 px-4 py-2.5 text-sm font-medium transition"
            >
                4. SEO-метаданные
            </button>
        </div>

        {{-- Вкладка 1: Заглавное изображение и предпросмотр --}}
        <div x-show="tab === 'image'" class="space-y-4">
            <div class="relative" id="image-block">
                <label for="image" class="text-gray-400">
                    Заглавное изображение
                </label>
                <input
                    type="file"
                    name="image"
                    id="image"
                    accept="image/*"
                    @change="preview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : preview"
                    class="mt-1 block w-full cursor-pointer border border-gray-300 bg-gray-50 text-sm text-gray-700 file:mr-4 file:cursor-pointer file:border-0 file:bg-gray-200 file:px-4 file:py-2 file:text-sm file:font-medium file:text-gray-700 hover:file:bg-gray-300"
                >
            </div>

            <div class="rounded border border-dashed border-gray-300 bg-gray-50 p-3">
                <template x-if="preview">
                    <img
                        :src="preview"
                        alt="Предпросмотр"
                        class="max-h-64 rounded object-contain"
                    >
                </template>
                <template x-if="!preview">
                    <div class="py-8 text-center text-sm text-gray-400">
                        Изображение не выбрано
                    </div>
                </template>
            </div>
        </div>

        {{-- Вкладка 2: Название, слаг, категория --}}
        <div x-show="tab === 'main'" x-cloak class="space-y-4">
            <x-admin.forms.input
                name="name"
                title="Название статьи"
                value="{{ old('name', $post->name ?? '') }}"
                requared=' <span class="text-red-400">*</span>'
            />

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <x-admin.forms.select
                    name="category_id"
                    title="Категория"
                    placeholder="Выберите категорию..."
                    :options="$categories"
                    value="{{ old('category_id', $post->category_id ?? '') }}"
                    requared=' <span class="text-red-400">*</span>'
                />

                @if (isset($post))
                    <x-admin.forms.input
                        name="slug"
                        title="URL (slug)"
                        value="{{ old('slug', $post->slug ?? '') }}"
                    />
                @endif
            </div>
        </div>

        {{-- Вкладка 3: Описание и полный текст --}}
        <div x-show="tab === 'content'" x-cloak class="space-y-4">
            <x-admin.forms.textarea
                name="description"
                title="Краткое описание (анонс)"
                placeholder="Краткий анонс статьи..."
                value="{{ old('description', $post->description ?? '') }}"
            />

            <x-admin.forms.textarea
                name="content"
                title="Текст статьи"
                placeholder="Содержимое статьи..."
                value="{{ old('content', $post->content ?? '') }}"
            />
        </div>

        {{-- Вкладка 4: SEO-метаданные --}}
        <div x-show="tab === 'seo'" x-cloak class="space-y-4">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <x-admin.forms.input
                    name="meta[title]"
                    title="Meta Title"
                    value="{{ old('meta.title', $post->meta['title'] ?? '') }}"
                />

                <x-admin.forms.input
                    name="meta[keywords]"
                    title="Meta Keywords"
                    value="{{ old('meta.keywords', $post->meta['keywords'] ?? '') }}"
                />
            </div>

            <x-admin.forms.textarea
                name="meta[description]"
                title="Meta Description"
                placeholder="Описание страницы для поисковых систем..."
                value="{{ old('meta.description', $post->meta['description'] ?? '') }}"
            />
        </div>
    </div>

    {{-- Кнопка отправки всегда видна внизу --}}
    <div class="border-t border-gray-200 pt-2">
        <x-admin.forms.button text="{{ isset($post) ? 'Сохранить' : 'Добавить' }}" />
    </div>
</x-admin.forms.form>





{{--<x-admin.forms.form>--}}
{{--    <x-slot:method>{{ isset($post) ? 'patch' : 'post' }}</x-slot>--}}
{{--    <x-slot:route>{{ isset($post) ? route('admin.blog.posts.edit', $post) : route('admin.blog.posts.create') }}</x-slot>--}}
{{--    <x-slot:modules>{{ isset($post) ? 'blogPostEdit' : 'blogPostCreate' }}</x-slot>--}}
{{--    <x-slot:id>{{ isset($post) ? $post->id : null }}</x-slot>--}}

{{--    <div data-post-tabs>--}}
{{--        --}}{{-- Навигация по вкладкам --}}
{{--        <div class="mb-5 flex border-b border-gray-200">--}}
{{--            <button--}}
{{--                type="button"--}}
{{--                data-tab-target="main"--}}
{{--                class="cursor-pointer border-b-2 border-blue-500 px-4 py-2.5 text-sm font-medium text-blue-600 transition"--}}
{{--            >--}}
{{--                1. Основное--}}
{{--            </button>--}}

{{--            <button--}}
{{--                type="button"--}}
{{--                data-tab-target="content"--}}
{{--                class="cursor-pointer border-b-2 border-transparent px-4 py-2.5 text-sm font-medium text-gray-500 transition hover:text-gray-700"--}}
{{--            >--}}
{{--                2. Текст статьи--}}
{{--            </button>--}}

{{--            <button--}}
{{--                type="button"--}}
{{--                data-tab-target="seo"--}}
{{--                class="cursor-pointer border-b-2 border-transparent px-4 py-2.5 text-sm font-medium text-gray-500 transition hover:text-gray-700"--}}
{{--            >--}}
{{--                3. SEO-метаданные--}}
{{--            </button>--}}
{{--        </div>--}}

{{--        --}}{{-- Вкладка 1: Название, слаг, категория --}}
{{--        <div data-tab-panel="main" class="space-y-4">--}}
{{--            <x-admin.forms.input--}}
{{--                name="name"--}}
{{--                title="Название статьи"--}}
{{--                value="{{ old('name', $post->name ?? '') }}"--}}
{{--                requared=' <span class="text-red-400">*</span>'--}}
{{--            />--}}

{{--            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">--}}
{{--                <x-admin.forms.select--}}
{{--                    name="category_id"--}}
{{--                    title="Категория"--}}
{{--                    placeholder="Выберите категорию..."--}}
{{--                    :options="$categories"--}}
{{--                    value="{{ old('category_id', $post->category_id ?? '') }}"--}}
{{--                    requared=' <span class="text-red-400">*</span>'--}}
{{--                />--}}

{{--                @if (isset($post))--}}
{{--                    <x-admin.forms.input--}}
{{--                        name="slug"--}}
{{--                        title="URL (slug)"--}}
{{--                        value="{{ old('slug', $post->slug ?? '') }}"--}}
{{--                    />--}}
{{--                @endif--}}
{{--            </div>--}}
{{--        </div>--}}

{{--        --}}{{-- Вкладка 2: Описание и полный текст --}}
{{--        <div data-tab-panel="content" class="hidden space-y-4">--}}
{{--            <x-admin.forms.textarea--}}
{{--                name="description"--}}
{{--                id="description"--}}
{{--                title="Краткое описание (анонс)"--}}
{{--                placeholder="Краткий анонс статьи..."--}}
{{--                value="{{ old('description', $post->description ?? '') }}"--}}
{{--            />--}}

{{--            <x-admin.forms.textarea--}}
{{--                name="content"--}}
{{--                id="content"--}}
{{--                title="Текст статьи"--}}
{{--                placeholder="Содержимое статьи..."--}}
{{--                value="{{ old('content', $post->content ?? '') }}"--}}
{{--            />--}}
{{--        </div>--}}

{{--        --}}{{-- Вкладка 3: SEO-метаданные --}}
{{--        <div data-tab-panel="seo" class="hidden space-y-4">--}}
{{--            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">--}}
{{--                <x-admin.forms.input--}}
{{--                    name="meta[title]"--}}
{{--                    title="Meta Title"--}}
{{--                    value="{{ old('meta.title', $post->meta['title'] ?? '') }}"--}}
{{--                />--}}

{{--                <x-admin.forms.input--}}
{{--                    name="meta[keywords]"--}}
{{--                    title="Meta Keywords"--}}
{{--                    value="{{ old('meta.keywords', $post->meta['keywords'] ?? '') }}"--}}
{{--                />--}}
{{--            </div>--}}

{{--            <x-admin.forms.textarea--}}
{{--                name="meta[description]"--}}
{{--                title="Meta Description"--}}
{{--                placeholder="Описание страницы для поисковых систем..."--}}
{{--                value="{{ old('meta.description', $post->meta['description'] ?? '') }}"--}}
{{--            />--}}
{{--        </div>--}}
{{--    </div>--}}

{{--    --}}{{-- Кнопка отправки всегда видна внизу --}}
{{--    <div class="border-t border-gray-200 pt-2">--}}
{{--        <x-admin.forms.button text="{{ isset($post) ? 'Сохранить' : 'Добавить' }}" />--}}
{{--    </div>--}}
{{--</x-admin.forms.form>--}}





{{--<x-admin.forms.form>--}}
{{--    <x-slot:method>{{ isset($post) ? 'patch' : 'post' }}</x-slot>--}}
{{--    <x-slot:route>{{ isset($post) ? route('admin.blog.posts.edit', $post) : route('admin.blog.posts.create') }}</x-slot>--}}
{{--    <x-slot:modules>{{ isset($post) ? 'blogPostEdit' : 'blogPostCreate' }}</x-slot>--}}
{{--    <x-slot:id>{{ isset($post) ? $post->id : null }}</x-slot>--}}

{{--    --}}{{-- Название статьи --}}
{{--    <x-admin.forms.input--}}
{{--        name="name"--}}
{{--        title="Название статьи"--}}
{{--        value="{{ old('name', $post->name ?? '') }}"--}}
{{--        requared=' <span class="text-red-400">*</span>'--}}
{{--    />--}}

{{--    --}}{{-- Slug (необязательно, сгенерируется через HasSlug, если оставить пустым) --}}
{{--    @if(isset($post))--}}
{{--    <x-admin.forms.input--}}
{{--        name="slug"--}}
{{--        title="URL (slug)"--}}
{{--        value="{{ old('slug', $post->slug ?? '') }}"--}}
{{--    />--}}
{{--    @endif--}}

{{--    <x-admin.forms.select--}}
{{--        name="category_id"--}}
{{--        title="Категория"--}}
{{--        placeholder="Выберите категорию..."--}}
{{--        :options="$categories"--}}
{{--        value="{{ old('category_id', $post->category_id ?? '') }}"--}}
{{--        requared=' <span class="text-red-400">*</span>'--}}
{{--    />--}}

{{--    --}}{{-- Краткое описание (анонс) --}}
{{--    <x-admin.forms.textarea--}}
{{--        name="description"--}}
{{--        title="Краткое описание (анонс)"--}}
{{--        placeholder="Краткий анонс статьи..."--}}
{{--        value="{{ old('description', $post->description ?? '') }}"--}}
{{--    />--}}

{{--    --}}{{-- Основной текст статьи --}}
{{--    <x-admin.forms.textarea--}}
{{--        name="content"--}}
{{--        title="Текст статьи"--}}
{{--        placeholder="Содержимое статьи..."--}}
{{--        value="{{ old('content', $post->content ?? '') }}"--}}
{{--    />--}}

{{--    --}}{{-- Блок SEO-метаданных (записывается в $post->meta) --}}
{{--    <div class="border-t border-gray-200 pt-4 space-y-4">--}}
{{--        <div class="text-sm font-medium text-gray-500">--}}
{{--            <h3>SEO-метаданные</h3>--}}
{{--        </div>--}}

{{--        <x-admin.forms.input--}}
{{--            name="meta[title]"--}}
{{--            title="Meta Title"--}}
{{--            value="{{ old('meta.title', $post->meta['title'] ?? '') }}"--}}
{{--        />--}}

{{--        <x-admin.forms.input--}}
{{--            name="meta[keywords]"--}}
{{--            title="Meta Keywords"--}}
{{--            value="{{ old('meta.keywords', $post->meta['keywords'] ?? '') }}"--}}
{{--        />--}}

{{--        <x-admin.forms.textarea--}}
{{--            name="meta[description]"--}}
{{--            title="Meta Description"--}}
{{--            placeholder="Описание страницы для поисковых систем..."--}}
{{--            value="{{ old('meta.description', $post->meta['description'] ?? '') }}"--}}
{{--        />--}}

{{--    </div>--}}

{{--    <x-admin.forms.button text="{{ isset($post) ? 'Сохранить' : 'Добавить' }}" />--}}
{{--</x-admin.forms.form>--}}

