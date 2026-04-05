<?php

namespace App\Models\Cms;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Category extends Model
{
    use HasFactory;

    protected $table = 'cms_categories';

    protected $fillable = [
        'name', 'slug', 'description', 'parent_id', 'order', 'thumbnail',
    ];

    protected $casts = [
        'order' => 'integer',
    ];

    // ── Relationships ──────────────────────────────────────────
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id')->orderBy('order');
    }

    public function posts()
    {
        return $this->belongsToMany(Post::class, 'cms_post_category', 'category_id', 'post_id');
    }

    // ── Mutators ───────────────────────────────────────────────
    protected static function booted(): void
    {
        static::creating(function (Category $category) {
            if (empty($category->slug)) {
                $category->slug = Str::slug($category->name);
            }
        });
    }
}
