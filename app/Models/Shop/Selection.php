<?php

namespace App\Models\Shop;

class Selection extends Category
{
    const TITLE = 'Селекционер';

    protected $table = 'vinograd_selections';

    protected $fillable = ['country_id', 'name', 'title', 'slug', 'content', 'meta_desc'];

    public function getCategoryFieldAttribute()
    {
        return 'selection';
    }

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id');
    }
}
