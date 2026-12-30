@extends('admin.layouts.base')

@section('title', 'Страница: ' . $page->name)

@section('content')
    <div class="space-y-5">
        {{-- Шапка --}}
        <div class="flex flex-wrap items-start justify-between gap-4 rounded-lg border border-gray-200 bg-white p-5">
            <div class="flex items-start gap-3">
                <a
                    href="{{ route('admin.page.index') }}"
                    title="К списку страниц"
                    class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-gray-200 text-gray-500 transition hover:border-primary hover:text-primary"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                    </svg>
                </a>

                <div>
                    <h1 class="text-lg font-semibold text-gray-900">{{ $page->name }}</h1>
                    <p class="mt-1 text-sm text-gray-500">
                        Страница #{{ $page->id }}
                        <span class="mx-1">·</span>
                        <span class="font-mono">{{ $page->slug }}</span>
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-medium {{ (int) $page->status === 1 ? 'bg-green-50 text-green-700' : 'bg-yellow-50 text-yellow-700' }}">
                    {{ (int) $page->status === 1 ? 'Активна' : 'Черновик' }}
                </span>

                <label for="toggle-{{ $page->id }}" class="relative inline-block h-6 w-11 cursor-pointer">
                    <input
                        type="checkbox"
                        id="toggle-{{ $page->id }}"
                        class="toggle-status peer sr-only"
                        @checked((int) $page->status === 1)
                        data-url="{{ route('admin.page.toggle.status', $page) }}"
                    >
                    <span class="absolute inset-0 rounded-full bg-gray-200 transition-colors duration-200 ease-in-out peer-checked:bg-green-600 peer-disabled:pointer-events-none peer-disabled:opacity-50"></span>
                    <span class="absolute start-0.5 top-1/2 size-5 -translate-y-1/2 rounded-full bg-white shadow-xs transition-transform duration-200 ease-in-out peer-checked:translate-x-full"></span>
                </label>

                <a
                    href="{{ route('admin.page.update.form', $page) }}"
                    class="inline-flex items-center gap-2 rounded-lg bg-primary px-4 py-2 text-sm font-medium text-white transition hover:opacity-90"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L6.832 19.82a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.863 4.487Zm0 0L19.5 7.125" />
                    </svg>
                    Редактировать
                </a>

                <a
                    href="{{ route('admin.page.confirm', $page) }}"
                    class="open-modal inline-flex items-center gap-2 rounded-lg border border-red-200 bg-red-50 px-4 py-2 text-sm font-medium text-red-600 transition hover:border-red-500 hover:bg-red-500 hover:text-white"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                    </svg>
                    Удалить
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-5 lg:grid-cols-3">
            <div class="space-y-5 lg:col-span-2">
                {{-- Содержимое страницы --}}
                <div class="rounded-lg border border-gray-200 bg-white p-5">
                    <h2 class="mb-4 text-lg font-semibold text-gray-900">{{ $page->title }}</h2>

                    @if ($page->content)
                        <div class="flow-root text-gray-700 [&_a]:text-primary [&_a]:underline [&_h2]:mt-5 [&_h2]:mb-2 [&_h2]:text-lg [&_h2]:font-semibold [&_h3]:mt-4 [&_h3]:mb-2 [&_h3]:font-semibold [&_img]:h-auto [&_img]:max-w-full [&_img]:rounded [&_ol]:my-2 [&_ol]:list-decimal [&_ol]:pl-6 [&_p]:mb-3 [&_ul]:my-2 [&_ul]:list-disc [&_ul]:pl-6">
                            {!! $page->content !!}
                        </div>
                    @else
                        <p class="text-sm text-gray-400">Текст страницы не заполнен.</p>
                    @endif
                </div>
            </div>

            <div class="space-y-5">
                {{-- Основные данные --}}
                <div class="rounded-lg border border-gray-200 bg-white p-5">
                    <h2 class="mb-4 font-semibold text-gray-900">О странице</h2>

                    <dl class="space-y-3 text-sm">
                        <div class="flex items-start justify-between gap-3">
                            <dt class="shrink-0 text-gray-500">ID</dt>
                            <dd class="text-right text-gray-900">{{ $page->id }}</dd>
                        </div>

                        <div class="flex items-start justify-between gap-3">
                            <dt class="shrink-0 text-gray-500">Название</dt>
                            <dd class="text-right text-gray-900">{{ $page->name }}</dd>
                        </div>

                        <div class="flex items-start justify-between gap-3">
                            <dt class="shrink-0 text-gray-500">Заголовок</dt>
                            <dd class="text-right text-gray-900">{{ $page->title }}</dd>
                        </div>

                        <div class="flex items-start justify-between gap-3">
                            <dt class="shrink-0 text-gray-500">Slug</dt>
                            <dd class="break-all text-right font-mono text-gray-900">{{ $page->slug }}</dd>
                        </div>

                        <div class="flex items-start justify-between gap-3">
                            <dt class="shrink-0 text-gray-500">Сортировка</dt>
                            <dd class="text-right text-gray-900">{{ $page->sort }}</dd>
                        </div>

                        <div class="flex items-start justify-between gap-3">
                            <dt class="shrink-0 text-gray-500">Статус</dt>
                            <dd class="text-right text-gray-900">
                                {{ (int) $page->status === 1 ? 'Активна' : 'Черновик' }}
                            </dd>
                        </div>

                        @if ($page->meta_key)
                            <div class="flex items-start justify-between gap-3">
                                <dt class="shrink-0 text-gray-500">Meta Keywords</dt>
                                <dd class="break-words text-right text-gray-900">{{ $page->meta_key }}</dd>
                            </div>
                        @endif

                        @if ($page->meta_desc)
                            <div class="flex items-start justify-between gap-3">
                                <dt class="shrink-0 text-gray-500">Meta Description</dt>
                                <dd class="break-words text-right text-gray-900">{{ $page->meta_desc }}</dd>
                            </div>
                        @endif
                    </dl>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="/js/ckeditor/ckeditor.js"></script>
@endsection
