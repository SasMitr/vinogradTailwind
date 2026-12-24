<?php

namespace App\Services\Product;

use App\Models\Shop\ModificationProduct;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;
use Spatie\SimpleExcel\SimpleExcelReader;

class ProductExelImportService
{
    /**
     * @return array{updated: int, skipped: int, errors: array<int, array<string, mixed>>}
     */
    public function import(UploadedFile $file): array
    {
        $updated = 0;
        $skipped = 0;
        $errors = [];

        // Вторая строка файла — первая строка данных (1-я — заголовки)
        $rowNumber = 1;

        SimpleExcelReader::create($file->getRealPath(), $file->getClientOriginalExtension())
            ->headersToSnakeCase()
            ->trimValues()
            ->getRows()
            ->each(function (array $row) use (&$rowNumber, &$updated, &$skipped, &$errors) {
                $rowNumber++;

                $data = [
                    'product_id' => $this->emptyToNull($row['product_id'] ?? null),
                    'modification_id' => $this->emptyToNull($row['modification_id'] ?? null),
                    'quantity' => $this->emptyToZero($row['quantity'] ?? null),
                    'price' => $this->emptyToZero($row['price'] ?? null),
                ];

                $hasPositiveQuantity = is_numeric($data['quantity']) && (int) $data['quantity'] > 0;

                $validator = Validator::make($data, [
                    'product_id' => ['required', 'integer', 'min:1'],
                    'modification_id' => ['required', 'integer', 'min:1'],
                    'quantity' => ['required', 'integer', 'min:0'],
                    'price' => [
                        'required',
                        'integer',
                        Rule::when($hasPositiveQuantity, ['min:1'], ['min:0']),
                    ],
                ], [
                    'product_id.required' => 'Не указан product_id.',
                    'modification_id.required' => 'Не указан modification_id.',
                    'price.integer' => 'Поле price должно быть целым числом.',
                    'price.min' => $hasPositiveQuantity
                        ? 'Поле price должно быть больше 0, если quantity больше 0.'
                        : 'Поле price не может быть отрицательным.',
                ]);

                if ($validator->fails()) {
                    $errors[] = [
                        'row' => $rowNumber,
                        'messages' => $validator->errors()->all(),
                    ];

                    return;
                }

                $newStock = max(0, (int) $data['quantity']);

                $affected = ModificationProduct::query()
                    ->where('product_id', (int) $data['product_id'])
                    ->where('modification_id', (int) $data['modification_id'])
                    ->update([
                        // Строго до 'in_stock': MySQL считает SET слева направо по старым значениям
                        'quantity' => DB::raw("{$newStock} - (CAST(in_stock AS SIGNED) - CAST(quantity AS SIGNED))"),
                        'in_stock' => $newStock,
                        'price' => (int) $data['price'],
                    ]);

                ($affected > 0) ? $updated++ : $skipped++;
            });

        return [
            'updated' => $updated,
            'skipped' => $skipped,
            'errors' => $errors,
        ];
    }

    private function emptyToNull(mixed $value): mixed
    {
        if ($value === '' || $value === null) {  return null; }

        if (is_float($value) && floor($value) === $value) { return (int) $value; }

        return $value;
    }

    private function emptyToZero(mixed $value): mixed
    {
        if ($value === '' || $value === null) {  return 0; }

        // Если Excel вернул целое число как float (например, 15.0), приводим к int
        if (is_float($value) && floor($value) === $value) {  return (int) $value; }

        return $value;
    }
}
