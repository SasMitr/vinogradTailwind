<?php

namespace App\Http\Controllers\Admin\Shop\Modification;

use App\Http\Controllers\Controller;
use App\Models\Shop\Modification;
use App\Support\Transaction;

class RemoveModificationController extends Controller
{
    public function confirm(Modification $modification) :array
    {
        return [
            'success' => [
                'body' => view('admin.components.confirm', [
                    'route' => route('admin.modification.remove', $modification),
                    'method' => 'delete',
                    'text' => 'Удалить модификацию',
                    'module' => 'redirect'
                ])->render(),
                'header' => 'Удаление модификации - ' . $modification->name
            ]
        ];
    }

    public function remove(Modification $modification) :array
    {
        $transaction = new Transaction();

        $transaction->setAction(function ()  use ($modification) {
            $modification->delete();
            return [
                'success' =>  route('admin.modification.index')
            ];
        });

        $transaction->setError(function (\Throwable $e) {
            return ['errors' => [$e->getMessage()]];
        });

        return $transaction->execute();
    }
}
