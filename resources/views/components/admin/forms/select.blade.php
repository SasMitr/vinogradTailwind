@props([
    'name',
    'title',
    'options' => [],
    'value' => null,
    'placeholder' => 'Выберите значение...',
    'requared' => false,
    'disabled' => false,
    'required' => false,
])

<div {{ $attributes->merge(['class' => 'relative']) }} id="{{ trim(preg_replace('/[\[\]]+/', '_', $name), '_') }}-block">
    <label for="{{ $name }}" class="text-gray-400">
        {{ $title }}
        {!! $requared !!}
    </label>
    <select
        name="{{ $name }}"
        id="{{ $name }}"
        class="border border-gray-300 bg-gray-50 w-full px-3 py-2 text-gray-700 text-lg font-normal disabled:bg-gray-200 disabled:text-gray-500 disabled:cursor-not-allowed"
        @disabled($disabled)
        @required($required)
    >
        @if ($placeholder !== false)
            <option value="" disabled @selected($value === null || $value === '')>
                {{ $placeholder }}
            </option>
        @endif

        @foreach ($options as $optionValue => $optionLabel)
            <option
                value="{{ $optionValue }}"
                @selected((string) $value === (string) $optionValue)
            >
                {{ $optionLabel }}
            </option>
        @endforeach
    </select>
</div>

