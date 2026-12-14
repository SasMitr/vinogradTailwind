<x-admin.forms.form>

    <x-slot:method>patch</x-slot>
    <x-slot:route>{{route('admin.ignores.add')}}</x-slot>
    <x-slot:modules>m_create</x-slot>
    <x-slot:id></x-slot>

    @foreach($ignor['phone'] as $phone)
        <x-admin.forms.input
            name="phone[]"
            title='Либо Телефон'
            value="{{ old('customer.phone', formatPhone($phone)) }}"
            requared=' <span class="text-red-400">*</span>'
        />
    @endforeach
    <x-admin.forms.input
        name="phone[]"
        title='Добавить еще Телефон'
        value=""
    />
    <x-admin.forms.input type="email" name="email" title="Email" value="{{$ignor['email'] ?? ''}}"/>
    <x-admin.forms.textarea name="note" title="Примечание" value="{{$ignor['note'] ?? ''}}"/>
    <x-admin.forms.button text="Сохранить"/>

</x-admin.forms.form>
