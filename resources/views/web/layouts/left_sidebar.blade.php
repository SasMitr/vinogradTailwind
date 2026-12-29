@extends('web.layouts.base')

@section('content')
    @php
        $isProductPage = isset($product) && !isset($products);
        $currentName = $currentName ?? ($isProductPage ? $product->name : 'Каталог');
    @endphp

    <div class="sortbar">
        <div class="wrap sortbar__in">
            <nav class="crumbs" aria-label="Хлебные крошки">
                <a href="{{ route('shop.home') }}">Главная</a>
                <i>/</i>
                @yield('breadcrumbs')
            </nav>
            <div class="sortbar__controls">
                @yield('sortbar')
            </div>
        </div>
    </div>

    <div class="wrap">
        <div class="inner-layout">
            <aside class="sidebar" aria-label="Контакты и фильтры">
                <div class="side-card side-contacts" id="contacts">
                    <span class="side-contacts__eyebrow">Агроном на связи</span>
                    <h3>Поможем выбрать сорт под ваш участок</h3>
                    <p>Расскажите о регионе, почве и цели посадки — подберём 3–5 сортов и подскажем, как укрыть лозу на первую зиму.</p>
                    <a class="side-contacts__phone" href="tel:+375291234567">+375 29 123-45-67<small>Ежедневно с 9:00 до 21:00</small></a>
                    <div class="messengers">
                        <a href="#" aria-label="Telegram">TG</a>
                        <a href="#" aria-label="WhatsApp">WA</a>
                        <a href="#" aria-label="Viber">VB</a>
                        <span>Отвечаем за 15 минут</span>
                    </div>
                    <a class="btn btn--gold" href="mailto:agronom@loza.example">Написать агроному <span class="btn__arrow">→</span></a>
                </div>

                @foreach(filters() as $filter)
                    @if($filter->key() === 'category')
                        {!! $filter !!}
                    @endif
                @endforeach

                <form class="side-card side-filters" method="GET" action="{{ route('shop.category.filter') }}" data-filters aria-label="Фильтры каталога">
                    <div class="side-filters__head">
                        <h3>Фильтры</h3>
                        <a class="side-filters__reset" href="{{ route('shop.category') }}">Сбросить</a>
                    </div>

                    @foreach(filters() as $filter)
                        @continue($filter->key() === 'category')
                        {!! $filter !!}
                    @endforeach

                    @if(request('order_by'))
                        <input type="hidden" name="order_by" value="{{ request('order_by') }}">
                    @endif
                    @if(request('ripening_by'))
                        <input type="hidden" name="ripening_by" value="{{ request('ripening_by') }}">
                    @endif

                    <button class="btn btn--primary side-filters__apply" type="submit">Показать результаты @isset($products)<span class="side-filters__count">{{ $products->total() }}</span>@endisset</button>
                </form>
            </aside>

            @yield('main-content')

        </div>
    </div>

@endsection

