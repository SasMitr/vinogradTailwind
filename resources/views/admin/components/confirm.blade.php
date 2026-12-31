<x-admin.forms.form>

    <x-slot:method>{{$method ?? 'patch'}}</x-slot>
    <x-slot:route>{{$route}}</x-slot>
    <x-slot:modules>{{$module}}</x-slot>
    <x-slot:id></x-slot>

    <div class="space-y-2 text-sm text-gray-600">
        <p>Вы действительно хотите удалить эту запись?</p>

        @if (isset($body))
            {!! $body !!}
        @endif
    </div>

    <x-admin.forms.button text="{{$text}}"/>

</x-admin.forms.form>
