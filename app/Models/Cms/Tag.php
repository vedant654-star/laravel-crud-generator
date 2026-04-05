<?php

namespace App\Models\Cms;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Tag extends Model
{
    use HasFactory;

    protected $table = 'cms_tags';

    protected $fillable = ['name', 'slug', 'description'];

    // ── Relationships ──────────────────────────────────────────
    public function posts()
    {
        return $this->belongsToMany(Post::class, 'cms_post_tag', 'tag_id', 'post_id');
    }

    // ── Mutators ───────────────────────────────────────────────
    protected static function booted(): void
    {
        static::creating(function (Tag $tag) {
            if (empty($tag->slug)) {
                $tag->slug = Str::slug($tag->name);
            }
        });
    }
}
