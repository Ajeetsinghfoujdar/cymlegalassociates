<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Throwable;

class MenuItem extends Model
{
    protected $fillable = [
        'location',
        'label',
        'url',
        'sort_order',
        'open_in_new_tab',
        'is_active',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'open_in_new_tab' => 'boolean',
        'is_active' => 'boolean',
    ];

    public static function itemsFor(string $location): Collection
    {
        try {
            if (! Schema::hasTable('menu_items')) {
                return collect();
            }

            return static::where('location', $location)
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get();
        } catch (Throwable) {
            return collect();
        }
    }

    public static function headerItems(): Collection
    {
        return static::itemsFor('header');
    }

    public function resolvedUrl(): string
    {
        $raw = trim($this->url);
        if (str_starts_with($raw, 'http://') || str_starts_with($raw, 'https://')) {
            return $raw;
        }

        return url('/' . ltrim($raw, '/'));
    }
}
