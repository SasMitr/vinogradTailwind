@extends('admin.layouts.base')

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
        <table class="table-striped" id="myTable">
            <thead>
            <tr class="text-left">
                <th>Дата</th>
                <th>Телефон</th>
                <th>Email</th>
                <th>Примечание</th>
                <th>Статус</th>
            </tr>
            </thead>
            <tbody>

            @foreach($ignores as $ignor)
                <tr id="row_{{$ignor->id}}">
                    @include('admin.shop.ignor.partials._tr')
                </tr>
            @endforeach

            </tbody>
        </table>

    </div>
@endsection
