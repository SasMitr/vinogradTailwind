@extends('admin.layouts.base')

@section('title', 'Каталог - Админка')

@section('content')
    <div class="p-2 text-2xl">
        @if (request('status') === null)
            <h2>Показаны все сорта из каталога</h2>
        @elseif (request('status') == 1)
            <h2>Показаны <span class="px-2 bg-green-400">только активные</span> сорта</h2>
        @elseif (request('status') == 0)
            <h2>Показаны <span class="px-2 bg-yellow-400">только не активные</span> сорта</h2>
        @endif
    </div>
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-3">
            <div class="">
                <a href="{{route('admin.product.index')}}" class="inline-block p-2 border text-gray-400 border-gray-300 transition-all duration-300 hover:bg-gray-300 hover:text-white">Все</a>
                <a href="{{route('admin.product.index',['status' => 1])}}" class="inline-block p-2 border text-green-400 border-green-300 transition-all duration-300 hover:bg-green-300 hover:text-white">Активные</a>
                <a href="{{route('admin.product.index',['status' => 0])}}" class="inline-block p-2 border text-yellow-400 border-yellow-300 transition-all duration-300 hover:bg-yellow-300 hover:text-white">Не активные</a>
            </div>

            <div class="relative w-full max-w-full sm:w-80" id="product-search">
                <input
                    type="text"
                    id="product-search-input"
                    class="h-10 w-full border border-gray-300 bg-white px-2 text-sm text-dark placeholder:text-lightgray focus:border-primary focus:outline-none"
                    placeholder="Поиск по названию (от 3 букв)"
                    autocomplete="off"
                    data-search-url="{{ route('admin.product.search') }}"
                    data-row-url="{{ route('admin.product.row', ['product' => '__ID__']) }}"
                >
                <div
                    id="product-search-results"
                    class="absolute left-0 right-0 top-full z-30 mt-1 hidden max-h-80 overflow-y-auto border border-gray-300 bg-white shadow-lg"
                ></div>
            </div>
        </div>

        {{--                    <a href="{{route('show_by_status', ['status' => 7])}}" class="btn btn-danger btn-sm">Удаленные</a>--}}
        <div class="">
            <a href="{{route('admin.product.create.show')}}" class="open-modal inline-block p-2 border text-blue-400 border-blue-300 transition-all duration-300 hover:bg-blue-300 hover:text-white">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                    <line x1="12" x2="12" y1="5" y2="19" />
                    <line x1="5" x2="19" y1="12" y2="12" />
                </svg>
            </a>
        </div>
    </div>

    <div class="mt-3 overflow-auto bg-white border border-gray-300">
        <table class="border-collapse w-full product-table" id="product-table">
            <thead>
            <tr class="text-left">
                <th class="border-b border-gray-300">ID</th>
                <th class="border-b border-gray-300">Название</th>
                <th class="border-b border-gray-300">Категория</th>
                <th class="border-b border-gray-300 flex justify-between items-center">
                    <span>Цены и количество</span>
                    <a href="{{route('admin.product.reset.catalog')}}" onclick="return confirm('Подтвердите обнуление базы!')" class="py-0.5 px-2 border text-red-400 border-red-400 transition-all duration-300 hover:bg-red-400 hover:text-white" role="button">Обнулить</a>
                </th>
                <th class="border-b border-gray-300">Картинка</th>
                <th class="border-b border-gray-300">Действия</th>
            </tr>
            </thead>
            <tbody id="product-table-body">
                @include('admin.shop.product.partials._rows', ['products' => $products])
            </tbody>
        </table>
    </div>

    <div class="mt-4 mb-10" id="product-pagination">
        {{ $products->onEachSide(1)->links('admin.components.pagination.tailwind') }}
    </div>
@endsection

@section('style')
    <link rel="stylesheet" href="/css/choices.min.css">
@endsection

@section('scripts')
    <script src="/js/ckeditor/ckeditor.js"></script>
    <script src="/js/choices.min.js"></script>
@endsection
