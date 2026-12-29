@extends('auth._layout')

@section('title', 'Забыли пароль | Лоза')

@section('auth-title', 'Сброс пароля')

@section('auth-content')
    @include('auth.partials._forgot-password-form')
@endsection
