<x-admin.forms.form>
    <x-slot:method>patch</x-slot>
    <x-slot:route>{{ route('admin.comments.edit', $comment) }}</x-slot>
    <x-slot:modules>commentEdit</x-slot>
    <x-slot:id>{{ $comment->id }}</x-slot>

    <div class="rounded-lg border border-gray-200 bg-gray-50 px-3 py-2 text-xs text-gray-500">
        <div>
            Автор:
            <span class="font-medium text-gray-700">{{ $comment->getAuthorName() }}</span>
        </div>
        @if ($email = $comment->getAuthorEmail())
            <div>{{ $email }}</div>
        @endif
        <div>Оставлен: {{ getRusDate($comment->date_coment) }}</div>
    </div>

    <x-admin.forms.textarea
        name="text"
        title="Текст комментария"
        placeholder="Текст комментария..."
        value="{{ old('text', $comment->text) }}"
        requared='<span class="text-red-400">*</span>'
    />

    <x-admin.forms.button text="Сохранить" />
</x-admin.forms.form>
