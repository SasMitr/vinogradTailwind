@extends('auth._layout')

@section('title', 'Вход на сайт | Лоза')

@section('auth-title', 'Вход на сайт')

@section('auth-content')
    @include('auth.partials._login-form')
@endsection
