<td class="border-b border-b-gray-300">{{$user->id}}</td>
<td class="border-b border-b-gray-300">
    <div class="text-wrap">{{$user->name}}</div>
</td>
<td class="border-b border-b-gray-300">
    <div class="text-wrap">{{$user->email}}</div>
</td>
<td class="border-b border-b-gray-300">
    @if($user->profile)
        <div x-data="{ dropdown: false}" class="dropdown">
            <button class="px-2 py-1 bg-sky-400 border border-sky-500 text-white transition-all duration-300 hover:bg-sky-500 hover:border-sky-600 flex items-center justify-center gap-1.5" @click="dropdown = !dropdown" @keydown.escape="dropdown = false">Контакты
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-5 h-5">
                    <path d="M11.9997 13.1714L16.9495 8.22168L18.3637 9.63589L11.9997 15.9999L5.63574 9.63589L7.04996 8.22168L11.9997 13.1714Z" fill="currentColor"></path>
                </svg>
            </button>
            <div x-show="dropdown" @click.away="dropdown = false" x-transition="" x-transition.duration.300ms="" class="right-0 whitespace-nowrap bg-gray-50 grid gap-4 shadow-xl/30">
                <p>Индекс: {{$user->profile->postal_code}}</p>
                <p>Адрес: {{$user->profile->address}}</p>
                @foreach($user->profile->phones as $phone)
                    <p>Тел: {{$phone}}</p>
{{--                    Тел: {{formatPhone($phone)}}<br>--}}
                @endforeach

            </div>
        </div>
    @endif
</td>
<td class="border-b border-b-gray-300">

    <div x-data="{ dropdown: false}" class="dropdown">
        <button class="flex items-center bg-{{$user->getColor()}}-400 border border-{{$user->getColor()}}-400 text-white cursor-default">
            <span class="px-2.5">{{$user->getRole()}}</span>
            <p class="bg-gray-50/80 hover:bg-gray-100/60 text-gray-500 hover:text-gray-700 w-10 h-8 py-2 align-middle cursor-pointer" @click="dropdown = !dropdown" @keydown.escape="dropdown = false">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-5 h-5 mx-auto">
                    <path d="M11.9997 13.1714L16.9495 8.22168L18.3637 9.63589L11.9997 15.9999L5.63574 9.63589L7.04996 8.22168L11.9997 13.1714Z" fill="currentColor"></path>
                </svg>
            </p>
        </button>
        <ul x-show="dropdown" @click.away="dropdown = false" x-transition="" x-transition.duration.300ms="" class="right-0 whitespace-nowrap bg-gray-50">
            @foreach($user->roles() as $key => $value)
                <li><a href="{{$key}}">{{$value}}</a></li>
            @endforeach
        </ul>
    </div>

</td>
<td class="border-b border-b-gray-300">
    <a href="{{route('admin.users.orders', $user)}}" class="open-modal inline-block px-3 py-1 border text-green-700 border-green-400 transition-all duration-300 hover:bg-green-300 hover:text-white">
        Заказы
    </a>
</td>

