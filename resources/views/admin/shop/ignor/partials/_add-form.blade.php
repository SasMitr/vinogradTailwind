<x-admin.forms.form>

    <x-slot:method>patch</x-slot>
    <x-slot:route>{{route('admin.ignores.add')}}</x-slot>
    <x-slot:modules>m_create</x-slot>
    <x-slot:id></x-slot>
    <div id="phone-block">
        @foreach($ignor['phone'] as $index => $phone)
            <x-admin.forms.input
                name="phone[{{$index}}]"
                title='Либо Телефон'
                value="{{ old('customer.phone', formatPhone($phone)) }}"
                requared=' <span class="text-red-400">*</span>'
            />
        @endforeach
        <x-admin.forms.input
            name="phone[{{isset($index) ? $index + 1 : 0}}]"
            title='Добавить еще Телефон'
            value=""
        />
    </div>
    <x-admin.forms.input type="email" name="email" title="Email" value="{{$ignor['email'] ?? ''}}"/>
    <x-admin.forms.textarea name="note" title="Примечание" value="{{$ignor['note'] ?? ''}}"/>
    <x-admin.forms.button text="Сохранить"/>

</x-admin.forms.form>
