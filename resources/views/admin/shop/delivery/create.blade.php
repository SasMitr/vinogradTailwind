@extends('admin.layouts.base')

@section('title', 'Admin | Добавить способ доставки')

@section('content')

    @include('admin.shop.delivery.partials._form')

@endsection

@section('scripts')
    <script src="/js/ckeditor/ckeditor.js"></script>
    <script>
        if (typeof CKEDITOR !== 'undefined' && document.getElementById('content')) {
            const editor = CKEDITOR.replace('content');
            editor.config.height = '400px';
        }
    </script>
@endsection
