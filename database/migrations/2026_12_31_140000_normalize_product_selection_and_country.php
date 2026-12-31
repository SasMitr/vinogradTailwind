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
            $table->unsignedInteger('selection_id')->nullable()->default(null)->change();
        });

        DB::table('vinograd_products')
            ->where('selection_id', 1)
            ->update(['selection_id' => null]);

        DB::table('vinograd_selections')
            ->where('id', 1)
            ->delete();
    }

    public function down(): void
    {
        DB::table('vinograd_selections')->insertOrIgnore([
            'id' => 1,
            'country_id' => null,
            'name' => 'Неизвестен',
            'title' => 'Неизвестен',
            'slug' => 'unknown',
            'status' => 0,
            'content' => null,
            'meta_desc' => null,
            'date_add' => time(),
            'date_edit' => time(),
        ]);

        DB::table('vinograd_products')
            ->whereNull('selection_id')
            ->update(['selection_id' => 1]);

        Schema::table('vinograd_products', function (Blueprint $table) {
            $table->unsignedInteger('selection_id')->nullable(false)->default(1)->change();
        });
    }
};
