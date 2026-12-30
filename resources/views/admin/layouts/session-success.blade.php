@if (session('success'))
    <div class="m-5 rounded-lg border border-green-300 bg-green-50 px-4 py-3 text-sm text-green-800">
        {{ session('success') }}
    </div>
@endif
