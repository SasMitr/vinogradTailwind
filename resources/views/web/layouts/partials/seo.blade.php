@php
    $seo ??= \App\Support\Seo\SeoData::legacy(
        trim($__env->yieldContent('title')),
        trim($__env->yieldContent('robots')) ?: null,
    );
@endphp

<title>{{ $seo->title }}</title>
@if ($seo->description)
    <meta name="description" content="{{ $seo->description }}">
@endif
<meta name="robots" content="{{ $seo->robots }}">
@if ($seo->canonical)
    <link rel="canonical" href="{{ $seo->canonical }}">
@endif

@if ($seo->isIndexable() && $seo->canonical)
    <meta property="og:type" content="{{ $seo->ogType }}">
    <meta property="og:title" content="{{ $seo->title }}">
    @if ($seo->description)
        <meta property="og:description" content="{{ $seo->description }}">
    @endif
    <meta property="og:url" content="{{ $seo->canonical }}">
    @if ($seo->ogImage)
        <meta property="og:image" content="{{ $seo->ogImage }}">
    @endif
    <meta property="og:locale" content="{{ config('seo.locale') }}">
    <meta property="og:site_name" content="{{ config('seo.brand') }}">
@endif

@foreach ($seo->schemas as $schema)
    <script type="application/ld+json">@json($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP)</script>
@endforeach
