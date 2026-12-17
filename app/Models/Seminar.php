<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Seminar extends Model
{
    protected $fillable = [
        'slug', 'title', 'topic', 'description', 'seminar_date', 'seminar_time',
        'venue', 'mode', 'speaker_name', 'speaker_photo_path',
        'speaker_designation', 'speaker_experience', 'registration_fee',
        'max_participants', 'registration_deadline', 'poster_path',
        'registration_status', 'schedule_type', 'monthly_saturday_ordinal',
        'weekday', 'created_by',
    ];

    protected $casts = [
        'seminar_date' => 'date',
        'registration_deadline' => 'date',
        'registration_fee' => 'decimal:2',
    ];

    public function registrations(): HasMany
    {
        return $this->hasMany(SeminarRegistration::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function seatsRemaining(): int
    {
        return max(0, $this->max_participants - $this->registrations()->count());
    }
}
