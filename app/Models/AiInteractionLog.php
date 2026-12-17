<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AiInteractionLog extends Model
{
    protected $fillable = [
        'user_id', 'module', 'language', 'prompt_summary', 'response_summary',
        'model_used', 'safeguard_triggered', 'safeguard_reason', 'ip_address',
    ];

    protected $casts = [
        'safeguard_triggered' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
