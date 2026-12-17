<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class WhatsappLog extends Model
{
    protected $fillable = [
        'recipient_number', 'recipient_name', 'template_name', 'message_body',
        'dedup_key', 'provider_message_id', 'status', 'provider_response',
        'related_type', 'related_id', 'sent_at',
    ];

    protected $casts = [
        'sent_at' => 'datetime',
    ];

    public function related(): MorphTo
    {
        return $this->morphTo();
    }
}
