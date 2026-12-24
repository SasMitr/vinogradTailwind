<x-admin.forms.form>

    <x-slot:method>patch</x-slot>
{{--    <x-slot:route>{{route('admin.ignores.create')}}</x-slot>--}}
    <x-slot:route>{{isset($ignor) ? route('admin.ignores.update', $ignor) : route('admin.ignores.create')}}</x-slot>
    <x-slot:modules>{{isset($ignor) ? 'm_edit' : 'm_create'}}</x-slot>
    <x-slot:id>{{isset($ignor) ? $ignor->id : null}}</x-slot>
    <div id="phone-block">
        @isset($ignor)
            @foreach($ignor['phone'] as $index => $phone)
                <x-admin.forms.input
                    name="phone[{{$index}}]"
                    title='Телефон'
                    value="{{ old('phone.*', formatPhone($phone)) }}"
                    requared=' <span class="text-red-400">*</span>'
                />
            @endforeach
        @endisset

        <x-admin.forms.input
            name="phone[{{isset($index) ? $index + 1 : 0}}]"
            title='Добавить еще Телефон'
            value=""
        />
    </div>
    <x-admin.forms.input type="email" name="email" title="Email" value="{{old('email', isset($ignor) ? $ignor->email : '')}}"/>
    <x-admin.forms.textarea name="note" title="Примечание" value="{{old('note', isset($ignor) ? $ignor->note : '')}}"/>
    <x-admin.forms.button text="{{isset($ignor) ? 'Сохранить' : 'Добавить'}}"/>

</x-admin.forms.form>
