@extends('admin.layouts.base')

@section('title', 'Блог: ' . $post->name)

@section('content')
    <div class="space-y-5">
        {{-- Шапка --}}
        <div class="flex flex-wrap items-start justify-between gap-4 rounded-lg border border-gray-200 bg-white p-5">
            <div class="flex items-start gap-3">
                <a
                    href="{{ route('admin.blog.posts.index') }}"
                    title="К списку статей"
                    class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-gray-200 text-gray-500 transition hover:border-primary hover:text-primary"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                    </svg>
                </a>

                <div>
                    <h1 class="text-lg font-semibold text-gray-900">{{ $post->name }}</h1>
                    <p class="mt-1 text-sm text-gray-500">
                        Статья #{{ $post->id }}
                        <span class="mx-1">·</span>
                        <span class="font-mono">{{ $post->slug }}</span>
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                @if ($post->category)
                    <span class="inline-flex items-center rounded-full bg-blue-50 px-3 py-1 text-xs font-medium text-blue-700">
                        {{ $post->category->name }}
                    </span>
                @endif

                <label for="toggle-{{ $post->id }}" class="relative inline-block h-6 w-11 cursor-pointer">
                    <input
                        type="checkbox"
                        id="toggle-{{ $post->id }}"
                        class="toggle-status peer sr-only"
                        @checked((int) $post->status === 1)
                        data-url="{{ route('admin.blog.posts.ajax.status', $post) }}"
                    >
                    <span class="absolute inset-0 rounded-full bg-gray-200 transition-colors duration-200 ease-in-out peer-checked:bg-green-600 peer-disabled:pointer-events-none peer-disabled:opacity-50"></span>
                    <span class="absolute start-0.5 top-1/2 size-5 -translate-y-1/2 rounded-full bg-white shadow-xs transition-transform duration-200 ease-in-out peer-checked:translate-x-full"></span>
                </label>

                <a
                    href="{{ route('admin.blog.posts.edit.form', $post) }}"
                    title="Редактировать"
                    class="open-modal text-lightgray hover:bg-primary/10 bg-gray/10 h-10 w-10 rounded items-center flex justify-center hover:text-primary"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L6.832 19.82a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.863 4.487Zm0 0L19.5 7.125" />
                    </svg>
                </a>

                <div x-data="{ dropdown: false }" class="dropdown">
                    <a
                        href="javaScript:;"
                        title="О статье"
                        class="text-lightgray hover:bg-primary/10 bg-gray/10 h-10 w-10 rounded items-center flex justify-center hover:text-primary"
                        @click="dropdown = !dropdown"
                        @keydown.escape="dropdown = false"
                    >
                        <svg width="18" height="4" viewBox="0 0 18 4" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="2" cy="2" r="2" fill="currentColor"></circle>
                            <circle cx="9" cy="2" r="2" fill="currentColor"></circle>
                            <circle cx="16" cy="2" r="2" fill="currentColor"></circle>
                        </svg>
                    </a>
                    <ul x-show="dropdown" @click.away="dropdown = false" x-transition="" x-transition.duration.300ms="" class="right-0 whitespace-nowrap" style="display: none;">
                        <li class="font-semibold text-gray-900">О статье</li>
                        <li>
                            <div class="justify-between gap-6">
                                <span class="text-gray-500">Автор</span>
                                <span>{{ $post->author?->name ?? '—' }}</span>
                            </div>
                        </li>
                        <li>
                            <div class="justify-between gap-6">
                                <span class="text-gray-500">Категория</span>
                                <span>{{ $post->category?->name ?? '—' }}</span>
                            </div>
                        </li>
                        <li>
                            <div class="justify-between gap-6">
                                <span class="text-gray-500">Просмотры</span>
                                <span>{{ number_format((int) $post->view, 0, '.', ' ') }}</span>
                            </div>
                        </li>
                        <li>
                            <div class="justify-between gap-6">
                                <span class="text-gray-500">Комментарии</span>
                                <span>{{ $post->comments_count }}</span>
                            </div>
                        </li>
                        <li>
                            <div class="justify-between gap-6">
                                <span class="text-gray-500">Дата добавления</span>
                                <span>{{ getRusDate($post->date_add) }}</span>
                            </div>
                        </li>
                        <li>
                            <div class="justify-between gap-6">
                                <span class="text-gray-500">Дата изменения</span>
                                <span>{{ getRusDate($post->date_edit) }}</span>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="mx-auto w-full max-w-[1200px] space-y-5">
            {{-- Статья --}}
            <div class="rounded-lg border border-gray-200 bg-white p-5">
                <img
                    src="{{ $post->getImage('660x495') }}"
                    alt="{{ $post->name }}"
                    class="mb-5 max-h-[420px] w-full rounded border border-gray-200 bg-gray-50 object-cover"
                >

                @if ($post->description)
                    <div class="mb-5 rounded-lg border-l-4 border-primary bg-gray-50 p-4 text-gray-600">
                        {!! $post->description !!}
                    </div>
                @endif

                @include('admin.components._contents')

                @if ($post->content)
                    <div class="flow-root text-gray-700 [&_a]:text-primary [&_a]:underline [&_h2]:mt-5 [&_h2]:mb-2 [&_h2]:text-lg [&_h2]:font-semibold [&_h3]:mt-4 [&_h3]:mb-2 [&_h3]:font-semibold [&_img]:h-auto [&_img]:max-w-full [&_img]:rounded [&_ol]:my-2 [&_ol]:list-decimal [&_ol]:pl-6 [&_p]:mb-3 [&_ul]:my-2 [&_ul]:list-disc [&_ul]:pl-6">
                        {!! $post->content !!}
                    </div>
                @else
                    <p class="text-sm text-gray-400">Текст статьи не заполнен.</p>
                @endif
            </div>

            {{-- Комментарии --}}
            <div class="rounded-lg border border-gray-200 bg-white p-5">
                <div class="mb-4 flex items-center justify-between">
                    <h2 class="font-semibold text-gray-900">Комментарии</h2>
                    <span class="text-sm text-gray-500">{{ $post->comments_count }}</span>
                </div>

                @forelse ($comments as $comment)
                    <div class="border-b border-gray-100 py-3 last:border-b-0 last:pb-0">
                        <div class="mb-1 flex flex-wrap items-center justify-between gap-2 text-xs text-gray-500">
                            <span class="font-medium text-gray-700">{{ $comment->author?->name ?? $comment->commentAuthor?->name ?? 'Гость' }}</span>
                            <span>{{ getRusDate($comment->date_coment) }}</span>
                        </div>
                        <p class="whitespace-pre-line break-words text-sm text-gray-700">{{ $comment->text }}</p>
                    </div>
                @empty
                    <p class="text-sm text-gray-400">Комментариев пока нет.</p>
                @endforelse

                @if ($post->comments_count > $comments->count())
                    <p class="mt-3 text-xs text-gray-400">
                        Показаны последние {{ $comments->count() }} из {{ $post->comments_count }}.
                    </p>
                @endif
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="/js/ckeditor/ckeditor.js"></script>
@endsection
