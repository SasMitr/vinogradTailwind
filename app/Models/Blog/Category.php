<?php

namespace App\Models\Blog;

use App\Models\Traits\HasSlug;
use App\Models\Traits\ImageServais;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use ImageServais;
    use HasSlug;

    const IMAGE_WATERMARK =    'img/logo/logo_vinograd.png';

    protected $table = 'vinograd_blog_category';
    public $timestamps = false;
    protected $fillable = ['name', 'title', 'slug', 'content', 'meta_key', 'meta_desc'];

    //======== Relationships ================
    public function posts()
    {
        return $this->hasMany(Post::class)->orderBy('name');
    }

    public function postsActive()
    {
        return $this->hasMany(Post::class)->orderBy('name')->active();
    }

    //========= scope ===================
    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    //======================================
    public static function add(array $fields)
    {
        $category = new static;
        $category->fill($fields);
        $category->fillSeoDefaults();
        $category->status = 1;
        $category->save();

        return $category;
    }

    public function edit(array $fields)
    {
        if (empty($fields['slug'])) {
            unset($fields['slug']);
        }

        $this->fill($fields);
        $this->fillSeoDefaults();
        $this->save();

        return $this;
    }

    private function fillSeoDefaults(): void
    {
        $this->content = $this->content ?: $this->title;
        $this->meta_key = $this->meta_key ?: $this->title;
        $this->meta_desc = $this->meta_desc ?: $this->title;
    }

    public function toggleStatus(): void
    {
        $this->status = (int) $this->status === 1 ? 0 : 1;
        $this->save();
    }

}
