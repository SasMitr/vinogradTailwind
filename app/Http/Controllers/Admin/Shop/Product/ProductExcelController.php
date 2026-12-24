<?php

namespace App\Http\Controllers\Admin\Shop\Product;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Shop\Product\ProductExelImportRequest;
use App\Models\Shop\ModificationProduct;
use App\Models\Shop\Product;
use App\Services\Product\ProductExelExportService;
use App\Services\Product\ProductExelImportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ProductExcelController extends Controller
{
    public function index()
    {
        return view('admin.shop.excel.product.index');
    }

    public function export(Request $request, ProductExelExportService $exportService): BinaryFileResponse
    {
        $validated = $request->validate([
            'file_name' => ['nullable', 'string', 'max:100'],
            'modification_id' => ['nullable', 'integer', 'min:1'],
        ]);

        return $exportService->download(
            fileName: $validated['file_name'] ?? 'product-modifications.xlsx',
            modificationId: isset($validated['modification_id'])
                ? (int) $validated['modification_id']
                : null,
        );
    }

    public function import(ProductExelImportRequest $request, ProductExelImportService $importService): RedirectResponse
    {
//        $result = $importService->import($request->file('file'));

        $file = $request->file('file');
        $result = $importService->import($file);
        $result['file_name'] = $file->getClientOriginalName();

        return redirect()
            ->back()
            ->with('import_result', $result);
    }
}
