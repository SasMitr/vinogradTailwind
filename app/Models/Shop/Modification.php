<?php

namespace App\Models\Shop;

use App\Models\Shop\QueryBuilder\ModificationQueryBuilder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Modification extends Model
{
    protected $table = 'vinograd_modifications';
    public $timestamps = false;
    protected $fillable = ['name', 'weight'];

    public function newEloquentBuilder($query): ModificationQueryBuilder
    {
        return new ModificationQueryBuilder($query);
    }

//    protected static function booted(): void
//    {
//        $clearCache = fn () => Cache::forget('vinograd_modifications_map');
//
//        static::saved($clearCache);
//        static::deleted($clearCache);
//    }

    public static function getModificationsFromCache()
    {
        // Кэшируем справочник модификаций: [1 => 'Черенки', 3 => 'Саженцы']
        return Cache::rememberForever(
            'vinograd_modifications_map',
            fn () => self::query()->pluck('name', 'id')->all()
        );
    }

    public static function create($fields)
    {
        $modification = new static;
        $modification->fill($fields);
        $modification->save();
        return $modification;
    }

    public function edit($fields): void
    {
        $this->fill($fields);
        $this->save();
    }

    public function remove()
    {
        $this->delete();
    }

}
