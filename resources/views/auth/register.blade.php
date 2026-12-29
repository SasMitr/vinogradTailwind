@extends('auth._layout')

@section('title', 'Регистрация на сайте | Лоза')

@section('auth-title', 'Зарегистрироваться')

@section('auth-content')
    @include('auth.partials._register-form')
@endsection
