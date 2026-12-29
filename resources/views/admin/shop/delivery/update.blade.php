@extends('admin.layouts.base')

@section('title', 'Admin | Редактировать способ доставки')

@section('content')

    @include('admin.shop.delivery.partials._form', ['delivery' => $delivery])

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
