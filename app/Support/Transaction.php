<?php

namespace App\Support;

use Closure;
use Illuminate\Support\Facades\DB;
use Throwable;

class Transaction
{
    private Closure $action;
    private Closure $success;
    private Closure $error;

    public function setAction(\Closure $callback): void
    {
        $this->action = $callback;
    }

    public function setError(\Closure $callback): void
    {
        $this->error = $callback;
    }

    public function execute()
    {
        try {
            DB::beginTransaction();

            $action = $this->action;
            $rez = $action();

            DB::commit();
            return $rez;

        } catch (Throwable $e) {
            DB::rollBack();

            $error = $this->error;
            return $error($e);
        }
    }
}
