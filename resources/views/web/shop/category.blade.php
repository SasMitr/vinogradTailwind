@extends('web.layouts.left_sidebar')

@php
    $isFilterPage = !empty($isFilterPage);
    $categoryName = isset($category) && $category
        ? $category->name
        : ($isFilterPage ? 'Подбор сортов винограда' : 'Саженцы винограда');
    $currentName = isset($category) && $category
        ? $category->name
        : ($isFilterPage ? 'Подбор по фильтрам' : 'Все сорта');
    $pageNumber = max(1, (int) ($page ?? $products->currentPage()));
    $categoryTitle = $pageNumber > 1
        ? "{$categoryName} — страница {$pageNumber} | Лоза"
        : "{$categoryName} — купить в Минске с доставкой по Беларуси | Лоза";
    $categoryDescription = 'Каталог саженцев и черенков винограда из собственного маточника: проверенные сорта с фото и ценами, бережная упаковка, доставка по Минску и всей Беларуси.';
    $categorySchema = [
        '@context' => 'https://schema.org',
        '@type' => 'CollectionPage',
        'name' => $categoryTitle,
        'description' => $categoryDescription,
        'url' => url()->current(),
        'inLanguage' => 'ru-RU',
        'isPartOf' => [
            '@type' => 'WebSite',
            'name' => 'Лоза',
            'url' => url('/'),
        ],
    ];
@endphp

@section('title', $categoryTitle)
@section('description', $categoryDescription)
@section('robots', 'index, follow')

@push('schema')
    <script type="application/ld+json">
        @json($categorySchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
    </script>
@endpush

@section('breadcrumbs')
    @if(isset($category))
        <a href="{{ route('shop.category') }}">Каталог</a>
        <i>/</i>
        <span class="current">{{ $category->name }}</span>
    @else
        <span class="current">Каталог</span>
    @endif
@endsection

@section('sortbar')
    <span class="sortbar__count">Найдено сортов: <b data-visible-count>{{ $products->total() }}</b></span>
    <label class="sort-select">
        <span>Сортировка</span>
        <select data-sort aria-label="Сортировка">
            <option value="popular">по популярности</option>
            <option value="price_asc">сначала дешевле</option>
            <option value="price_desc">сначала дороже</option>
            <option value="rating">по рейтингу</option>
            <option value="name">по алфавиту</option>
        </select>
    </label>
    <div class="view-switch" role="group" aria-label="Вид каталога">
        <a href="#" aria-label="Сетка" title="Сетка">
            <svg width="17" height="17" viewBox="0 0 20 20" aria-hidden="true">
                <use href="#icon-grid"/></svg>
        </a>
        <a class="is-active" aria-current="page" href="#" aria-label="Список" title="Список">
            <svg width="17" height="17" viewBox="0 0 20 20" aria-hidden="true">
                <use href="#icon-list"/></svg>
        </a>
        <a href="#" aria-label="Таблица" title="Таблица">
            <svg width="17" height="17" viewBox="0 0 20 20" aria-hidden="true">
                <use href="#icon-table"/></svg>
        </a>
    </div>
@endsection

@section('main-content')
    <main class="inner-main">

        <div class="inner-head">
            <div>
                <span class="eyebrow">Каталог • сезон 2027</span>
                @if(isset($category) && $category)
                    <h1 class="title">{{ $category->name }}</h1>
                @elseif($isFilterPage)
                    <h1 class="title">Подбор <em>сортов</em></h1>
                @else
                    <h1 class="title">Все сорта <em>винограда</em></h1>
                @endif
                <p>Столовые, технические и бессемянные сорта из собственного маточника. Уточните регион и селекционера — покажем подходящие сорта или подберём вместе с агрономом.</p>
            </div>
            <div class="inner-head__aside"><b>{{ $products->total() }}</b>сортов найдено</div>
        </div>

        @if($products->isNotEmpty())
            <div class="catalog-list" data-product-list>
                @foreach($products as $product)
                    @include('web.shop.partials.category.product_catalog-list')
                @endforeach
            </div>

            <div class="product-note">
                <span>Показано {{ $products->firstItem() }}–{{ $products->lastItem() }} из {{ $products->total() }} сортов. Не нашли нужный — спросите агронома.</span>
                <a href="#contacts">Подобрать сорт у агронома →</a>
            </div>

            {{ $products->withQueryString()->onEachSide(1)->links('web.partials.pagination') }}
        @else
            <div class="empty-state is-visible">
                <h3>Ничего не нашлось</h3>
                <p>Попробуйте снять часть фильтров — или напишите агроному, и мы подберём сорт под ваш регион вручную.</p>
                <a class="btn btn--primary" href="{{ route('shop.category') }}">Сбросить фильтры</a>
            </div>
        @endif
    </main>
@endsection
