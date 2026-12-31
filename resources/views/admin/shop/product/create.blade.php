@extends('admin.layouts.base')

@section('title', 'Admin | Добавить сорт винограда')

@section('content')

    @include('admin.shop.product.partials._form')

@endsection

@section('style')
    <link rel="stylesheet" href="/css/choices.min.css">
    <link rel="stylesheet" href="https://cdn.ckeditor.com/ckeditor5/44.1.0/ckeditor5.css" />
@endsection

@section('scripts')
    <script src="/js/ckeditor/ckeditor.js"></script>
    <script src="/js/choices.min.js"></script>

    <script>
        const multipleCancelButton = new Choices('#choices-multiple-remove-button', {
                allowHTML: true,
                removeItemButton: true,
            }
        );

        // const element = document.querySelector('.js-choice');
        const category = new Choices('#category_id', {});
        const selection = new Choices('#selection_id', {});
        const country = new Choices('#country_id', {});

        const selectionElement = document.querySelector('#selection_id');
        const countryBlock = document.querySelector('#country_id-block');
        if (selectionElement && countryBlock) {
            const toggleCountry = () => countryBlock.classList.toggle('hidden', selectionElement.value !== '');
            selectionElement.addEventListener('change', toggleCountry);
            toggleCountry();
        }

        var editor = CKEDITOR.replace('content');
        editor.config.height = '400px';
        var editor2 = CKEDITOR.replace('description');
        editor2.config.height = '400px';
    </script>
@endsection
