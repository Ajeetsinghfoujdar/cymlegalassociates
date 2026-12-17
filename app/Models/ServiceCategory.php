<?php

namespace App\Models;

use App\Support\RichHtml;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ServiceCategory extends Model
{
    protected $fillable = [
        'name', 'slug', 'icon_key', 'short_description', 'overview_html',
        'faqs', 'meta_title', 'meta_description', 'sort_order', 'is_active',
    ];

    protected $casts = [
        'faqs' => 'array',
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    public function subCategories(): HasMany
    {
        return $this->hasMany(ServiceSubCategory::class)->orderBy('sort_order')->orderBy('id');
    }

    public function services(): HasMany
    {
        return $this->hasMany(LegalService::class)->orderBy('sort_order')->orderBy('id');
    }

    public function safeOverviewHtml(): string
    {
        return RichHtml::render($this->overview_html);
    }
}
