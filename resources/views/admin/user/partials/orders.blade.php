<x-admin.forms.form>
    <x-slot:route>#</x-slot>
    <x-slot:modules>create</x-slot>
    <x-slot:id></x-slot>
    <x-slot:method></x-slot>

    <div class="overflow-auto">
    <table class="min-w-[640px]">
        <tbody>
        @foreach($orders as $order)

            <tr>
                <td>
                    {{$order->id}}
                    @if($order->isCreatedByAdmin())
                        <span class="text-red-600">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24"
                                 class="main-grid-item-icon" fill="none" stroke="currentColor"
                                 stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                              <polyline points="20 6 9 17 4 12"/>
                            </svg>
                        </span>
                    @endif
                </td>
                <td>{{$order->delivery->method_name}}</td>
                <td>{{getRusDate($order->created_at)}}</td>
                <td> {{$order->cost}}</td>
                <td>{{$order->admin_note}}</td>
                <td>{!! $order->statuses->name($order->current_status) !!}</td>
                <td>
                    <div class="">
                        <a href="{{route('admin.orders.order', $order)}}" class="inline-block p-2.5 mr-1 border text-blue-400 border-blue-400 transition-all duration-300 hover:bg-blue-400 hover:text-white" role="button">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </a>
                    </div>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
</x-admin.forms.form>
