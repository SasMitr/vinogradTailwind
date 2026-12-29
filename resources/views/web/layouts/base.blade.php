<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="light scroll-smooth" dir="ltr">
<head>
    @php
        $brandName = env('APP_NAME');
        $defaultTitle = $brandName . ' — интернет-магазин саженцев винограда в Минске и Беларуси';
        $defaultDescription = 'Саженцы и черенки винограда из собственного маточника: 120+ проверенных сортов, бережная упаковка, доставка по Минску и Беларуси, гарантия приживаемости.';

        $metaTitle = trim($__env->yieldContent('title')) ?: $defaultTitle;
        $metaDescription = trim($__env->yieldContent('description')) ?: (trim($__env->yieldContent('desc')) ?: $defaultDescription);
        $metaRobots = trim($__env->yieldContent('robots')) ?: 'index, follow';
        $metaCanonical = trim($__env->yieldContent('canonical')) ?: url()->current();
        $ogType = trim($__env->yieldContent('og_type')) ?: 'website';
        $ogTitle = trim($__env->yieldContent('og_title')) ?: $metaTitle;
        $ogDescription = trim($__env->yieldContent('og_description')) ?: $metaDescription;
        $ogImage = trim($__env->yieldContent('og_image')) ?: asset('images/brand/logo-vinograd-v-minske.png');
    @endphp

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $metaTitle }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <meta name="robots" content="{{ $metaRobots }}">
    <link rel="canonical" href="{{ $metaCanonical }}">

    {{-- Open Graph --}}
    <meta property="og:type" content="{{ $ogType }}">
    <meta property="og:title" content="{{ $ogTitle }}">
    <meta property="og:description" content="{{ $ogDescription }}">
    <meta property="og:url" content="{{ $metaCanonical }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta property="og:locale" content="ru_RU">
    <meta property="og:site_name" content="{{ $brandName }}">

    @yield('head')
    @stack('meta')
    @stack('schema')

    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    <meta name="theme-color" content="#1F3D2C">

    {{--    <link rel="shortcut icon" href="{{asset('images/favicon.ico')}}">--}}
    {{--    <link rel="shortcut icon" href="{{Storage::url('pics/img/logo/logo.svg')}}">--}}
    @if (file_exists(public_path('build/web/manifest.json')) || file_exists(public_path('hot')))
        {{ Vite::useBuildDirectory('/build/web') }}
        @vite(['resources/css/web/app.css', 'resources/js/web/app.js'])
    @else
    @endif

    @include('web.layouts.partials.sprite')

</head>

<body class="dark:bg-slate-900">

<div class="topbar">
    <div class="wrap topbar__in">
        <div class="topbar__note"><span class="topbar__dot"></span>Сезон 2027 открыт: черенки из зимней заготовки уже в наличии</div>
        <div class="topbar__links">
            <a href="index.html#trust">Доставка</a>
            <a href="index.html#trust">Гарантии</a>
            <a href="index.html#footer">Агроном на связи</a>
            <a class="topbar__phone" href="tel:+375291234567">+375 29 123-45-67</a>
        </div>
    </div>
</div>

@include('web.layouts._navbar')

@include('components.errors')

@yield('content')

<footer class="footer" id="footer">
    <div class="wrap">
        <div class="footer__cta">
            <div>
                <span class="eyebrow eyebrow--light">Первый шаг — за вами</span>
                <h2 class="title">Поможем выбрать сорт <em>под ваш регион</em></h2>
                <p>Расскажите, где и зачем сажаете виноград, — подберём 3–5 сортов, которые точно успеют вызреть, и пришлём памятку по посадке.</p>
            </div>
            <div class="footer__actions">
                <a class="btn btn--gold" href="mailto:agronom@loza.example">Написать агроному <span class="btn__arrow">→</span></a>
                <a class="footer__phone" href="tel:+375291234567">+375 29 123-45-67<small>Ежедневно с 9:00 до 21:00</small></a>
            </div>
        </div>

        <div class="footer__cols">
            <div class="footer__brand">
                <a class="logo logo--light" href="index.html" aria-label="Лоза — питомник винограда">
                    <svg class="logo__mark" viewBox="0 0 48 48">
                        <circle cx="24" cy="24" r="23" fill="#EBCF97"/>
                        <path d="M24 11c4 1 7 4 8 8 3 0 6 1 9 3-2 4-6 6-9 7 1 4 1 8-2 11-2-3-4-5-5-8-2 3-4 5-6 7-1-4-1-7 0-10-4-1-7-4-9-7 3-2 6-3 9-3 1-4 3-7 5-8z" fill="#12261B"/>
                        <path d="M24 17v17M24 24l-5-5M24 28l5-5" fill="none" stroke="#EBCF97" stroke-width="1.5" stroke-linecap="round" opacity=".7"/>
                    </svg>
                    <span class="logo__text"><b>ЛОЗА</b><small>питомник винограда</small></span>
                </a>
                <p>Выращиваем саженцы и черенки винограда в собственном маточнике. Помогаем выбрать сорт и довести лозу до первого урожая.</p>
            </div>
            <div class="footer__col">
                <h5>Каталог</h5>
                <a href="catalog-grid.html">Саженцы с ЗКС</a>
                <a href="catalog-list.html">Черенки для прививки</a>
                <a href="catalog-grid.html">Столовые сорта</a>
                <a href="catalog-grid.html">Технические сорта</a>
                <a href="catalog-table.html">Кишмиш</a>
            </div>
            <div class="footer__col">
                <h5>Покупателям</h5>
                <a href="account.html">Личный кабинет</a>
                <a href="index.html#podbor">Подбор сорта</a>
                <a href="index.html#trust">Доставка и оплата</a>
                <a href="index.html#trust">Гарантия приживаемости</a>
                <a href="index.html#trust">Отзывы садоводов</a>
                <a href="compare.html">Сравнение сортов</a>
            </div>
            <div class="footer__col">
                <h5>Питомник</h5>
                <a href="index.html#footer">О нас</a>
                <a href="blog.html">Школа виноградаря</a>
                <a href="index.html#footer">Контакты</a>
                <a href="index.html#footer">Адрес маточника</a>
            </div>
        </div>

        <div class="footer__bottom">
            <span>© 2026 «Лоза». Питомник винограда. Все права защищены.</span>
            <span>Дизайн-концепция сайта. Цены, сорта и характеристики — примерные.</span>
        </div>
    </div>
</footer>

@include('web.layouts._modal')

<!-- Back to top -->
{{--<a href="#" id="back-to-top"--}}
{{--   class="back-to-top fixed hidden text-lg rounded-full z-10 bottom-5 end-5 size-9 text-center bg-orange-500 text-white justify-center items-center">--}}
{{--    --}}{{--    <i class="mdi mdi-arrow-up"></i>--}}
{{--    <i data-feather="arrow-up" class="size-5"></i>--}}
{{--</a>--}}
<!-- Back to top -->
@yield('scripts')
@yield('script')
</body>
</html>
