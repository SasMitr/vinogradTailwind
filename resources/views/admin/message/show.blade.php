@extends('admin.layouts.base')

@section('title', 'Сообщение #' . $message->id)

@section('content')
    <div class="space-y-5">
        <div class="flex flex-wrap items-start justify-between gap-4 rounded-lg border border-gray-200 bg-white p-5">
            <div class="flex items-start gap-3">
                <a
                    href="{{ route('admin.messages.index') }}"
                    title="К списку сообщений"
                    class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-gray-200 text-gray-500 transition hover:border-primary hover:text-primary"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                    </svg>
                </a>

                <div>
                    <h1 class="text-lg font-semibold text-gray-900">Сообщение #{{ $message->id }}</h1>
                    <p class="mt-1 text-sm text-gray-500">
                        {{ $message->name ?: 'Без имени' }}
                        <span class="mx-1">·</span>
                        {{ getRusDate($message->date_at) }}
                    </p>
                </div>
            </div>

{{--            <div class="flex flex-wrap items-center gap-2">--}}
{{--                @if ($replies->isNotEmpty())--}}
{{--                    <span class="inline-flex items-center rounded-full bg-green-50 px-3 py-1 text-xs font-medium text-green-700">--}}
{{--                        На сообщение ответили--}}
{{--                    </span>--}}
{{--                @else--}}
{{--                    <span class="inline-flex items-center rounded-full bg-amber-50 px-3 py-1 text-xs font-medium text-amber-700">--}}
{{--                        Без ответа--}}
{{--                    </span>--}}
{{--                @endif--}}
{{--            </div>--}}
        </div>

        <div class="grid grid-cols-1 gap-5 lg:grid-cols-3">
            <div class="space-y-5 lg:col-span-2">
                <div class="rounded-lg border border-gray-200 bg-white p-5">
                    <h2 class="mb-4 font-semibold text-gray-900">Текст сообщения</h2>
                    <p class="whitespace-pre-line break-words text-gray-700">{{ $message->message }}</p>
                </div>

                @if ($replies->isNotEmpty())
                    <div class="rounded-lg border border-gray-200 bg-white p-5">
                        <div class="mb-4 flex items-center justify-between gap-2">
                            <h2 class="font-semibold text-gray-900">Ответы на сообщение</h2>
                            <span class="text-sm text-gray-500">{{ $replies->count() }}</span>
                        </div>

                        <div class="space-y-4">
                            @foreach ($replies as $reply)
                                <div class="rounded-xl border border-gray-200 bg-gray-50 p-4">
                                    <div class="mb-2 flex flex-wrap items-center justify-between gap-2">
                                        <span class="text-sm font-semibold text-gray-900">Ответ администрации</span>
                                        <span class="whitespace-nowrap text-xs text-gray-400">
                                            {{ getRusDate($reply->date_at) }}
                                        </span>
                                    </div>
                                    <p class="whitespace-pre-line break-words text-sm leading-relaxed text-gray-700">{{ $reply->message }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <div class="space-y-5">
                <div class="rounded-lg border border-gray-200 bg-white p-5">
                    <h2 class="mb-4 font-semibold text-gray-900">О сообщении</h2>

                    <dl class="space-y-3 text-sm">
                        <div class="flex items-start justify-between gap-3">
                            <dt class="shrink-0 text-gray-500">ID</dt>
                            <dd class="text-right text-gray-900">{{ $message->id }}</dd>
                        </div>

                        <div class="flex items-start justify-between gap-3">
                            <dt class="shrink-0 text-gray-500">Отправитель</dt>
                            <dd class="text-right text-gray-900">{{ $message->name ?: 'Без имени' }}</dd>
                        </div>

                        @if ($message->email)
                            <div class="flex items-start justify-between gap-3">
                                <dt class="shrink-0 text-gray-500">Email</dt>
                                <dd class="break-all text-right text-gray-900">{{ $message->email }}</dd>
                            </div>
                        @endif

                        @if ($message->phone)
                            <div class="flex items-start justify-between gap-3">
                                <dt class="shrink-0 text-gray-500">Телефон</dt>
                                <dd class="text-right text-gray-900">{{ formatPhone($message->phone) }}</dd>
                            </div>
                        @endif

                        <div class="flex items-start justify-between gap-3">
                            <dt class="shrink-0 text-gray-500">Дата</dt>
                            <dd class="text-right text-gray-900">{{ getRusDate($message->date_at) }}</dd>
                        </div>

                        <div class="flex items-start justify-between gap-3">
                            <dt class="shrink-0 text-gray-500">Ответов</dt>
                            <dd class="text-right text-gray-900">{{ $replies->count() }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>

        @if ($orders->isNotEmpty())
            <div class="rounded-lg border border-gray-200 bg-white" x-data="{ open: false }">
                <button
                    type="button"
                    class="flex w-full items-center justify-between gap-3 p-5 text-left"
                    @click="open = !open"
                >
                    <span class="font-semibold text-gray-900">
                        Заказы автора{{ $ordersAuthorName ? ' - ' . $ordersAuthorName : '' }}
                    </span>
                    <span class="flex shrink-0 items-center gap-2 text-sm text-gray-500">
                        {{ $orders->count() }}
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="size-5 transition-transform" :class="{ 'rotate-180': open }">
                            <path fill="currentColor" d="M11.9997 13.1714L16.9495 8.22168L18.3637 9.63589L11.9997 15.9999L5.63574 9.63589L7.04996 8.22168L11.9997 13.1714Z"></path>
                        </svg>
                    </span>
                </button>

                <div x-show="open" x-collapse x-cloak class="border-t border-gray-200 p-5">
                    @include('admin.message.partials.orders', ['orders' => $orders])
                </div>
            </div>
        @endif

        <div class="rounded-lg border border-gray-200 bg-white p-5">
            <h2 class="mb-4 font-semibold text-gray-900">Ответить на сообщение</h2>

            @if ($message->email)
                <form method="POST" action="{{ route('admin.messages.reply', $message) }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="reply-message" class="mb-1 block text-sm text-gray-500">
                            Текст ответа <span class="text-red-400">*</span>
                        </label>
                        <textarea
                            id="reply-message"
                            name="message"
                            rows="6"
                            required
                            placeholder="Введите текст ответа..."
                            class="w-full rounded-lg border px-3 py-2 text-gray-700 font-normal focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary {{ $errors->has('message') ? 'border-red-400' : 'border-gray-300' }}"
                        >{{ old('message') }}</textarea>

                        @if ($errors->has('message'))
                            <p class="mt-1 text-sm text-red-500">{{ $errors->first('message') }}</p>
                        @endif
                    </div>

                    <div class="flex items-center justify-between gap-3">
                        <p class="text-xs text-gray-400">
                            Письмо будет отправлено на {{ $message->email }}. Текст исходного сообщения будет добавлен в письмо автоматически.
                        </p>

                        <button
                            type="submit"
                            class="shrink-0 rounded-lg bg-primary px-4 py-2 text-sm font-medium text-white transition hover:opacity-90"
                        >
                            Отправить ответ
                        </button>
                    </div>
                </form>
            @else
                <p class="text-sm text-gray-500">
                    У отправителя не указан email, поэтому ответное письмо отправить невозможно.
                </p>
            @endif
        </div>
    </div>
@endsection
