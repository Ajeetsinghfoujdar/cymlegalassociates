<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Appointment extends Model
{
    protected $fillable = [
        'appointment_code', 'client_id', 'advocate_id', 'case_id', 'created_by',
        'title', 'appointment_type', 'scheduled_at', 'duration_minutes',
        'meeting_link', 'location', 'status', 'notes', 'reminder_sent',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'reminder_sent' => 'boolean',
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function advocate(): BelongsTo
    {
        return $this->belongsTo(Advocate::class);
    }

    public function legalCase(): BelongsTo
    {
        return $this->belongsTo(LegalCase::class, 'case_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
