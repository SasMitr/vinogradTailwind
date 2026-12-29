@extends('auth._layout')

@section('title', 'Сброс пароля | Лоза')

@section('auth-title', 'Сброс пароля')

@section('auth-content')
    @include('auth.partials._reset-password-form')
@endsection
