@extends('admin.layouts.base')

@section('title')
    Блог -> index
@endsection

@section('content')
    <div class="rounded-lg border border-gray-200 bg-white p-5">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-lg font-semibold text-gray-900">Статьи блога</h1>
                <p class="text-sm text-gray-500">
                    Всего записей: {{ method_exists($posts, 'total') ? $posts->total() : $posts->count() }}
                </p>
            </div>

            <a
                href="{{ route('admin.blog.posts.create.form') }}"
                class="open-modal inline-flex items-center rounded-lg bg-primary px-4 py-2 text-sm font-medium text-white transition hover:opacity-90"
            >
                + Добавить статью
            </a>
        </div>

        @if (session('success'))
            <div class="mb-4 rounded-lg border border-green-300 bg-green-50 px-4 py-3 text-sm text-green-800">
                {{ session('success') }}
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="table-hover">
                <thead>
                <tr>
                    <th>ID</th>
                    <th class="whitespace-normal">Название</th>
                    <th>Категория</th>
                    <th>Просмотры</th>
                    <th>Фото</th>
                    <th class="text-right">Действия</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($posts as $post)
                    <tr id="row_{{$post->id}}" >
                        @include('admin.blog.post.partials._tr')
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="py-8 text-center text-gray">
                            Статей пока нет.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        @if (method_exists($posts, 'links'))
            <div class="mt-4">
                {{ $posts->links() }}
            </div>
        @endif
    </div>

@endsection

@section('scripts')
    <script src="/js/ckeditor/ckeditor.js"></script>

{{--    <script>--}}
{{--        document.addEventListener('change', async (event) => {--}}
{{--            const checkbox = event.target.closest('input[data-toggle-url]');--}}
{{--            if (!checkbox) {--}}
{{--                return;--}}
{{--            }--}}

{{--            const url = checkbox.dataset.toggleUrl;--}}
{{--            const previousState = !checkbox.checked;--}}
{{--            const label = checkbox.closest('label')?.querySelector('[data-toggle-label]');--}}
{{--            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';--}}

{{--            checkbox.disabled = true;--}}

{{--            try {--}}
{{--                const response = await fetch(url, {--}}
{{--                    method: 'PATCH',--}}
{{--                    headers: {--}}
{{--                        'Accept': 'application/json',--}}
{{--                        'Content-Type': 'application/json',--}}
{{--                        'X-CSRF-TOKEN': csrfToken,--}}
{{--                        'X-Requested-With': 'XMLHttpRequest',--}}
{{--                    },--}}
{{--                });--}}

{{--                if (!response.ok) {--}}
{{--                    throw new Error(`HTTP ${response.status}`);--}}
{{--                }--}}

{{--                const data = await response.json();--}}

{{--                if (typeof data.active === 'boolean') {--}}
{{--                    checkbox.checked = data.active;--}}
{{--                }--}}

{{--                if (label && data.label) {--}}
{{--                    label.textContent = data.label;--}}
{{--                }--}}
{{--            } catch (error) {--}}
{{--                // При ошибке сети или сервера возвращаем тумблер в исходное положение--}}
{{--                checkbox.checked = previousState;--}}
{{--                console.error('Ошибка обновления статуса:', error);--}}
{{--                alert('Не удалось сохранить изменения. Попробуйте ещё раз.');--}}
{{--            } finally {--}}
{{--                checkbox.disabled = false;--}}
{{--            }--}}
{{--        });--}}
{{--    </script>--}}
@endsection
