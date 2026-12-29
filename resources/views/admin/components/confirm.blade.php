<x-admin.forms.form>

    <x-slot:method>{{$method ?? 'patch'}}</x-slot>
    <x-slot:route>{{$route}}</x-slot>
    <x-slot:modules>{{$module}}</x-slot>
    <x-slot:id></x-slot>

    <x-admin.forms.button text="{{$text}}"/>

</x-admin.forms.form>
