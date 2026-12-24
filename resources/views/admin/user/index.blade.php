@extends('admin.layouts.base')

@section('title', 'Админка: Юзеры')

@section('content')
    <div class="overflow-auto">
        <div class="">
            {{--            open-modal--}}
            <a href="{{route('admin.ignores.create.form')}}" class="open-modal inline-block p-2 border text-blue-400 border-blue-300 transition-all duration-300 hover:bg-blue-300 hover:text-white">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                    <line x1="12" x2="12" y1="5" y2="19"></line>
                    <line x1="5" x2="19" y1="12" y2="12"></line>
                </svg>
            </a>
        </div>
        <table class="border-collapse border border-gray-300 w-full product-table">
            <thead>
            <tr class="text-left">
                <th class="border-b border-b-gray-300">ID</th>
                <th class="border-b border-b-gray-300">Имя</th>
                <th class="border-b border-b-gray-300">Email</th>
                <th class="border-b border-b-gray-300">Адрес</th>
                <th class="border-b border-b-gray-300">Статус</th>
                <th class="border-b border-b-gray-300"></th>
            </tr>
            </thead>
            <tbody>

            @foreach($users as $user)
                <tr id="row_{{$user->id}}">
                    @include('admin.user.partials._tr')
                </tr>
            @endforeach

            </tbody>
        </table>

    </div>
    <div class="mb-10">
        {{ $users->onEachSide(1)->links('admin.components.pagination.tailwind') }}
    </div>

@endsection
