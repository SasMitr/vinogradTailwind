<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const CATEGORY_TABLES = [
        'vinograd_categorys',
        'vinograd_selections',
        'vinograd_countrys',
    ];

    public function up(): void
    {
        if (!Schema::hasColumn('vinograd_selections', 'country_id')) {
            Schema::table('vinograd_selections', function (Blueprint $table) {
                $table->unsignedInteger('country_id')->nullable()->after('id');
            });

            Schema::table('vinograd_selections', function (Blueprint $table) {
                $table->index('country_id');
            });
        }

        foreach (self::CATEGORY_TABLES as $tableName) {
            if (Schema::hasColumn($tableName, 'meta_key')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->dropColumn('meta_key');
                });
            }
        }
    }

    public function down(): void
    {
        foreach (self::CATEGORY_TABLES as $tableName) {
            if (!Schema::hasColumn($tableName, 'meta_key')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->string('meta_key')->nullable()->after('content');
                });
            }
        }

        if (Schema::hasColumn('vinograd_selections', 'country_id')) {
            Schema::table('vinograd_selections', function (Blueprint $table) {
                $table->dropIndex(['country_id']);
                $table->dropColumn('country_id');
            });
        }
    }
};
