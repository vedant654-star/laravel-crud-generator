<?php

namespace App\Models\Cms;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;

class Media extends Model
{
    use HasFactory;

    protected $table = 'cms_media';

    protected $fillable = [
        'filename', 'path', 'mime_type', 'size',
        'alt_text', 'caption', 'post_id',
    ];

    protected $casts = [
        'size' => 'integer',
    ];

    // ── Accessors ──────────────────────────────────────────────
    protected function getUrlAttribute(): string
    {
        return Storage::url($this->path);
    }

    public function isImage(): bool
    {
        return str_starts_with($this->mime_type, 'image/');
    }

    // ── Relationships ──────────────────────────────────────────
    public function post()
    {
        return $this->belongsTo(Post::class, 'post_id');
    }

    // ── Cleanup ────────────────────────────────────────────────
    protected static function booted(): void
    {
        static::deleting(function (Media $media) {
            Storage::disk('public')->delete($media->path);
        });
    }
}
