<?php

namespace App\Models;

use App\Support\RichHtml;
use Illuminate\Database\Eloquent\Model;

class WebsitePage extends Model
{
    protected $fillable = [
        'slug', 'page_type', 'title', 'title_gu', 'h1_heading', 'h1_heading_gu',
        'subtitle', 'subtitle_gu', 'body_content', 'body_content_gu', 'faqs',
        'meta_title', 'meta_description', 'canonical_url', 'schema_type',
        'image_alt_text', 'is_published',
    ];

    protected $casts = [
        'faqs' => 'array',
        'is_published' => 'boolean',
    ];

    public function localizedTitle(?string $locale = null): string
    {
        return $this->title;
    }

    public function localizedHeading(?string $locale = null): string
    {
        return $this->h1_heading ?: $this->title;
    }

    public function localizedBody(?string $locale = null): string
    {
        return $this->body_content ?? '';
    }

    public function safeBodyHtml(): string
    {
        return RichHtml::render($this->body_content);
    }
}
