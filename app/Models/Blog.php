<?php

namespace App\Models;

use App\Support\RichHtml;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Blog extends Model
{
    protected $fillable = [
        'slug', 'title', 'title_gu', 'category', 'excerpt', 'content',
        'content_gu', 'featured_image_path', 'image_alt_text', 'meta_title',
        'meta_description', 'canonical_url', 'is_published', 'is_ai_draft',
        'author_id', 'published_at',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'is_ai_draft' => 'boolean',
        'published_at' => 'datetime',
    ];

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function localizedTitle(?string $locale = null): string
    {
        return $this->title;
    }

    public function localizedContent(?string $locale = null): string
    {
        return $this->content;
    }

    public function safeContentHtml(): string
    {
        return RichHtml::render($this->content);
    }
}
