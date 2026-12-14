{{--<td>{{$ignor->date_at->isoFormat('D MMMM YYYY в HH:mm')}}</td>--}}
<td>{{$ignor->date}}</td>
<td>
    @foreach($ignor->phone as $phone)
        {{$phone}} <br>
    @endforeach

</td>
<td>{{$ignor->email}}</td>
<td>{{$ignor->note}}</td>
<td class="flex gap-1">
    <div class="flex items-center gap-x-3">
        <label for="toggle-{{$ignor->id}}" class="relative inline-block w-11 h-6 cursor-pointer">
            <input type="checkbox" id="toggle-{{$ignor->id}}" class="toggle-status peer sr-only" @checked($ignor->is_blocked) data-url="{{route('admin.ignores.toggle.status', ['ignor_id' => $ignor->id])}}" >
            <span class="absolute inset-0 bg-gray-200 rounded-full transition-colors duration-200 ease-in-out peer-checked:bg-green-600 peer-disabled:opacity-50 peer-disabled:pointer-events-none"></span>
            <span class="absolute top-1/2 start-0.5 -translate-y-1/2 size-5 bg-white rounded-full shadow-xs transition-transform duration-200 ease-in-out peer-checked:translate-x-full"></span>
        </label>
    </div>
    {{--                        <a href="#" class="open-modal text-blue-700 hover:text-white border border-blue-700 hover:bg-blue-800 font-medium text-sm p-2 inline-flex items-center">--}}
    <a href="{{route('admin.ignores.update.form', $ignor)}}" class="open-modal text-blue-700 hover:text-white border border-blue-700 hover:bg-blue-800 font-medium text-sm p-2 inline-flex items-center">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4">
            <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L6.832 19.82a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.863 4.487Zm0 0L19.5 7.125" />
        </svg>
    </a>
</td>
