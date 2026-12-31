<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vinograd_products', function (Blueprint $table) {
            $table->unsignedInteger('country_id')->nullable()->default(null)->change();
        });

        DB::table('vinograd_products')
            ->whereNotNull('selection_id')
            ->where('selection_id', '<>', 1)
            ->update(['country_id' => null]);
    }

    public function down(): void
    {
        DB::table('vinograd_products')
            ->whereNull('country_id')
            ->update(['country_id' => 1]);

        Schema::table('vinograd_products', function (Blueprint $table) {
            $table->unsignedInteger('country_id')->nullable(false)->default(1)->change();
        });
    }
};
