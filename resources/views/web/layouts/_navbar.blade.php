@php
    // Счётчики для бейджей избранного и сравнения.
    // Пока нет бэкенда — демо-значения со страниц wishlist.html (6) и compare.html (4);
    // страница может переопределить их, передав $wishlistCount / $compareCount из контроллера.
    $wishlistCount = $wishlistCount ?? 6;
    $compareCount = $compareCount ?? 4;
@endphp

<!-- Шапка -->
<header
    class="header sticky top-0 z-50 border-b border-black/5 backdrop-blur"
    x-data="{ open: false }"
    @keydown.escape.window="open = false"
    @click.outside="open = false"
>
    <div class="wrap header__in flex h-16 items-center gap-2 px-3 sm:gap-4 sm:px-4">
        <a class="logo flex shrink-0 items-center gap-2" href="index.html" aria-label="Лоза — питомник винограда">
            <!-- Большой логотип на широких экранах, фавиконка на малых -->
{{--            <img class="logo__img-lg hidden h-12 w-auto md:block" src="{{asset('/images/brand/logo-full.png')}}" alt="" width="680" height="200">--}}
{{--            <img class="logo__img-sm h-10 w-auto md:hidden" src="{{asset('/images/brand/favicon-256.png')}}" alt="" width="256" height="256">--}}
            <img class="logo__img-lg hidden h-16 w-auto md:block" src="{{asset('/images/brand/logo-vinograd-v-minske.svg')}}" alt="" width="680" height="200">
            <img class="logo__img-sm h-12 w-auto rounded-full sm:h-14 md:hidden" src="{{asset('/images/brand/favicon-full.svg')}}" alt="" width="256" height="256">
        </a>

        <!-- Навигация: только на десктопе -->
        <nav class="nav hidden items-center gap-6 lg:flex" aria-label="Основная навигация">
            <!-- Подменю «Доставка и гарантии» -->
            <div
                class="relative"
                x-data="{ subOpen: false }"
                @mouseenter="subOpen = true"
                @mouseleave="subOpen = false"
                @focusin="subOpen = true"
                @focusout="if (!$el.contains($event.relatedTarget)) subOpen = false"
                @keydown.escape.window="subOpen = false"
            >
                <a
                    class="nav-link inline-flex items-center gap-1"
                    href="index.html#trust"
                    aria-haspopup="true"
                    aria-controls="delivery-submenu"
                    :aria-expanded="subOpen.toString()"
                >
                    Доставка и гарантии
                    <span class="nav__caret inline-block transition-transform duration-200" :class="subOpen && 'rotate-180'">▾</span>
                </a>

                <div id="delivery-submenu" class="absolute left-0 top-full pt-2" x-cloak x-show="subOpen"
                     x-transition:enter="transition duration-150 ease-out"
                     x-transition:enter-start="-translate-y-1 opacity-0"
                     x-transition:enter-end="translate-y-0 opacity-100"
                     x-transition:leave="transition duration-100 ease-in"
                     x-transition:leave-start="translate-y-0 opacity-100"
                     x-transition:leave-end="-translate-y-1 opacity-0">
                    <div class="dropdown-panel w-64 p-2">
                        <a class="dropdown-link" href="index.html#delivery">Доставка и упаковка</a>
                        <a class="dropdown-link" href="index.html#trust">Оплата и оформление заказа</a>
                        <a class="dropdown-link" href="index.html#guarantee">Гарантия приживаемости</a>
                        <a class="dropdown-link" href="index.html#guarantee">Возврат и замена саженцев</a>
                        <a class="dropdown-link" href="index.html#trust">Отзывы садоводов</a>
                    </div>
                </div>
            </div>
            <div
                class="relative"
                x-data="{ subOpen: false }"
                @mouseenter="subOpen = true"
                @mouseleave="subOpen = false"
                @focusin="subOpen = true"
                @focusout="if (!$el.contains($event.relatedTarget)) subOpen = false"
            >
                <a
                    class="nav-link inline-flex items-center gap-1"
                    href="{{route('shop.category')}}"
                    aria-haspopup="true"
                    aria-controls="catalog-submenu"
                    :aria-expanded="subOpen.toString()"
                >
                    Каталог
                    <span class="nav__caret inline-block transition-transform duration-200" :class="subOpen && 'rotate-180'">▾</span>
                </a>

                <!-- Подменю каталога -->
                <div id="catalog-submenu" class="absolute left-0 top-full pt-2" x-cloak x-show="subOpen"
                     x-transition:enter="transition duration-150 ease-out"
                     x-transition:enter-start="-translate-y-1 opacity-0"
                     x-transition:enter-end="translate-y-0 opacity-100"
                     x-transition:leave="transition duration-100 ease-in"
                     x-transition:leave-start="translate-y-0 opacity-100"
                     x-transition:leave-end="-translate-y-1 opacity-0">
                    <div class="dropdown-panel w-56 p-2">
                        <a class="dropdown-link" href="catalog-grid.html?type=table">Столовые сорта</a>
                        <a class="dropdown-link" href="catalog-grid.html?type=technical">Технические сорта</a>
                        <a class="dropdown-link" href="catalog-grid.html?type=universal">Универсальные сорта</a>
                        <a class="dropdown-link" href="catalog-grid.html?type=new">Новинки</a>
                    </div>
                </div>
            </div>

            <a class="is-current text-sm font-semibold text-emerald-700" href="index.html#podbor">Прайс</a>

            <!-- Подменю «Блог» -->
            <div
                class="relative"
                x-data="{ subOpen: false }"
                @mouseenter="subOpen = true"
                @mouseleave="subOpen = false"
                @focusin="subOpen = true"
                @focusout="if (!$el.contains($event.relatedTarget)) subOpen = false"
                @keydown.escape.window="subOpen = false"
            >
                <a
                    class="nav-link inline-flex items-center gap-1"
                    href="blog.html"
                    aria-haspopup="true"
                    aria-controls="blog-submenu"
                    :aria-expanded="subOpen.toString()"
                >
                    Блог
                    <span class="nav__caret inline-block transition-transform duration-200" :class="subOpen && 'rotate-180'">▾</span>
                </a>

                <div id="blog-submenu" class="absolute left-0 top-full pt-2" x-cloak x-show="subOpen"
                     x-transition:enter="transition duration-150 ease-out"
                     x-transition:enter-start="-translate-y-1 opacity-0"
                     x-transition:enter-end="translate-y-0 opacity-100"
                     x-transition:leave="transition duration-100 ease-in"
                     x-transition:leave-start="translate-y-0 opacity-100"
                     x-transition:leave-end="-translate-y-1 opacity-0">
                    <div class="dropdown-panel w-60 p-2">
                        <a class="dropdown-link" href="blog.html">Все статьи</a>
                        <a class="dropdown-link" href="blog.html?topic=care">Уход и обрезка</a>
                        <a class="dropdown-link" href="blog.html?topic=planting">Посадка саженцев</a>
                        <a class="dropdown-link" href="blog.html?topic=calendar">Календарь виноградаря</a>
                        <a class="dropdown-link" href="blog.html?topic=varieties">Обзоры сортов</a>
                    </div>
                </div>
            </div>
        </nav>

        <div class="header__actions ml-auto flex items-center gap-1 sm:gap-2">
            <div class="relative" x-data="{ searchOpen: false }" @keydown.escape.window="searchOpen = false" @click.outside="searchOpen = false">
                <button class="icon-btn header__search" type="button" aria-label="Поиск по каталогу" aria-haspopup="true" :aria-expanded="searchOpen.toString()" @click="searchOpen = !searchOpen; $nextTick(() => $refs.searchInput && $refs.searchInput.focus())">
                    <svg width="20" height="20" viewBox="0 0 24 24"><use href="#icon-search"/></svg>
                </button>
                <div class="absolute right-0 top-full w-72 pt-2" x-cloak x-show="searchOpen"
                     x-transition:enter="transition duration-150 ease-out"
                     x-transition:enter-start="-translate-y-1 opacity-0"
                     x-transition:enter-end="translate-y-0 opacity-100"
                     x-transition:leave="transition duration-100 ease-in"
                     x-transition:leave-start="translate-y-0 opacity-100"
                     x-transition:leave-end="-translate-y-1 opacity-0">
                    <div class="dropdown-panel p-3">
                        <label class="sr-only" for="header-search-input">Поиск по каталогу</label>
                        <div class="flex items-center gap-2 rounded-lg border border-black/10 bg-neutral-50 px-3 py-2 focus-within:border-emerald-700">
                            <svg class="h-4 w-4 shrink-0 text-neutral-400" viewBox="0 0 24 24"><use href="#icon-search"/></svg>
                            <input id="header-search-input" x-ref="searchInput" type="search" class="w-full bg-transparent text-sm outline-none placeholder:text-neutral-400" placeholder="Поиск по каталогу…" autocomplete="off">
                        </div>
                    </div>
                </div>
            </div>

            <div
                class="relative flex"
                x-data="{ accountOpen: false }"
                @mouseenter="accountOpen = true"
                @mouseleave="accountOpen = false"
                @focusin="accountOpen = true"
                @focusout="if ($event.relatedTarget && !$el.contains($event.relatedTarget)) accountOpen = false"
                @keydown.escape.window="accountOpen = false"
            >
                <a class="icon-btn" href="account.html" aria-label="Личный кабинет" aria-haspopup="true" aria-controls="account-menu" :aria-expanded="accountOpen.toString()">
                    @auth
                        <img src="{{asset('images/brand/favicon-full.svg')}}" class="icon-btn__avatar" width="28" height="28" alt="">
                    @endauth
                    @guest
                        <svg width="20" height="20" viewBox="0 0 24 24"><use href="#icon-user"/></svg>
                    @endguest
                </a>

                <!-- Меню личного кабинета -->
                <div id="account-menu" class="absolute top-full right-0 w-56 pt-2 max-lg:right-auto max-lg:left-1/2 max-lg:-translate-x-1/2" x-cloak x-show="accountOpen"
                     x-transition:enter="transition duration-150 ease-out"
                     x-transition:enter-start="-translate-y-1 opacity-0"
                     x-transition:enter-end="translate-y-0 opacity-100"
                     x-transition:leave="transition duration-100 ease-in"
                     x-transition:leave-start="translate-y-0 opacity-100"
                     x-transition:leave-end="-translate-y-1 opacity-0">
                    <ul class="dropdown-panel p-2">
                        @guest()
                            <li>
                                <a href="javascript:void(0)" data-url="{{route('login')}}" class="open-modal-btn flex items-center font-medium py-2 px-4 hover:text-orange-500">
                                    <i data-feather="log-in" class="h-4 w-4 me-2"></i>
                                    Войти
                                </a>
                            </li>
                            <li class="border-t border-gray-100 my-2"></li>
                            <li>
                                <a href="javascript:void(0)"  data-url="{{route('register')}}" class="open-modal-btn flex items-center font-medium py-2 px-4 hover:text-orange-500">
                                    <i data-feather="user-plus" class="h-4 w-4 me-2"></i>
                                    Регистрация
                                </a>
                            </li>
                        @endguest
                        @auth()
                            <li>
                                <p class="text-slate-400 pt-2 px-4">{{ Auth::user()->name }}</p>
                            </li>
                            @admin
                            <li class="border-t border-gray-100 my-2"></li>
                            <a href="{{route('admin.dashboard.index')}}" class="flex items-center font-medium py-2 px-4 hover:text-orange-500">
                                <i data-feather="user" class="h-4 w-4 me-2"></i>
                                Админка
                            </a>
                            @endadmin
                            <li class="border-t border-gray-100 my-2"></li>
                            <li>
                                <a href="{{route('cabinet.dashboard')}}" class="flex items-center font-medium py-2 px-4 hover:text-orange-500">
                                    <i data-feather="user" class="h-4 w-4 me-2"></i>
                                    Кабинет
                                </a>
                            </li>
                            <li>
                                <a href="helpcenter.html" class="flex items-center font-medium py-2 px-4 hover:text-orange-500">
                                    <i data-feather="help-circle" class="h-4 w-4 me-2"></i>
                                    Helpcenter
                                </a>
                            </li>
                            <li>
                                <a href="user-setting.html" class="flex items-center font-medium py-2 px-4 hover:text-orange-500">
                                    <i data-feather="settings" class="h-4 w-4 me-2"></i>
                                    Settings
                                </a>
                            </li>
                            <li class="border-t border-gray-100 my-2"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <a href="{{route('logout')}}" onclick="event.preventDefault(); this.closest('form').submit();" class="flex items-center font-medium py-2 px-4 hover:text-orange-500">
                                        <i data-feather="log-out" class="h-4 w-4 me-2"></i>
                                        Logout
                                    </a>
                                </form>
                            </li>

                        @endauth
                    </ul>
                </div>
            </div>
            <!-- Избранное и сравнение: иконки в шапке от 640px, пункты в мобильном меню до 640px -->
            <a class="icon-btn relative max-sm:hidden" href="wishlist.html" aria-label="Избранное, товаров: {{ $wishlistCount }}">
                <svg width="20" height="20" viewBox="0 0 24 24"><use href="#icon-heart"/></svg>
                <span class="icon-badge" data-wishlist-count aria-hidden="true">{{ $wishlistCount }}</span>
            </a>
            <a class="icon-btn relative max-sm:hidden" href="compare.html" aria-label="Сравнение, товаров: {{ $compareCount }}">
                <svg width="20" height="20" viewBox="0 0 20 20"><use href="#icon-compare"/></svg>
                <span class="icon-badge" data-compare-count aria-hidden="true">{{ $compareCount }}</span>
            </a>
            <div
                class="relative"
                x-data="{ cartOpen: false }"
                @mouseenter="cartOpen = true"
                @mouseleave="cartOpen = false"
                @focusin="cartOpen = true"
                @focusout="if ($event.relatedTarget && !$el.contains($event.relatedTarget)) cartOpen = false"
                @keydown.escape.window="cartOpen = false"
            >
                <a class="cart inline-flex items-center gap-1.5 rounded-full bg-emerald-700 px-3 py-2 text-sm font-medium text-white transition-colors hover:bg-emerald-800" href="cart.html" aria-label="Корзина, 12 товаров" aria-haspopup="true" aria-controls="mini-cart" :aria-expanded="cartOpen.toString()">
                    <svg width="19" height="19" viewBox="0 0 24 24"><use href="#icon-cart"/></svg>
                    <span class="hidden sm:inline">Корзина</span> <span class="cart__count inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-white px-1 text-xs font-bold text-emerald-800">12</span>
                </a>

                <!-- Мини-корзина -->
                <div id="mini-cart" class="absolute right-0 top-full hidden pt-2 lg:block" x-cloak x-show="cartOpen"
                     x-transition:enter="transition duration-150 ease-out"
                     x-transition:enter-start="-translate-y-1 opacity-0"
                     x-transition:enter-end="translate-y-0 opacity-100"
                     x-transition:leave="transition duration-100 ease-in"
                     x-transition:leave-start="translate-y-0 opacity-100"
                     x-transition:leave-end="-translate-y-1 opacity-0">
                    <div class="dropdown-panel w-80 p-4">
                        <p class="text-sm font-semibold">В корзине 12 товаров</p>

                        <ul class="mt-3 max-h-72 space-y-3 overflow-y-auto pr-1">
                            <li class="flex items-start gap-3">
                                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-lg">🍇</span>
                                <span class="min-w-0 flex-1">
                                    <a class="block truncate text-sm font-medium hover:text-emerald-700" href="product.html">Виноград «Аркадия»</a>
                                    <span class="text-xs text-neutral-500">1 шт. × 450 ₽</span>
                                </span>
                                <span class="flex flex-col items-end gap-0.5">
                                    <span class="text-sm font-semibold">450 ₽</span>
                                    <button class="rounded-full p-1 text-neutral-400 transition-colors hover:bg-red-50 hover:text-red-600" type="button" aria-label="Удалить Виноград «Аркадия»" title="Удалить товар">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
                                    </button>
                                </span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-lg">🍇</span>
                                <span class="min-w-0 flex-1">
                                    <a class="block truncate text-sm font-medium hover:text-emerald-700" href="product.html">Виноград «Ливия»</a>
                                    <span class="text-xs text-neutral-500">1 шт. × 520 ₽</span>
                                </span>
                                <span class="flex flex-col items-end gap-0.5">
                                    <span class="text-sm font-semibold">520 ₽</span>
                                    <button class="rounded-full p-1 text-neutral-400 transition-colors hover:bg-red-50 hover:text-red-600" type="button" aria-label="Удалить Виноград «Ливия»" title="Удалить товар">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
                                    </button>
                                </span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-lg">🍇</span>
                                <span class="min-w-0 flex-1">
                                    <a class="block truncate text-sm font-medium hover:text-emerald-700" href="product.html">Виноград «Анюта»</a>
                                    <span class="text-xs text-neutral-500">1 шт. × 480 ₽</span>
                                </span>
                                <span class="flex flex-col items-end gap-0.5">
                                    <span class="text-sm font-semibold">480 ₽</span>
                                    <button class="rounded-full p-1 text-neutral-400 transition-colors hover:bg-red-50 hover:text-red-600" type="button" aria-label="Удалить Виноград «Анюта»" title="Удалить товар">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
                                    </button>
                                </span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-lg">🍇</span>
                                <span class="min-w-0 flex-1">
                                    <a class="block truncate text-sm font-medium hover:text-emerald-700" href="product.html">Виноград «Кодрянка»</a>
                                    <span class="text-xs text-neutral-500">1 шт. × 420 ₽</span>
                                </span>
                                <span class="flex flex-col items-end gap-0.5">
                                    <span class="text-sm font-semibold">420 ₽</span>
                                    <button class="rounded-full p-1 text-neutral-400 transition-colors hover:bg-red-50 hover:text-red-600" type="button" aria-label="Удалить Виноград «Кодрянка»" title="Удалить товар">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
                                    </button>
                                </span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-lg">🍇</span>
                                <span class="min-w-0 flex-1">
                                    <a class="block truncate text-sm font-medium hover:text-emerald-700" href="product.html">Виноград «Молдова»</a>
                                    <span class="text-xs text-neutral-500">1 шт. × 390 ₽</span>
                                </span>
                                <span class="flex flex-col items-end gap-0.5">
                                    <span class="text-sm font-semibold">390 ₽</span>
                                    <button class="rounded-full p-1 text-neutral-400 transition-colors hover:bg-red-50 hover:text-red-600" type="button" aria-label="Удалить Виноград «Молдова»" title="Удалить товар">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
                                    </button>
                                </span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-lg">🍇</span>
                                <span class="min-w-0 flex-1">
                                    <a class="block truncate text-sm font-medium hover:text-emerald-700" href="product.html">Виноград «Лора»</a>
                                    <span class="text-xs text-neutral-500">1 шт. × 440 ₽</span>
                                </span>
                                <span class="flex flex-col items-end gap-0.5">
                                    <span class="text-sm font-semibold">440 ₽</span>
                                    <button class="rounded-full p-1 text-neutral-400 transition-colors hover:bg-red-50 hover:text-red-600" type="button" aria-label="Удалить Виноград «Лора»" title="Удалить товар">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
                                    </button>
                                </span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-lg">🍇</span>
                                <span class="min-w-0 flex-1">
                                    <a class="block truncate text-sm font-medium hover:text-emerald-700" href="product.html">Виноград «Виктория»</a>
                                    <span class="text-xs text-neutral-500">1 шт. × 460 ₽</span>
                                </span>
                                <span class="flex flex-col items-end gap-0.5">
                                    <span class="text-sm font-semibold">460 ₽</span>
                                    <button class="rounded-full p-1 text-neutral-400 transition-colors hover:bg-red-50 hover:text-red-600" type="button" aria-label="Удалить Виноград «Виктория»" title="Удалить товар">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
                                    </button>
                                </span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-lg">🍇</span>
                                <span class="min-w-0 flex-1">
                                    <a class="block truncate text-sm font-medium hover:text-emerald-700" href="product.html">Виноград «Августин»</a>
                                    <span class="text-xs text-neutral-500">1 шт. × 500 ₽</span>
                                </span>
                                <span class="flex flex-col items-end gap-0.5">
                                    <span class="text-sm font-semibold">500 ₽</span>
                                    <button class="rounded-full p-1 text-neutral-400 transition-colors hover:bg-red-50 hover:text-red-600" type="button" aria-label="Удалить Виноград «Августин»" title="Удалить товар">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
                                    </button>
                                </span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-lg">🍇</span>
                                <span class="min-w-0 flex-1">
                                    <a class="block truncate text-sm font-medium hover:text-emerald-700" href="product.html">Виноград «Тимур»</a>
                                    <span class="text-xs text-neutral-500">1 шт. × 470 ₽</span>
                                </span>
                                <span class="flex flex-col items-end gap-0.5">
                                    <span class="text-sm font-semibold">470 ₽</span>
                                    <button class="rounded-full p-1 text-neutral-400 transition-colors hover:bg-red-50 hover:text-red-600" type="button" aria-label="Удалить Виноград «Тимур»" title="Удалить товар">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
                                    </button>
                                </span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-lg">🍇</span>
                                <span class="min-w-0 flex-1">
                                    <a class="block truncate text-sm font-medium hover:text-emerald-700" href="product.html">Виноград «Кишмиш 342»</a>
                                    <span class="text-xs text-neutral-500">1 шт. × 550 ₽</span>
                                </span>
                                <span class="flex flex-col items-end gap-0.5">
                                    <span class="text-sm font-semibold">550 ₽</span>
                                    <button class="rounded-full p-1 text-neutral-400 transition-colors hover:bg-red-50 hover:text-red-600" type="button" aria-label="Удалить Виноград «Кишмиш 342»" title="Удалить товар">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
                                    </button>
                                </span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-lg">🍇</span>
                                <span class="min-w-0 flex-1">
                                    <a class="block truncate text-sm font-medium hover:text-emerald-700" href="product.html">Виноград «Алешенькин»</a>
                                    <span class="text-xs text-neutral-500">1 шт. × 410 ₽</span>
                                </span>
                                <span class="flex flex-col items-end gap-0.5">
                                    <span class="text-sm font-semibold">410 ₽</span>
                                    <button class="rounded-full p-1 text-neutral-400 transition-colors hover:bg-red-50 hover:text-red-600" type="button" aria-label="Удалить Виноград «Алешенькин»" title="Удалить товар">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
                                    </button>
                                </span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-lg">🍇</span>
                                <span class="min-w-0 flex-1">
                                    <a class="block truncate text-sm font-medium hover:text-emerald-700" href="product.html">Виноград «Памяти Домбковской»</a>
                                    <span class="text-xs text-neutral-500">1 шт. × 430 ₽</span>
                                </span>
                                <span class="flex flex-col items-end gap-0.5">
                                    <span class="text-sm font-semibold">430 ₽</span>
                                    <button class="rounded-full p-1 text-neutral-400 transition-colors hover:bg-red-50 hover:text-red-600" type="button" aria-label="Удалить Виноград «Памяти Домбковской»" title="Удалить товар">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
                                    </button>
                                </span>
                            </li>
                        </ul>

                        <div class="mt-4 flex items-center justify-between border-t border-neutral-100 pt-3 text-sm">
                            <span class="text-neutral-600">Итого</span>
                            <span class="text-base font-bold text-emerald-800">5 520 ₽</span>
                        </div>

                        <div class="mt-4 flex gap-2">
                            <a class="flex-1 rounded-full border border-emerald-700 px-3 py-2 text-center text-sm font-medium text-emerald-700 transition-colors hover:bg-emerald-50" href="cart.html">В корзину</a>
                            <a class="flex-1 rounded-full bg-emerald-700 px-3 py-2 text-center text-sm font-medium text-white transition-colors hover:bg-emerald-800" href="checkout.html">Оформить</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Бургер: только на мобильных и планшетах -->
            <button
                class="icon-btn lg:hidden"
                type="button"
                @click="open = !open"
                :aria-expanded="open.toString()"
                :aria-label="open ? 'Закрыть меню' : 'Открыть меню'"
                aria-controls="mobile-menu"
            >
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <path x-show="!open" d="M4 6h16M4 12h16M4 18h16"/>
                    <path x-show="open" x-cloak d="M6 6l12 12M18 6L6 18"/>
                </svg>
            </button>
        </div>
    </div>

    <!-- Мобильное меню -->
    <nav
        id="mobile-menu"
        class="max-h-[calc(100vh-4.5rem)] overflow-y-auto border-t border-black/5 bg-white lg:hidden"
        aria-label="Мобильная навигация"
        x-cloak
        x-show="open"
        x-transition:enter="transition duration-200 ease-out"
        x-transition:enter-start="-translate-y-2 opacity-0"
        x-transition:enter-end="translate-y-0 opacity-100"
        x-transition:leave="transition duration-150 ease-in"
        x-transition:leave-start="translate-y-0 opacity-100"
        x-transition:leave-end="-translate-y-2 opacity-0"
    >
        <div class="wrap flex flex-col divide-y divide-neutral-100 px-4 py-2">
            <div x-data="{ subOpen: false }" x-effect="if (!open) subOpen = false">
                <button
                    class="flex w-full items-center justify-between py-3 text-left text-base text-neutral-800 hover:text-emerald-700"
                    type="button"
                    @click="subOpen = !subOpen"
                    :aria-expanded="subOpen.toString()"
                    aria-controls="mobile-delivery-submenu"
                >
                    Доставка и гарантии
                    <span class="nav__caret inline-block text-neutral-400 transition-transform duration-200" :class="subOpen && 'rotate-180'">▾</span>
                </button>

                <!-- Подменю «Доставка и гарантии» в мобильном меню -->
                <div id="mobile-delivery-submenu" class="pb-2 pl-4" x-cloak x-show="subOpen"
                     x-transition:enter="transition duration-200 ease-out"
                     x-transition:enter-start="-translate-y-1 opacity-0"
                     x-transition:enter-end="translate-y-0 opacity-100"
                     x-transition:leave="transition duration-150 ease-in"
                     x-transition:leave-start="translate-y-0 opacity-100"
                     x-transition:leave-end="-translate-y-1 opacity-0">
                    <a class="mobile-sublink" href="index.html#delivery" @click="open = false">Доставка и упаковка</a>
                    <a class="mobile-sublink" href="index.html#trust" @click="open = false">Оплата и оформление заказа</a>
                    <a class="mobile-sublink" href="index.html#guarantee" @click="open = false">Гарантия приживаемости</a>
                    <a class="mobile-sublink" href="index.html#guarantee" @click="open = false">Возврат и замена саженцев</a>
                    <a class="mobile-sublink" href="index.html#trust" @click="open = false">Отзывы садоводов</a>
                </div>
            </div>
            <div x-data="{ subOpen: false }" x-effect="if (!open) subOpen = false">
                <button
                    class="flex w-full items-center justify-between py-3 text-left text-base text-neutral-800 hover:text-emerald-700"
                    type="button"
                    @click="subOpen = !subOpen"
                    :aria-expanded="subOpen.toString()"
                    aria-controls="mobile-catalog-submenu"
                >
                    Каталог
                    <span class="nav__caret inline-block text-neutral-400 transition-transform duration-200" :class="subOpen && 'rotate-180'">▾</span>
                </button>

                <!-- Подменю каталога в мобильном меню -->
                <div id="mobile-catalog-submenu" class="pb-2 pl-4" x-cloak x-show="subOpen"
                     x-transition:enter="transition duration-200 ease-out"
                     x-transition:enter-start="-translate-y-1 opacity-0"
                     x-transition:enter-end="translate-y-0 opacity-100"
                     x-transition:leave="transition duration-150 ease-in"
                     x-transition:leave-start="translate-y-0 opacity-100"
                     x-transition:leave-end="-translate-y-1 opacity-0">
                    <a class="mobile-sublink" href="catalog-grid.html" @click="open = false">Весь каталог</a>
                    <a class="mobile-sublink" href="catalog-grid.html?type=table" @click="open = false">Столовые сорта</a>
                    <a class="mobile-sublink" href="catalog-grid.html?type=technical" @click="open = false">Технические сорта</a>
                    <a class="mobile-sublink" href="catalog-grid.html?type=universal" @click="open = false">Универсальные сорта</a>
                    <a class="mobile-sublink" href="catalog-grid.html?type=new" @click="open = false">Новинки</a>
                </div>
            </div>
            <a class="is-current py-3 text-base font-semibold text-emerald-700" href="index.html#podbor" @click="open = false">Прайс</a>
            <div x-data="{ subOpen: false }" x-effect="if (!open) subOpen = false">
                <button
                    class="flex w-full items-center justify-between py-3 text-left text-base text-neutral-800 hover:text-emerald-700"
                    type="button"
                    @click="subOpen = !subOpen"
                    :aria-expanded="subOpen.toString()"
                    aria-controls="mobile-blog-submenu"
                >
                    Блог
                    <span class="nav__caret inline-block text-neutral-400 transition-transform duration-200" :class="subOpen && 'rotate-180'">▾</span>
                </button>

                <!-- Подменю «Блог» в мобильном меню -->
                <div id="mobile-blog-submenu" class="pb-2 pl-4" x-cloak x-show="subOpen"
                     x-transition:enter="transition duration-200 ease-out"
                     x-transition:enter-start="-translate-y-1 opacity-0"
                     x-transition:enter-end="translate-y-0 opacity-100"
                     x-transition:leave="transition duration-150 ease-in"
                     x-transition:leave-start="translate-y-0 opacity-100"
                     x-transition:leave-end="-translate-y-1 opacity-0">
                    <a class="mobile-sublink" href="blog.html" @click="open = false">Все статьи</a>
                    <a class="mobile-sublink" href="blog.html?topic=care" @click="open = false">Уход и обрезка</a>
                    <a class="mobile-sublink" href="blog.html?topic=planting" @click="open = false">Посадка саженцев</a>
                    <a class="mobile-sublink" href="blog.html?topic=calendar" @click="open = false">Календарь виноградаря</a>
                    <a class="mobile-sublink" href="blog.html?topic=varieties" @click="open = false">Обзоры сортов</a>
                </div>
            </div>
            <a class="mobile-link hidden max-sm:flex" href="wishlist.html" @click="open = false">
                <svg width="20" height="20" viewBox="0 0 24 24"><use href="#icon-heart"/></svg>
                Избранное
                <span class="ml-auto inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-wine px-1.5 text-[11px] font-bold leading-none text-paper" data-wishlist-count>{{ $wishlistCount }}</span>
            </a>
            <a class="mobile-link hidden max-sm:flex" href="compare.html" @click="open = false">
                <svg width="20" height="20" viewBox="0 0 20 20"><use href="#icon-compare"/></svg>
                Сравнение
                <span class="ml-auto inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-wine px-1.5 text-[11px] font-bold leading-none text-paper" data-compare-count>{{ $compareCount }}</span>
            </a>
        </div>
    </nav>
</header>
