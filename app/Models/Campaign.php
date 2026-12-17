<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Campaign extends Model
{
    protected $fillable = [
        'campaign_code', 'name', 'preset_key', 'description', 'poster_path',
        'banner_path', 'target_audience', 'target_country', 'target_state',
        'target_city', 'target_client_category', 'language', 'channels',
        'email_subject', 'email_message', 'whatsapp_message', 'status',
        'scheduled_at', 'sent_at', 'created_by', 'approved_by', 'approved_at',
        'total_recipients', 'sent_count', 'delivered_count', 'failed_count',
        'email_opens_count', 'clicks_count', 'unsubscribes_count',
    ];

    protected $casts = [
        'channels' => 'array',
        'scheduled_at' => 'datetime',
        'sent_at' => 'datetime',
        'approved_at' => 'datetime',
    ];

    public function recipients(): HasMany
    {
        return $this->hasMany(CampaignRecipient::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
