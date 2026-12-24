@extends('admin.layouts.base')

@section('title', 'Каталог - Админка|Exel Продукты')

@section('content')

    <div class="mb-6 grid grid-cols-1 gap-6 md:grid-cols-2">
        {{-- Левая колонка: Экспорт --}}
        <div class="flex flex-col justify-between gap-4 border border-gray-200 bg-white p-5">
            <div>
                <h2 class="text-lg font-medium text-gray-900">
                    Экспорт модификаций
                </h2>
                <p class="text-sm text-gray-500">
                    Скачайте актуальный файл .xlsx для правки остатков и цен.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a
                    href="{{ route('admin.excel.product.export', ['file_name' => 'catalog_cherenki.xlsx', 'modification_id' => 1]) }}"
                    class="inline-flex items-center border border-gray-300 bg-gray-50 px-4 py-2 text-sm font-medium text-gray-700 transition duration-200 hover:border-blue-500 hover:shadow-md"
                >
                    Скачать каталог с черенками
                </a>

                <a
                    href="{{ route('admin.excel.product.export', ['file_name' => 'catalog_sazgency.xlsx', 'modification_id' => 3]) }}"
                    class="inline-flex items-center border border-gray-300 bg-gray-50 px-4 py-2 text-sm font-medium text-gray-700 transition duration-200 hover:border-blue-500 hover:shadow-md"
                >
                    Скачать каталог с саженцами
                </a>
            </div>
        </div>

        {{-- Правая колонка: Импорт --}}
        <div class="flex flex-col justify-between gap-4 border border-gray-200 bg-white p-5">
            <div>
                <h2 class="text-lg font-medium text-gray-900">
                    Импорт модификаций
                </h2>
                <p class="text-sm text-gray-500">
                    Форматы: .xlsx или .csv, до 10 МБ. Обновляются остаток и цена.
                </p>
            </div>

            <form
                id="import-form"
                action="{{ route('admin.excel.product.import') }}"
                method="POST"
                enctype="multipart/form-data"
                class="flex flex-wrap items-end gap-3"
            >
                @csrf

                <div class="min-w-48 flex-1">
                    <label for="excel-file" class="mb-1 block text-sm font-medium text-gray-700">
                        Файл с модификациями
                    </label>
                    <input
                        id="excel-file"
                        type="file"
                        name="file"
                        accept=".xlsx,.csv"
                        required
                        @class([
                            'block w-full cursor-pointer rounded-lg border bg-gray-50 text-sm text-gray-700 file:mr-4 file:cursor-pointer file:border-0 file:bg-gray-200 file:px-4 file:py-2 file:text-sm file:font-medium file:text-gray-700 hover:file:bg-gray-300',
                            'border-red-400' => $errors->has('file'),
                            'border-gray-300' => !$errors->has('file'),
                        ])
                    >
                </div>

                <button
                    id="import-submit"
                    type="submit"
                    class="cursor-pointer rounded-lg bg-blue-600 px-5 py-2 text-sm font-medium text-white transition duration-200 hover:bg-blue-700 hover:shadow-md disabled:cursor-not-allowed disabled:opacity-60"
                >
                    Загрузить и обновить
                </button>
            </form>

            @error('file')
            <p class="text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    {{-- Отчёт после разбора файла --}}
    @if (session()->has('import_result'))
        @php
            $importResult = session('import_result');
            $importErrors = $importResult['errors'] ?? [];
            $importedFileName = $importResult['file_name'] ?? null;
        @endphp

        <div class="mb-6 space-y-4">
            <div
                @class([
                    'border px-4 py-3 text-sm',
                    'border-green-300 bg-green-50 text-green-800' => empty($importErrors),
                    'border-amber-300 bg-amber-50 text-amber-900' => !empty($importErrors),
                ])
            >
{{--                @if ($importedFileName)--}}
{{--                    <p class="mb-1 text-xs opacity-80">--}}
{{--                        Файл: <strong class="font-medium">{{ $importedFileName }}</strong>--}}
{{--                    </p>--}}
{{--                @endif--}}
                    <p>
                        Импорт завершён:
                        <span class="ml-5 font-medium text-xs opacity-80">
                            Файл: <strong>{{ $importedFileName ?? ''}}</strong>
                        </span>
                    </p>
                    <ul class="mt-1 ml-4 space-y-0.5 text-xs opacity-80">
                        <li>обновлено — <strong>{{ $importResult['updated'] ?? 0 }}</strong></li>
                        <li>пропущено — <strong>{{ $importResult['skipped'] ?? 0 }}</strong></li>
                        <li>строк с ошибками — <strong>{{ count($importErrors) }}</strong></li>
                    </ul>
            </div>

            @if (!empty($importErrors))
                <div class="overflow-x-auto border border-red-300 bg-white">
                    <table class="min-w-full divide-y divide-red-200 text-left text-sm">
                        <thead class="bg-red-50 text-red-800">
                        <tr>
                            <th class="w-32 px-4 py-2 font-medium">Строка в Excel</th>
                            <th class="px-4 py-2 font-medium">Причина ошибки</th>
                        </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 text-gray-700">
                        @foreach ($importErrors as $error)
                            <tr>
                                <td class="whitespace-nowrap px-4 py-2 font-medium text-gray-900">
                                    № {{ $error['row'] }}
                                </td>
                                <td class="px-4 py-2">
                                    <ul class="list-inside list-disc space-y-0.5 text-red-700">
                                        @foreach ($error['messages'] as $message)
                                            <li>{{ $message }}</li>
                                        @endforeach
                                    </ul>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    @endif

@endsection

@section('scripts')
<script>
    const importForm = document.getElementById('import-form');
    const importSubmit = document.getElementById('import-submit');
    const excelFile = document.getElementById('excel-file');

    if (importForm && importSubmit && excelFile) {
        importForm.addEventListener('submit', (event) => {
            if (importSubmit.disabled) {
                event.preventDefault();
                return;
            }

            importSubmit.disabled = true;
            importSubmit.textContent = 'Загрузка...';

            // Блокируем повторный выбор файла, но не ставим disabled — иначе браузер не отправит файл в POST
            excelFile.addEventListener('click', (e) => e.preventDefault());
            excelFile.classList.add('pointer-events-none', 'opacity-60');
        });
    }
</script>
@endsection
