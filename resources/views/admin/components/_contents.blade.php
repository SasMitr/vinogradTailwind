@if (!empty($contents))
    <div class="my-6 grid grid-cols-1 gap-6 border-b border-gray-200 pb-6 lg:grid-cols-2">
        <div>
            <h5 class="pt-5 text-center text-xl font-medium text-gray-900">Содержание:</h5>
            <ul class="divide-y divide-gray-100">
                @foreach ($contents as $key => $value)
                    <li class="p-2">
                        <a href="#{{ $key }}" class="flex items-center rounded py-2 text-gray-500 transition hover:text-orange-400">
                            <h6 class="mb-0 font-medium">{{ $value }}</h6>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        <div>
            <h2 class="text-xl font-semibold text-gray-900">Реклама</h2>
            {{-- @include('components.reklama.yandex_blog_post_list') --}}
        </div>
    </div>
@endif
