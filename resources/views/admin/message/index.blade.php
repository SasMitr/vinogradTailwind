@extends('admin.layouts.base')

@section('title', 'Сообщения')

@section('content')
    <div
        class="rounded-lg border border-gray-200 bg-white p-5"
        x-data="{
            selected: [],
            allIds: @js($messages->getCollection()->pluck('id')->map(fn ($id) => (string) $id)->values()),
            get allSelected() {
                return this.allIds.length > 0 && this.selected.length === this.allIds.length;
            },
            toggleAll(event) {
                this.selected = event.target.checked ? [...this.allIds] : [];
            },
        }"
    >
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-lg font-semibold text-gray-900">Сообщения</h1>
                <p class="text-sm text-gray-500">
                    Всего сообщений: {{ $messages->total() }}
                    @if ($unreadCount > 0)
                        <span class="mx-1">·</span>
                        <span class="font-medium text-blue-600">Непрочитанных: {{ $unreadCount }}</span>
                    @endif
                </p>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-4 rounded-lg border border-green-300 bg-green-50 px-4 py-3 text-sm text-green-800">
                {{ session('success') }}
            </div>
        @endif

        <form
            method="POST"
            action="{{ route('admin.messages.delete') }}"
            @submit="if (!confirm('Удалить выбранные сообщения?')) $event.preventDefault()"
        >
            @csrf
            @method('DELETE')

            <div class="mb-4 flex flex-wrap items-center gap-3">
                <label class="inline-flex cursor-pointer items-center gap-2 text-sm text-gray-600">
                    <input
                        type="checkbox"
                        class="size-4 rounded border-gray-300 text-primary focus:ring-primary"
                        title="Выбрать все"
                        aria-label="Выбрать все"
                        @change="toggleAll($event)"
                        :checked="allSelected"
                        :indeterminate="selected.length > 0 && !allSelected"
                    >
                    <span>Выбрать все</span>
                </label>

                <button
                    type="submit"
                    class="whitespace-nowrap rounded-md border border-red-200 bg-red-50 px-2.5 py-1 text-xs font-medium text-red-600 transition hover:border-red-500 hover:bg-red-500 hover:text-white disabled:cursor-not-allowed disabled:opacity-50"
                    :disabled="selected.length === 0"
                >
                    Удалить выбранные
                    <span x-text="selected.length > 0 ? '(' + selected.length + ')' : ''"></span>
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="table-hover w-full text-left text-sm">
                    <thead>
                    <tr class="border-b border-gray-200 text-xs uppercase text-gray-500">
                        <th class="w-px whitespace-nowrap py-3 pr-4"></th>
                        <th class="whitespace-nowrap py-3 pr-4 text-center">Ответ</th>
                        <th class="whitespace-nowrap py-3 pr-4">Отправитель</th>
                        <th class="whitespace-nowrap py-3 pr-4">Сообщение</th>
                        <th class="whitespace-nowrap py-3">Дата создания</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse ($messages as $message)
                        @include('admin.message.partials._row', ['message' => $message])
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-gray-400">
                                Сообщений пока нет.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </form>

        @if ($messages->hasPages())
            <div class="mt-4">
                {{ $messages->links('admin.components.pagination.tailwind') }}
            </div>
        @endif
    </div>
@endsection
