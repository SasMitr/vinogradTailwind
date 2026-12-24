<x-admin.forms.form>
    <x-slot:method>patch</x-slot>
    <x-slot:route>{{ $route }}</x-slot>
    <x-slot:modules>redirect</x-slot>
    <x-slot:id></x-slot>

    <div class="space-y-2 text-sm text-gray-600">
        <p>Вы действительно хотите удалить эту категорию?</p>

        @if ($postsCount > 0)
            <p class="rounded-lg border border-yellow-200 bg-yellow-50 px-3 py-2 text-yellow-800">
                В категории {{ $postsCount }} {{ trans_choice('статья|статьи|статей', $postsCount) }}.
                После удаления они останутся без категории.
            </p>
        @endif
    </div>

    <x-admin.forms.button text="Удалить" />
</x-admin.forms.form>
