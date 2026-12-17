<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdvocateDocument extends Model
{
    protected $fillable = [
        'advocate_id', 'document_type', 'original_name', 'file_path',
        'mime_type', 'file_size', 'is_verified',
    ];

    protected $casts = [
        'is_verified' => 'boolean',
    ];

    public function advocate(): BelongsTo
    {
        return $this->belongsTo(Advocate::class);
    }
}
