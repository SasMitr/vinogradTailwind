<?php

namespace App\Services\Product;

use App\Models\Shop\ModificationProduct;
use App\Models\Shop\Product;
use Spatie\SimpleExcel\SimpleExcelWriter;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ProductExelExportService
{
    public function download(string $fileName, ?int $modificationId): BinaryFileResponse
    {
        $tempPath = storage_path('app/private/excel/' . uniqid('export_', true) . '.xlsx');

        $directory = dirname($tempPath);
        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $writer = SimpleExcelWriter::create($tempPath);

        ModificationProduct::query()
            ->with(['product:id,name', 'property:id,name'])
            ->where('modification_id', $modificationId)
            ->orderBy(
                Product::select('name')
                    ->whereColumn('vinograd_products.id', 'vinograd_product_modifications.product_id')
                    ->limit(1)
            )
            ->get()
            ->each(function (ModificationProduct $item) use ($writer) {
                $writer->addRow([
                    'product_id' => $item->product_id,
                    'modification_id' => $item->modification_id,
                    'product_name' => $item->product?->name ?? '',
                    'quantity' => $item->quantity,
                    'price' => $item->price->raw(),
                ]);
            });

        $writer->close();

        return response()
            ->download($tempPath, $fileName)
            ->deleteFileAfterSend(true);
    }
}
