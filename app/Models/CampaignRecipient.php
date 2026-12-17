<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CampaignRecipient extends Model
{
    protected $fillable = [
        'campaign_id', 'client_id', 'recipient_name', 'email',
        'whatsapp_number', 'channel', 'status', 'opened', 'clicked',
        'error_message', 'sent_at',
    ];

    protected $casts = [
        'opened' => 'boolean',
        'clicked' => 'boolean',
        'sent_at' => 'datetime',
    ];

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }
}
