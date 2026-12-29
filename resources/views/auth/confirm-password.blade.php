@extends('auth._layout')

@section('title', 'Подтверждение пароля | Лоза')

@section('auth-title', 'Подтвердить пароль')

@section('auth-content')
    @include('auth.partials._confirm-password-form')
@endsection
