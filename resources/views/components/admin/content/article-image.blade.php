@props([
    'src',
    'alt' => '',
    'align' => 'left', // left | right | center
])

@php
    $alignClasses = match ($align) {
        'left' => 'mb-4 w-full sm:float-left sm:mr-6 sm:mb-3 sm:w-72 md:w-80',
        'right' => 'mb-4 w-full sm:float-right sm:ml-6 sm:mb-3 sm:w-72 md:w-80',
        default => 'mx-auto my-6 w-full max-w-xl',
    };
@endphp

<figure {{ $attributes->merge([
    'class' => "relative overflow-hidden rounded-xl border border-gray-200 bg-gray-50 shadow-xs {$alignClasses}"
]) }}>
    <img
        src="{{ $src }}"
        alt="{{ $alt }}"
        class="block h-auto w-full object-cover"
        loading="lazy"
    />
    @if($alt)
        <figcaption class="border-t border-gray-200 bg-gray-100/80 px-3.5 py-2 text-xs leading-relaxed text-gray-600 {{ $align === 'center' ? 'text-center' : '' }}">
            {{ $alt }}
        </figcaption>
    @endif
</figure>
