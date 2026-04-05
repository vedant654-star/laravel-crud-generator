<?php

namespace App\Models\Cms;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Post extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'cms_posts';

    protected $fillable = [
        'title', 'slug', 'excerpt', 'content', 'thumbnail',
        'status', 'published_at', 'author_id', 'allow_comments',
        'meta_title', 'meta_description',
    ];

    protected $casts = [
        'published_at'   => 'datetime',
        'allow_comments' => 'boolean',
    ];

    // ── Scopes ────────────────────────────────────────────────
    public function scopePublished($query)
    {
        return $query->where('status', 'published')
                     ->where('published_at', '<=', now());
    }

    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    // ── Relationships ──────────────────────────────────────────
    public function author()
    {
        return $this->belongsTo(\App\Models\User::class, 'author_id');
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'cms_post_category', 'post_id', 'category_id');
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'cms_post_tag', 'post_id', 'tag_id');
    }

    public function media()
    {
        return $this->hasMany(Media::class, 'post_id');
    }

    // ── Mutators ───────────────────────────────────────────────
    protected static function booted(): void
    {
        static::creating(function (Post $post) {
            if (empty($post->slug)) {
                $post->slug = Str::slug($post->title);
            }
        });
    }
}
