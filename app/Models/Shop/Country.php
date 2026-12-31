<?php

namespace App\Models\Shop;

class Country extends Category
{
    const TITLE = 'Страна происхождения';

    protected $table = 'vinograd_countrys';

    public function getCategoryFieldAttribute()
    {
        return 'country';
    }

    public function selections()
    {
        return $this->hasMany(Selection::class, 'country_id');
    }

    public function productsQuery()
    {
        return Product::query()->effectiveCountry($this->id);
    }
}
