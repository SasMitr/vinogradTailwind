<?php

namespace App\Models\Shop;

use App\Models\Shop\QueryBuilder\CategoryQueryBuilder;
use App\Models\Traits\HasSlug;
use App\Models\Traits\ImageServais;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasSlug;
    use ImageServais;

    const DIR_CONTENT_IMAGE_NAME = 'content';
    const IMAGE_WATERMARK =    'img/logo/logo_vinograd.png';

    const ULTRA_EARLY = 1;
    const VERY_EARLY = 2;
    const EARLY = 3;
    const MEDIUM_EARLY = 4;
    const MEDIUM = 5;
    const MEDIUM_LATE = 6;

    const TITLE = 'Назначение и тип.';

    public $watermark = 'img/logo/logo_vinograd.png';

    protected $table = 'vinograd_categorys';
    public $timestamps = false;
    protected $fillable = ['name','title', 'slug', 'content', 'meta_desc'];
    protected $appends = ['category_field'];

    public static $sortProductList = [
        'наличию &#8593;' => [
            'existenceDesc' => ['existence' => 'desc']
        ],
        'наличию &#8595;' => [
            'existenceAsc' => ['existence' => 'asc']
        ],
        'названию А - Я' => [
            'nameAsc' => ['name' => 'asc']
        ],
        'названию Я - А' => [
            'nameDesc' => ['name' => 'desc']
        ]
    ];

    public static $sortRipeningProducts = [
        self::ULTRA_EARLY => 'сверх-ранний ',
        self::VERY_EARLY => 'очень-ранний ',
        self::EARLY => 'ранний ',
        self::MEDIUM_EARLY => 'ранние-средний ',
        self::MEDIUM => 'средний ',
        self::MEDIUM_LATE => 'средне-поздний '
    ];

    public static $ripeningDays = [
        self::ULTRA_EARLY => '95 - 105',
        self::VERY_EARLY => '105 - 115',
        self::EARLY => '115 - 120',
        self::MEDIUM_EARLY => '120 - 125',
        self::MEDIUM => '125 - 135',
        self::MEDIUM_LATE => '135 - 140'
    ];

    public function newEloquentBuilder($query): CategoryQueryBuilder
    {
        return new CategoryQueryBuilder($query);
    }

    public function getCategoryFieldAttribute()
    {
        return 'category';
    }

    public static function getRipeningName($key)
    {
        return self::$sortRipeningProducts[$key] . self::$ripeningDays[$key];
    }

    public static function getRipeningDays($key)
    {
        return self::$ripeningDays[$key];
    }

    public static function getSortArr()
    {
        $arr = [];
        foreach (self::$sortProductList as $value => $key){
            $arr[key($key)] = $value;
        }
        return $arr;
    }

    public static function getAllActiveCategories()
    {
        return cache()->remember('all_categories', 30*24*60, function () {
            return self::select('id', 'slug', 'name')
                ->active()
                ->get();
        });
    }

    public function products()
    {
        return $this->hasMany(Product::class)->orderBy('name');
    }

    public function productsQuery()
    {
        return Product::query()->where($this->category_field . '_id', $this->id);
    }

    public function loadProductsCount(): static
    {
        $this->products_count = $this->productsQuery()->count();

        return $this;
    }

    public function productsActive()
    {
        return $this->hasMany(Product::class)->orderBy('name')->active();
    }

    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    public static function add(array $fields): static
    {
        $category = new static;
        $category->fill($fields);
        $category->fillSeoDefaults();
        $category->date_add = time();
        $category->date_edit = time();
        $category->status = 1;

        $category->save();
        return $category;
    }

    public function edit(array $fields): static
    {
        if (array_key_exists('slug', $fields) && blank($fields['slug'])) {
            unset($fields['slug']);
        }

        $this->fill($fields);
        $this->fillSeoDefaults();
        $this->date_edit = time();
        $this->save();

        return $this;
    }

    private function fillSeoDefaults(): void
    {
        $this->content = $this->content ?: $this->title;
        $this->meta_desc = $this->meta_desc ?: $this->title;
    }

    public function toggleStatus(): void
    {
        $this->status = (int) $this->status === 1 ? 0 : 1;
        $this->save();
    }
}
