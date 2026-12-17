<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeSlider extends Model
{
    protected $fillable = [
        'badge_text',
        'title',
        'subtitle',
        'button_text',
        'button_url',
        'image_path',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function imageUrl(): ?string
    {
        return SiteSetting::mediaUrl($this->image_path);
    }
}
