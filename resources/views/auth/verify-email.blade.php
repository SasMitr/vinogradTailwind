@extends('auth._layout')

@section('title', 'Подтверждение Email | Лоза')

@section('auth-title', 'Подтвердить Email')

@section('auth-content')
    @include('auth.partials._verify-email')
@endsection
